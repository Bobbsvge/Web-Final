<x-app-layout title="Submit-Artikel">
    <x-slot name="heading">
        Pengajuan Jurnal TA
    </x-slot>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 space-y-20">

            <!-- PENJELASAN UTAMA -->
            <div class="max-w-3xl mx-auto text-center space-y-5">
                <h2 class="text-3xl font-bold text-gray-900">
                    Pengajuan Jurnal Tugas Akhir
                </h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Halaman ini diperuntukkan bagi mahasiswa Program Studi
                    <span class="font-medium text-gray-800">Teknik Mesin</span>
                    untuk mengajukan naskah Tugas Akhir yang telah disesuaikan
                    ke dalam format jurnal ilmiah.
                </p>
            </div>

            <!-- ALUR PENGAJUAN -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- STEP 1 -->
                <div class="bg-white border rounded-xl p-6 text-center
                    transition-all duration-300
                    hover:-translate-y-1
                    hover:border-blue-600
                    hover:shadow-[0_14px_35px_rgba(37,99,235,0.25)]">

                    <div class="text-4xl mb-4">📄</div>
                    <h3 class="font-semibold text-lg text-gray-900 mb-2">
                        Persiapan Naskah
                    </h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Mahasiswa menyiapkan naskah jurnal sesuai
                        <span class="font-medium">Fokus & Scope</span>
                        serta <span class="font-medium">Panduan Penulisan</span>
                        jurnal.
                    </p>
                </div>

                <!-- STEP 2 -->
                <div class="bg-white border rounded-xl p-6 text-center
                    transition-all duration-300
                    hover:-translate-y-1
                    hover:border-blue-600
                    hover:shadow-[0_14px_35px_rgba(37,99,235,0.25)]">

                    <div class="text-4xl mb-4">📤</div>
                    <h3 class="font-semibold text-lg text-gray-900 mb-2">
                        Pengajuan Jurnal
                    </h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Naskah jurnal diunggah melalui sistem
                        untuk dilakukan pemeriksaan awal oleh editor.
                    </p>
                </div>

                <!-- STEP 3 -->
                <div class="bg-white border rounded-xl p-6 text-center
                    transition-all duration-300
                    hover:-translate-y-1
                    hover:border-blue-600
                    hover:shadow-[0_14px_35px_rgba(37,99,235,0.25)]">

                    <div class="text-4xl mb-4">🔍</div>
                    <h3 class="font-semibold text-lg text-gray-900 mb-2">
                        Proses Editorial & Review
                    </h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Naskah akan melalui proses editorial,
                        penilaian reviewer, dan revisi sebelum
                        dinyatakan diterima atau ditolak.
                    </p>
                </div>
            </div>

            <!-- DOKUMEN YANG DIPERLUKAN -->
            <div class="max-w-5xl mx-auto bg-white border rounded-xl p-10 space-y-6">
                <h3 class="text-xl font-semibold text-gray-900 text-center">
                    Dokumen yang Harus Disiapkan
                </h3>

                <ul class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700 text-sm">
                    <li>📑 Naskah jurnal dalam format PDF</li>
                    <li>📘 Template jurnal yang telah disesuaikan</li>
                    <li>🖊️ Surat pengesahan pembimbing</li>
                    <li>🎓 Bukti kelulusan sidang Tugas Akhir (jika ada)</li>
                </ul>
            </div>

            <!-- STATUS PROSES -->
            <div class="max-w-5xl mx-auto bg-white border rounded-xl p-10 space-y-6">
                <h3 class="text-xl font-semibold text-gray-900 text-center">
                    Tahapan Status Pengajuan
                </h3>

                <ol class="list-decimal list-inside space-y-2 text-gray-600 text-sm">
                    <li>Pemeriksaan awal oleh editor</li>
                    <li>Penilaian substansi oleh reviewer</li>
                    <li>Revisi oleh penulis (jika diperlukan)</li>
                    <li>Keputusan: diterima atau ditolak</li>
                </ol>
            </div>

            <!-- TOMBOL AKSI -->
            <div class="text-center">
                <a href="{{ route('Ajukan-Jurnal-TA') }}"
                   class="inline-flex items-center gap-2
                   bg-blue-700 hover:bg-blue-800
                   text-white font-semibold
                   px-8 py-4 rounded-xl
                   transition shadow-lg
                   hover:shadow-[0_20px_45px_rgba(37,99,235,0.45)]">
                    Ajukan Jurnal TA
                </a>
            </div>

            <!-- CATATAN -->
            <div class="max-w-4xl mx-auto bg-gray-100 border rounded-xl p-8 text-center">
                <p class="text-gray-600 leading-relaxed text-sm">
                    Naskah yang tidak sesuai dengan fokus dan scope jurnal,
                    panduan penulisan, atau etika akademik
                    tidak akan diproses lebih lanjut oleh editor.
                </p>
            </div>

        </div>
    </section>
</x-app-layout>
