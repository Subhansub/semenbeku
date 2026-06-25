<!DOCTYPE html>
<html>
<head>
    <title>Tracking Pesanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: #f5f7fb;
        }

        .hero-content{
            max-width: 700px;
            margin-top: 60px;
        }

        .tracking-section{
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

    </style>

</head>
<body>

<!-- =========================
MODAL TRACKING
========================= -->
<div class="modal fade" id="trackingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">

            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Tracking Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                {{-- FORM TRACKING --}}
                <form action="{{ route('tracking.check') }}" method="GET">

                    <input type="text"
                           name="code"
                           class="form-control mb-3"
                           placeholder="Masukkan kode tracking"
                           required>

                    <button type="submit"
                            class="btn btn-primary w-100">
                        Lacak Sekarang
                    </button>

                </form>

                {{-- HASIL TRACKING --}}
                @if(isset($order) && $order)

                    <div class="card mt-4 border-0 shadow-sm">

                        <div class="card-body">

                            <h6 class="fw-bold mb-3">Detail Pesanan</h6>

                            <p><strong>Produk:</strong> {{ $order->product->name }}</p>
                            <p><strong>Jumlah:</strong> {{ $order->quantity }}</p>
                            <p><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                            <p><strong>Pembayaran:</strong> {{ ucfirst($order->payment_status) }}</p>
                            <p><strong>Kode:</strong> {{ $order->tracking_code }}</p>

                            @if($order->shipping)
                                <hr>
                                <p><strong>Kurir:</strong> {{ $order->shipping->courier }}</p>
                                <p><strong>Layanan:</strong> {{ $order->shipping->service }}</p>
                                <p><strong>Alamat:</strong> {{ $order->shipping->destination_address }}</p>
                            @endif

                        </div>
                    </div>

                @elseif(request()->code)

                    <div class="alert alert-danger mt-3">
                        Kode tracking tidak ditemukan
                    </div>

                @endif

            </div>

        </div>
    </div>
</div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // kalau ada parameter code → langsung buka modal
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('code')) {
        const modal = new bootstrap.Modal(document.getElementById('trackingModal'));
        modal.show();
    }

});
</script>
</html>