<x-app-layout>
    <!-- 🌌 Background sama kayak home utama -->
    <div class="min-h-screen bg-gradient-to-b from-[#0C2B4E] via-[#1A3D64] to-[#1D546C] text-[#F4F4F4] p-10 flex justify-center items-start">
        <div class="w-full max-w-4xl">
            <!-- 🗂️ CARD FORM -->
            <div class="bg-[#13233C] border border-[#1D546C] shadow-2xl rounded-2xl p-8">
                <!-- HEADER -->
                <h1 class="text-3xl font-bold mb-2 text-[#F4F4F4]">Update Buku Perpustakaan</h1>
                <p class="text-gray-400 mb-8 text-sm">
                    Edit data buku di bawah ini untuk memperbarui koleksi perpustakaan sekolah.
                </p>

                <form action="{{ route('admin.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- NAMA BUKU -->
                    <div>
                        <label for="nama" class="block text-sm font-semibold mb-1 text-[#F4F4F4]">Judul Novel</label>
                        <input 
                            type="text"  
                            name="nama" 
                            id="nama"
                            value="{{ old('nama', $buku->nama) }}"
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            required
                        />
                    </div>

                    <!-- KATEGORI -->
                    <div>
                        <label for="kategori" class="block text-sm font-semibold mb-1 text-[#F4F4F4]">Kategori</label>
                        <input 
                            type="text"  
                            name="kategori" 
                            id="kategori"
                            value="{{ old('kategori', $buku->kategori) }}"
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            required
                        />
                    </div>

                    <!-- PENULIS -->
                    <div>
                        <label for="penulis" class="block text-sm font-semibold mb-1 text-[#F4F4F4]">Penulis Novel</label>
                        <input 
                            type="text"  
                            name="penulis" 
                            id="penulis"
                            value="{{ old('penulis', $buku->penulis) }}"
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            required
                        />
                    </div>

                    <!-- BAHASA -->
                    <div>
                        <label for="bahasa" class="block text-sm font-semibold mb-1 text-[#F4F4F4]">Bahasa Novel</label>
                        <input 
                            type="text"  
                            name="bahasa" 
                            id="bahasa"
                            value="{{ old('bahasa', $buku->bahasa) }}"
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            required
                        />
                    </div>

                    <!-- ASAL -->
                    <div>
                        <label for="asal" class="block text-sm font-semibold mb-1 text-[#F4F4F4]">Asal Novel</label>
                        <input 
                            type="text"  
                            name="asal" 
                            id="asal"
                            value="{{ old('asal', $buku->asal) }}"
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            required
                        />
                    </div>

                    <!-- DESKRIPSI -->
                    <div>
                        <label for="deskripsi" class="block text-sm font-semibold mb-1 text-[#F4F4F4]">Deskripsi Novel</label>
                        <textarea 
                            name="deskripsi" 
                            id="deskripsi"
                            rows="4"
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            required
                        >{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                    </div>

                    <!-- ISI -->
                    <div>
                        <label for="isi" class="block text-sm font-semibold mb-1 text-[#F4F4F4]">Isi Novel</label>
                        <textarea 
                            name="isi" 
                            id="isi"
                            rows="4"
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            required
                        >{{ old('isi', $buku->isi) }}</textarea>
                    </div>

                    <!-- FOTO -->
                    <div>
                        <label for="gambar" class="block text-sm font-semibold mb-2 text-[#F4F4F4]">Foto Cover</label>
                        <input 
                            type="file" 
                            name="gambar" 
                            id="gambarInput"
                            accept="image/*"
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-gray-300 px-4 py-2.5 
                                   file:bg-[#1D546C] file:border-0 file:rounded-lg file:text-sm file:text-white 
                                   file:px-4 file:py-2 file:mr-3 hover:file:bg-[#0C2B4E] transition"
                        />
                        <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti gambar.</p>

                        <!-- Preview -->
                        <div class="mt-4">
                            <p class="text-xs text-gray-500 mb-2">Preview sampul saat ini:</p>
                            <img id="previewImage" 
                                 src="{{ asset('storage/' . $buku->gambar) }}" 
                                 class="w-36 h-48 object-cover rounded-lg border border-[#1A3D64] shadow-md" 
                                 alt="Preview Gambar">
                        </div>
                    </div>

                    <!-- TOMBOL -->
                    <div class="flex justify-end gap-3 pt-4">
                        <a 
                            href="/admin" 
                            class="px-6 py-2.5 bg-[#1A3D64] hover:bg-[#1D546C] rounded-lg text-white text-sm 
                                   font-medium transition-all"
                        >
                            Kembali
                        </a>

                        <button 
                            type="submit" 
                            class="px-6 py-2.5 bg-[#0C2B4E] hover:bg-[#1A3D64] rounded-lg text-white text-sm 
                                   font-semibold shadow-md transition-all"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Live Preview Gambar -->
    <script>
        const inputGambar = document.getElementById('gambarInput');
        const previewImage = document.getElementById('previewImage');

        inputGambar.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    previewImage.src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-app-layout>
