@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row align-items-start">

        <!-- KONTEN KIRI -->
        <div class="col-lg-7">

            <h4 class="fw-bold mb-4">Benih dan Pakan Ternak</h4>

            <p>
                BBIB Singosari juga menyediakan benih dan bibit untuk pakan kualitas unggul untuk ternak , bagi peternak yang ingin memberikan 
                pakan terbaik untuk ternaknya dari lahan yang diolah sendiri.  Benih dan Bibit pakan yang kami sediakan adalah:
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
                            <td>Benih Indigofera/td>
                            <td>Per Ons</td>
                            <td>Rp. 35,000<</td>
                        </tr>

                        <tr>
                            <td>Bibit Indigofera</td>
                            <td>Per Pohon</td>
                            <td>Rp. 2,500</td>
                        </tr>

                        <tr>
                            <td>Bibit BD (Brachiaria Decumbens)</td>
                            <td>Per Pols</td>
                            <td>Rp. 100</td>
                        </tr>

                        <tr>
                            <td>Bibit Rumput Gajah/td>
                            <td>Per Stek</td>
                            <td>Rp. 100<</td>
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
            <img src="{{ asset('asset/image/20.png') }}" class="img-fluid rounded shadow mb-4" alt="Gambar 1">
        </div>

    </div>
</div>

@endsection