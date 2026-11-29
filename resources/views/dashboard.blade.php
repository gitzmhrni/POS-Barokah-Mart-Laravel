<x-app-layout>
    <x-slot:header>Dashboard</x-slot:header>
    @if(auth()->user()->role === 'kasir')<p class="text-sm text-slate-600">Ringkasan transaksi Anda</p>@endif
    <div class="grid gap-4 sm:grid-cols-3">
        <x-card><p class="text-sm text-slate-600">Omzet hari ini</p><p class="mt-2 text-2xl font-bold"><x-money :value="$revenue" /></p></x-card>
        <x-card><p class="text-sm text-slate-600">Omzet kemarin</p><p class="mt-2 text-2xl font-bold"><x-money :value="$yesterdayRevenue" /></p></x-card>
        <x-card><p class="text-sm text-slate-600">Transaksi hari ini</p><p class="mt-2 text-2xl font-bold">{{ $count }}</p></x-card>
    </div>
    <div class="grid gap-4 lg:grid-cols-[2fr_1fr]">
        <x-card>
            <h2 class="mb-4 text-lg font-semibold">Omzet 7 hari terakhir</h2>
            <div class="h-64"><canvas data-sales-chart data-labels="{{ json_encode($labels) }}" data-values="{{ json_encode($values) }}" role="img" aria-label="Grafik omzet 7 hari terakhir"></canvas></div>
        </x-card>
        <x-card>
            <h2 class="mb-4 text-lg font-semibold">Produk terlaris</h2>
            <ol class="divide-y divide-stone-200">@forelse($best as $product)
                <li class="flex justify-between gap-2 py-2"><span>{{ $product->name }}</span><span class="whitespace-nowrap text-sm">{{ $product->units }} unit</span></li>
            @empty<li class="text-sm text-slate-600">Belum ada penjualan.</li>@endforelse</ol>
        </x-card>
    </div>
    @if($low !== null)
        <x-card>
            <h2 class="mb-3 text-lg font-semibold">Stok menipis atau habis</h2>
            <ul class="divide-y divide-stone-200">@forelse($low as $product)
                <li class="flex items-center justify-between gap-3 py-2"><a class="link" href="{{ route('products.show', $product) }}">{{ $product->name }}</a><span>{{ $product->stock }} unit · <x-badge :status="$product->stock_status" /></span></li>
            @empty<li class="text-sm text-slate-600">Tidak ada produk dengan stok rendah.</li>@endforelse</ul>
        </x-card>
    @endif
    <x-card>
        <h2 class="mb-3 text-lg font-semibold">Transaksi terbaru</h2>
        <x-sales-table :sales="$latest" :show-cashier="auth()->user()->role === 'admin'" />
    </x-card>
</x-app-layout>
