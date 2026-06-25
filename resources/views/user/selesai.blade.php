@extends('user.layouts.layouts')

@section('content')
<div class="container my-5">
    <div class="alert alert-success text-center">
        <h3>✅ Pesanan Berhasil!</h3>
        <p>Kode Pesanan: <strong>{{ $order->order_code }}</strong></p>
        <p>Status: <strong>{{ ucfirst($order->status) }}</strong></p>
        <p>Kami akan segera memproses pesanan Anda.</p>
        <a href="{{ route('user.daftar') }}" class="btn btn-primary">Lihat Daftar Pesanan</a>
        <a href="{{ route('user.form') }}" class="btn btn-secondary">Pesan Lagi</a>
    </div>
@endsection