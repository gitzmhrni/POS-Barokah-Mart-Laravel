<x-app-layout>
    <x-slot:header>Riwayat transaksi saya</x-slot:header>
    <x-card><x-sales-table :sales="$sales" /><div class="mt-4">{{ $sales->links() }}</div></x-card>
</x-app-layout>
