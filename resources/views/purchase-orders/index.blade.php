<x-app-layout>
    <x-slot:header>Pembelian stok</x-slot:header>
    <a class="btn" href="{{ route('purchase-orders.create') }}">Catat pembelian</a>
    <x-card>
        <div class="table-wrap"><table><thead><tr><th>Nomor</th><th>Tanggal</th><th>Supplier</th><th>Total</th><th>Aksi</th></tr></thead><tbody>
            @forelse($orders as $order)
                <tr><td><a class="link" href="{{ route('purchase-orders.show', $order) }}">{{ $order->number }}</a></td><td>{{ $order->ordered_on }}</td><td>{{ $order->supplier->name }}</td><td><x-money :value="$order->total" /></td>
                    <td><div class="flex gap-3"><a class="link" href="{{ route('purchase-orders.edit', $order) }}">Ubah</a><x-delete :action="route('purchase-orders.destroy', $order)" /></div></td></tr>
            @empty<tr><td colspan="5">Belum ada pembelian stok.</td></tr>@endforelse
        </tbody></table></div><div class="mt-4">{{ $orders->links() }}</div>
    </x-card>
</x-app-layout>
