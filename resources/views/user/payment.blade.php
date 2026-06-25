@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                @if(isset($products))
                    {{-- MULTI PRODUK DARI KERANJANG --}}
                    <h3 class="mb-4">
                        Pembayaran Produk
                    </h3>
                    <div class="alert alert-primary">
                        <strong>Produk Dipilih:</strong>
                            <ul class="mb-3 mt-2">
                                @foreach($products as $item)
                                <li>
                                    {{ $item['product']->name }}
                                    {{ $item['quantity'] }}
                                </li>
                                @endforeach
                            </ul>
                        <strong>Total Pembayaran:</strong><br>
                        <span style="font-size:24px;font-weight:700">
                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </span>
                    </div>
                @else
                    {{-- SINGLE PRODUK DARI KATALOG --}}
                    <h3 class="mb-4">
                        Pembayaran {{ $product->name }}
                    </h3>
                    <div class="alert alert-primary">
                        <strong>Total Pembayaran:</strong><br>
                        <span style="font-size:24px;font-weight:700">
                            Rp {{ number_format($product->price * $checkout['quantity'], 0, ',', '.') }}
                        </span>
                    </div>
                @endif
                    <form action="{{ route('payment.submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        {{-- KURIR --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Pilih Kurir
                            </label>
                            <select name="courier" class="form-control" required>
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
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Layanan Pengiriman
                            </label>
                            <select name="service" class="form-control" required>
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
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                Metode Pembayaran
                            </label>
                            <select name="payment_method" id="payment_method" class="form-control" required>
                                <option value="">
                                    -- Pilih Metode Pembayaran --
                                </option>
                                <option value="bank_transfer">
                                    Transfer Bank
                                </option>
                                <option value="ewallet">
                                    E-Wallet
                                </option>
                                <option value="cod">
                                    COD (Bayar di Tempat)
                                </option>
                            </select>
                        </div>

                        {{-- INFO TRANSFER BANK --}}
                        <div id="bank-info" class="alert alert-info" style="display:none">
                            <h5 class="mb-3"> Transfer Bank </h5>
                                <p class="mb-1"><strong>BRI</strong><br>1234567890 a.n BBIB Singosari</p>
                            <hr>
                                <p class="mb-1"> <strong>BNI</strong><br> 9876543210 a.n BBIB Singosari </p>
                            <hr>
                            <p class="mb-0"> <strong>Mandiri</strong><br> 1122334455 a.n BBIB Singosari</p>
                        </div>

                        {{-- INFO EWALLET --}}
                        <div id="ewallet-info" class="alert alert-warning" style="display:none">
                            <h5 class="mb-3">Pembayaran E-Wallet</h5>
                                <p class="mb-1"> <strong>Dana</strong><br> 08123456789</p>
                            <hr>
                                <p class="mb-1"> <strong>OVO</strong><br> 08123456789</p>
                            <hr>
                            <p class="mb-0"> <strong>GoPay</strong><br> 08123456789</p>
                        </div>

                        {{-- INFO COD --}}
                        <div id="cod-info" class="alert alert-secondary" style="display:none">
                            <h5>COD (Cash On Delivery)</h5>
                                <p class="mb-0">Pembayaran dilakukan saat pesanan diterima.</p>
                        </div>

                        {{-- BUKTI PEMBAYARAN --}}
                        <div class="mb-4" id="payment-proof-group">
                            <label class="form-label fw-bold">Upload Bukti Pembayaran</label>
                            <input type="file" name="payment_proof" class="form-control" accept="image/*">
                            <small class="text-muted">
                                Upload bukti transfer / screenshot pembayaran.
                            </small>
                        </div>

                        {{-- BUTTON --}}
                        <button class="btn btn-success w-100 py-2">
                            Kirim Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
    const paymentMethod = document.getElementById('payment_method');
    const bankInfo = document.getElementById('bank-info');
    const ewalletInfo = document.getElementById('ewallet-info');
    const codInfo = document.getElementById('cod-info');
    const paymentProof = document.getElementById('payment-proof-group');

    paymentMethod.addEventListener('change', function () {
        bankInfo.style.display = 'none'; ewalletInfo.style.display = 'none'; 
        codInfo.style.display = 'none';
        paymentProof.style.display = 'block';
        if (this.value === 'bank_transfer') {
            bankInfo.style.display = 'block';
        }
        if (this.value === 'ewallet') {
            ewalletInfo.style.display = 'block';
        }

        if (this.value === 'cod') {
            codInfo.style.display = 'block';
            // COD tidak perlu upload bukti
            paymentProof.style.display = 'none';
        }
    });
</script>

@endsection