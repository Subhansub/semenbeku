@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row align-items-start">

        <!-- KONTEN KIRI -->
        <div class="col-lg-7">

            <h5 class="fw-bold mb-4">Bentuk Pelayanan</h5>

            <p>
                Penyewaan Ruangan/ Gedung serta sarana dan Prasarana Lainnya
            </p><br>
            <p class="fw-bold mb-4">Jenis Sarana dan Prasarana yang Disewakan Beserta Biaya</p>

            <!-- TABEL DALAM NEGERI -->

            <div style="max-width: 650px;">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Fasilitas</th>
                            <th>Biaya</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Gedung Auditorium</td>
                            <td>Rp. 1.500.000- Rp. 5.000.000,-/paket/hari.</td>
                            <td>(Kapasitas 200 orang) <br> Sudah termasuk biaya kebersihan, listrik, AC, Sound System dan LCD</td>
                        </tr>

                        <tr>
                            <td>Gedung Workshop</td>
                            <td>Rp. 800.000- Rp. 3.000.000/hari</td>
                            <td>(Kapasitas 75 orang) Sudah termasuk biaya kebersihan, listrik, AC, Sound System dan LCD</td>
                        </tr>

                        <tr>
                            <td>Kamar asrama I</td>
                            <td>Rp. 25.000/orang/hari</td>
                            <td>(Kapasitas 3-4 orang/kamar)</td>
                        </tr>

                        <tr>
                            <td>Kamar asrama I (Mahasiswa)</td>
                            <td>Rp. 7.500/orang/hari</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>Kamar asrama I (Transit)</td>
                            <td>Rp. 10.000/orang/hari</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>Ruang Makan</td>
                            <td>Rp.75.000/hari</td>
                            <td>(Kapasitas 32 orang)</td>
                        </tr>

                        <tr>
                            <td>Guest House</td>
                            <td>Rp. 500.000/hari</td>
                            <td>(Kapasitas 2 orang/kamar)</td>
                        </tr>

                        <tr>
                            <td>Guest House (Transit)</td>
                            <td>Rp. 250.000/hari</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>Kandang Karantina</td>
                            <td>Rp. 40.000/ekor/hari</td>
                            <td>(kapasitas minimal 10 ekor)</td>
                        </tr>

                        <tr>
                            <td>Gedung Kantin</td>
                            <td>Rp. 335.000/bulan</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>Gedung Kantin</td>
                            <td>Rp. 100.000/bulan</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>Pendopo	</td>
                            <td>Rp. 25.000/kegiatan</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>Gedung tipe E</td>
                            <td>Rp. 5.000.000/Tahun</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>Bus (Roda 6)</td>
                            <td>Rp. 1.000.000/ Hari</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>Minibus</td>
                            <td>Rp. 750.000/ Hari</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>Meja/ Kursi</td>
                            <td>Rp. 5.000/ Perbuah/kegiatan</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>LCD + Laptop</td>
                            <td>Rp. 250.000/ Perbuah/kegiatan</td>
                            <td></td>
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

            <img src="{{ asset('asset/image/24.png') }}" class="img-fluid rounded shadow mb-4" alt="Gambar 1">
            <br><br><p class="fw-bold mb-4">Waktu Pelayanan/ Pelaksanaan</p>
            <p>Waktu Pelayanan : 1 jam sejak diterimanya permohonan
            <br> Waktu Pelaksanaan : Sesuai kesepakatan</p>
        </div>

    </div>
</div>

@endsection