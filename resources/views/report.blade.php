<x-app-layout>
    <x-slot:header>Laporan penjualan</x-slot:header>
    <x-card>
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <label>Tanggal awal<input type="date" name="start" value="{{ $filters['start'] }}" required></label>
            <label>Tanggal akhir<input type="date" name="end" value="{{ $filters['end'] }}" required></label>
            <label>Kasir<select name="user_id">
                <option value="">Semua</option>
                @foreach($users as $user)<option value="{{ $user->id }}" @selected(($filters['user_id'] ?? null) == $user->id)>{{ $user->name }}</option>@endforeach
            </select></label>
            <button class="btn">Terapkan</button>
            <a class="btn-muted sm:ml-auto" href="{{ route('report.export', array_filter($filters)) }}">Unduh Excel</a>
        </form>
    </x-card>
    <x-card>
        <p class="mb-4 font-semibold">{{ $sales->total() }} transaksi · Omzet <x-money :value="$revenue" /></p>
        <x-sales-table :sales="$sales" :show-cashier="true" />
        <div class="mt-4">{{ $sales->links() }}</div>
    </x-card>
</x-app-layout>
