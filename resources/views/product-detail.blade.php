<x-app-layout>
    <x-slot:header>{{ $product->name }}</x-slot:header>
    <x-card>
        <p class="mb-3 text-stone-600">{{ $product->code }} · {{ $product->category->name }}</p>
        @if($product->image)<img src="{{ $product->image }}" alt="{{ $product->name }}" class="mb-3 h-32 w-32 rounded-lg object-cover">@endif
        <p>{{ $product->formatted_price }} · Stok {{ $product->stock }} · <x-badge :status="$product->stock_status" /></p>
        <p class="mt-2">Total terjual {{ $product->sold ?? 0 }} unit</p>
    </x-card>
    <x-card>
        <h2 class="mb-3 text-lg font-semibold">Riwayat penjualan</h2>
        <div class="table-wrap"><table><thead><tr><th>Invoice</th><th>Tanggal</th><th>Unit</th><th>Subtotal</th></tr></thead><tbody>
            @forelse($history as $line)
                <tr><td><a class="link" href="{{ route('pos.struk', $line->transaction) }}">{{ $line->transaction->invoice_number }}</a></td><td>{{ $line->transaction->created_at->format('d/m/Y H:i') }}</td><td>{{ $line->qty }}</td><td><x-money :value="$line->subtotal" /></td></tr>
            @empty<tr><td colspan="4">Belum pernah terjual.</td></tr>@endforelse
        </tbody></table></div>
        <div class="mt-4">{{ $history->links() }}</div>
    </x-card>
    <x-card>
        <h2 class="mb-3 text-lg font-semibold">5 hari dengan penjualan tertinggi</h2>
        <table><thead><tr><th>Tanggal</th><th>Unit</th></tr></thead><tbody>
            @forelse($topDays as $day)<tr><td>{{ $day->day }}</td><td>{{ $day->units }}</td></tr>
            @empty<tr><td colspan="2">Belum ada penjualan.</td></tr>@endforelse
        </tbody></table>
    </x-card>
    <a class="link" href="{{ route('products.index') }}">Kembali ke produk</a>
</x-app-layout>
