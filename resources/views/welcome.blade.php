<x-app-layout>

    <div class="max-w-3xl mx-auto py-12">

        <x-card>

            <div class="text-center py-10 px-4">

                <h1 class="text-3xl font-semibold text-gray-900 mb-4">
                    POS Barokah Mart
                </h1>

                <p class="text-gray-500 mb-8">
                    Sistem Informasi Point of Sale untuk mengelola
                    produk, stok, transaksi penjualan, dan laporan toko.
                </p>

                @auth

                    <a href="{{ route('dashboard') }}" class="btn">
                        Buka Dashboard
                    </a>

                @else

                    <a href="{{ route('login') }}" class="btn">
                        Masuk ke Sistem
                    </a>

                @endauth

            </div>

        </x-card>

    </div>

</x-app-layout>