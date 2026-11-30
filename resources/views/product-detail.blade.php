<x-app-layout>

    <x-slot:header>Detail Produk</x-slot:header>

    <div class="max-w-4xl mx-auto space-y-6">

        <x-card>

            <h3 class="text-lg font-semibold">
                {{ $product->name }}
            </h3>

            <p class="text-sm text-gray-500 mb-4">
                {{ $product->code }} &middot;
                {{ $product->category->name }}
            </p>

            @if($product->image)

                <img src="{{ $product->image }}"
                     alt="{{ $product->name }}"
                     class="mb-4 h-32 w-32 rounded-lg object-cover">

            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

                <div class="bg-gray-50 rounded-md p-4 text-center">

                    <p class="text-xs text-gray-500">
                        Harga
                    </p>

                    <p class="text-lg font-semibold">
                        {{ $product->formatted_price }}
                    </p>

                </div>

                <div class="bg-gray-50 rounded-md p-4 text-center">

                    <p class="text-xs text-gray-500">
                        Stok Saat Ini
                    </p>

                    <p class="text-lg font-semibold">
                        {{ $product->stock }} {{ $product->unit }}
                    </p>

                    <x-badge :status="$product->stock_status" />

                </div>

                <div class="bg-gray-50 rounded-md p-4 text-center">

                    <p class="text-xs text-gray-500">
                        Total Terjual
                    </p>

                    <p class="text-lg font-semibold">
                        {{ $product->sold ?? 0 }} {{ $product->unit }}
                    </p>

                </div>

            </div>

            <h4 class="font-medium mb-2">
                Riwayat Penjualan Terakhir
            </h4>

            <div class="table-wrap">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead>
                        <tr>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($history as $line)

                            <tr>

                                <td>
                                    <a class="link"
                                       href="{{ route('pos.struk', $line->transaction) }}">

                                        {{ $line->transaction->invoice_number }}

                                    </a>
                                </td>

                                <td>
                                    {{ $line->transaction->created_at->format('d M Y H:i') }}
                                </td>

                                <td class="text-right">
                                    {{ $line->qty }}
                                </td>

                                <td class="text-right">
                                    <x-money :value="$line->subtotal" />
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4"
                                    class="text-center text-gray-500 py-4">

                                    Belum pernah terjual.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-4">
                {{ $history->links() }}
            </div>

        </x-card>

        <x-card>

            <h3 class="font-semibold mb-3">
                5 Hari dengan Penjualan Tertinggi
            </h3>

            <table>

                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Tanggal</th>
                        <th>Jumlah Terjual</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($topDays as $day)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $day->day }}</td>
                            <td>{{ $day->units }} {{ $product->unit }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3"
                                class="text-center text-gray-500">

                                Belum ada penjualan.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </x-card>

        <div class="flex gap-3">

            <a href="{{ route('products.index') }}"
               class="btn-muted">
                Kembali
            </a>

            <a href="{{ route('products.edit', $product) }}"
               class="btn">
                Ubah Produk
            </a>

        </div>

    </div>

</x-app-layout>