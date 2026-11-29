@props(['sales', 'showCashier' => false])
<div class="table-wrap">
    <table><thead><tr><th>Invoice</th><th>Tanggal</th>@if($showCashier)<th>Kasir</th>@endif<th>Total</th><th>Bayar</th><th>Kembali</th></tr></thead><tbody>
        @forelse($sales as $sale)
            <tr><td><a class="link whitespace-nowrap" href="{{ route('pos.struk', $sale) }}">{{ $sale->invoice_number }}</a></td><td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                @if($showCashier)<td>{{ $sale->user->name }}</td>@endif
                <td><x-money :value="$sale->total" /></td><td><x-money :value="$sale->pay" /></td><td><x-money :value="$sale->change" /></td></tr>
        @empty<tr><td colspan="{{ $showCashier ? 6 : 5 }}">Belum ada transaksi.</td></tr>@endforelse
    </tbody></table>
</div>
