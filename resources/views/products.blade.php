<x-app-layout>
    <x-slot:header>Produk dan stok</x-slot:header>
    <x-card>
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <label>Pencarian<input name="q" placeholder="Nama atau kode" value="{{ request('q') }}"></label>
            <label>Kategori<select name="category_id">
                <option value="">Semua</option>
                @foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>@endforeach
            </select></label>
            <label>Status stok<select name="stock_status">
                <option value="">Semua</option>
                <option value="low" @selected(request('stock_status') === 'low')>Menipis</option>
                <option value="out" @selected(request('stock_status') === 'out')>Habis</option>
            </select></label>
            <label>Per halaman<select name="per_page">
                @foreach([10,25,50] as $size)<option @selected(request('per_page', 10) == $size)>{{ $size }}</option>@endforeach
            </select></label>
            <button class="btn">Cari</button><a class="btn-muted" href="{{ route('products.index') }}">Reset</a>
            <a class="btn sm:ml-auto" href="{{ route('products.create') }}">Tambah produk</a>
        </form>
    </x-card>
    <x-card>
        <div class="table-wrap"><table>
            <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Nilai stok</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->code }}</td><td class="font-medium">{{ $product->name }}</td><td>{{ $product->category->name }}</td>
                        <td>{{ $product->formatted_price }}</td><td>{{ $product->stock }} {{ $product->unit }}</td><td><x-money :value="$product->stock * $product->price" /></td>
                        <td><x-badge :status="$product->stock_status" /></td>
                        <td><div class="flex gap-3"><a class="link" href="{{ route('products.show', $product) }}">Detail</a><a class="link" href="{{ route('products.edit', $product) }}">Ubah</a><x-delete :action="route('products.destroy', $product)" label="Arsipkan" /></div></td>
                    </tr>
                @empty<tr><td colspan="8">Produk tidak ditemukan.</td></tr>@endforelse
            </tbody>
        </table></div>
        <div class="mt-4">{{ $products->links() }}</div>
    </x-card>
</x-app-layout>
