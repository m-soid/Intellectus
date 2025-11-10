<x-app-layout>
    <div class="p-8 text-white space-y-10">

        <!-- 👋 GREETING -->
        <section class="bg-gray-900 border border-gray-800 rounded-xl shadow-lg p-6 flex flex-col gap-1">
            <h1 class="text-xl font-bold flex items-center gap-2">
                📖 Riwayat Peminjaman Buku
            </h1>
            <p class="text-sm text-gray-400">
                Berikut adalah daftar seluruh peminjaman buku oleh pengguna.  
                Pantau status peminjaman dan pengembalian dengan mudah 📚
            </p>
        </section>

        <!-- 🧾 RIWAYAT LIST -->
        <section class="bg-gray-900 border border-gray-800 shadow-lg rounded-xl overflow-hidden">
            
            <header class="px-6 py-5 border-b border-gray-800 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-white tracking-wide">📅 Daftar Riwayat</h2>
                    <p class="text-sm text-gray-400 mt-1">
                        Data riwayat peminjaman seluruh pengguna.
                    </p>
                </div>
            </header>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-300">
                    <thead class="bg-gray-800/80 text-gray-300 uppercase text-xs font-semibold">
                        <tr>
                            <th class="px-6 py-3">Buku</th>
                            <th class="px-6 py-3">Peminjam</th>
                            <th class="px-6 py-3">Tanggal Pinjam</th>
                            <th class="px-6 py-3">Batas Waktu</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-800">
                        @forelse ($order as $o)
                            <tr class="hover:bg-gray-800/40 transition duration-300 ease-in-out">

                                <!-- 📘 Buku -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $o->buku->gambar ? asset('storage/' . $o->buku->gambar) : asset('images/no-book.png') }}" 
                                             alt="Sampul Buku" 
                                             class="w-16 h-20 object-cover rounded-md border border-gray-700 shadow-sm hover:scale-105 transition-transform duration-300">
                                        <div>
                                            <div class="font-semibold text-white text-sm">
                                                {{ $o->buku->nama ?? 'Buku tidak ditemukan' }}
                                            </div>
                                            <div class="text-gray-400 text-xs mt-1">
                                                Jumlah: {{ $o->jumlah }} buku
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- 👤 Peminjam -->
                                <td class="px-6 py-4">
                                    <div class="font-medium text-white">{{ $o->nama_pemesan }}</div>
                                </td>

                                <!-- 📅 Pinjam -->
                                <td class="px-6 py-4 text-gray-300">
                                    {{ \Carbon\Carbon::parse($o->tanggal_pinjam)->format('d M Y') }}
                                </td>

                                <!-- ⏰ Kembali -->
                                <td class="px-6 py-4 text-gray-300">
                                    {{ \Carbon\Carbon::parse($o->tanggal_kembali)->format('d M Y') }}
                                </td>

                                <!-- 🟢 Status -->
                                <td class="px-6 py-4">
                                    @php
                                        switch ($o->status) {
                                            case 'Diproses':
                                                $statusClass = 'bg-yellow-500/20 text-yellow-300 border-yellow-600';
                                                $icon = '⏳';
                                                break;
                                            case 'Dipinjam':
                                                $statusClass = 'bg-blue-500/20 text-blue-300 border-blue-600';
                                                $icon = '📘';
                                                break;
                                            case 'Dikembalikan':
                                                $statusClass = 'bg-green-500/20 text-green-300 border-green-600';
                                                $icon = '✅';
                                                break;
                                            default:
                                                $statusClass = 'bg-gray-700/30 text-gray-400 border-gray-600';
                                                $icon = '❔';
                                        }
                                    @endphp
                                    <span class="px-3 py-1.5 inline-flex items-center gap-1 text-xs font-semibold rounded-full border {{ $statusClass }}">
                                        {{ $icon }} {{ $o->status }}
                                    </span>
                                </td>

                                <!-- ⚙️ Aksi -->
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('pesanan.show', $o->id) }}" 
                                        class="inline-block px-4 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 
                                               text-white text-xs font-medium shadow-md transition-all duration-200">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500 text-sm">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <span class="text-4xl">📭</span>
                                        <p class="text-gray-400">Belum ada riwayat peminjaman</p>
                                        <span class="text-gray-500 text-xs">
                                            Data akan muncul setelah ada transaksi peminjaman.
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>
</x-app-layout>
