<x-app-layout title="Dewan-Redaksi">
    <x-slot name="heading">
        Dewan Redaksi
    </x-slot>

    <section class="py-20">
        <div class="max-w-7xl mx-auto px-6 space-y-20">

            <!-- PENJELASAN -->
            <div class="max-w-3xl mx-auto text-center space-y-4">
                <h2 class="text-3xl font-bold text-gray-900">
                    Dewan Redaksi Jurnal Teknik Mesin
                </h2>
                <p class="text-gray-600 leading-relaxed">
                    Dewan Redaksi bertanggung jawab dalam pengelolaan,
                    penjaminan mutu ilmiah, serta pelaksanaan proses editorial
                    dan peer-review artikel yang diterbitkan.
                </p>
            </div>

            <!-- REDAKTUR -->
            <div class="space-y-8">
                <h3 class="text-2xl font-semibold text-gray-900 border-b pb-2">
                    Redaktur
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- CHIEF -->
                    <div class="bg-white border rounded-xl p-6
                        transition-all duration-300 ease-out
                        hover:-translate-y-1
                        hover:border-blue-500
                        hover:shadow-[0_12px_32px_rgba(37,99,235,0.35)]">
                        <h4 class="font-semibold text-lg text-gray-900">
                            Rustan Hatib
                        </h4>
                        <p class="text-sm text-gray-600">
                            Chief Editor
                        </p>
                    </div>

                    <!-- CO CHIEF -->
                    <div class="bg-white border rounded-xl p-6
                        transition-all duration-300 ease-out
                        hover:-translate-y-1
                        hover:border-blue-500
                        hover:shadow-[0_12px_32px_rgba(37,99,235,0.35)]">
                        <h4 class="font-semibold text-lg text-gray-900">
                            Muhammad Rismanto
                        </h4>
                        <p class="text-sm text-gray-600">
                            Co-Chief Editor
                        </p>
                    </div>
                </div>
            </div>

            <!-- EDITOR -->
            <div class="space-y-8">
                <h3 class="text-2xl font-semibold text-gray-900 border-b pb-2">
                    Editor
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ([
                        'Bakri',
                        'Sri Chandrabakty',
                        'Daud Patabang',
                        'Kennedy',
                        'Mustafa',
                        'Khairil Anwar',
                        'Ramang Magga',
                        'Mustofa',
                        'Naharuddin',
                        'Muh. Hasan Basri',
                        'Muhammad Iqbal',
                        'Awal Syahrani S',
                        'Basri'
                    ] as $editor)
                        <div class="bg-white border rounded-xl p-5
                            transition hover:-translate-y-1 hover:shadow-md">
                            <h4 class="font-medium text-gray-900">
                                {{ $editor }}
                            </h4>
                            <p class="text-sm text-gray-600">
                                Editor
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- SEKRETARIAT -->
            <div class="space-y-8">
                <h3 class="text-2xl font-semibold text-gray-900 border-b pb-2">
                    Sekretariat
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ([
                        'Muhammad Syaiful Fadly',
                        'M. Rusdi'
                    ] as $staff)
                        <div class="bg-white border rounded-xl p-5
                            transition hover:-translate-y-1 hover:shadow-md">
                            <h4 class="font-medium text-gray-900">
                                {{ $staff }}
                            </h4>
                            <p class="text-sm text-gray-600">
                                Sekretariat Jurnal
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>
</x-app-layout>

