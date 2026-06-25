@extends('user.layouts.layouts')
@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">

    <h1 class="fw-bold text-center mb-4">
        INFO TERNAK
    </h1>

    <p class="text-center text-muted mb-5">
        Berisi berbagai artikel dan pengetahuan seputar dunia peternakan, mulai dari kesehatan ternak, reproduksi, pakan,
        hingga <br> teknologi peternakan modern yang dapat menambah wawasan dan mendukung pengembangan sektor peternakan.
    </p>

    @php

        $fasilitas = [

            [
                'slug' => 'ebv',
                'gambar' => '9.png',
                'nama' => 'MENGENAL ESTIMATED BREEDING VALUE (EBV) SEBAGAI SALAH SATU DASAR SELEKSI PADA SAPI',
                'deskripsi' => 'Peternakan salah satu sektor penting di Indonesia. Saat ini banyak program yang digelontorkan oleh pemerintah untuk meningkatkan kualitas dan kuantitas peternakan di Indonesia te...'
            ],

            [
                'slug' => 'sapi-mastitis',
                'gambar' => '10.png',
                'nama' => 'LAKUKAN 7 HAL INI AGAR SAPI ANDA TERHINDAR DARI MASTITIS',
                'deskripsi' => 'Inflamasi pada ambing (mastitis) adalah penyakit yang lebih sering terjadi pada sapi perah dibandingkan dengan sapi potong. Berbagai bakteri dapat ...'
            ],

            [
                'slug' => 'persilangan-sapi',
                'gambar' => '11.png',
                'nama' => 'Adipositas, Lipognesis dan Komposisi Asam Lemak pada Jaringan Adiposa Subkutan dan Intramuskular pada Persilangan Sapi Brahman dan Angus',
                'deskripsi' => 'Oleh : Muhammad Tegar K.K. S.Pt., M.Pt Pengawas Bibit Ternak Pertama Pendahuluan Telah b...'
            ],

            [
                'slug' => 'Milk-Fever-Pada-Sapi',
                'gambar' => '12.png',
                'nama' => 'Faktor Pendukung Terjadinya Milk Fever Pada Sapi',
                'deskripsi' => '(Oleh : Pejabat Fungsional Medik veteriner Pertama : drh. Yayuk Kholifah) Penyakit Milk Fever Juga sering disebut parturient paresis, sering terjadi teru...'
            ],

            [
                'slug' => 'semen',
                'gambar' => '13.png',
                'nama' => 'KRIOPRESERVASI SEMEN',
                'deskripsi' => 'Kriopreservasi semen merupakan proses penurunan suhu, dehidrasi sel, pembekuan, penyimpanan dan kemudian pencairan kembali. Kriopreserasi semen memegang peranan penting dalam pelak...'
            ],

            [
                'slug' => 'mengenal-heritabilitas',
                'gambar' => '14.png',
                'nama' => 'MENGENAL HERITABILITAS',
                'deskripsi' => 'Oleh : Muhammad Tegar Kusmahidayat Konenda S.Pt. Pengawas Bibit Ternak Ahli Pertama ...'
            ],


        ];

    @endphp


    @foreach($fasilitas as $item)

        <div class="row align-items-center mb-4 p-3 shadow-sm rounded bg-white">

            <!-- GAMBAR -->
            <div class="col-md-4 mb-3 mb-md-0">

                <img src="{{ asset('asset/image/' . $item['gambar']) }}"
                     class="img-fluid rounded"
                     style="height:220px; width:100%; object-fit:cover;"
                     alt="{{ $item['nama'] }}">

            </div>

            <!-- TEKS -->
            <div class="col-md-8">

                <h5 class="fw-bold mb-3">
                    {{ $item['nama'] }}
                </h5>

                <p class="text-muted mb-3">
                    {{ $item['deskripsi'] }}
                </p>

                <a href="{{ route('fasilitas.show', $item['slug']) }}"
                   class="btn btn-success btn-sm px-4">
                    Lihat Detail
                </a>

            </div>

        </div>

    @endforeach

</div>

@endsection