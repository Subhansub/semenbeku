@extends('admin.layouts.app')

@section('title', 'Detail Pelanggan')

@section('page-title', 'Detail Pelanggan')
@section('page-subtitle', 'Informasi lengkap pelanggan')

@section('content')

<div class="container-fluid">

    <!-- CUSTOMER INFO -->
    <div class="card">
        <div class="card-body">
            <strong>Detail Customer</strong>
        </div>
        
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nama:</strong><br> {{ $customer->name }}</p>
                    <p><strong>Email:</strong><br> {{ $customer->email ?? '-' }}</p>
                    <p><strong>Telepon:</strong><br> {{ $customer->phone ?? '-' }}</p>
                    <p><strong>Tipe:</strong><br>  {{ ucfirst($customer->role ?? '-') }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Kota:</strong><br> {{ $customer->city ?? '-' }}</p>
                    <p><strong>Provinsi:</strong><br> {{ $customer->province ?? '-' }}</p>
                    <p><strong>Instansi:</strong><br> {{ $customer->company_name ?? '-' }}</p>
                    <p><strong>Alamat:</strong><br> {{ $customer->address ?? '-' }}</p>
                </div>
            </div>
            <hr>
            <p>
                <strong>Catatan:</strong><br>
                {{ $customer->notes ?? '-' }}
            </p>
        </div>
    </div>
    <!-- ORDER (TETAP DI POSISI BAWAH, TIDAK DIUBAH) -->
    <div class="card mt-4 shadow-sm">

        <div class="card-header">
            <strong>Riwayat Order</strong>
        </div>

        <div class="card-body">

            @if($customer->orders->count() > 0)

                <table class="table table-hover table-bordered align-middle custom-order-table">

                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($customer->orders as $order)

                            <tr>
                                <td>{{ $order->product->name ?? '-' }}</td>
                                <td>{{ $order->quantity }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="alert alert-warning">
                    Belum ada order
                </div>

            @endif

        </div>
    </div>
</div>
@endsection