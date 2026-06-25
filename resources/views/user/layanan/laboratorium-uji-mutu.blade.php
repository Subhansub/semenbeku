@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row align-items-start">

        <!-- KONTEN KIRI -->
        <div class="col-lg-7">

            <h4 class="fw-bold mb-4">Jenis pengujian</h4>

            <p>
                Derajat keasaman (pH), Motilitas Semen, Konsentrasi Semen (jumlah sel sperma), 
                Livabilias Sel Sperma (Persentasi Hidup Sel Spermatozoa), dan Abnormalitas sel sperma
            </p><br><br>

            <!-- TABEL DALAM NEGERI -->

            <div style="max-width: 650px;">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <p class="fw-bold">Tarif</p>
                    </thead>

                    <tbody>
                        <tr>
                            <td>pH Semen Segar</td>
                            <td>Rp 20.000,-</td>
                        </tr>

                        <tr>
                            <td>Motilitas (Semen Segar, Cair, Beku )</td>
                            <td>Rp 25.000,-</td>
                        </tr>

                        <tr>
                            <td>Konsentrasi (Semen Segar, Cair, Beku )</td>
                            <td>Rp 25.000,-</td>
                        </tr>

                        <tr>
                            <td>Livabilitas (Semen Segar, Cair, Beku )</td>
                            <td>Rp 25.000,-Rp 25.000,-</td>
                        </tr>

                        <tr>
                            <td>Abnormalitas (Semen Segar, Cair, Beku )</td>
                            <td>Rp 25.000,-</td>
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
            <p class="fw-bold">Bentuk Sampel</p>
            <p>
                Semen Segar, Semen Cair, dan Semen Beku
            </p>
            <p class="fw-bold">Waktu pelaksanaan</p>
            <p>
                30 - 60 menit sejak diterimanya permohonan <br> Waktu pelaksanaan : 1 - 5 hari
            </p>


            <img src="{{ asset('asset/image/21.png') }}" class="img-fluid rounded shadow mb-4" alt="Gambar 1">
        </div>

    </div>
</div>

@endsection