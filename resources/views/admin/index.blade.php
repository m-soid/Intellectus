<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-dark via-primary to-secondary text-light p-10 space-y-10">

        <!-- 🔍 SEARCH DAN TOMBOL TAMBAH -->
        <div class="flex justify-between items-center bg-primary/25 border border-light/10 shadow-md rounded-2xl p-6 backdrop-blur-sm">
            
            <!-- 🔍 SEARCH BAR -->
            <form method="GET" action="{{ route('admin.index') }}" class="flex items-center">
                <input 
                    type="text" 
                    name="search"
                    value="{{ request('search') }}" 
                    placeholder="Cari buku..." 
                    class="bg-primary/30 text-light placeholder-light/60 text-sm px-4 py-2 rounded-lg 
                        border border-light/10 focus:outline-none focus:ring-2 focus:ring-secondary/40 
                        w-52 sm:w-64 transition-all duration-300"
                >
            </form>

            <!-- Tombol Tambah Buku -->
            <a href="{{ url('admin/create') }}" 
               class="flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gradient-to-r from-secondary to-primary 
                      hover:from-primary hover:to-secondary text-light text-sm font-semibold shadow-md 
                      hover:shadow-secondary/40 transition-all duration-300">
                <span class="text-lg font-bold">＋</span> Tambah Buku
            </a>
        </div>

        <!-- 📘 TABEL BUKU -->
        <div class="bg-primary/15 border border-light/10 rounded-2xl overflow-hidden shadow-lg backdrop-blur-sm">
            <table class="w-full text-sm text-left text-light/80">
                <thead class="bg-gradient-to-r from-secondary/30 to-primary/20 text-light uppercase text-xs tracking-widest">
                    <tr>
                        <th class="px-5 py-3">No</th>
                        <th class="px-5 py-3">Judul Buku</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Sampul</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($buku as $p)
                        <tr class="border-t border-light/10 hover:bg-secondary/10 transition-all duration-300">
                            <td class="px-5 py-3 text-light/70">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3 font-semibold text-light">{{ $p['nama'] }}</td>
                            <td class="px-5 py-3 text-light/60 italic">{{ $p['kategori'] }}</td>

                            <!-- Sampul -->
                            <td class="px-5 py-3">
                                <img src="{{ asset('storage/' . $p['gambar']) }}" 
                                     alt="{{ $p['nama'] }}" 
                                     class="w-16 h-20 object-cover rounded-md border border-light/10 
                                            hover:border-secondary/60 hover:scale-105 shadow-sm 
                                            transition-all duration-300 ease-in-out">
                            </td>

                            <!-- Tombol Aksi -->
                            <td class="px-5 py-3 text-right space-x-2">
                                <a href="{{ route('admin.edit', $p->id) }}" 
                                   class="inline-block px-3 py-1 text-xs font-semibold rounded-md 
                                          bg-gradient-to-r from-primary to-secondary 
                                          hover:from-secondary hover:to-primary 
                                          text-light shadow-md hover:shadow-secondary/40 transition-all duration-300">
                                    Edit
                                </a>

                                <form action="{{ route('admin.destroy', $p->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                            class="px-3 py-1 text-xs font-semibold rounded-md 
                                                   bg-gradient-to-r from-red-600 to-red-700 
                                                   hover:from-red-700 hover:to-red-800 
                                                   text-light shadow-md hover:shadow-red-500/40 
                                                   transition-all duration-300">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-light/50 text-sm">
                                Belum ada buku yang ditambahkan 📖
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 🌙 FOOTER -->
        <footer class="pt-8 text-center text-xs text-light/40">
            © {{ date('Y') }} <span class="text-light/70 font-semibold">Intellectus</span> — Admin Panel.
        </footer>
    </div>
</x-app-layout>
