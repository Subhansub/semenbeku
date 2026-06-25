@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row align-items-start">

        <!-- KONTEN KIRI -->
        <div class="col-lg-7">
            <p class="fw-bold">Lokasi Video Foto Komersial</p>

            <p>
                Lokasi BBIB Singosari berada di kaki gunung arjuno, dengan ketinggian antara 800-1200 mdpl memiliki pemandangan yang sangat menarik, 
                mudah dijangkau, dengan udara yang sangat sejuk. Terdapat banyak spot-spot yang menarik sangat cocok untuk kebutuhan foto ataupun video yang artistik dan alami.
            </p>
            <ul>
                <li>Durasi Per 6 Jam Rp 250.000,-</li>
            </ul><br>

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
            
                Hubungin:
            </h5><br>
            <ol>
                <li>Arsdiana D.P.</li>
                <li>Agustina</li>
            </ol>
             <a href="https://api.whatsapp.com/send?phone=6285895695646&text=Marketing_BBIBS" target="_blank" class="text-decoration-none">
                <i class="bi bi-whatsapp text-success"></i>layanan
            </a>
            

        </div>
        <!-- GAMBAR KANAN -->
        <div class="col-lg-5">

            <img src="{{ asset('asset/image/28.png') }}" class="img-fluid rounded shadow mb-4" alt="Gambar 1">
            
            </p>
        </div>

    </div>
</div>

@endsection