<x-app-layout title="Contact">
     <x-slot name="heading">
        Kontak Kami
    </x-slot>
     {{-- SECTION TEMPAT KAMI --}}

     <section class="bg-gray-50 py-16">
    <div class="max-w-6xl mx-auto px-6">

        <!-- JUDUL -->
        <h2 class="text-3xl font-bold text-center mb-3">
            Kantor Redaksi & Kontak Jurnal
        </h2>

        <p class="text-center text-gray-600 max-w-3xl mx-auto mb-12">
            Untuk korespondensi terkait pengiriman artikel, proses editorial,
            dan kebijakan publikasi jurnal teknik mesin.
        </p>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">

            <!-- KIRI: INFORMASI KONTAK -->
            <div class="bg-white rounded-2xl shadow-md p-8 space-y-6
                        border border-gray-200">

                <div>
                    <h3 class="font-semibold text-lg mb-1 flex items-center gap-2">
                        📍 Alamat Redaksi
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                       xxxxxx<br>
                        Sulawesi Tengah, Palu
                    </p>
                </div>

                <div>
                    <h3 class="font-semibold text-lg mb-1 flex items-center gap-2">
                        📞 Telepon Redaksi
                    </h3>
                    <p class="text-gray-600 text-sm">
                        +62 822-xxx-xxx
                    </p>
                </div>

                <div>
                    <h3 class="font-semibold text-lg mb-1 flex items-center gap-2">
                        ✉️ Email Editorial
                    </h3>
                    <p class="text-blue-900 text-sm font-medium">
                        xxxxxxxxxxxxxx@gmail.com
                    </p>
                </div>

                <div class="pt-4">
                    <a href="mailto:wibawamuhammadfitrah@gmail.com"
                       class="inline-block rounded-lg bg-blue-900 px-6 py-3
                              text-white text-sm font-semibold
                              hover:bg-blue-800 transition">
                        Hubungi Redaksi
                    </a>
                </div>

                <p class="text-xs text-gray-500 pt-2">
                    Jam operasional redaksi: Senin–Jumat, 08.00–16.00 WITA
                </p>
            </div>

            <!-- KANAN: GOOGLE MAPS -->
            <div class="rounded-2xl overflow-hidden shadow-md
                        border border-gray-200 h-[420px]">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d352.61446244047096!2d119.88870595525778!3d-0.8519686979109392!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1766876329543!5m2!1sid!2sid"
                    class="w-full h-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>
    </div>
</section>


</x-app-layout>
