<x-app-layout>
    <x-slot:header>Struk penjualan</x-slot:header>
    <div class="no-print flex flex-wrap gap-2">
        <button type="button" onclick="window.print()" class="btn">Cetak thermal 58 mm</button>
        <a class="btn-muted" href="{{ route('pos.index') }}">Transaksi baru</a>
    </div>
    @if(session('clear_cart') === $sale->id)
        <span hidden data-clear-cart="pos-cart-{{ auth()->id() }}"></span>
    @endif
    <x-card class="receipt">
        <div class="border-b border-dashed pb-3 text-center">
            <h2 class="font-bold">BAROKAH MART</h2>
            <p class="mt-2 break-all">{{ $sale->invoice_number }}</p>
            <p>{{ $sale->created_at->format('d/m/Y H:i') }}</p><p>{{ $sale->user->name }}</p>
        </div>
        @foreach($sale->details as $line)
            <div class="py-2">
                <p class="break-words font-medium">{{ $line->product->name }}</p>
                <div class="flex justify-between gap-1"><span>{{ $line->qty }} × <x-money :value="$line->price" /></span><span><x-money :value="$line->subtotal" /></span></div>
            </div>
        @endforeach
        <dl class="space-y-1 border-t border-dashed pt-3">
            <div class="flex justify-between gap-1 font-bold"><dt>Total</dt><dd><x-money :value="$sale->total" /></dd></div>
            <div class="flex justify-between gap-1"><dt>Bayar</dt><dd><x-money :value="$sale->pay" /></dd></div>
            <div class="flex justify-between gap-1"><dt>Kembali</dt><dd><x-money :value="$sale->change" /></dd></div>
        </dl>
        <p class="mt-4 text-center">Terima kasih</p>
    </x-card>
</x-app-layout>
