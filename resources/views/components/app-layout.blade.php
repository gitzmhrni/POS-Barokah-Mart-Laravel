<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>POS Barokah Mart</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900">

    @auth
        @include('layouts.navigation')
    @endauth

    @isset($header)
        <header class="no-print bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                <div class="font-semibold text-xl text-gray-800">
                    {{ $header }}
                </div>
            </div>
        </header>
    @endisset

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        @if(session('status') || session('success'))
            <div class="no-print bg-green-100 text-green-700 rounded-md p-3 text-sm">
                {{ session('status') ?? session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="no-print bg-red-100 text-red-700 rounded-md p-4 text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}

    </main>

    @stack('scripts')

</body>
</html>