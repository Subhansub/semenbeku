<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Pemesanan Semen Beku Unggul dari Balai Besar Inseminasi Buatan (BBIB) Singosari - Peningkatan Mutu Genetik Ternak Indonesia">
    <title>Semen Beku BBIB Singosari</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
         rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel= "stylesheet" href= "{{ asset('asset/css/style.css') }}">

</head>

<body class="@yield('body-class')">

{{-- navbar --}}

@include('user.layouts.navbar')

{{-- navbar --}}

@yield('content')

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-logo-text">BBIB Singosari</div>
                <div style="font-size:0.78rem; color:rgba(255,255,255,0.45); margin-bottom:14px; letter-spacing:0.5px; text-transform:uppercase;">
                    Kementerian Pertanian Republik Indonesia
                </div>
                <p class="footer-about">
                    Balai Besar Inseminasi Buatan Singosari berkomitmen meningkatkan mutu genetik ternak nasional melalui produksi dan distribusi semen beku berkualitas tinggi ke seluruh penjuru Indonesia.
                </p>
                <div class="footer-sosmed">
                    <a class="sosmed-btn" href="https://web.facebook.com/balaibesarinseminasibuatan/" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a class="sosmed-btn" href="https://www.instagram.com/bbib_singosari/" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a class="sosmed-btn" href="https://www.youtube.com/@bbib.singosari" title="YouTube"><i class="bi bi-youtube"></i></a>
                    <a class="sosmed-btn" href="https://www.tiktok.com/@lambeternak.bbibs" title="Tiktok"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 offset-lg-1">
                <h5 class="footer-heading">Hubungin kami</h5>
                <ul class="footer-links">
                    <li class="d-flex align-items-center mb-2">
                        <i class="bi bi-telephone-fill me-2 text-success"></i>
                        <span>Telp. (+62341) 458359, 458474, 454331</span>
                    </li>
                    <li class="d-flex align-items-center mb-2">
                        <i class="bi bi-printer-fill me-2 text-warning"></i>
                        <span>Fax : (+62341) 458359</span>
                    </li><li class="d-flex align-items-center mb-2">
                    <i class="bi bi-envelope-fill me-2 text-info"></i>
                        <span>bbibsingosari@pertanian.go.id</span>
                    </li>
                    <li class="d-flex align-items-center mb-2">
                        <i class="bi bi-whatsapp me-2 text-success"></i>
                        <span>Layanan : +6281358882282</span>
                    </li>
                    <li class="d-flex align-items-center mb-2">
                        <i class="bi bi-exclamation-circle-fill me-2 text-danger"></i>
                        <span>Pengaduan : +6285895679267</span>
                    </li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h4 class="footer-heading">Alamat Kantor</h4>
                <p style="font-size:0.86rem; line-height:1.7; color:rgba(255,255,255,0.6)">
                    <i class="bi bi-geo-alt-fill me-1 text-danger"></i>Jl. BBIB, Ngujung, Toyomarto, Kec. Singosari, Kabupaten Malang, Jawa Timur 65153
                </p>
                <div class="map-responsive">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.5487254477102!2d112.64572079999999!3d-7.837491!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd62aceb3ce8113%3A0x8ee83197c4c6beb!2sBBIB%20Singosari%20-%20Balai%20Besar%20Inseminasi%20Buatan%20Singosari!5e0!3m2!1sid!2sid!4v1777623418434!5m2!1sid!2sid">
                    </iframe>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 BBIB Singosari - Kementerian Pertanian RI. Hak cipta dilindungi.</p>
            <div class="d-flex gap-3">
                <a href="#">Kebijakan Privasi</a>
                <a href="#">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>

<!-- ========================= -->
<!-- MODAL TRACKING -->
<!-- ========================= -->
<div class="modal fade" id="modalTracking" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4">

            <h5 class="mb-3">Cek Status Pesanan</h5>

            <input type="text" id="trackingInput"
                   class="form-control mb-3"
                   placeholder="Masukkan kode tracking">

            <button class="btn btn-primary w-100" onclick="cekTracking()">
                Lacak Sekarang
            </button>

            <div id="trackingResult" class="mt-3"></div>

        </div>
    </div>
</div>

<script>
function cekTracking() {
    let code = document.getElementById('trackingInput').value;

    if (!code) {
        document.getElementById('trackingResult').innerHTML =
            `<div class="alert alert-warning mt-2">Masukkan kode tracking</div>`;
        return;
    }

    fetch('/tracking-api/' + code)
        .then(res => res.json())
        .then(data => {

            if (data.success) {
                document.getElementById('trackingResult').innerHTML =
                    `<div class="alert alert-success mt-2">
                        Status: <b>${data.status}</b><br>
                        Kode: ${data.code}
                    </div>`;
            } else {
                document.getElementById('trackingResult').innerHTML =
                    `<div class="alert alert-danger mt-2">
                        Kode tracking tidak ditemukan
                    </div>`;
            }

        });
}
</script>

@if(session('tracking_code'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    let modal = new bootstrap.Modal(document.getElementById('modalTracking'));
    modal.show();

    document.getElementById('trackingInput').value =
        "{{ session('tracking_code') }}";
});
</script>
@endif

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>