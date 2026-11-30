<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        return view('purchase-orders.index', ['orders' => PurchaseOrder::with('supplier')->orderByDesc('ordered_on')->latest('id')->paginate(15)]);
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        return view('purchase-orders.show', ['order' => $purchaseOrder->load('supplier', 'user', 'details.product')]);
    }

    public function create()
    {
        return $this->edit(new PurchaseOrder(['ordered_on' => now()->toDateString()]));
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        return view('purchase-orders.form', [
            'order' => $purchaseOrder->load('details.product'),
            'suppliers' => Supplier::orderBy('name')->get(),
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        return $this->save($request, null);
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        return $this->save($request, $purchaseOrder->id);
    }

    private function save(Request $request, ?int $orderId)
    {
        $data = $request->validate([
            'supplier_id' => 'required|integer|exists:suppliers,id',
            'ordered_on' => 'required|date_format:Y-m-d|before_or_equal:today',
            'items' => 'required|array|min:1|max:50',
            'items.*.product_id' => 'required|integer|distinct|min:1',
            'items.*.qty' => 'required|integer|min:1|max:10000',
            'items.*.cost' => 'required|integer|min:1|max:1000000000',
        ]);

        $order = DB::transaction(function () use ($request, $orderId, $data) {
            $order = $orderId
                ? PurchaseOrder::lockForUpdate()->findOrFail($orderId)
                : new PurchaseOrder(['user_id' => $request->user()->id, 'number' => 'PO-'.Str::ulid()]);

            $details = array_map(fn ($item) => [
                'product_id' => (int) $item['product_id'], 'qty' => (int) $item['qty'], 'cost' => (int) $item['cost'],
            ], $data['items']);

            $this->adjustStock($order, $details);
            $order->fill([
                'supplier_id' => $data['supplier_id'],
                'ordered_on' => $data['ordered_on'],
                'total' => array_sum(array_map(fn ($item) => $item['qty'] * $item['cost'], $details)),
            ])->save();
            $order->details()->delete();
            $order->details()->createMany($details);

            return $order;
        }, 3);

        return to_route('purchase-orders.show', $order)->with('status', 'Pembelian dan stok diperbarui.');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        DB::transaction(function () use ($purchaseOrder) {
            $order = PurchaseOrder::lockForUpdate()->findOrFail($purchaseOrder->id);
            $this->adjustStock($order, []);
            $order->delete();
        }, 3);

        return to_route('purchase-orders.index')->with('status', 'Pembelian dihapus dan stok disesuaikan.');
    }

    private function adjustStock(PurchaseOrder $order, array $details): void
    {
        $old = $order->exists ? $order->details()->pluck('qty', 'product_id')->all() : [];
        $new = array_column($details, 'qty', 'product_id');
        $ids = array_unique(array_merge(array_keys($old), array_keys($new)));
        $products = Product::withTrashed()->whereKey($ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

        foreach ($ids as $id) {
            $product = $products->get($id);
            $delta = ($new[$id] ?? 0) - ($old[$id] ?? 0);
            if (! $product || ($product->trashed() && $delta > 0)) {
                throw ValidationException::withMessages(['items' => 'Penambahan stok memerlukan produk aktif.']);
            }

            if ($delta < 0) {
                $changed = Product::withTrashed()->whereKey($id)->where('stock', '>=', -$delta)->decrement('stock', -$delta);
                if (! $changed) {
                    throw ValidationException::withMessages(['items' => "Stok {$product->name} tidak cukup untuk membatalkan penerimaan."]);
                }
            } elseif ($delta > 0) {
                $changed = Product::whereKey($id)->where('stock', '<=', 1000000000 - $delta)->increment('stock', $delta);
                if (! $changed) {
                    throw ValidationException::withMessages(['items' => "Penambahan stok {$product->name} tidak dapat diproses."]);
                }
            }
        }
    }
}
