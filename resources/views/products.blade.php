<x-app-layout>

    <x-slot:header>
        <div class="flex justify-between items-center">

            <h2>Data Produk</h2>

            <a href="{{ route('products.create') }}" class="btn">
                + Tambah Produk
            </a>

        </div>
    </x-slot:header>

    <x-card>

        <form method="GET"
              action="{{ route('products.index') }}"
              class="flex flex-wrap items-center gap-3 mb-4">

            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Cari nama atau kode produk..."
                   class="flex-1 min-w-48">

            <select name="category_id">

                <option value="">Semua Kategori</option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        @selected(request('category_id') == $category->id)>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

            <select name="stock_status">

                <option value="">Semua Stok</option>

                <option value="low"
                    @selected(request('stock_status') === 'low')>
                    Menipis
                </option>

                <option value="out"
                    @selected(request('stock_status') === 'out')>
                    Habis
                </option>

            </select>

            <select name="per_page">

                @foreach([10, 25, 50] as $size)

                    <option value="{{ $size }}"
                        @selected(request('per_page', 10) == $size)>
                        {{ $size }} Data
                    </option>

                @endforeach

            </select>

            <button type="submit" class="btn">
                Cari
            </button>

            <a href="{{ route('products.index') }}" class="btn-muted">
                Reset
            </a>

        </form>

        <div class="table-wrap">

            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">

                    <tr>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="text-right">Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-right">Nilai Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($products as $product)

                        <tr class="
                            @if($product->stock == 0)
                                bg-red-50
                            @elseif($product->stock < config('pos.low_stock', 10))
                                bg-yellow-50
                            @endif
                        ">

                            <td>{{ $product->code }}</td>

                            <td>{{ $product->name }}</td>

                            <td>{{ $product->category->name }}</td>

                            <td class="text-right">
                                {{ $product->formatted_price }}
                            </td>

                            <td class="text-center font-semibold">

                                {{ $product->stock }}
                                {{ $product->unit }}

                                <div class="mt-1">
                                    <x-badge :status="$product->stock_status" />
                                </div>

                            </td>

                            <td class="text-right">

                                <x-money
                                    :value="$product->stock * $product->price" />

                            </td>

                            <td>

                                <div class="flex justify-center gap-3">

                                    <a class="link"
                                       href="{{ route('products.edit', $product) }}">
                                        Ubah
                                    </a>

                                    <a class="text-gray-500 hover:underline"
                                       href="{{ route('products.show', $product) }}">
                                        Detail
                                    </a>

                                    <x-delete
                                        :action="route('products.destroy', $product)"
                                        label="Hapus" />

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="text-center text-gray-500 py-6">

                                Belum ada data produk.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>

    </x-card>

</x-app-layout>