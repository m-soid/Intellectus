<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-dark via-primary to-secondary text-light p-10">

        <!-- 📚 SECTION HEADER -->
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-2xl font-bold tracking-wide text-light">
                Popular Updates
            </h2>
            
        <!-- 🔍 SEARCH BAR -->
        <form action="{{ route('dashboard.index') }}" method="GET" class="flex items-center">
            <input 
                type="text" 
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari buku..." 
                autocomplete="off"
                class="bg-primary/20 text-light placeholder-light/50 text-sm px-4 py-2 rounded-lg 
                    border border-light/10 focus:outline-none focus:ring-2 focus:ring-secondary/40 
                    w-40 sm:w-60 transition-all duration-300"
            >
        </form>
        </div>

        <!-- 🧾 SMALL NOVEL GRID -->
        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 xl:grid-cols-8 gap-4">
            @foreach ($buku as $p)
                <div 
                    class="group relative bg-primary/10 border border-light/10 rounded-lg overflow-hidden 
                           shadow-sm hover:shadow-secondary/30 transition-all duration-300"
                >
                    <!-- 📖 COVER -->
                    <img 
                        src="{{ asset('storage/' . $p->gambar) }}" 
                        alt="{{ $p->nama }}" 
                        class="w-full h-40 object-cover transform transition-transform duration-500 group-hover:scale-105"
                    >

                    <!-- 🔹 GRADIENT OVERLAY -->
                    <div class="absolute inset-0 bg-gradient-to-t from-dark/80 via-dark/20 to-transparent"></div>

                    <!-- 📕 INFO -->
                    <div class="absolute bottom-0 left-0 right-0 p-2">
                        <h3 class="text-xs font-semibold text-light truncate">
                            {{ $p->nama }}
                        </h3>
                        <p class="text-[10px] text-light/70 truncate">
                            {{ $p->kategori }}
                        </p>
                    </div>

                    <!-- 🔘 BUTTON OVERLAY -->
                    <a 
                        href="{{ route('dashboard.show', $p->id) }}" 
                        class="absolute inset-0 opacity-0 group-hover:opacity-100 flex items-center justify-center 
                               bg-dark/70 backdrop-blur-sm transition duration-300"
                    >
                        <span class="bg-secondary text-light text-xs font-semibold py-1.5 px-3 rounded-md shadow-md">
                            Baca
                        </span>
                    </a>
                </div>
            @endforeach
        </div>

        <!-- ✦ DIVIDER LINE ✦ -->
        <div class="my-12 border-t border-light/10 relative">
            <div class="absolute left-1/2 -translate-x-1/2 -top-3 bg-dark px-4 text-light/50 text-sm uppercase tracking-widest">
                <span class="text-secondary"></span>
            </div>
        </div>

        <!-- 📘 SECTION HEADER -->
        <div class="mb-8 text-left">
            <h2 class="text-3xl font-extrabold text-light drop-shadow-md">
                Latest Releases
            </h2>
        </div>

        <!-- 🧾 NORMAL NOVEL GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
            @foreach ($buku as $p)
                <div 
                    class="group bg-gradient-to-b from-primary/90 to-dark border border-light/10 rounded-2xl p-5 
                           shadow-md hover:shadow-xl hover:shadow-secondary/30 transition-all duration-300 ease-in-out"
                >
                    <!-- 📖 COVER -->
                    <div class="relative overflow-hidden rounded-xl mb-5">
                        <img 
                            src="{{ asset('storage/' . $p->gambar) }}" 
                            alt="{{ $p->nama }}" 
                            class="w-full h-64 object-cover rounded-xl transform transition-transform duration-500 group-hover:scale-105"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-dark/80 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 rounded-xl"></div>
                    </div>

                    <!-- 📚 INFO -->
                    <div class="space-y-2">
                        <h3 class="text-lg font-semibold text-light truncate group-hover:text-light/90 transition">
                            {{ $p->nama }}
                        </h3>
                        <p class="text-light/60 text-sm italic">
                            {{ $p->kategori }}
                        </p>
                    </div>

                    <!-- 📜 BUTTON -->
                    <a 
                        href="{{ route('dashboard.show', $p->id) }}" 
                        class="block mt-6 text-center bg-gradient-to-r from-secondary to-primary 
                               hover:from-primary hover:to-secondary text-light font-semibold py-2.5 rounded-lg 
                               shadow-md hover:shadow-secondary/40 transition-all duration-300"
                    >
                        Baca Sekarang
                    </a>
                </div>
            @endforeach
        </div>

        <!-- 🚫 EMPTY STATE -->
        @if ($buku->isEmpty())
            <div class="text-center text-light/60 mt-20">
                <p class="text-lg">Belum ada novel yang tersedia saat ini 😔</p>
            </div>
        @endif

        <!-- 🌙 FOOTER -->
        <footer class="mt-16 text-center text-xs text-light/40">
            © {{ date('Y') }} <span class="text-light/70 font-semibold">Intellectus</span> — Read anything you want.
        </footer>

    </div>
</x-app-layout>
