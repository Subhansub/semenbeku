@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row align-items-start">

        <!-- KONTEN KIRI -->
        <div class="col-lg-7">

            <h4 class="fw-bold mb-4">Bentuk dan Durasi Layanan</h4>

            <p>
                Informasi aktivitas Balai Besar Inseminasi Buatan Singosari secara audiovisual 
                dan melihat aktivitas menggunakan kereta Biosecurity.
            </p>

            <p>
                Waktu/durasi pelayanan adalah <strong>60 Menit</strong>.
            </p>

            <!-- TABEL DALAM NEGERI -->
            <h5 class="fw-bold mt-4 mb-3">Dalam Negeri</h5>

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
                            <td>SD, TK dan Play Group (Paket I)</td>
                            <td>Per Orang</td>
                            <td>Rp. 10.000,-</td>
                        </tr>

                        <tr>
                            <td>Siswa SMP dan SMA (Paket II)</td>
                            <td>Per Orang</td>
                            <td>Rp. 15.000,-</td>
                        </tr>

                        <tr>
                            <td>Umum Hari Kerja (Paket III)</td>
                            <td>Per Orang</td>
                            <td>Rp. 20.000,-</td>
                        </tr>

                        <tr>
                            <td>Umum Hari Libur (Paket IV)</td>
                            <td>Per Orang</td>
                            <td>Rp. 30.000,-</td>
                        </tr>

                        <tr>
                            <td>Eduwisata Tour de Jerami (Hari Kerja)</td>
                            <td>Per Orang</td>
                            <td>Rp. 35.000,-</td>
                        </tr>

                        <tr>
                            <td>Eduwisata Tour de Jerami (Hari Libur)</td>
                            <td>Per Orang</td>
                            <td>Rp. 75.000,-</td>
                        </tr>
                    </tbody>
                </table>

                <p>Jumlah minimal 20 orang</p>
            </div>

            <!-- TABEL LUAR NEGERI -->
            <h5 class="fw-bold mt-5 mb-3">Luar Negeri</h5>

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
                            <td>Kunjungan Umum (hari kerja)</td>
                            <td>Per Orang</td>
                            <td>Rp. 30,000,-</td>
                        </tr>

                        <tr>
                            <td>Kunjungan Umum (hari libur)</td>
                            <td>Per Orang</td>
                            <td>Rp. 50,000,-</td>
                        </tr>

                        <tr>
                            <td>Eduwisata Tour de Jerami (hari kerja)</td>
                            <td>Per Orang</td>
                            <td>Rp. 150.000 - 200.000,-</td>
                        </tr>

                        <tr>
                            <td>Eduwisata Tour de Jerami (hari libur)</td>
                            <td>Per Orang</td>
                            <td>Rp. 200.000 - 300.000,-</td>
                        </tr>
                    </tbody>
                </table>

                <p>Jumlah minimal 10 orang</p>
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
            <ul>
                <li>Arsdiana D.P.</li>
                <li>Agustina H.</li>
            </ul>

        </div>
        

        <!-- GAMBAR KANAN -->
        <div class="col-lg-5">

            <img 
                src="{{ asset('asset/image/15.png') }}" 
                class="img-fluid rounded shadow mb-4"
                alt="Gambar 1"
            >

            <img 
                src="{{ asset('asset/image/16.png') }}" 
                class="img-fluid rounded shadow"
                alt="Gambar 2"
            >

        </div>

    </div>
</div>

@endsection