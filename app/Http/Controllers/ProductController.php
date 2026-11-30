<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100', 'category_id' => 'nullable|integer',
            'stock_status' => 'nullable|in:low,out', 'per_page' => 'nullable|in:10,25,50',
        ]);

        $products = Product::with('category')
            ->when($filters['q'] ?? null, function ($query, $term) {
                $query->where(fn ($sub) => $sub->whereLike('name', "%{$term}%")->orWhereLike('code', "%{$term}%"));
            })
            ->when($filters['category_id'] ?? null, fn ($query, $id) => $query->where('category_id', $id))
            ->when(($filters['stock_status'] ?? '') === 'low', fn ($query) => $query->where('stock', '>', 0)->where('stock', '<', config('pos.low_stock', 10)))
            ->when(($filters['stock_status'] ?? '') === 'out', fn ($query) => $query->where('stock', 0))
            ->orderBy('name')->orderBy('id')->paginate((int) ($filters['per_page'] ?? 10))->withQueryString();

        return view('master-data.product.index', ['products' => $products, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return $this->form(new Product(['stock' => 0]));
    }

    public function store(StoreProductRequest $request)
    {
        Product::create($this->productData($request));

        return to_route('products.index')->with('status', 'Produk ditambahkan.');
    }

    public function show(Product $product)
    {
        $product->load('category')->loadSum('transactionDetails as sold', 'qty');
        $history = $product->transactionDetails()->with('transaction')->latest('id')->paginate(10);
        $topDays = TransactionDetail::query()->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->where('product_id', $product->id)->selectRaw('DATE(transactions.created_at) AS day, SUM(qty) AS units')
            ->groupByRaw('DATE(transactions.created_at)')->orderByDesc('units')->orderBy('day')->limit(5)->get();

        return view('master-data.product.show', compact('product', 'history', 'topDays'));
    }

    public function edit(Product $product)
    {
        return $this->form($product);
    }

    private function form(Product $product)
    {
        return view('master-data.product.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($this->productData($request, $product));

        return to_route('products.index')->with('status', 'Produk diperbarui.');
    }
    private function productData(
    StoreProductRequest $request,
    ?Product $product = null
): array
{
    $data = $request->validated();

    unset($data['image_file']);

    if ($request->hasFile('image_file')) {
        $path = $request->file('image_file')
            ->store('products', 'public');

        abort_unless($path, 500, 'Gagal menyimpan gambar.');

        $data['image'] = '/storage/' . $path;
    } elseif (
        empty($data['image']) &&
        $product &&
        str_starts_with($product->image ?? '', '/storage/')
    ) {
        unset($data['image']);
    }

    return $data;
}

    public function destroy(Product $product)
    {
        $product->delete();

        return to_route('products.index')->with('status', 'Produk diarsipkan.');
    }
}
