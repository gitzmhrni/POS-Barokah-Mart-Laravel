<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($header) ? trim(strip_tags($header->toHtml())) . ' · ' : '' }}Barokah Mart</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="no-print border-b border-emerald-900 bg-emerald-950 text-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4">
            <a href="{{ auth()->check() ? route('dashboard') : route('welcome') }}" class="text-lg font-bold tracking-tight">Barokah Mart</a>
            @auth
                @include('navigation')
                <form method="POST" action="{{ route('logout') }}" class="flex items-center gap-3 text-sm">
                    @csrf
                    <span class="text-emerald-100">{{ auth()->user()->name }}</span>
                    <button class="cursor-pointer rounded-md border border-emerald-500 px-3 py-1" type="submit">Keluar</button>
                </form>
            @endauth
        </div>
    </header>
    <main class="mx-auto max-w-7xl space-y-5 px-4 py-7">
        @isset($header)<h1 class="no-print text-3xl font-bold tracking-tight">{{ $header }}</h1>@endisset
        @if (session('status'))
            <p role="status" class="no-print rounded-lg bg-emerald-100 p-3 text-emerald-950">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div role="alert" class="no-print rounded-lg bg-red-100 px-5 py-3 text-red-900">
                <ul class="list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
