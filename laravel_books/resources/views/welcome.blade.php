<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Books - Könyvtár</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center p-6 bg-gradient-to-br from-indigo-100 via-white to-purple-100">
    <main class="w-full max-w-lg bg-white rounded-3xl shadow-xl p-10 text-center">
     
        <h1 class="text-3xl font-bold text-gray-800">Books</h1>
        <p class="mt-3 text-gray-500">Laravel CRUD Testing with Pest</p>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            @auth
                <a href="{{ route('books.index') }}"
                   class="px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold shadow-md transition hover:bg-indigo-700">
                    Könyveim
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold shadow-md transition hover:bg-indigo-700">
                    Bejelentkezés
                </a>
                <a href="{{ route('register') }}"
                   class="px-6 py-3 rounded-xl bg-indigo-50 text-indigo-700 font-semibold transition hover:bg-indigo-100">
                    Regisztráció
                </a>
            @endauth
        </div>
    </main>
</body>
</html>