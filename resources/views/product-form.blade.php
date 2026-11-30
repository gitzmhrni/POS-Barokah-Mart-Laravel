<x-app-layout>

    <x-slot:header>
        {{ $product->exists ? 'Ubah Produk' : 'Tambah Produk' }}
    </x-slot:header>

    <div class="max-w-2xl mx-auto">

        <x-card>

            <form
                action="{{ $product->exists
                    ? route('products.update', $product)
                    : route('products.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-4">

                @csrf

                @if($product->exists)
                    @method('PUT')
                @endif

                <div>
                    <label>Kategori

                        <select name="category_id" required>

                            <option value="">Pilih kategori</option>

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}"
                                    @selected(old('category_id', $product->category_id) == $category->id)>

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                    </label>

                    @error('category_id')
                        <p class="text-sm text-red-600 mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label>Kode Produk

                        <input type="text"
                               name="code"
                               maxlength="20"
                               value="{{ old('code', $product->code) }}"
                               required>

                    </label>

                    @error('code')
                        <p class="text-sm text-red-600 mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label>Nama Produk

                        <input type="text"
                               name="name"
                               maxlength="150"
                               value="{{ old('name', $product->name) }}"
                               required>

                    </label>

                    @error('name')
                        <p class="text-sm text-red-600 mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                    <div>
                        <label>Satuan

                            <input type="text"
                                   name="unit"
                                   maxlength="20"
                                   value="{{ old('unit', $product->unit ?? 'pcs') }}"
                                   required>

                        </label>

                        @error('unit')
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label>Harga

                            <input type="number"
                                   name="price"
                                   min="1"
                                   value="{{ old('price', $product->price) }}"
                                   required>

                        </label>

                        @error('price')
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label>
                            {{ $product->exists ? 'Stok' : 'Stok Awal' }}

                            <input type="number"
                                   name="stock"
                                   min="0"
                                   value="{{ old('stock', $product->stock ?? 0) }}"
                                   required>

                        </label>

                        @error('stock')
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>

                <div>
                    <label>URL Gambar (Opsional)

                        <input name="image"
                               type="url"
                               maxlength="500"
                               value="{{ old('image', str_starts_with($product->image ?? '', '/storage/') ? '' : $product->image) }}">

                    </label>

                    @error('image')
                        <p class="text-sm text-red-600 mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>

                    <label>Upload Foto Produk

                        <input type="file"
                               name="image_file"
                               accept="image/jpeg,image/png,image/webp">

                    </label>

                    <p class="text-xs text-gray-500 mt-1">
                        JPG, PNG, WebP. Maksimal 2 MB.
                    </p>

                    @error('image_file')
                        <p class="text-sm text-red-600 mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                @if($product->image)

                    <img src="{{ $product->image }}"
                         alt="{{ $product->name }}"
                         class="h-32 w-32 rounded-md object-cover">

                @endif

                <div class="flex gap-3">

                    <button type="submit" class="btn">

                        {{ $product->exists
                            ? 'Simpan Perubahan'
                            : 'Simpan Produk' }}

                    </button>

                    <a href="{{ route('products.index') }}"
                       class="btn-muted">

                        Batal

                    </a>

                </div>

            </form>

        </x-card>

    </div>

</x-app-layout>