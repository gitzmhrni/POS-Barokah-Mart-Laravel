<x-app-layout>

    <x-slot:header>Laporan Penjualan</x-slot:header>

    <div class="max-w-6xl mx-auto">

        <x-card>

            <form method="GET"
                  action="{{ route('report.sales') }}"
                  class="flex flex-wrap items-end gap-3 mb-4">

                <label>Dari Tanggal

                    <input type="date"
                           name="start"
                           value="{{ $filters['start'] }}"
                           required>

                </label>

                <label>Sampai Tanggal

                    <input type="date"
                           name="end"
                           value="{{ $filters['end'] }}"
                           required>

                </label>

                <label>Kasir

                    <select name="user_id">

                        <option value="">Semua Kasir</option>

                        @foreach($users as $user)

                            <option value="{{ $user->id }}"
                                @selected(($filters['user_id'] ?? null) == $user->id)>

                                {{ $user->name }}

                            </option>

                        @endforeach

                    </select>

                </label>

                <button type="submit" class="btn">
                    Tampilkan
                </button>

                <a href="{{ route('report.export', array_filter($filters)) }}"
                   class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm">

                    Export Excel

                </a>

            </form>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">

                <div class="bg-gray-50 rounded-md p-4">

                    <p class="text-xs text-gray-500">
                        Total Penjualan
                    </p>

                    <p class="text-xl font-semibold">
                        <x-money :value="$revenue" />
                    </p>

                </div>

                <div class="bg-gray-50 rounded-md p-4">

                    <p class="text-xs text-gray-500">
                        Jumlah Transaksi
                    </p>

                    <p class="text-xl font-semibold">
                        {{ $sales->total() }}
                    </p>

                </div>

            </div>

            <div class="table-wrap">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead>

                        <tr>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th class="text-right">Total</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($sales as $sale)

                            <tr>

                                <td>

                                    <a href="{{ route('pos.struk', $sale) }}"
                                       class="link">

                                        {{ $sale->invoice_number }}

                                    </a>

                                </td>

                                <td>
                                    {{ $sale->created_at->format('d M Y H:i') }}
                                </td>

                                <td>
                                    {{ $sale->user->name }}
                                </td>

                                <td class="text-right">

                                    <x-money :value="$sale->total" />

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4"
                                    class="text-center text-gray-500 py-6">

                                    Belum ada transaksi pada periode ini.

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