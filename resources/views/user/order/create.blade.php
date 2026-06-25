@extends('user.layouts.layouts')

@section('content')

<section class="py-5 mt-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="kontak-form-card shadow-sm rounded-4 p-4 bg-white">
                    {{-- HEADER --}}
                    <div class="mb-4">
                        <h4 style="font-family:'Playfair Display',serif;" class="fw-bold mb-2">
                            <i class="bi bi-file-earmark-text text-danger me-2"></i>
                            Formulir Pemesanan Semen Beku
                        </h4>
                        <p class="text-muted mb-0">
                            Lengkapi data pemesanan dan pengiriman
                        </p>
                    </div>

                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    {{-- FORM --}}
                    <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-4">
                            {{-- NAMA --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Nama Lengkap *
                                </label>
                                <input type="text" name="nama" class="form-control rounded-3" required>
                            </div>

                            {{-- TELEPON --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    No. Telepon *
                                </label>
                                <input type="tel" name="telepon" class="form-control rounded-3" required>
                            </div>

                            {{-- EMAIL --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Email
                                </label>
                                <input type="email" name="email" class="form-control rounded-3">
                            </div>

                            {{-- INSTANSI --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Instansi
                                </label>
                                <input type="text" name="instansi" class="form-control rounded-3">
                            </div>

                            {{-- PRODUK --}}
                            <div class="col-md-6">\
                                <label class="form-label fw-semibold">
                                    Produk *
                                </label>
                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                <input type="text" class="form-control rounded-3" value="{{ $product->name }}" readonly>
                            </div>

                            {{-- JUMLAH --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Jumlah *
                                </label>
                                <input type="number" name="quantity" class="form-control rounded-3" min="1" required>
                            </div>

                            {{-- KURIR --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Kurir *
                                </label>
                                <select name="courier" class="form-control rounded-3" required>
                                    <option value="">
                                        -- Pilih Kurir --
                                    </option>

                                    <option value="JNE">
                                        JNE
                                    </option>

                                    <option value="J&T">
                                        J&T
                                    </option>

                                    <option value="SiCepat">
                                        SiCepat
                                    </option>

                                </select>

                            </div>

                            {{-- LAYANAN --}}
                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Layanan Pengiriman *
                                </label>

                                <select name="service" class="form-control rounded-3" required>
                                    <option value="">
                                        -- Pilih Layanan --
                                    </option>

                                    <option value="REG">
                                        REG
                                    </option>

                                    <option value="Express">
                                        Express
                                    </option>

                                    <option value="Same Day">
                                        Same Day
                                    </option>
                                </select>

                            </div>

                            {{-- METODE PEMBAYARAN --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Metode Pembayaran *
                                </label>
                                <select name="payment_method" class="form-control rounded-3" required>
                                    <option value="">
                                        -- Pilih Metode Pembayaran --
                                    </option>

                                    <option value="transfer_bank">
                                        Transfer Bank
                                    </option>

                                    <option value="ewallet">
                                        E-Wallet
                                    </option>

                                    <option value="cod">
                                        COD
                                    </option>
                                </select>
                            </div>

                            {{-- BUKTI PEMBAYARAN --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Bukti Pembayaran
                                </label>
                                <input type="file" name="payment_proof" class="form-control rounded-3">
                            </div>

                            {{-- ALAMAT --}}
                            <div class="col-12 mt-2">
                                <h5 class="fw-bold">
                                    Alamat Pengiriman
                                </h5>
                            </div>

                            {{-- ALAMAT LENGKAP --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Alamat Lengkap *
                                </label>
                                <textarea name="alamat" class="form-control rounded-3" rows="3" required></textarea>
                            </div>

                            {{-- PROVINSI --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Provinsi *
                                </label>
                                <input type="text" name="provinsi" class="form-control rounded-3" required>
                            </div>

                            {{-- KOTA --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Kota *
                                </label>
                                <input type="text" name="kota" class="form-control rounded-3" required>
                            </div>

                            {{-- KODE POS --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Kode Pos
                                </label>
                                <input type="text" name="kode_pos" class="form-control rounded-3">
                            </div>

                            {{-- CATATAN --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Catatan
                                </label>
                                <textarea name="catatan" class="form-control rounded-3" rows="3"></textarea>
                            </div>

                            {{-- BUTTON --}}
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-danger w-100 rounded-3 py-2 fw-semibold">
                                    Kirim Pesanan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection