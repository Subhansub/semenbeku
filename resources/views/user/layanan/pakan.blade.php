@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row align-items-start">

        <!-- KONTEN KIRI -->
        <div class="col-lg-7">

            <h4 class="fw-bold mb-4">Pakan Ternak</h4>

            <p>
                BBIB Singosari memiliki lahan pakan seluas 47,8 Hektar, dengan hasil yang berlimpah telah mencukupi kebutuhan pakan ternak BBIB Singosari. 
                Pakan ternak yang berkualitas asli dari kaki gunung arjuno sekarang bisa dinikmati ternak masyarakat, pakan ternak yang tersedia antara lain:
            </p>

            <!-- TABEL DALAM NEGERI -->

            <div style="max-width: 650px;">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Paket</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Hay	Per</td>
                            <td>Per Kg</td>
                            <td>Rp. 2.500</td>
                        </tr>

                        <tr>
                            <td>Silase Per</td>
                            <td>Per Kg</td>
                            <td>Rp. 1.750</td>
                        </tr>

                        <tr>
                            <td>Umum Hari Kerja (Paket III)</td>
                            <td>Per Kg</td>
                            <td>Rp. 20.000,-</td>
                        </tr>

                        <tr>
                            <td>Rumput Segar</td>
                            <td>Per Kg</td>
                            <td>Rp. 250</td>
                        </tr>

                        <tr>
                            <td>Green Concentrate Indigofera</td>
                            <td>Per Kg</td>
                            <td>Rp. 3.500</td>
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

        </div>
        <!-- GAMBAR KANAN -->
        <div class="col-lg-5">

            <img src="{{ asset('asset/image/19.png') }}" class="img-fluid rounded shadow mb-4" alt="Gambar 1">
        </div>

    </div>
</div>

@endsection