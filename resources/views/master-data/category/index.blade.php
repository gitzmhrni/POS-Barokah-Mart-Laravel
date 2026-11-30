<x-app-layout>

    <x-slot:header>
        <div class="flex justify-between items-center">
            <h2>Data Kategori</h2>

            <a href="{{ route('categories.create') }}" class="btn">
                + Tambah Kategori
            </a>
        </div>
    </x-slot:header>

    <x-card>

        <div class="table-wrap">
            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Jumlah Produk</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($categories as $category)

                        <tr>
                            <td>{{ $category->name }}</td>

                            <td>{{ $category->description ?? '-' }}</td>

                            <td class="text-center font-semibold">
                                {{ $category->products_count }}
                            </td>

                            <td>
                                <div class="flex justify-center gap-3">

                                    <a class="link"
                                       href="{{ route('categories.edit', $category) }}">
                                        Ubah
                                    </a>

                                    <a class="text-gray-500 hover:underline"
                                       href="{{ route('categories.show', $category) }}">
                                        Detail
                                    </a>

                                    <x-delete
                                        :action="route('categories.destroy', $category)" />

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center text-gray-500 py-6">
                                Belum ada data kategori.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="mt-4">
            {{ $categories->links() }}
        </div>

    </x-card>

</x-app-layout>