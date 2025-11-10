<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-dark via-primary to-secondary text-light py-12 px-6 md:px-10 space-y-10">

        <!-- 🔹 BAGIAN ATAS: DETAIL BUKU -->
        <div class="max-w-6xl mx-auto bg-gradient-to-r from-primary/90 to-secondary/80 rounded-2xl p-6 md:p-8 
                    border border-light/10 shadow-lg flex flex-col md:flex-row gap-8">

            <!-- 🖼️ KIRI: Gambar Buku -->
            <div class="w-full md:w-1/3 flex justify-center">
                <div class="rounded-xl overflow-hidden border border-light/10 shadow-md">
                    <img 
                        src="{{ asset('storage/' . $buku->gambar) }}" 
                        alt="{{ $buku->nama }}"
                        class="w-full h-[420px] object-cover"
                    >
                </div>
            </div>

            <!-- 📘 KANAN: Info Buku -->
            <div class="flex-1 space-y-4">
                <div class="flex items-center gap-3">
                    <h1 class="text-3xl font-extrabold text-light">{{ strtoupper($buku->nama) }}</h1>
                </div>

                <p class="text-light/80 text-lg italic">{{ $buku->nama ?? $buku->nama }}</p>
                <p class="text-light/60 text-sm">by <span class="text-light font-medium">{{ $buku->penulis ?? 'Unknown' }}</span></p>

                <!-- 🎭 Genre dan Status -->
                <div class="mt-4 space-y-2">
                    <p><span class="font-semibold text-light/80">Genres:</span> 
                        <span class="text-light/60">{{ $buku->genre ?? 'Romance, Drama' }}</span>
                    </p>
                    <p><span class="font-semibold text-light/80">Bahasa:</span> 
                        <span class="text-light/60">{{ $buku->bahasa ?? 'Indonesia' }}</span> 
                        <span class="text-light/40">|</span> 
                        <span class="text-light/60">Terjemahan dari {{ $buku->asal ?? 'Inggris' }}</span>
                    </p>
                </div>

                <!-- 📖 Deskripsi Singkat -->
                <div class="pt-4 border-t border-light/10">
                    <h2 class="text-xl font-semibold text-light/90 mb-2">Deskripsi</h2>
                    <p class="text-light/70 text-justify leading-relaxed">
                        {{ $buku->deskripsi }}
                    </p>
                </div>
            </div>
        </div>

        <!-- ✨ SECTION 1: ISI BUKU -->
        <section id="isi-buku" class="max-w-6xl mx-auto bg-gradient-to-b from-primary/90 to-dark 
                                       rounded-2xl p-8 mt-10 shadow-lg border border-light/10">
            <h2 class="text-2xl font-bold text-light mb-4 border-b border-light/10 pb-3">
                {{ $buku->nama }}
            </h2>

            <div class="prose prose-invert max-w-none text-light/80 leading-relaxed space-y-4">
                {!! nl2br(e($buku->isi)) !!}
            </div>
        </section>

        <!-- ✨ SECTION 2: KOMENTAR -->
        <section id="komentar" class="max-w-6xl mx-auto bg-gradient-to-b from-secondary/80 to-primary/90 
                                          rounded-2xl p-8 shadow-lg border border-light/10">
            <h2 class="text-2xl font-bold text-light mb-6 border-b border-light/10 pb-3">
                Komentar
            </h2>

            <!-- 💭 Form Komentar -->
            <div class="bg-primary/40 rounded-xl p-6 shadow-inner space-y-4 mb-8 border border-light/10">
                <h3 class="text-lg font-semibold text-light/90 border-b border-light/10 pb-2">
                    Tambahkan Komentar
                </h3>

                <form action="{{ route('dashboard.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                    <input type="hidden" name="nama" id="nama" value="{{ Auth::user()->name }}">

                    <!-- 🔹 Textarea komentar -->
                    <div>
                        <label for="komentar" class="block text-sm font-semibold text-light/80 mb-2">
                            Tulis Komentar Anda
                        </label>
                        <textarea 
                            name="komentar" 
                            id="komentar"
                            rows="3" 
                            placeholder="Tulis komentar anda..."
                            class="w-full bg-dark/50 border border-light/10 rounded-lg px-4 py-2 text-light 
                                   focus:ring-2 focus:ring-secondary/40 outline-none resize-none"
                            required></textarea>
                    </div>

                    <!-- 🔹 Tombol kirim -->
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-gradient-to-r from-secondary to-primary hover:from-primary hover:to-secondary 
                                   text-light font-semibold px-6 py-2 rounded-lg transition-all duration-300 shadow-md">
                            Post
                        </button>
                    </div>
                </form>
            </div>

            <!-- 🗨️ Daftar Komentar -->
            <div class="space-y-6">
                @forelse($komentar as $komen)
                    <div class="bg-primary/40 rounded-lg p-4 border border-light/10 shadow-sm">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-secondary/60 rounded-full flex items-center justify-center font-bold text-light">
                                {{ strtoupper(substr($komen->nama, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-light/90">{{ $komen->nama }}</p>
                                <p class="text-sm text-light/60">{{ $komen->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <p class="text-light/80 leading-relaxed">
                            {{ $komen->komentar }}
                        </p>
                    </div>
                @empty
                    <p class="text-light/60 italic">Belum ada komentar. Jadilah yang pertama!</p>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>
