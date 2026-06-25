@extends('user.layouts.layouts')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    {{-- HEADER --}}
                    <div class="mb-4">
                        <h3 class="fw-bold mb-1">
                            Checkout Pesanan
                        </h3>
                        <small class="text-muted">
                            Lengkapi data pesanan dan pengiriman
                        </small>
                    </div>

                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    {{-- FORM --}}
                    <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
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
                            <label class="form-label fw-semibold">
                                Metode Pembayaran
                            </label>
                            <select name="payment_method" class="form-control" required>
                                <option value="">
                                    -- Pilih Metode Pembayaran --
                                </option>

                                <option value="transfer_bank">
                                    Transfer Bank
                                </option>

                                <option value="cod">
                                    COD
                                </option>

                                <option value="ewallet">
                                    E-Wallet (DANA / OVO)
                                </option>
                            </select>
                        </div>

                        {{-- BUKTI PEMBAYARAN --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Bukti Pembayaran
                            </label>
                            <input type="file" name="payment_proof" class="form-control">
                            <small class="text-muted">
                                Opsional untuk metode tertentu
                            </small>
                        </div>

                        {{-- BUTTON --}}
                        <form action="{{ route('orders.store') }}" method="POST">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">

                            <!-- form lain -->
                            <button type="submit" class="btn btn-primary w-100">
                                Pesan Sekarang
                            </button>
                        </form>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection