<x-app-layout>
    <x-card class="mx-auto max-w-md">
        <h1 class="mb-5 text-2xl font-bold">Masuk ke POS</h1>
        <form method="POST" action="{{ route('login') }}" class="grid gap-4">
            @csrf
            <label>Email<input name="email" type="email" autocomplete="username" value="{{ old('email') }}" required></label>
            <label>Kata sandi<input name="password" type="password" autocomplete="current-password" required></label>
            <button class="btn" type="submit">Masuk</button>
        </form>
    </x-card>
</x-app-layout>
