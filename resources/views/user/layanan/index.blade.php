@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">

    <!-- JUDUL -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">Semua Layanan BBIB Singosari</h1>
        <p class="text-muted">
            BBIB Singosari menyediakan berbagai layanan unggulan di bidang peternakan dan inseminasi buatan.
        </p>
    </div>

    @php
        $layanan = [
            [
                'slug' => 'pakan-benih',
                'nama' => 'Benih dan Pakan Ternak',
                'gambar' => '20.png'
            ],
            [
                'slug' => 'penjualan-semen-beku',
                'nama' => 'Pupuk',
                'gambar' => '22.png'
            ],
            [
                'slug' => 'laboratorium-uji-mutu',
                'nama' => 'laboratorium uji mutu',
                'gambar' => '21.png'
            ],
            [
                'slug' => 'instruktur-juri',
                'nama' => 'Instruktur dan Juri Kontes Ternak',
                'gambar' => '23.png'
            ],
            [
                'slug' => 'sewa-aset',
                'nama' => 'Sewa Aset dan Gedung',
                'gambar' => '24.png'
            ],
            [
                'slug' => 'tuk',
                'nama' => 'Tempat Uji Kompetensi (TUK)',
                'gambar' => '25.png'
            ],
            [
                'slug' => 'jasa-teknis',
                'nama' => 'Jasa Teknis Lapangan',
                'gambar' => '26.png'
            ],
            [
                'slug' => 'bank-sperma',
                'nama' => 'Penelitian',
                'gambar' => '27.png'
            ],
            [
                'slug' => 'konsultasi',
                'nama' => 'Layanan Konsultasi Peternakan',
                'gambar' => '28.png'
            ],
        ];
    @endphp

    <!-- CARD LAYANAN -->
    <div class="row g-4">

        @foreach($layanan as $item)

        <div class="col-lg-4 col-md-6">

            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">

                <!-- GAMBAR -->
                <img 
                    src="{{ asset('asset/image/' . $item['gambar']) }}"
                    class="card-img-top"
                    alt="{{ $item['nama'] }}"
                    style="height: 230px; object-fit: cover;"
                >

                <!-- BODY -->
                <div class="card-body d-flex flex-column">

                    <h5 class="fw-bold mb-3">
                        {{ $item['nama'] }}
                    </h5>

                    <a 
                        href="{{ route('layanan.show', $item['slug']) }}"
                        class="btn btn-success mt-auto"
                    >
                        Selengkapnya
                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection