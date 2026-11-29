<x-app-layout>
    <x-slot:header>{{ $product->exists ? 'Ubah produk' : 'Tambah produk' }}</x-slot:header>
    <x-card class="max-w-2xl">
        <form class="grid gap-4" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
            @csrf
            @if($product->exists) @method('PUT') @endif
            <label>Kode<input name="code" value="{{ old('code', $product->code) }}" required maxlength="40"></label>
            <label>Nama<input name="name" value="{{ old('name', $product->name) }}" required maxlength="150"></label>
            <label>Kategori<select name="category_id" required>
                <option value="">Pilih kategori</option>
                @foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>@endforeach
            </select></label>
            <label>Harga (Rp)<input type="number" name="price" min="1" max="1000000000" value="{{ old('price', $product->price) }}" required></label>
            <label>Satuan
    <input name="unit"
        value="{{ old('unit', $product->unit ?? 'pcs') }}"
        placeholder="pcs, kg, liter, botol"
        maxlength="30"
        required>
</label>
            @unless($product->exists)
                <label>Stok awal<input type="number" name="stock" min="0" max="1000000000" value="{{ old('stock', $product->stock) }}" required></label>
            @endunless
            <label>URL gambar (opsional)
    <input name="image" type="url" maxlength="500"
        value="{{ old('image', str_starts_with($product->image ?? '', '/storage/') ? '' : $product->image) }}">
</label>

<label>Upload foto produk
    <input type="file" name="image_file"
        accept="image/jpeg,image/png,image/webp">
</label>

<p class="text-sm text-gray-500">
    Format JPG, PNG, WebP. Maksimal 2 MB.
</p>

@if($product->image)
    <img src="{{ $product->image }}"
        alt="{{ $product->name }}"
        class="h-32 w-32 rounded-lg object-cover">
@endif
            <div class="flex gap-3"><button class="btn">Simpan</button><a class="btn-muted" href="{{ route('products.index') }}">Batal</a></div>
        </form>
    </x-card>
</x-app-layout>
