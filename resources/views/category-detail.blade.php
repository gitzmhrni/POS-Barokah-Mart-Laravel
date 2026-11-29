<x-app-layout>
    <x-slot:header>{{ $category->name }}</x-slot:header>
    <x-card>
        <p class="mb-4">Total stok produk aktif {{ $totalStock }} unit</p>
        <table><thead><tr><th>Produk</th><th>Stok</th><th>Harga</th></tr></thead><tbody>
            @forelse($products as $product)
                <tr><td><a class="link" href="{{ route('products.show', $product) }}">{{ $product->name }}</a></td><td>{{ $product->stock }}</td><td>{{ $product->formatted_price }}</td></tr>
            @empty<tr><td colspan="3">Belum ada produk aktif.</td></tr>@endforelse
        </tbody></table><div class="mt-4">{{ $products->links() }}</div>
    </x-card>
    <a class="link" href="{{ route('categories.index') }}">Kembali ke kategori</a>
</x-app-layout>
