<x-app-layout>
    <x-slot:header>Akses ditolak</x-slot:header>
    <x-card>
        <p>Halaman ini tidak dapat dibuka dengan akun Anda (403).</p>
        <a class="link mt-3 inline-block" href="{{ auth()->check() ? route('dashboard') : route('login') }}">Kembali</a>
    </x-card>
</x-app-layout>
