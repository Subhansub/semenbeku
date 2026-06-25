@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row align-items-start">

        <!-- KONTEN KIRI -->
        <div class="col-lg-7">

            <h5 class="fw-bold mb-4">Tempat Uji Kompetensi (TUK) BBIB Singosari Memiliki:</h5>
            <ol>
                <li>Fungsi, Tugas, dan Wewenang yang Jelas</li>
                <li>Organisasi yang Profesional</li>
                <li>Sarana dan Perangkat yang Lengkap</li>
                <li>Sistem Manajemen yang Handal</li>
                <li>TUK yang Terverifikasi</li>
            </ol><br>

            <h5 class="fw-bold mb-4">Skema:</h5>
            <ol>
                <li>Inseminator Ruminansia Besar</li>
                <li>Pemeriksa Kebuntingan (PKB) Ruminansia Besar</li>
                <li>Asisten Teknis Reproduksi (ATR) Ruminansia besar</li>
            </ol><br>
            <h5 class="fw-bold mb-4">Biaya  : Rp. 1.000.000,-</h5>

           <p>CP: drh. Dita Retnowulan, M.M (081330429357) <br> Agustina Hendaryanti A.Md (081359231434)</p>
            
            <p>Tarif diatas sesuai dengan: <br>
                <a href="https://drive.google.com/file/d/1sX7G8YUYXbXQBhOQde-ya02HoQnsdshS/view">
                    Peraturan Menteri Keuangan Republik Indonesia No : 39/PMK.05/2019
                </a>
            </p>

            <p>
                <a href="https://drive.google.com/file/d/1lXTjH8TeceRPLq2og1nOxdNIkKzn7D8r/view">
                    Surat Keputusan Kepala Balai Besar Inseminasi Buatan Singosari Nomor : B-01011/HK.160/F2.K/02/2023
                </a>
            </p>

        </div>
        <!-- GAMBAR KANAN -->
        <div class="col-lg-5">

            <img src="{{ asset('asset/image/25.png') }}" class="img-fluid rounded shadow mb-4" alt="Gambar 1">
            
            <br><h5 class="fw-bold mb-4">Alamat :</h5>
            <p>
                Desa Toyomarto RT 02 RW 05 Singosari Malang <br>
                Kotak Pos 08 Malang 65153 <br>
                <a href="https://drive.google.com/file/d/1lXTjH8TeceRPLq2og1nOxdNIkKzn7D8r/view">
                    Email : tuk.bbibsingosari@gmail.com
                </a>
               
            </p>
        </div>

    </div>
</div>

@endsection