@extends('admin.layouts.app')

@section('content')

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                Detail Order
            </h3>
            <small class="text-muted">
                Informasi lengkap pesanan customer
            </small>
        </div>   
            <div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            {{-- INFORMASI ORDER --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">
                            Informasi Order
                        </h5>
                        <span class="badge bg-primary px-3 py-2 rounded-pill">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <div class="row">
                        {{-- ID ORDER --}}
                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                ID Order
                            </small>
                            <div class="fw-semibold">
                                #{{ $order->id }}
                            </div>
                        </div>

                        {{-- TANGGAL --}}
                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                Tanggal Order
                            </small>
                            <div class="fw-semibold">
                                {{ $order->created_at->format('d M Y H:i') }}
                            </div>
                        </div>

                        {{-- CUSTOMER --}}
                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                Customer
                            </small>
                            <div class="fw-semibold">
                                {{ $order->user->name ?? '-' }}
                            </div>
                        </div>

                        {{-- PHONE --}}
                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                Nomor Telepon
                            </small>
                            <div class="fw-semibold">
                                {{ $order->user->phone ?? '-' }}
                            </div>
                        </div>

                        {{-- PRODUK --}}
                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                Produk
                            </small>
                            <div class="fw-semibold">
                                {{ $order->product->name ?? '-' }}
                            </div>
                        </div>

                        {{-- JUMLAH --}}
                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                Jumlah Pesanan
                            </small>
                            <div class="fw-semibold">
                                {{ $order->quantity }}
                            </div>
                        </div>
                    </div>

                    {{-- ALAMAT --}}
                    <div class="mt-2">
                        <small class="text-muted d-block mb-2">
                            Alamat Pengiriman
                        </small>
                        <div class="border rounded-4 p-3">
                            {{ $order->user->address ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- RINGKASAN PEMBELIAN --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">
                            Ringkasan Pembelian
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0 text-white" style="background: transparent !important;">
                            <thead class="text-white" style="background: transparent !important;">
                                <tr class="text-white" style="background: transparent !important;">
                                    <th class="text-white" style="background: transparent !important;">Produk</th>
                                    <th class="text-white" style="background: transparent !important;">Qty</th>
                                    <th class="text-white" style="background: transparent !important;">Status Order</th>
                                    <th class="text-white" style="background: transparent !important;">Pembayaran</th>
                                    <th class="text-white" style="background: transparent !important;">Total Harga</th>
                                </tr>
                            </thead>

                            <tbody class="text-white" style="background: transparent !important;">
                                <tr class="text-white" style="background: transparent !important;">
                                    <td class="fw-semibold text-white" style="background: transparent !important;">
                                        {{ $order->product->name ?? '-' }}
                                    </td>

                                    <td class="text-white" style="background: transparent !important;">
                                        {{ $order->quantity }}
                                    </td>

                                    {{-- STATUS ORDER --}}
                                    <td style="background: transparent !important;">

                                        @if($order->status == 'completed')

                                            <span class="badge bg-success px-3 py-2 rounded-pill">
                                                Selesai
                                            </span>

                                        @elseif($order->status == 'processing')

                                            <span class="badge bg-info px-3 py-2 rounded-pill">
                                                Diproses
                                            </span>

                                        @elseif($order->status == 'shipped')

                                            <span class="badge bg-primary px-3 py-2 rounded-pill">
                                                Dikirim
                                            </span>

                                        @elseif($order->status == 'cancelled')

                                            <span class="badge bg-danger px-3 py-2 rounded-pill">
                                                Ditolak
                                            </span>

                                        @else

                                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                                Pending
                                            </span>

                                        @endif

                                    </td>

                                    {{-- STATUS PEMBAYARAN --}}
                                    <td style="background: transparent !important;">

                                        @if($order->payment_status == 'paid')

                                            <span class="badge bg-success px-3 py-2 rounded-pill">
                                                Lunas
                                            </span>

                                        @elseif($order->payment_status == 'rejected')

                                            <span class="badge bg-danger px-3 py-2 rounded-pill">
                                                Ditolak
                                            </span>

                                        @else

                                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                                Menunggu
                                            </span>

                                        @endif

                                    </td>

                                    <td class="fw-bold text-white" style="background: transparent !important;">
                                        Rp {{ number_format($order->total_price ?? 0) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT SIDE --}}
        <div class="col-lg-4">           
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
                                <textarea name="reject_reason" class="form-control mb-2" placeholder="Masukkan alasan penolakan..." required></textarea>
                                <button class="btn btn-danger">
                                    Tolak Pembayaran
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PENGIRIMAN --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        Pengiriman
                    </h5>

                    <div class="mb-3">

                        <small class="text-muted d-block mb-1">
                            Kurir
                        </small>

                        <div class="fw-semibold">
                            {{ $order->shipping->courier ?? '-' }}
                        </div>

                    </div>

                    <div>

                        <small class="text-muted d-block mb-1">
                            Nomor Resi
                        </small>

                        <div class="fw-semibold">
                            {{ $order->shipping->tracking_number ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection