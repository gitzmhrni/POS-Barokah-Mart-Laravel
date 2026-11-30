<x-app-layout>

    <x-slot:header>
        Riwayat Transaksi Saya
    </x-slot:header>

    <div class="max-w-6xl mx-auto">

        <x-card>

            <div class="table-wrap">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead>
                        <tr>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Bayar</th>
                            <th>Kembalian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($sales as $sale)

                            <tr>

                                <td>{{ $sale->invoice_number }}</td>

                                <td>
                                    {{ $sale->created_at->format('d M Y H:i') }}
                                </td>

                                <td>
                                    <x-money :value="$sale->total" />
                                </td>

                                <td>
                                    <x-money :value="$sale->pay" />
                                </td>

                                <td>
                                    <x-money :value="$sale->change" />
                                </td>

                                <td>
                                    <a class="link"
                                       href="{{ route('pos.struk', $sale) }}">
                                        Lihat Struk
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="text-center text-gray-500 py-6">
                                    Belum ada transaksi.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-4">
                {{ $sales->links() }}
            </div>

        </x-card>

    </div>

</x-app-layout>