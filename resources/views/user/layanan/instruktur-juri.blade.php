@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row align-items-start">

        <!-- KONTEN KIRI -->
        <div class="col-lg-7">

            <p class="fw-bold mb-4">Bidang Pelayanan</p>

            <p>
                Instruktur bidang manajemen IB dan Juri Kontes
            </p><br>
            <p class="fw-bold mb-4">Bentuk Pelayanan</p>
            <p>Pemgerian materi, pemberian praktek lapangan dan pemberian penilaian</p><br>
            
            <p class="fw-bold mb-4">Biaya / Tarif</p>

            <!-- TABEL DALAM NEGERI -->

            <div style="max-width: 650px;">
                <table class="table table-bordered table-sm align-middle">
                    
                    <tbody>
                        <tr>
                            <td>A</td>
                            <td>Pulau Jawa</td>
                            <td>Per orang/hari</td>
                            <td>750,000 - 1.250,000</td>
                        </tr>

                        <tr>
                            <td>B</td>
                            <td>Luar Pulau Jawa		</td>
                            <td>Per orang/hari</td>
                            <td>1,000,000 - 1,500,000</td>
                        </tr>

                        <tr>
                            <td>C</td>
                            <td>Luar Negeri</td>
                            <td>Per orang/hari</td>
                            <td>2,500,000 - 3,500,000</td>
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

            <img src="{{ asset('asset/image/23.png') }}" class="img-fluid rounded shadow mb-4" alt="Gambar 1">
        </div>

    </div>
</div>

@endsection