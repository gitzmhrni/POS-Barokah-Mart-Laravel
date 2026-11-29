@php
    $menus = ['dashboard' => 'Dashboard', 'pos.index' => 'Kasir'];
    if (auth()->user()->role === 'admin') {
        $menus += ['products.index' => 'Produk', 'categories.index' => 'Kategori', 'users.index' => 'Akun kasir',
            'suppliers.index' => 'Supplier', 'purchase-orders.index' => 'Pembelian', 'report.sales' => 'Laporan'];
    } else {
        $menus['pos.history'] = 'Riwayat transaksi saya';
    }
@endphp
<nav aria-label="Menu utama" class="flex flex-wrap gap-x-4 gap-y-2 text-sm">
    @foreach ($menus as $name => $label)
        <a href="{{ route($name) }}" @class(['underline underline-offset-4' => request()->routeIs($name), 'hover:underline'])>{{ $label }}</a>
    @endforeach
</nav>
