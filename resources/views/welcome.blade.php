<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Intellectus — Baca Novel Online</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-b from-gray-950 via-gray-900 to-gray-800 text-gray-200 font-sans antialiased">

    <!-- 🌌 NAVBAR -->
    <nav class="sticky top-0 z-50 border-b border-gray-800 bg-gray-900/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Logo -->
            <div class="flex items-center gap-2">
                <span class="text-2xl font-bold text-sky-400">Intellectus</span>
            </div>

            <!-- Menu -->
            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white rounded-lg text-sm font-semibold transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm text-gray-300 hover:text-sky-400 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white rounded-lg text-sm font-semibold transition">
                            Daftar
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- 🌠 HERO SECTION -->
    <section class="max-w-6xl mx-auto px-6 py-24 text-center">
        <h1 class="text-4xl sm:text-6xl font-bold mb-6 leading-tight text-white">
            Selamat Datang di <span class="text-sky-400">Intellectus</span>
        </h1>

        <p class="text-gray-400 max-w-2xl mx-auto text-lg">
            Nikmati pengalaman membaca novel digital terbaik.  
            Dari kisah cinta hingga petualangan epik — semua ada di sini, untuk kamu yang suka membaca.
        </p>

        <div class="mt-8">
            <a href="{{ route('register') }}"
               class="px-6 py-3 bg-sky-500 hover:bg-sky-600 text-white rounded-xl text-base font-semibold transition">
                Mulai Membaca Sekarang
            </a>
        </div>
    </section>

    <!-- 📚 FITUR & KOLEKSI -->
    <section id="koleksi" class="max-w-6xl mx-auto px-6 pt-8 pb-20">
        <h2 class="text-3xl font-bold text-center mb-12 text-sky-400">
            ✨ Fitur & Koleksi Unggulan
        </h2>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-gray-900/70 border border-gray-800 rounded-xl p-6 text-center shadow-lg hover:-translate-y-1 hover:border-sky-400 transition-all duration-200">
                <div class="text-4xl mb-3">📖</div>
                <h3 class="text-lg font-semibold mb-2 text-sky-400">Ratusan Novel Menarik</h3>
                <p class="text-gray-400 text-sm">
                    Dari drama romantis, misteri, hingga fantasi — temukan kisah favoritmu dan nikmati dunia imajinasi tanpa batas.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-gray-900/70 border border-gray-800 rounded-xl p-6 text-center shadow-lg hover:-translate-y-1 hover:border-sky-400 transition-all duration-200">
                <div class="text-4xl mb-3">⚡</div>
                <h3 class="text-lg font-semibold mb-2 text-sky-400">Baca Instan & Lancar</h3>
                <p class="text-gray-400 text-sm">
                    Tanpa unduh, tanpa tunggu. Cukup klik dan baca.  
                    Desain ringan dan cepat diakses dari semua perangkat.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-gray-900/70 border border-gray-800 rounded-xl p-6 text-center shadow-lg hover:-translate-y-1 hover:border-sky-400 transition-all duration-200">
                <div class="text-4xl mb-3">🌙</div>
                <h3 class="text-lg font-semibold mb-2 text-sky-400">Mode Baca Nyaman</h3>
                <p class="text-gray-400 text-sm">
                    Pilih mode gelap atau terang sesuai suasana hati.  
                    Baca lebih lama tanpa membuat mata lelah.
                </p>
            </div>
        </div>
    </section>

    <!-- 💬 ABOUT -->
    <section id="tentang" class="bg-gray-900/60 border-t border-gray-800 py-20 px-6">
        <div class="max-w-4xl mx-auto text-center space-y-6">
            <h2 class="text-3xl font-bold text-sky-400">Tentang Intellectus</h2>
            <p class="text-gray-300 leading-relaxed text-base">
                <strong>Intellectus</strong> adalah platform baca novel digital untuk para penikmat cerita.  
                Kami menghadirkan berbagai karya dari penulis berbakat dengan tampilan elegan, fokus pada kenyamanan membaca, dan akses cepat tanpa batas.  
                Jelajahi dunia cerita dan temukan kisah yang akan kamu sukai.
            </p>
        </div>
    </section>

    <!-- ⚙️ FOOTER -->
    <footer class="border-t border-gray-800 py-10 text-center text-sm text-gray-500 bg-gray-950/90">
        <p>&copy; {{ date('Y') }} Intellectus. Dibuat untuk para pembaca sejati ✨</p>
    </footer>

</body>
</html>
