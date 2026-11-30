<x-app-layout>

    <x-slot:header>Dashboard</x-slot:header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <x-card>
            <p class="text-xs text-gray-500">Omzet Hari Ini</p>
            <p class="text-xl font-semibold">
                <x-money :value="$revenue" />
            </p>
        </x-card>

        <x-card>
            <p class="text-xs text-gray-500">Omzet Kemarin</p>
            <p class="text-xl font-semibold">
                <x-money :value="$yesterdayRevenue" />
            </p>
        </x-card>

        <x-card>
            <p class="text-xs text-gray-500">Transaksi Hari Ini</p>
            <p class="text-xl font-semibold">{{ $count }}</p>
        </x-card>

        <x-card>
            <p class="text-xs text-gray-500">Produk Stok Menipis</p>
            <p class="text-xl font-semibold text-yellow-600">
                {{ $produkMenipis }}
            </p>
        </x-card>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <x-card class="lg:col-span-2">

            <h3 class="font-semibold mb-3">
                Tren Penjualan 7 Hari Terakhir
            </h3>

            <div class="h-48">
                <canvas
                    data-sales-chart
                    data-labels="{{ json_encode($labels) }}"
                    data-values="{{ json_encode($values) }}">
                </canvas>
            </div>

        </x-card>

        <x-card>

            <h3 class="font-semibold mb-3">
                Produk Terlaris
            </h3>

            <ol class="list-decimal list-inside space-y-1 text-sm">

                @forelse($best as $product)

                    <li>
                        {{ $product->name }}

                        <span class="text-gray-500">
                            ({{ $product->units }} terjual)
                        </span>
                    </li>

                @empty

                    <p class="text-gray-500">
                        Belum ada penjualan.
                    </p>

                @endforelse

            </ol>

        </x-card>

    </div>

</x-app-layout>