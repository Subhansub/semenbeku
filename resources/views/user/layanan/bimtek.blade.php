@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row align-items-start">
         <h4 class="fw-bold mb-4">Bimbingan Teknis dilaksanakan dengan Menerapkan Protokol Kesehatan</h4>

        <!-- KONTEN KIRI -->
        <div class="col-lg-6">
            <p>
                Peningkatan mutu genetik ternak harus diikuti dengan peningkatan mutu sumber daya manusia peternakan. 
                Dalam rangka peningkatan Sumber Daya Manusia (SDM) peternakan dan sebagai tindak lanjut Keputusan Direktur 
                Jenderal Peternakan Nomor. 52/OT.210/Kpts/0896 BBIB Singosari menyelenggarakan Bimbingan Teknis yang bertujuan untuk mencetak sumber daya manusia peternakan yang handal dan terampil.
            </p>
            <p>
                Waktu/durasi pelayanan adalah <strong>60 Menit</strong>.
            </p><br>

            <p class="fw-bold">
                Jenis Bimtek dan Magang
            <p>
            <ul>
                <li>Inseminator Sapi/Kerbau</li>
                <li>Inseminator Kambing</li>
                <li>Pemeriksa Kebuntingan (PKB)</li>
                <li>Asisten Teknis Reproduksi (ATR)</li>
                <li>Recording</li>
                <li>Handling Semen Beku</li>
                <li>Potong Kuku</li>
                <li>Bull Master</li>
                <li>Laboran</li>
                <li>Bull Salon</li>
                <li>Manajemen Perkantoran</li>
                <li>Pembuatan Hay dan Silase</li>
            </ul><br>

            <p class="fw-bold">Bentuk Layanan</p>
            <ol>
                <li>Bersifat kelompok</li>
                <ul>
                    <li>Penyampaian teori</li>
                    <li>Praktek RPH</li>
                    <li>Praktek di Laboratorium</li>
                    <li>Pengenalan organ reproduksi ternak</li>
                    <li>Kunjungan Lapang</li>
                    <li>Pelaksanaan per kelompok</li>
                </ul>
                <li>Bersifat Perseorangan</li>
                <ul>
                    <li>Penyampaian teori dan praktek</li>
                </ul>
            </ol>

            <!-- TABEL DALAM NEGERI -->
            <h5 class="fw-bold mt-4 mb-3">Tarif Dalam Negeri</h5>

            <div style="max-width: 650px;">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>Jenis</th>
                            <th>Satuan</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Inseminator Sapi/Kerbau</td>
                            <td>Per Orang</td>
                            <td>Rp. 9.000.000,-</td>
                        </tr>

                        <tr>
                            <td>Pemeriksa Kebuntingan (PKB)</td>
                            <td>Per Orang</td>
                            <td>Rp. 9.000.000,-</td>
                        </tr>

                        <tr>
                            <td>Asisten Teknik Reproduksi(ATR)</td>
                            <td>Per Orang</td>
                            <td>Rp. 9.000.000,-</td>
                        </tr>

                        <tr>
                            <td>Inseminator Kambing/Domba</td>
                            <td>Per Orang</td>
                            <td>Rp. 6.500.000,-</td>
                        </tr>

                        <tr>
                            <td>Magang Profesi Singkat</td>
                            <td>Per Orang</td>
                            <td>Rp. 750.000 - 1.500.000,-</td>
                        </tr>

                        <tr>
                            <td>Magang 5 hari (Magang Profesi/Bimtek)</td>
                            <td>Per Orang</td>
                            <td>Rp. 3.500.000,-</td>
                        </tr>

                        <tr>
                            <td>Magang Perlajar/ Mahasiswa (Prakerin/PKL/Merdeka Belajar)</td>
                            <td>Per Orang</td>
                            <td>Rp. 250.000-600.000,-</td>
                        </tr>

                        <tr>
                            <td>Bimtek Online (2-3 hari)</td>
                            <td>Per Orang</td>
                            <td>Rp. 100.000-500.000,-</td>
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
            <ul>
                <li>Arsdiana D.P.</li>
                <li>Agustina H.</li>
            </ul>

        </div>
        

        <!-- GAMBAR KANAN -->
        <div class="col-lg-6">
            <img src="{{ asset('asset/image/17.png') }}" class="img-fluid rounded shadow" alt="Gambar 2"> <br><br><br>
            <img src="{{ asset('asset/image/18.png') }}" class="img-fluid rounded shadow" alt="Gambar 2"> <br><br>
            <p>Persyaratan Peserta Bimtek (Bersifat Kelompok)</p>
            <ol>
                <li>Pendidikan minimal SMA Kesehatan Hewan</li>
                <li>Membawa surat rekomendasi/ surat penugasan dari Dinas Peternakan/Instansi terkait</li>
                <li>Berbadan sehat ditunjukan dengan surat rekomendasi dokter</li>
                <li>Umur maksimal 30 Tahun (untuk IB), dan 40 tahun (untuk PKB dan ATR)</li>
                <li>Membawa foto kopy sertifikat IB (untuk PKB)</li>
                <li>Membawa foto kopi sertifikat IB dan PKB (untuk ATR)</li>
            </ol>
        

            <!-- TABEL LUAR NEGERI -->
            <h5 class="fw-bold mt-5 mb-3">Tarif Luar Negeri</h5>

            <div style="max-width: 650px;">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>luar Negeri</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Inseminator Sapi/Kerbau</td>
                            <td>Per Orang</td>
                            <td>20,000,000 -40,000,000</td>
                        </tr>

                        <tr>
                            <td>Pemeriksa Kebuntingan (PKB)</td>
                            <td>Per Orang</td>
                            <td>20,000,000 -40,000,000</td>
                        </tr>

                        <tr>
                            <td>Asisten Teknik Reproduksi (ATR)</td>
                            <td>Per Orang</td>
                            <td>20,000,000-40,000,000</td>
                        </tr>

                        <tr>
                            <td>Inseminator Kambing/Domba</td>
                            <td>Per Orang</td>
                            <td>15,000,000-30,000,000</td>
                        </tr>

                        <tr>
                            <td>Magang Singkat</td>
                            <td>Per Orang</td>
                            <td>2,000,000</td>
                        </tr>

                        <tr>
                            <td>Magang 5 hari</td>
                            <td>Per Orang</td>
                            <td>9,000,000</td>
                        </tr>

                        <tr>
                            <td>Bimtek online (3 - 10 hari)</td>
                            <td>Per Orang</td>
                            <td>Min 1.750.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection