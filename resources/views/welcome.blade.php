<x-app-layout>
    <section class="max-w-3xl rounded-2xl bg-emerald-950 p-8 text-white sm:p-14">
        <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">POS Barokah Mart</h1>
        <p class="mt-4 max-w-md text-emerald-100">Kelola stok, transaksi kasir, pembelian supplier, dan laporan penjualan toko.</p>
        <a class="mt-6 inline-flex rounded-lg bg-white px-4 py-2 font-semibold text-emerald-950" href="{{ auth()->check() ? route('dashboard') : route('login') }}">{{ auth()->check() ? 'Buka dashboard' : 'Masuk ke POS' }}</a>
    </section>
</x-app-layout>
