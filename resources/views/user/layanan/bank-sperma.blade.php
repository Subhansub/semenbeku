@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row align-items-start">

        <!-- KONTEN KIRI -->
        <div class="col-lg-7">
            <p class="fw-bold">Jasa Penelitian</p>

            <p>
                Produksi Ternak, Nutrisi Ternak, Kualitas Semen, Prosesing Semen, Kesehatan Hewan, Pemuliaan Ternak dan Ekonomi Peternakan
            </p><br>
            
            <p class="fw-bold">Bentuk Pelayanan</p>
            <p>Penyediaan Ruangan, Penyediaan alat dan Penyediaan Tenaga SDM</p>

            <p class="fw-bold">Waktu Pelayanan / Pelaksanaan</p>
            <p>Waktu Pelayanan     : 1 Jam sejak diterimanya permohonan
                <br>Waktu Pelaksanaan : sesuai kesepakatan (maksimal 3 bulan)</p><br>


            <p class="fw-bold">Biaya / Tarif</p>
            <table class="table table-bordered table-sm align-middle">
                <tbody>
                        <tr>
                            <td>A</td>
                            <td>asa Penelitian S1</td>
                            <td>Per Kegiatan</td>
                            <td>250,000</td>
                        </tr>

                        <tr>
                            <td>B</td>
                            <td>Jasa Penelitian pasca sarjana S2</td>
                            <td>Per Kegiatan</td>
                            <td>2.500.000</td>
                        </tr>

                        <tr>
                            <td>C</td>
                            <td>asa Penelitian pasca sarjana S3/program kampus/institusional</td>
                            <td>Per Kegiatan</td>
                            <td>3,500,000</td>
                        </tr>
                    </tbody>
                </table>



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

            <img src="{{ asset('asset/image/27.png') }}" class="img-fluid rounded shadow mb-4" alt="Gambar 1">
            
            </p>
        </div>

    </div>
</div>

@endsection