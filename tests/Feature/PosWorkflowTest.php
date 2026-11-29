<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class PosWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_cashier_can_sell_and_insufficient_stock_leaves_data_unchanged(): void
    {
        $cashier = User::where('role', 'kasir')->firstOrFail();
        $product = Product::where('code', 'GL-001')->firstOrFail();

        $this->post('/login', ['email' => $cashier->email, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->get('/categories')->assertForbidden()->assertSee('Akses ditolak');
        $this->get('/pos')->assertOk()->assertSee($product->name);
        $this->from('/pos')->post('/pos', [
            'items' => [['product_id' => $product->id, 'qty' => 5]], 'pay' => 100000,
        ])->assertRedirect('/pos')->assertSessionHasErrors('items');

        $this->assertSame(1, $product->fresh()->stock);
        $this->assertDatabaseCount('transactions', 0);
        $this->assertDatabaseCount('transaction_details', 0);

        $response = $this->post('/pos', [
            'items' => [['product_id' => $product->id, 'qty' => 1, 'price' => 1]], 'pay' => 20000,
        ]);
        $sale = Transaction::sole();
        $response->assertRedirect(route('pos.struk', $sale));
        $this->assertSame(0, $product->fresh()->stock);
        $this->assertSame(17000, (int) $sale->total);
        $this->get('/pos/history')->assertOk()->assertSee($sale->invoice_number);
        $this->get(route('pos.struk', $sale))->assertOk()->assertSee('Cetak thermal 58 mm');
        $otherCashier = User::factory()->create();
        $this->actingAs($otherCashier)->get(route('pos.struk', $sale))->assertForbidden();
    }

    public function test_admin_can_receive_adjust_and_cancel_purchase_stock(): void
    {
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $product = Product::where('code', 'GL-001')->firstOrFail();

        $this->post('/suppliers', ['name' => 'Pemasok Uji', 'phone' => '08123456789'])->assertRedirect('/suppliers');
        $supplier = Supplier::sole();
        $payload = [
            'supplier_id' => $supplier->id,
            'ordered_on' => now()->toDateString(),
            'items' => [['product_id' => $product->id, 'qty' => 10, 'cost' => 12000]],
        ];

        $this->post('/purchase-orders', $payload)->assertRedirect();
        $order = PurchaseOrder::sole();
        $this->get(route('purchase-orders.edit', $order))->assertOk()->assertSee('Pemasok Uji');
        $this->assertSame(11, $product->fresh()->stock);
        $payload['items'][0]['qty'] = 5;
        $this->put(route('purchase-orders.update', $order), $payload)->assertRedirect(route('purchase-orders.show', $order));
        $this->assertSame(6, $product->fresh()->stock);
        $this->delete(route('purchase-orders.destroy', $order))->assertRedirect('/purchase-orders');
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_admin_filters_excel_and_preserves_history_when_product_is_archived(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $cashier = User::where('role', 'kasir')->firstOrFail();
        $product = Product::where('code', 'GL-001')->firstOrFail();
        $this->actingAs($cashier)->post('/pos', [
            'items' => [['product_id' => $product->id, 'qty' => 1]], 'pay' => 20000,
        ])->assertRedirect();
        $sale = Transaction::sole();
        $this->actingAs($admin)->get('/products/'.$product->id)->assertOk()->assertSee($sale->invoice_number);
        $this->delete('/products/'.$product->id)->assertRedirect('/products');
        $this->assertSoftDeleted($product);
        $this->from('/categories')->delete('/categories/'.$product->category_id)->assertSessionHasErrors('category');
        $this->assertDatabaseHas('categories', ['id' => $product->category_id]);
        $this->get(route('pos.struk', $sale))->assertOk()->assertSee($product->name);
        $this->get('/dashboard')->assertOk()->assertSee('Produk terlaris');
        $this->get('/reports/sales?user_id='.$cashier->id)->assertOk()->assertSee($sale->invoice_number);
        $this->get('/reports/sales?user_id='.$admin->id)->assertOk()->assertDontSee($sale->invoice_number);
        $export = $this->get('/reports/sales/export?user_id='.$cashier->id);
        $export->assertOk()->assertDownload();

        $workbook = IOFactory::load($export->baseResponse->getFile()->getPathname());
        $this->assertSame(['Penjualan', 'Produk Terlaris'], $workbook->getSheetNames());
        $this->assertSame($sale->invoice_number, $workbook->getSheet(0)->getCell('A2')->getValue());
        $this->assertSame($product->name, $workbook->getSheet(1)->getCell('B2')->getValue());
        $workbook->disconnectWorksheets();
    }

    public function test_product_filters_keep_query_parameters_in_pagination(): void
    {
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $category = Category::firstOrFail();
        foreach (range(1, 11) as $i) {
            $category->products()->create([
                'name' => 'Teh Uji '.$i, 'code' => 'TU-'.$i, 'price' => 2000, 'stock' => 1,
            ]);
        }

        $this->get('/products?q=Teh&category_id='.$category->id.'&stock_status=low&per_page=10')
            ->assertOk()->assertSee('q=Teh')->assertSee('stock_status=low')->assertSee('per_page=10')->assertSee('page=2');
    }
}
