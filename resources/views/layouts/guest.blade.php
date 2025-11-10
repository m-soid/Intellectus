<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Intellectus') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-800 antialiased bg-gradient-to-b from-white via-sky-100 to-sky-200 dark:from-gray-900 dark:via-gray-800 dark:to-gray-950">

    <div class="min-h-screen flex flex-col sm:justify-center items-center p-6">

        <!-- 📖 Logo / Judul -->
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-extrabold text-sky-600 dark:text-sky-400">
                Intellectus
            </h1>
            <p class="text-sm text-gray-600 dark:text-gray-300 italic">
                Temukan dan nikmati ribuan kisah menarik
            </p>
        </div>

        <!-- 📘 Card Utama -->
        <div class="w-full sm:max-w-md mt-4 bg-white/80 dark:bg-gray-800/90 backdrop-blur shadow-xl rounded-2xl border border-sky-200 dark:border-sky-800">
            <div class="px-8 py-6">
                {{ $slot }}
            </div>
        </div>

        <!-- 🪶 Footer kecil -->
        <div class="mt-8 text-xs text-gray-500 dark:text-gray-300 opacity-70 text-center">
            © {{ date('Y') }} Intellectus — Platform Baca Novel Online
        </div>
    </div>
</body>
</html>
