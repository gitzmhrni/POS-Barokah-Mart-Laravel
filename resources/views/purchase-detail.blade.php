<x-app-layout>
    <x-slot:header>Detail pembelian</x-slot:header>
    <x-card>
        <h2 class="font-bold">{{ $order->number }}</h2>
        <p class="mt-2">{{ $order->supplier->name }} · {{ $order->ordered_on }} · Dicatat oleh {{ $order->user->name }}</p>
        <div class="table-wrap mt-4"><table><thead><tr><th>Produk</th><th>Jumlah</th><th>Biaya per unit</th><th>Subtotal</th></tr></thead><tbody>
            @foreach($order->details as $line)
                <tr><td>{{ $line->product->name }}</td><td>{{ $line->qty }}</td><td><x-money :value="$line->cost" /></td><td><x-money :value="$line->qty * $line->cost" /></td></tr>
            @endforeach
        </tbody></table></div>
        <p class="mt-4 font-semibold">Total <x-money :value="$order->total" /></p>
    </x-card>
    <a class="link" href="{{ route('purchase-orders.index') }}">Kembali ke pembelian</a>
</x-app-layout>
