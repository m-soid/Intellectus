<x-app-layout>
    <!-- 🌌 Background sama kayak home utama -->
    <div class="min-h-screen bg-gradient-to-b from-[#0C2B4E] via-[#1A3D64] to-[#1D546C] text-[#F4F4F4] p-10 flex justify-center items-start">
        <div class="w-full max-w-4xl">
            <!-- 🗂️ CARD FORM -->
            <div class="bg-[#13233C] border border-[#1D546C] shadow-2xl rounded-2xl p-8">
                <!-- HEADER -->
                <h1 class="text-3xl font-bold mb-2 text-[#F4F4F4]">Tambah Buku Perpustakaan</h1>
                <p class="text-gray-400 mb-8 text-sm">
                    Lengkapi data buku di bawah ini untuk menambah koleksi perpustakaan sekolah.
                </p>

                <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- NAMA BUKU -->
                    <div>
                        <label for="nama" class="block text-sm font-semibold mb-1 text-[#F4F4F4]">Judul Novel</label>
                        <input 
                            type="text"  
                            name="nama" 
                            id="nama"
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            placeholder="Contoh: Laskar Pelangi"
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
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            placeholder="Contoh: Fiksi, Sejarah, Pendidikan, Sains"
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
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            placeholder="Contoh: Andrea Hirata"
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
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            placeholder="Contoh: Indonesia"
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
                            class="w-full rounded-lg border border-[#1A3D64] bg-[#1C2F4A] text-white px-4 py-2.5 
                                   focus:outline-none focus:ring-2 focus:ring-[#1D546C] transition"
                            placeholder="Contoh: Indonesia"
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
                            placeholder="Tuliskan sinopsis singkat atau ringkasan isi buku..."
                            required
                        ></textarea>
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
                            placeholder="Tuliskan isi atau ringkasan lengkap novel..."
                            required
                        ></textarea>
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
                            required
                        />
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, atau WEBP (maks. 2MB)</p>

                        <!-- Preview -->
                        <div class="mt-4 hidden" id="previewContainer">
                            <p class="text-xs text-gray-500 mb-2">Preview sampul:</p>
                            <img id="previewImage" 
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
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Preview Gambar -->
    <script>
        const inputGambar = document.getElementById('gambarInput');
        const previewImage = document.getElementById('previewImage');
        const previewContainer = document.getElementById('previewContainer');

        inputGambar.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    previewImage.src = event.target.result;
                    previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('hidden');
            }
        });
    </script>
</x-app-layout>
