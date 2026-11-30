<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - POS Barokah Mart</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-8 rounded-lg shadow-sm w-full max-w-sm">

        <h1 class="text-xl font-semibold mb-6 text-center">
            POS Barokah Mart
        </h1>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-md text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}"
              method="POST"
              class="space-y-4">

            @csrf

            <div>
                <label for="email">Email</label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="mt-1 block w-full"
                       autocomplete="username"
                       required
                       autofocus>
            </div>

            <div>
                <label for="password">Password</label>

                <input type="password"
                       id="password"
                       name="password"
                       class="mt-1 block w-full"
                       autocomplete="current-password"
                       required>
            </div>

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-md cursor-pointer">

                Masuk

            </button>

        </form>

    </div>

</body>

</html>