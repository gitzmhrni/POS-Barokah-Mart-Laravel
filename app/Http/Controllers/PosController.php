<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StorePosRequest;
use Illuminate\Validation\ValidationException;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('pos.index', compact('products'));
    }

    public function store(StorePosRequest $request)
    {
        $data = $request->validated();

        $sale = DB::transaction(function () use ($data, $request) {
            $products = Product::whereKey(array_column($data['items'], 'product_id'))
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $total = 0;
            $details = [];

            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);
                $qty = (int) $item['qty'];
                if (!$product || $product->stock < $qty) {
                    $name = $product?->name ?? 'produk yang dipilih';
                    throw ValidationException::withMessages(['items' => "Stok {$name} tidak mencukupi."]);
                }

                $subtotal = $product->price * $qty;
                $total += $subtotal;
                $details[] = ['product_id' => $product->id, 'qty' => $qty, 'price' => $product->price, 'subtotal' => $subtotal];
            }

            if ($data['pay'] < $total) {
                throw ValidationException::withMessages(['pay' => 'Jumlah bayar kurang dari total.']);
            }

            $sale = $request->user()->transactions()->create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'total' => $total,
                'pay' => $data['pay'],
                'change' => $data['pay'] - $total,
            ]);

            $sale->details()->createMany($details);
            foreach ($details as $detail) {
                $product = $products->get($detail['product_id']);
                $changed = Product::whereKey($product->id)->where('stock', '>=', $detail['qty'])
                    ->decrement('stock', $detail['qty']);
                if (!$changed) {
                    throw ValidationException::withMessages(['items' => "Stok {$product->name} tidak mencukupi."]);
                }
            }

            return $sale;
        }, 3);

        return to_route('pos.struk', $sale)->with('clear_cart', $sale->id);
    }

    public function receipt(Request $request, Transaction $transaction)
    {
        abort_unless($request->user()->role === 'admin' || $transaction->user_id === $request->user()->id, 403);

        return view('pos.struk', ['sale' => $transaction->load('user', 'details.product')]);
    }

    public function history(Request $request)
    {
        return view('pos.history', ['sales' => $request->user()->transactions()->latest('id')->paginate(15)]);
    }
    private function generateInvoiceNumber(): string
    {
        $now = now();
        $date = $now->toDateString();

        DB::table('invoice_sequences')->insertOrIgnore([
            'date' => $date,
            'last_number' => 0,
        ]);

        $sequence = DB::table('invoice_sequences')
            ->where('date', $date)
            ->lockForUpdate()
            ->first();

        $lastNumber = (int) $sequence->last_number;

        if ($lastNumber === 0) {
            $lastNumber = Transaction::whereDate('created_at', $date)->count();
        }

        $number = $lastNumber + 1;

        DB::table('invoice_sequences')
            ->where('date', $date)
            ->update(['last_number' => $number]);

        return 'INV-' . $now->format('Ymd') . '-' .
            str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }
}
