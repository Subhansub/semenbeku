<div class="container py-5">

    @if($order)
        <h3>Tracking Pesanan</h3>

        <p><b>Kode:</b> {{ $order->tracking_code }}</p>
        <p><b>Nama:</b> {{$order->user->name ?? '-' }}</p>
        <p><b>Status:</b>
            <span class="badge bg-primary">
                {{ $order->status }}
            </span>
        </p>

    @else
        <div class="alert alert-danger">
            Data pesanan tidak ditemukan
        </div>
    @endif

</div>