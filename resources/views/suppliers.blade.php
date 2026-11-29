<x-app-layout>
    <x-slot:header>Supplier</x-slot:header>
    <a class="btn" href="{{ route('suppliers.create') }}">Tambah supplier</a>
    <x-card>
        <div class="table-wrap"><table><thead><tr><th>Nama</th><th>Telepon</th><th>Alamat</th><th>Pembelian</th><th>Aksi</th></tr></thead><tbody>
            @forelse($suppliers as $supplier)
                <tr><td>{{ $supplier->name }}</td><td>{{ $supplier->phone ?? '—' }}</td><td>{{ $supplier->address ?? '—' }}</td><td>{{ $supplier->purchase_orders_count }}</td>
                    <td><div class="flex gap-3"><a class="link" href="{{ route('suppliers.edit', $supplier) }}">Ubah</a><x-delete :action="route('suppliers.destroy', $supplier)" /></div></td></tr>
            @empty<tr><td colspan="5">Belum ada supplier.</td></tr>@endforelse
        </tbody></table></div><div class="mt-4">{{ $suppliers->links() }}</div>
    </x-card>
</x-app-layout>
