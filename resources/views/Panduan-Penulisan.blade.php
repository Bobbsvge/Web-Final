<x-app-layout title="Panduan-Penulisan">
    <x-slot name="heading">
        Panduan Penulisan Jurnal
    </x-slot>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 space-y-20">

            <!-- HEADER -->
            <div class="max-w-3xl mx-auto text-center space-y-4">
                <h2 class="text-3xl font-bold text-gray-900">
                    Panduan Penulisan Jurnal Teknik Mesin
                </h2>
                <p class="text-gray-600">
                    Dokumen ini menjadi acuan resmi penulisan
                    Jurnal Tugas Akhir Program Studi Teknik Mesin.
                </p>

                {{-- <a href="{{ asset('panduan/template-jurnal.pdf') }}"
                   download
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-lg
                          bg-blue-600 text-white font-medium
                          hover:bg-blue-700 transition">
                    📥 Unduh Template Jurnal
                </a> --}}
            </div>

            <!-- IFRAME PDF -->
            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <iframe
                    src="{{ asset('Panduan/Template-Jurnal-Mekanikal.pdf') }}"
                    class="w-full h-[900px]"
                    loading="lazy">
                </iframe>
            </div>

            <!-- CATATAN -->
            <div class="max-w-4xl mx-auto bg-white border rounded-xl p-8">
                <p class="text-gray-600 text-sm leading-relaxed text-center">
                    Template ini wajib digunakan.
                    Naskah yang tidak sesuai format
                    tidak akan diproses oleh editor.
                </p>
            </div>

        </div>
    </section>
</x-app-layout>
