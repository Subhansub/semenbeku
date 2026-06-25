@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="pesanan-wrap">
    <div class="container" style="max-width:700px;">
        {{-- HEADER --}}
        <div class="pesanan-header">
            <div class="icon-box">📦</div>
            <h2 class="text-white">Pesanan Saya</h2>
        </div>
        {{-- TAB --}}
        <div class="tabs">
            <a href="?status="
               class="tab {{ !request('status') ? 'active' : '' }}">
               Semua
            </a>
            <a href="?status=pending"
               class="tab {{ request('status')=='pending' ? 'active' : '' }}">
               Belum Bayar
            </a>
            <a href="?status=processing"
               class="tab {{ request('status')=='processing' ? 'active' : '' }}">
               Dikemas
            </a>
            <a href="?status=shipped"
               class="tab {{ request('status')=='shipped' ? 'active' : '' }}">
               Dikirim
            </a>
            <a href="?status=completed"
               class="tab {{ request('status')=='completed' ? 'active' : '' }}">
               Selesai
            </a>
            <a href="?status=cancelled"
               class="tab {{ request('status')=='cancelled' ? 'active' : '' }}">
               Dibatalkan
            </a>
        </div>

        @forelse($orders as $order)
        @php
            // STATUS FIX LOGIC
            $status = $order->status;
            if ($order->shipping) {
                $status = $order->shipping->status ?? $order->status;
            }
            $statusLabel = [
                'pending' => '⏳ Belum Bayar',
                'processing' => '📦 Dikemas',
                'preparing' => '📦 Dikemas',
                'picked_up' => '🚚 Dikirim',
                'in_transit' => '🚚 Dalam Perjalanan',
                'delivered' => '✅ Selesai',
                'completed' => '✅ Selesai',
                'failed' => '❌ Dibatalkan',
            ];
        @endphp
        <div class="order-card">
            {{-- TOP --}}
            <div class="order-top">
                <div class="shop">
                    🏪 Toko
                </div>
                <div class="status {{ $status }}">
                    {{ $statusLabel[$status] ?? ucfirst($status) }}
                </div>
            </div>

            {{-- BODY --}}
            <div class="order-body">
                @if($order->product && $order->product->image)
                    <img src="{{ asset('storage/'.$order->product->image) }}" class="thumb">
                @else
                    <div class="thumb d-flex align-items-center justify-content-center"> 📦</div>
                @endif
                <div class="mid">
                    <div class="pname">
                        {{ $order->product->name ?? '-' }}
                    </div>
                    <div class="meta">
                        {{ $order->quantity }} pcs
                    </div>
                    <div class="meta">
                        📍 {{ $order->shipping_address ?? '-' }}
                    </div>

                    {{-- KURIR --}}
                    <div class="courier">🚚
                        {{ $order->shipping->courier ?? 'Belum memilih kurir' }}
                        -
                        {{ $order->shipping->service ?? '-' }}
                    </div>

                    {{-- PAYMENT STATUS --}}
                    <div class="pay
                        @if($order->payment_status == 'paid') pay-paid
                        @elseif($order->payment_status == 'rejected') pay-rejected
                        @elseif($order->payment_status == 'processing') pay-processing
                        @else pay-unpaid
                        @endif ">
                        @if($order->payment_status == 'paid')
                            ✅ Pembayaran Disetujui
                        @elseif($order->payment_status == 'rejected')
                            ❌ Pembayaran Ditolak
                        @elseif($order->payment_status == 'processing')
                            ⏳ Menunggu Verifikasi Admin
                        @else
                            💳 Belum Bayar
                        @endif
                    </div>

                    @if($order->payment_status == 'rejected' && $order->reject_reason)

                        <div class="alert alert-danger mt-2 py-2 px-3">

                            <strong>Alasan Ditolak:</strong><br>

                            {{ $order->reject_reason }}

                        </div>

                    @endif
                </div>
                <div class="price">
                    Rp {{ number_format($order->total_price,0,',','.') }}
                </div>
            </div>

            {{-- RESI --}}
            <div class="resi d-flex justify-content-between align-items-center"">
                🔍 Nomor Resi:
                <strong>
                    {{ $order->tracking_code ?? '-' }}
                </strong>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#trackingModal"
                    onclick="setTrackingCode('{{ $order->tracking_code }}')">
                    🔍 Lacak
                </button>

                 @if(in_array($order->status, ['pending', 'cancelled']))
                    <form action="{{ route('my.orders.destroy', $order->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                    @endif
            </div>
        </div>
        @empty
        <div class="text-center py-5 text-muted">
            <h5>Belum ada pesanan</h5>
        </div>
        @endforelse
    </div>
</div>

<style>
    .pesanan-wrap{
        min-height: 100vh;
        padding: 40px 0;

        background-image:
            linear-gradient(
                rgba(12, 163, 69, 0.35),
                rgba(22, 101, 52, 0.35)
            ),
            url('{{ asset('asset/image/5.jpeg') }}');

        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }
</style>

@endsection

<!-- TRACKING MODAL -->
<div class="modal fade" id="trackingModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Lacak Pesanan
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <form id="trackingForm">

                    <input type="text"
                           name="code"
                           id="trackingCode"
                           class="form-control mb-3"
                           placeholder="Masukkan kode tracking"
                           required>

                    <button type="submit"
                            class="btn btn-primary w-100">

                        🔍 Lacak

                    </button>

                </form>

                <!-- HASIL TRACKING -->
                <div id="trackingResult" class="mt-3"></div>

            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("trackingForm");

    form.addEventListener("submit", async function(e){

        e.preventDefault();

        const code =
            document.getElementById("trackingCode").value;

        const resultBox =
            document.getElementById("trackingResult");

        resultBox.innerHTML = `
            <div class="text-center py-3">
                <div class="spinner-border text-primary"></div>
            </div>
        `;

        try {

            const response =
                await fetch(`/tracking/check?code=${code}`);

            const data = await response.json();

            if(data.success){

                let statusPesanan = data.order.status;
                let statusPembayaran = data.order.payment_status;

                // STATUS PESANAN
                if(statusPesanan === 'pending'){
                    statusPesanan = '⏳ Belum Bayar';
                }else if(statusPesanan === 'processing'){
                    statusPesanan = '📦 Dikemas';
                }else if(statusPesanan === 'shipped'){
                    statusPesanan = '🚚 Dikirim';
                }else if(statusPesanan === 'completed'){
                    statusPesanan = '✅ Selesai';
                }else if(statusPesanan === 'cancelled'){
                    statusPesanan = '❌ Dibatalkan';
                }

                // STATUS PEMBAYARAN
                if(statusPembayaran === 'pending'){
                    statusPembayaran = '⏳ Menunggu Verifikasi';
                }else if(statusPembayaran === 'paid'){
                    statusPembayaran = '✅ Sudah Dibayar';
                }else if(statusPembayaran === 'rejected'){
                    statusPembayaran = '❌ Ditolak';
                }else{
                    statusPembayaran = '💳 Belum Bayar';
                }

                resultBox.innerHTML = `
                    <div class="mt-4">

                        <div class="alert alert-success">
                            Tracking ditemukan
                        </div>

                        <div class="card border-0 shadow-sm">
                            <div class="card-body">

                                <h5 class="fw-bold mb-3">
                                    ${data.order.product?.name ?? '-'}
                                </h5>

                                <div class="mb-2">
                                    <b>Status Pesanan:</b><br>
                                    ${statusPesanan}
                                </div>

                                <div class="mb-2">
                                    <b>Status Pembayaran:</b><br>
                                    ${statusPembayaran}
                                </div>

                                <div class="mb-2">
                                    <b>Kurir:</b><br>
                                    ${data.order.shipping?.courier ?? '-'}
                                </div>

                                <div class="mb-2">
                                    <b>Layanan:</b><br>
                                    ${data.order.shipping?.service ?? '-'}
                                </div>

                                <div class="mb-2">
                                    <b>Alamat:</b><br>
                                    ${data.order.shipping_address ?? '-'}
                                </div>

                                <div class="mb-2">
                                    <b>Kode Tracking:</b><br>
                                    ${data.order.tracking_code}
                                </div>

                            </div>
                        </div>

                    </div>
                `;

            } else {

                resultBox.innerHTML = `
                    <div class="alert alert-danger mt-3">
                        Tracking tidak ditemukan
                    </div>
                `;
            }

        } catch (error){

            resultBox.innerHTML = `
                <div class="alert alert-danger mt-3">
                    Terjadi error
                </div>
            `;
        }

    });

});
</script>

