@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row align-items-start">

        <!-- KONTEN KIRI -->
        <div class="col-lg-7">

            <h4 class="fw-bold mb-4">Pupuk</h4>

            <p>
                Lahan Pakan BBIB Singosari menggunakan pupuk organik alami yang dihasilkan dari ternak kami sendiri, memberikan hasil yang sangat baik, sehingga pakan untuk ternak di BBIB Singosari 
                selalu tersedia sepanjang tahun. Sekarang anda bisa mendapatkan pupuk organik yang aman dan sehat di BBIB Singosari, alami dari hasil ternak kami sendiri tanpa bahan kimia.
            </p>

            <!-- TABEL DALAM NEGERI -->

            <div style="max-width: 650px;">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Jenis</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Pupuk feses Kambing</td>
                            <td>Per Kg</td>
                            <td>Rp. 500,-</td>
                        </tr>

                        <tr>
                            <td>Pupuk feses Sapi</td>
                            <td>Per Kg</td>
                            <td>Rp. 250,-</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            
            <p>Tarif diatas sesuai dengan: <br>
                <a href="https://drive.google.com/file/d/1sX7G8YUYXbXQBhOQde-ya02HoQnsdshS/view">
                    Peraturan Menteri Keuangan Republik Indonesia No : 39/PMK.05/2019
                </a>
            </p>

            <p>
                <a href="https://drive.google.com/file/d/1lXTjH8TeceRPLq2og1nOxdNIkKzn7D8r/view">
                    Surat Keputusan Kepala Balai Besar Inseminasi Buatan Singosari Nomor : B-01011/HK.160/F2.K/02/2023
                </a>
            </p><br>
            <h5>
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

            <img src="{{ asset('asset/image/22.png') }}" class="img-fluid rounded shadow mb-4" alt="Gambar 1">
        </div>

    </div>
</div>

@endsection