@extends('admin.layouts.app')

@section('content')

<div class="container mt-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Update Order</h3>
        <div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-md-7">

                {{-- ORDER INFO --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="container mt-4">
                        <h3>Update Order</h3>
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label>Produk</label>
                                <select name="product_id" class="form-control">
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" 
                                            {{ $order->product_id == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Jumlah</label>
                                <input type="number" name="quantity" value="{{ $order->quantity }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Tertunda</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Ditolak</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- SHIPPING --}}
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">

                        <h6 class="fw-bold mb-3">Data Pengiriman</h6>

                        <div class="mb-3">
                            <label>Kurir</label>
                            <input type="text" name="courier" class="form-control" value="{{ $order->shipping->courier ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label>No Resi</label>
                            <input type="text" name="tracking_number" class="form-control" value="{{ $order->shipping->tracking_number ?? '' }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT SIDE: PAYMENT --}}
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;"> 
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Data Pembayaran</h6>
                
                        {{-- STATUS PEMBAYARAN --}}
                        <div class="mb-3">
                            <strong>Status Pembayaran</strong><br>
                            @if($order->payment_status == 'paid')
                                <span class="badge bg-success px-3 py-2">Sudah Dibayar</span>
                            @elseif($order->payment_status == 'rejected')
                                <span class="badge bg-danger px-3 py-2">Ditolak</span>
                            @else
                                <span class="badge bg-warning text-dark px-3 py-2">Menunggu Verifikasi</span>
                            @endif
                        </div>
                        <p class="mb-2">
                            <strong>Metode:</strong><br>
                            @if($order->payment_method == 'bank_transfer')
                                Transfer Bank
                            @elseif($order->payment_method == 'ewallet')
                                E-Wallet
                            @elseif($order->payment_method == 'cod')
                                COD
                            @else
                                -
                            @endif
                        </p>

                        {{-- PAYMENT PROOF --}}
                        <div class="mb-3">
                            <strong>Bukti Pembayaran</strong>
                            <div class="mt-2">
                                @if($order->payment_proof)
                                    <img src="{{ asset('uploads/payment/'.$order->payment_proof) }}" class="img-fluid rounded border" style="max-height: 220px;">
                                    <a href="{{ asset('uploads/payment/'.$order->payment_proof) }}" target="_blank" class="btn btn-info btn-sm mt-2 w-100">
                                        Lihat Full Gambar
                                    </a>
                                @else
                                    <div class="alert alert-warning mt-2 mb-0">
                                        Belum ada bukti pembayaran
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- ACTION --}}
                        <div class="d-grid gap-2">
                            <form action="{{ route('admin.payment.approve', $order->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-success">
                                    verifikasi Pembayaran
                                </button>
                            </form>
                            <form action="{{ route('admin.payment.reject', $order->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-danger">
                                    Tolak Pembayaran
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection