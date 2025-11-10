<x-app-layout>
    <div class="p-8 text-white space-y-8">

        <!-- 🧾 HEADER -->
        <div class="bg-gray-900 border border-gray-800 shadow-lg rounded-2xl p-6">
            <h1 class="text-2xl font-bold mb-1 flex items-center gap-2">
                📚 Detail Peminjaman
            </h1>
            <p class="text-sm text-gray-400">
                Lihat informasi lengkap tentang peminjaman buku di bawah ini.
            </p>
        </div>

        <!-- 📦 DETAIL CARD -->
        <div class="bg-gray-900 border border-gray-800 shadow-lg rounded-2xl p-6 grid grid-cols-2 gap-8">

            <!-- 📘 GAMBAR BUKU -->
            <div class="flex justify-center items-start">
                <div class="w-full bg-gray-800 border border-gray-700 rounded-xl overflow-hidden flex items-center justify-center">
                    @if ($order->buku && $order->buku->gambar)
                        <img src="{{ asset('storage/' . $order->buku->gambar) }}" 
                             alt="{{ $order->buku->nama }}" 
                             class="object-cover w-full h-full hover:scale-105 transition-transform duration-500">
                    @else
                        <span class="text-gray-500 text-sm">Tidak ada gambar</span>
                    @endif
                </div>
            </div>

            <!-- 🧾 INFORMASI DETAIL -->
            <div class="flex flex-col justify-between space-y-6 relative">

                <!-- Background Accent -->
                <div class="absolute inset-0 opacity-5 bg-gradient-to-br from-amber-500 via-blue-500 to-emerald-500 rounded-2xl blur-3xl -z-10"></div>

                <!-- 📖 INFORMASI BUKU -->
                <div class="border-b border-gray-800 pb-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        {{ $order->buku->nama ?? 'Buku tidak ditemukan' }}
                        <span class="text-xs text-gray-500 font-medium">#{{ $order->buku->id ?? '—' }}</span>
                    </h2>
                    <p class="text-gray-400 text-sm mt-1 flex items-center gap-1">
                        📦 {{ $order->jumlah }} buku dipinjam
                    </p>

                    <!-- Status Badge -->
                    <div class="mt-3">
                        <span class="px-3 py-1 text-xs font-semibold border rounded-full
                            @switch($order->status)
                                @case('Diproses') text-amber-400 bg-amber-900/30 border-amber-700 @break
                                @case('Dipinjam') text-blue-400 bg-blue-900/30 border-blue-700 @break
                                @case('Dikembalikan') text-emerald-400 bg-emerald-900/30 border-emerald-700 @break
                                @default text-gray-400 bg-gray-800 border-gray-600
                            @endswitch">
                            {{ $order->status }}
                        </span>
                    </div>
                </div>

                <!-- 👤 INFORMASI PEMINJAM -->
                <div class="space-y-3 border-b border-gray-800 pb-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400 text-sm flex items-center gap-2">
                            👤 Nama Peminjam
                        </span>
                        <span class="text-white font-medium text-sm">{{ $order->nama_pemesan }}</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-gray-400 text-sm flex items-center gap-2">
                            📅 Tanggal Pinjam
                        </span>
                        <span class="text-white font-medium text-sm">{{ $order->tanggal_pinjam }}</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-gray-400 text-sm flex items-center gap-2">
                            ⏰ Batas Pengembalian
                        </span>
                        <span class="text-white font-medium text-sm">{{ $order->tanggal_kembali }}</span>
                    </div>
                </div>

                <!-- 📊 INFO TAMBAHAN -->
                <div class="space-y-2 text-sm text-gray-400">
                    <div class="flex justify-between items-center">
                        <span class="flex items-center gap-2">
                            🔖 Kategori
                        </span>
                        <span class="text-white font-medium text-sm">
                            {{ $order->buku->kategori ?? 'Tidak ada kategori' }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="flex items-center gap-2">
                            🧾 ID Peminjaman
                        </span>
                        <span class="text-white font-medium text-sm">#{{ $order->id }}</span>
                    </div>
                </div>

                <!-- ⚙️ AKSI -->
                <div class="pt-6 flex justify-between items-center flex-wrap gap-3">
                    
                    <!-- Tombol Kembali -->
                    <a href="{{ route('pesanan.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold text-gray-200 
                              bg-gray-800 border border-gray-700 rounded-lg hover:bg-gray-700 transition">
                        ← Kembali
                    </a>

                    <!-- Tombol Ubah Status -->
                    <form action="{{ route('pesanan.update', $order->id) }}" method="POST" class="flex flex-wrap gap-2">
                        @csrf
                        @method('PUT')

                        @foreach ([
                            'Diproses' => 'amber',
                            'Dipinjam' => 'blue',
                            'Dikembalikan' => 'emerald'
                        ] as $status => $color)
                        <button 
                            type="submit" 
                            name="status" 
                            value="{{ $status }}"
                            class="px-3 py-1.5 text-xs font-semibold text-white bg-{{ $color }}-600
                                hover:bg-{{ $color }}-500 hover:shadow-lg hover:scale-[1.03]
                                rounded-lg transition duration-200 ease-in-out">
                            {{ $status }}
                        </button>
                        @endforeach
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
