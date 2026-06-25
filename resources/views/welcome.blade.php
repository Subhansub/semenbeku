@extends('user.layouts.layouts')

@section('content')

<!-- HERO SECTION -->
<section id="hero">
    <div class="container">
        <div class="row align-items-center" style="min-height: 80vh; padding-top: 45px;">
            <div class="col-lg-7 hero-content">
                <div class="hero-badge">
                    <i class="bi bi-patch-check-fill me-1"></i> Bersertifikat SNI & ISO 9001:2015
                </div>
                <h2 class="hero-title">Setetes Mani,<br><span>Sejuta Harapan</span><br>Peternak Indonesia</h2>
                    <p class="hero-subtitle">Semen Beku Unggul dari Balai Besar Inseminasi Buatan Singosari meningkatkan produktivitas dan mutu genetik ternak nasional sejak 1975.</p>
                
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Bangsa Ternak</div>
                    </div>
                    <div class="hero-divider"></div>
                    <div class="stat-item">
                        <div class="stat-number">2M+</div>
                        <div class="stat-label">Dosis/Tahun</div>
                    </div>
                    <div class="hero-divider"></div>
                    <div class="stat-item">
                        <div class="stat-number">34</div>
                        <div class="stat-label">Provinsi Distribusi</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <img src="/asset/image/4.png" alt="Hero Image" class="img-fluid hero-img">
            </div>
        </div>
    </div>
</section>

<!-- STATS CARDS -->
<section id="stats-cards">
    <div class="container">
        <div class="row g-3">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-card-icon icon-merah">🐄</div>
                    <div class="stat-card-info">
                        <h5>Sapi Potong</h5>
                        <p>Limousin, Simmental, BX</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-card-icon icon-hijau">🐃</div>
                    <div class="stat-card-info">
                        <h5>Sapi Perah</h5>
                        <p>FH, Jersey, Brahman</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-card-icon icon-oranye">🐐</div>
                    <div class="stat-card-info">
                        <h5>Kambing & Domba</h5>
                        <p>Boer, Sapera, Merino</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-card-icon icon-biru">🚚</div>
                    <div class="stat-card-info">
                        <h5>Pengiriman</h5>
                        <p>Seluruh Indonesia</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG / PROFIL BBIB -->
<section id="tentang">
    <div class="container">
        <div class="text-center mb-5 w-100">
            <h2 style="color: var(--merah); font-weight: 600;">
                SELAMAT DATANG DI BBIB SINGOSARI
            </h2>
            <p style="font-size: 1.1rem; color: #555; margin-bottom: 0;">
                Mengenal Lebih Dekat Balai Besar Inseminasi Buatan Singosari
            </p>
        </div>
        <div class="row align-items-center g-3">
            <div class="col-lg-6">
                <div class="tentang-img-wrap">
                    <div class="ratio ratio-16x9">
                        <iframe 
                            src="https://www.youtube.com/embed/XHZXCSeTlj0"
                            title="YouTube video"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="stripe"></div>
                    <span class="tagline-label">Profil BBIB Singosari Malang</span>
                </div>
                <p class="tentang-desc">
                    BBIB Singosari sebagai Badan Layanan Umum yang memiliki tugas utama melakukan produksi, distribusi, pemasaran dan pemantauan mutu semen ternak unggul, dan mengembangkan Inseminasi Buatan, 
                    memiliki berbagai layanan untuk memenuhi kebutuhan masyarakat. Dengan pengalaman lebih dari dua puluh delapan tahun BBIB Singosari telah memproduksi semen beku dari bangsa sapi (Limousin, Simental, 
                    Aberdeen Angus, Brangus, Brahman, Ongole, Madura, Bali, Friesien Holstein dan Wagyu) dan bangsa kambing (Peranakan Ettawa, Boer, Saanen dan Senduro).
                </p>
                <a href="#kontak" class="btn btn-danger px-4 py-2 rounded-3 fw-semibold">
                    <i class="bi bi-telephone-fill me-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

<!-- KATALOG PRODUK -->
<section id="katalog">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">
                <i class="bi bi-collection-fill me-1"></i>Katalog Produk
            </div>
            <h2 class="section-title">
                Semen Beku <span>Berkualitas Tinggi</span>
            </h2>
            <p class="section-desc">
                Diproduksi dari pejantan unggul bermutu genetik tinggi,
                diuji ketat sesuai standar nasional dan internasional.
            </p>
        </div>

        {{--<!-- FILTER -->
        <div class="filter-pills">
            <button class="pill active" data-filter="semua">Semua</button>
            <button class="pill" data-filter="sapi-potong">Sapi</button>
            <button class="pill" data-filter="kambing">Kambing</button>
            <button class="pill" data-filter="kerbau">Kerbau</button>
        </div>--}}

        <!-- PRODUK -->
        <div class="row" id="produkGrid">
            @foreach($products as $product)
            <div class="col-lg-4 col-md-6 produk-item" data-kategori="{{ $product->category->slug ?? '' }}">

                <div class="produk-card">
                    <!-- GAMBAR -->
                    <div class="produk-img-wrap">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    </div>

                    <div class="produk-body">
                        <!-- KATEGORI -->
                        <div class="produk-jenis"> {{ $product->category->name ?? '-' }}
                        </div>

                        <!-- NAMA -->
                        <h4 class="produk-nama"> {{ $product->name }}</h4>

                        <!-- DESKRIPSI -->
                        <p class="produk-desc"> {{ $product->description }} </p>

                        <!-- STOK -->
                        <div class="produk-meta"> <span>Stok: {{ $product->stock }}</span>
                        </div>

                        <!-- HARGA -->
                        <div class="d-flex align-items-end gap-1 mt-auto">
                            <div class="fw-bold text-danger fs-5"> Rp {{ number_format($product->price) }}
                            </div>
                            <small class="text-muted"> /dosis</small>
                        </div>

                        <!-- FOOTER -->
                        <div class="produk-footer d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-2 align-items-center">
                                <form action="{{ route('cart.add') }}" method="POST" class="d-flex gap-2 align-items-center">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <!-- BUTTON -->
                                    @if($product->stock <= 0)
                                        <button class="btn btn-danger w-100" disabled>
                                            Stok Habis
                                        </button>
                                        @else
                                        <div>
                                            <label class="form-label">
                                                Jumlah
                                            </label>
                                            <input type="number" name="quantity" class="form-control" min="1" max="{{ $product->stock }}" value="1" required>
                                            <small class="text-muted">Stok tersedia: {{ $product->stock }}</small>
                                        </div>
                                        <button type="submit" class="btn btn-danger w-90"><i class="bi bi-bag-check"></i>Beli</button>
                                    @endif
                                </form>
                                <!-- KERANJANG -->
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="btn btn-outline-danger rounded-circle">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- BUTTON LIHAT SEMUA -->
        <div class="text-center mt-4">
            <a href="{{ route('katalog') }}" class="btn btn-outline-danger rounded-pill px-4">
                Lihat Semua Produk
            </a>
        </div>
    </div>
</section>

<!--Info ternak  -->
<section id="fasilitas" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">INFO TERNAK</h2>
            <p class="text-muted">
                Berisi berbagai artikel dan pengetahuan seputar dunia peternakan, mulai dari kesehatan ternak, reproduksi, pakan, <br> 
                hingga teknologi peternakan modern yang dapat menambah wawasan dan mendukung pengembangan sektor peternakan.
            </p>
        </div>

        <div class="row g-4">
            <!-- Penjualan Semen Beku -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="asset/image/6.png" class="card-img-top" alt="Penjualan Semen Beku" style="height:220px; object-fit:cover;">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">Evaluasi Kualitas Semen</h6>
                        <p class="card-text text-muted">
                            Oleh : Muhammad Tegar Kusmahidayat K.
                        </p>
                            <a href="{{ route('fasilitas.show', 'evaluasi') }}"  class="btn-selengkapnya">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Bimbingan Teknis -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="asset/image/7.png"
                         class="card-img-top"
                         alt="Bimbingan Teknis"
                         style="height:220px; object-fit:cover;">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">Pengaruh Cuaca Terhadap Kesehatan Sapi Ternak</h6>
                        <p class="card-text text-muted">
                            Oleh: drh Yayuk Kholifah
                        </p>
                            <a href="{{ route('fasilitas.show', 'pengaruh') }}"  class="btn-selengkapnya">Selengkapnya <i class="bi bi-arrow-right"></i></a>


                    </div>
                </div>
            </div>

            <!-- Eduwisata -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="asset/image/8.png"
                         class="card-img-top"
                         alt="Eduwisata Peternakan"
                         style="height:220px; object-fit:cover;">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">Danpak Heatstress Terhadap ternak</h6>
                        <p class="card-text text-muted">
                            Oleh: Muhammad Tegar K.K.
                        </p>
                            <a href="{{ route('fasilitas.show', 'danpak') }}"  class="btn-selengkapnya">Selengkapnya <i class="bi bi-arrow-right"></i></a>

                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('fasilitas.index') }}" class="btn btn-outline-danger px-4 py-2 rounded-pill fw-semibold">
                Lihat Semua
            </a>
        </div>
    </div>
</section>

<!-- Layanan -->
<section id="berita">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">LAYANAN TERBAIK KAMI</h2>
            <p class="section-desc">BBIB Singosari mempunyai layanan terbaik untuk memenuhi kebutuhan anda</p>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="berita-card">
                    <div class="berita-img">
                        <img src="asset/image/15.png" alt="Berita 1" onerror="this.parentElement.innerHTML='📰'">
                    </div>
                    <div class="berita-body">
                        <div class="berita-tanggal"><i class="bi bi-calendar3"></i> 15 Juni 2025</div>
                        <h5 class="berita-judul">Wisata Peternakan</h5>
                        <a href="{{ route('eduwisata') }}" class="btn-selengkapnya">Selengkapnya</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="berita-card">
                    <div class="berita-img">
                        <img src="asset/image/17.png" alt="Berita 2" onerror="this.parentElement.innerHTML='📰'">
                    </div>
                    <div class="berita-body">
                        <div class="berita-tanggal"><i class="bi bi-calendar3"></i> 2 Juni 2025</div>
                        <h5 class="berita-judul">Bimbingan Teknis</h5>
                        <a href="{{ route('bimtek') }}" class="btn-selengkapnya">Selengkapnya</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="berita-card">
                    <div class="berita-img">
                        <img src="asset/image/19.png" alt="Berita 3" onerror="this.parentElement.innerHTML='📰'">
                    </div>
                    <div class="berita-body">
                        <div class="berita-tanggal"><i class="bi bi-calendar3"></i> 20 Mei 2025</div>
                        <h5 class="berita-judul">Pakan Ternak</h5>
                        <a href="{{ route('pakan') }}" class="btn-selengkapnya">Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('layanan.index') }}" class="btn btn-outline-danger px-4 py-2 rounded-pill fw-semibold">
                <i></i>Semua Layanan
            </a>
        </div>
    </div>
</section>

<!-- Toast Notifikasi -->
@if(session('success'))
<div class="toast-container position-fixed bottom-0 end-0 p-3">

    <div id="toastSuccess"
         class="toast align-items-center text-bg-success border-0"
         role="alert">

        <div class="d-flex">

            <div class="toast-body fw-semibold">
                <i class="bi bi-check-circle-fill me-2"></i>

                {{ session('success') }}
            </div>

            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast">
            </button>

        </div>
    </div>
</div>
@endif

<!-- Back to Top -->
<button id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Kembali ke atas">
    <i class="bi bi-arrow-up"></i>
</button>

@if(session('success'))
<script>

document.addEventListener('DOMContentLoaded', function () {

    const toastEl = document.getElementById('toastSuccess');

    if (toastEl) {

        const toast = new bootstrap.Toast(toastEl, {
            delay: 2000 // 2 detik
        });

        toast.show();
    }

});

</script>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {

    /* FILTER KATALOG */
    document.querySelectorAll('.pill').forEach(pill => {
        pill.addEventListener('click', function () {
            document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;

            document.querySelectorAll('.produk-item').forEach(item => {
                if (filter === 'semua' || item.dataset.kategori === filter) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    /* MODAL PEMESANAN */
    window.bukaModalPesan = function(namaProduk) {
        const el = document.getElementById('namaProdukModal');
        if (el) el.textContent = namaProduk;

        const modalEl = document.getElementById('modalPesan');
        if (modalEl) {
            const modal = new bootstrap.Modal(modalEl);
            modal.show();
        }
    }

    /* KIRIM WHATSAPP */
    window.kirimWA = function() {
        const nama = document.getElementById('modalNama')?.value.trim();
        const wa = document.getElementById('modalWA')?.value.trim();
        const dosis = document.getElementById('modalDosis')?.value.trim();
        const produk = document.getElementById('namaProdukModal')?.textContent;

        if (!nama || !wa) {
            alert('Harap isi nama dan nomor WhatsApp terlebih dahulu.');
            return;
        }

        const pesan = `Halo BBIB Singosari, saya ${nama} ingin memesan *${produk}* sebanyak *${dosis || '?'} dosis*. Mohon informasi lebih lanjut.`;

        // 🔥 perbaikan nomor WA (pakai 62, bukan 0)
        const url = `https://wa.me/6282340179012?text=${encodeURIComponent(pesan)}`;

        window.open(url, '_blank');
    }

    /* FORM SUBMISSION */
    const form = document.getElementById('formPemesanan');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!this.checkValidity()) {
                this.classList.add('was-validated');
                return;
            }

            const toastEl = document.getElementById('toastSukses');
            if (toastEl) {
                const toast = new bootstrap.Toast(toastEl);
                toast.show();
            }

            this.reset();
            this.classList.remove('was-validated');
        });
    }

    /* ================= ANIMASI SCROLL ================= */
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.produk-card, .berita-card, .step-item, .stat-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });

    });




    document
    .querySelectorAll('input[name="quantity"]')
    .forEach(input => {

        input.addEventListener('input', function () {

            let max = parseInt(this.max);

            if (parseInt(this.value) > max) {

                this.value = max;

                alert('Jumlah melebihi stok tersedia');
            }

        });

    });
</script>
@endsection
