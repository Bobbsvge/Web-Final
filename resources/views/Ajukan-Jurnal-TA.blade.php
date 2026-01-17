<x-app-layout title="Ajukan Jurnal TA">
    <x-slot name="heading">
        Form Pengajuan Jurnal Tugas Akhir
    </x-slot>

    <section class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl overflow-hidden">


                <form class="p-6 sm:p-8" method="POST" action="{{ route('Ajukan-Jurnal-TA') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Informasi Mahasiswa -->
                    <div class="mb-10">
                        <h2 class="text-xl font-semibold text-gray-800 mb-6 pb-2 border-b border-gray-200">
                            Informasi Mahasiswa
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="nama_lengkap"
                                       name="nama_lengkap"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>

                            <div>
                                <label for="nim" class="block text-sm font-medium text-gray-700 mb-1">
                                    NIM <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="nim"
                                       name="nim"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>

                            <div>
                                <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nomor HP
                                </label>
                                <input type="tel"
                                       id="no_hp"
                                       name="no_hp"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Pembimbing -->
                    <div class="mb-10">
                        <h2 class="text-xl font-semibold text-gray-800 mb-6 pb-2 border-b border-gray-200">
                            Informasi Pembimbing
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="nama_pembimbing" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nama Pembimbing <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="nama_pembimbing"
                                       name="nama_pembimbing"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>

                            <div>
                                <label for="nip_pembimbing" class="block text-sm font-medium text-gray-700 mb-1">
                                    NIP Pembimbing
                                </label>
                                <input type="text"
                                       id="nip_pembimbing"
                                       name="nip_pembimbing"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Jurnal -->
                    <div class="mb-10">
                        <h2 class="text-xl font-semibold text-gray-800 mb-6 pb-2 border-b border-gray-200">
                            Informasi Jurnal
                        </h2>

                        <div class="space-y-6">
                            <div>
                                <label for="judul_jurnal" class="block text-sm font-medium text-gray-700 mb-1">
                                    Judul Jurnal <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="judul_jurnal"
                                       name="judul_jurnal"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>

                            <div>
                                <label for="abstrak" class="block text-sm font-medium text-gray-700 mb-1">
                                    Abstrak <span class="text-red-500">*</span>
                                </label>
                                <textarea id="abstrak"
                                          name="abstrak"
                                          rows="5"
                                          required
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                                <p class="mt-1 text-xs text-gray-500">Maksimal 250 kata</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="keywords" class="block text-sm font-medium text-gray-700 mb-1">
                                        Keywords (pisahkan dengan koma) <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           id="keywords"
                                           name="keywords"
                                           required
                                           placeholder="contoh: teknik mesin, energi terbarukan, analisis termal"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                </div>

                                <div>
                                    <label for="tanggal_pengajuan" class="block text-sm font-medium text-gray-700 mb-1">
                                        Tanggal Pengajuan <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date"
                                           id="tanggal_pengajuan"
                                           name="tanggal_pengajuan"
                                           required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Dokumen -->
                    <div class="mb-10">
                        <h2 class="text-xl font-semibold text-gray-800 mb-6 pb-2 border-b border-gray-200">
                            Upload Dokumen
                        </h2>

                        <div class="space-y-6">
                            <div>
                                <label for="file_naskah" class="block text-sm font-medium text-gray-700 mb-1">
                                    Naskah Jurnal (PDF) <span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="file_naskah" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                                <span>Upload file</span>
                                                <input id="file_naskah" name="file_naskah" type="file" accept=".pdf" required class="sr-only">
                                            </label>
                                            <p class="pl-1">atau drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PDF file maksimal 10MB</p>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="file_surat_pengesahan" class="block text-sm font-medium text-gray-700 mb-1">
                                    Surat Pengesahan Pembimbing <span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="file_surat_pengesahan" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                                <span>Upload file</span>
                                                <input id="file_surat_pengesahan" name="file_surat_pengesahan" type="file" accept=".pdf" required class="sr-only">
                                            </label>
                                            <p class="pl-1">atau drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PDF file maksimal 5MB</p>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="file_bukti_sidang" class="block text-sm font-medium text-gray-700 mb-1">
                                    Bukti Kelulusan Sidang Tugas Akhir (opsional)
                                </label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="file_bukti_sidang" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                                <span>Upload file</span>
                                                <input id="file_bukti_sidang" name="file_bukti_sidang" type="file" accept=".pdf" class="sr-only">
                                            </label>
                                            <p class="pl-1">atau drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PDF file maksimal 5MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Persetujuan -->
                    <div class="mb-8">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="persetujuan"
                                       name="persetujuan"
                                       type="checkbox"
                                       required
                                       class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="persetujuan" class="font-medium text-gray-700">
                                    Saya menyatakan bahwa naskah ini adalah hasil karya asli saya dan belum pernah dipublikasikan sebelumnya.
                                    Saya juga menyetujui bahwa naskah ini akan melalui proses editorial dan review sebelum dipertimbangkan untuk publikasi.
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-6 border-t border-gray-200">
                        <a href=""
                           class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-center">
                            Kembali
                        </a>

                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold rounded-lg shadow-md transition transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Ajukan Jurnal
                        </button>
                    </div>
                </form>
            </div>

            <!-- Petunjuk -->
            <div class="mt-8 bg-blue-50 border border-blue-100 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-blue-800 mb-3">Petunjuk Pengisian Formulir</h3>
                <ul class="space-y-2 text-sm text-blue-700">
                    <li class="flex items-start">
                        <span class="mr-2">•</span>
                        <span>Isi semua kolom yang wajib diisi (bertanda *) dengan benar dan lengkap</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">•</span>
                        <span>Format file yang diterima hanya PDF dengan ukuran maksimal sesuai ketentuan</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">•</span>
                        <span>Pastikan naskah sudah sesuai dengan template dan panduan penulisan jurnal</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">•</span>
                        <span>Cek kembali informasi sebelum menekan tombol "Ajukan Jurnal"</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>
</x-app-layout>
