<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $term = $request->validate(['q' => 'nullable|string|max:100'])['q'] ?? '';
        $products = Product::where('stock', '>', 0)
            ->when($term !== '', fn ($q) => $q->where(
                fn ($sub) => $sub->whereLike('name', "%{$term}%")->orWhereLike('code', "%{$term}%")
            ))->orderBy('name')->orderBy('id')->paginate(12)->withQueryString();

        return view('pos', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1|max:50',
            'items.*.product_id' => 'required|integer|distinct|min:1',
            'items.*.qty' => 'required|integer|min:1|max:10000',
            'pay' => 'required|integer|min:1|max:500000000000000',
        ]);

        $sale = DB::transaction(function () use ($data, $request) {
            $products = Product::whereKey(array_column($data['items'], 'product_id'))
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $total = 0;
            $details = [];

            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);
                $qty = (int) $item['qty'];
                if (! $product || $product->stock < $qty) {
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
                'invoice_number' => 'INV-'.now()->format('Ymd').'-'.Str::ulid(),
                'total' => $total, 'pay' => $data['pay'], 'change' => $data['pay'] - $total,
            ]);

            $sale->details()->createMany($details);
            foreach ($details as $detail) {
                $product = $products->get($detail['product_id']);
                $changed = Product::whereKey($product->id)->where('stock', '>=', $detail['qty'])
                    ->decrement('stock', $detail['qty']);
                if (! $changed) {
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

        return view('receipt', ['sale' => $transaction->load('user', 'details.product')]);
    }

    public function history(Request $request)
    {
        return view('history', ['sales' => $request->user()->transactions()->latest('id')->paginate(15)]);
    }
}
