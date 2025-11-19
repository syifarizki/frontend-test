<section class="flex justify-center mt-12 px-6">
    <div class="max-w-6xl w-full flex justify-center">

        <div class="w-full md:w-[80%]">

           <div class="flex items-center justify-between mb-4">
    <h2 class="text-lg font-semibold">
        Berita <span class="text-red-600">Terkini</span>
    </h2>

    <a href="#" class="text-sm text-gray-500 font-medium flex items-center gap-1">
        <span class="hidden md:inline">Lihat berita lainnya</span>

        <svg class="text-red-600" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
            viewBox="0 0 24 24">
            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                stroke-width="1.5"
                d="M4.5 12h15m0 0l-5.625-6m5.625 6l-5.625 6" />
        </svg>
    </a>
</div>


            @php
                $berita = [
                    [
                        'img' => 'news1.jpg',
                        'tanggal' => '12 Juli 2020',
                        'judul' => 'Hari Kemerdekaan 17 Agustus: Upacara Digelar Minimalis, Ini Simulasinya',
                        'deskripsi' => 'Istana Kepresidenan menggelar latihan penaikan bendera merah putih untuk HUT ke-75 RI dengan petugas minimalis.'
                    ],
                    [
                        'img' => 'news2.jpg',
                        'tanggal' => '12 Juli 2020',
                        'judul' => 'Merah Putih di Puncak Dunia, 2 Srikandi Indonesia Tuntaskan Ekspedisi 7 ...',
                        'deskripsi' => 'Tim The Women of Indonesias Seven Summits Expedition Mahitala Unpar (WISSEMU) berhasil mengibarkan bendera Merah Putih di puncak...'
                    ],
                    [
                        'img' => 'news3.jpg',
                        'tanggal' => '12 Juli 2020',
                        'judul' => 'HUT Kemerdekaan RI ke-75, Masyarakat Diminta Hentikan Aktivitas Sejenak',
                        'deskripsi' => 'Catat tanggalnya, 17 Agustus 2020 Pukul 10.17--10.20 WIB, waktunya menghentikan aktivitas sejenak.'
                    ]
                ];
            @endphp

            <div class="grid gap-6 md:grid-cols-3">
                @foreach($berita as $item)
                <div class="bg-white rounded-md overflow-hidden shadow">
                    <img src="/img/{{ $item['img'] }}" class="w-full h-40 object-cover">

                    <div class="p-4">
                        <p class="text-xs text-gray-500 mb-1">{{ $item['tanggal'] }}</p>

                        <h3 class="font-bold text-md leading-snug">
                            {{ $item['judul'] }}
                        </h3>

                        <p class="text-sm text-gray-600 mt-2">
                            {{ $item['deskripsi'] }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>

        </div>

    </div>
</section>
