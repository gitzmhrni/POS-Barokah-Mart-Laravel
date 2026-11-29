<x-app-layout>
    <x-slot:header>Kategori</x-slot:header>
    <a class="btn" href="{{ route('categories.create') }}">Tambah kategori</a>
    <x-card>
        <div class="table-wrap"><table><thead><tr><th>Nama</th><th>Deskripsi</th><th>Produk aktif</th><th>Aksi</th></tr></thead><tbody>
            @forelse($categories as $category)
                <tr><td>{{ $category->name }}</td>
<td>{{ $category->description ?? '-' }}</td><td>{{ $category->products_count }}</td>
                    <td><div class="flex gap-3"><a class="link" href="{{ route('categories.show', $category) }}">Detail</a><a class="link" href="{{ route('categories.edit', $category) }}">Ubah</a><x-delete :action="route('categories.destroy', $category)" /></div></td></tr>
            @empty<tr><td colspan="4">Belum ada kategori.</td></tr>@endforelse
        </tbody></table></div><div class="mt-4">{{ $categories->links() }}</div>
    </x-card>
</x-app-layout>
