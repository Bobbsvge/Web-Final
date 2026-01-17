<x-app-layout title="Tentang-Jurnal">
    <x-slot name="heading">
        Tentang Kami
    </x-slot>

    <!-- ================= PROFIL JURNAL ================= -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-6 space-y-16">

            <!-- Judul & Deskripsi -->
            <div class="text-center max-w-4xl mx-auto space-y-6">
                <h2 class="text-3xl font-bold text-gray-900">
                    Profil Jurnal
                </h2>

                <p class="text-gray-600 leading-relaxed">
                    JURNAL MEKANIKAL merupakan
                        jurnal Teknik Mesin Universitas
                        Tadulako Palu yang
                        mempublikasikan hasil penelitian
                        ilmiah berupa penelitian dasar,
                        perencanaan, perancangan atau
                        studi literatur disertai analisis dalam
                        bidang ilmu Teknik, terutama
                        Teknik Mesin yang akan diterbitkan
                        pada bulan Januari dan Juli setiap
                        tahunnya.
                </p>
            </div>

            <!-- Konten Dua Kolom -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">

                <!-- Gambar -->
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img
                        src="{{ asset('img/Gedung.jpg') }}"
                        alt="Gedung Institusi Pengelola Jurnal"
                        class="w-full h-full object-cover border-4 border-gray-300
                               transition-transform duration-500 hover:scale-105"
                    >
                </div>

                <!-- Visi & Misi -->
                <div class="space-y-6">
                    <h3 class="text-3xl font-bold text-gray-900">
                        Visi & Misi
                    </h3>

                    <p class="text-gray-600 leading-relaxed">
                        Menjadi jurnal ilmiah bereputasi yang berkontribusi signifikan
                        terhadap pengembangan ilmu pengetahuan dan teknologi di bidang
                        teknik mesin pada tingkat nasional maupun internasional.
                    </p>

                    <ol class="space-y-4 list-decimal list-inside text-gray-700">
                        <li>
                            <span class="font-semibold">Keunggulan Publikasi:</span>
                            Menghasilkan artikel ilmiah berkualitas sesuai standar akademik internasional.
                        </li>
                        <li>
                            <span class="font-semibold">Jangkauan Global:</span>
                            Memperluas diseminasi hasil penelitian ke komunitas ilmiah global.
                        </li>
                        <li>
                            <span class="font-semibold">Kolaborasi Akademik:</span>
                            Mendorong kerja sama antara peneliti, akademisi, dan praktisi.
                        </li>
                        <li>
                            <span class="font-semibold">Inovasi Berkelanjutan:</span>
                            Mengadopsi teknologi terkini dalam pengelolaan publikasi ilmiah.
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= KEUNGGULAN JURNAL ================= -->
    <section class="bg-gray-50 py-20">
        <div class="max-w-6xl mx-auto px-6 space-y-12">

            <div class="text-center space-y-4">
                <h2 class="text-3xl font-bold text-gray-900">
                    Mengapa Memilih Jurnal Teknik Mesin?
                </h2>

                <p class="text-gray-600 max-w-3xl mx-auto">
                    Jurnal ini menjadi wadah publikasi ilmiah yang dikelola secara
                    profesional dengan menjunjung tinggi transparansi, kualitas,
                    dan etika akademik.
                </p>
            </div>

            <!-- Grid Card -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

                @php
                    $features = [
                        ['Pendampingan Publikasi', 'Pendampingan menyeluruh mulai dari pengajuan naskah hingga artikel dinyatakan terbit.'],
                        ['Jurnal Terverifikasi', 'Bekerja sama dengan jurnal nasional terakreditasi dan jurnal internasional bereputasi.'],
                        ['Proses Transparan', 'Setiap tahapan publikasi disampaikan secara jelas dan terukur.'],
                        ['Tim Profesional', 'Didukung editor dan reviewer berpengalaman di bidangnya.'],
                        ['Etika Akademik', 'Menjunjung tinggi integritas ilmiah dan bebas plagiarisme.'],
                        ['Komitmen & Garansi', 'Pelaksanaan kerja sama sesuai kesepakatan dan ketentuan yang berlaku.'],
                    ];
                @endphp

                @foreach ($features as [$title, $desc])
                    <div class="group relative overflow-hidden rounded-xl bg-white border border-gray-300
                                transition-all duration-300 hover:-translate-y-2
                                hover:shadow-[0_20px_45px_rgba(30,64,175,0.4)]">

                        <div class="absolute inset-0 bg-blue-900 opacity-0
                                    transition-opacity duration-300 group-hover:opacity-100"></div>

                        <div class="relative z-10 p-6 text-center space-y-3
                                    transition-colors duration-300 group-hover:text-white">
                            <h3 class="font-semibold text-lg">
                                {{ $title }}
                            </h3>
                            <p class="text-sm leading-relaxed">
                                {{ $desc }}
                            </p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

    <!-- ================= REVIEWER ================= -->
    <section class="py-20">
        <div class="max-w-6xl mx-auto px-6 space-y-12">

            <div class="text-center space-y-4">
                <h2 class="text-3xl font-bold text-gray-900">
                    Dewan Reviewer
                </h2>

                <p class="text-gray-600 max-w-3xl mx-auto">
                    Reviewer berasal dari berbagai institusi dan memiliki keahlian
                    sesuai dengan ruang lingkup jurnal teknik mesin.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white border rounded-xl p-6 space-y-2">
                    <h4 class="font-semibold text-gray-900">
                        Dr. Nama Lengkap
                    </h4>
                    <p class="text-sm text-gray-600">
                        Universitas X
                    </p>
                    <span class="inline-block text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
                        Termodinamika
                    </span>
                </div>
            </div>

        </div>
    </section>

</x-app-layout>
