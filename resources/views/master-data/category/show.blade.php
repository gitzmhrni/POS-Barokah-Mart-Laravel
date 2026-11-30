<x-app-layout>

    <x-slot:header>Detail Kategori</x-slot:header>

    <div class="max-w-4xl mx-auto space-y-6">

        <x-card>

            <h3 class="text-lg font-semibold">
                {{ $category->name }}
            </h3>

            <p class="text-sm text-gray-500 mt-1 mb-4">
                {{ $category->description ?? 'Belum ada deskripsi.' }}
            </p>

            <div class="grid grid-cols-2 gap-4 mb-6">

                <div class="bg-gray-50 rounded-md p-4 text-center">

                    <p class="text-xs text-gray-500">
                        Jumlah Produk
                    </p>

                    <p class="text-xl font-semibold">
                        {{ $products->total() }}
                    </p>

                </div>

                <div class="bg-gray-50 rounded-md p-4 text-center">

                    <p class="text-xs text-gray-500">
                        Total Stok
                    </p>

                    <p class="text-xl font-semibold">
                        {{ $totalStock }}
                    </p>

                </div>

            </div>

            <h4 class="font-semibold mb-3">
                Daftar Produk
            </h4>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr>

                                <td>{{ $product->code }}</td>

                                <td>
                                    <a class="link"
                                       href="{{ route('products.show', $product) }}">
                                        {{ $product->name }}
                                    </a>
                                </td>

                                <td>{{ $product->formatted_price }}</td>

                                <td>
                                    {{ $product->stock }}
                                    {{ $product->unit }}
                                </td>

                                <td>
                                    <x-badge :status="$product->stock_status" />
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center text-gray-500">
                                    Belum ada produk dalam kategori ini.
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

        <a href="{{ route('categories.index') }}"
           class="btn-muted">
            Kembali
        </a>

    </div>

</x-app-layout>