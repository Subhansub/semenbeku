@extends('admin.layouts.app')
@section('content')

<div class="page-content">

    <div class="card">
        <div class="card-header">
            <div class="card-title">Data Orders</div>
        </div>
        <div class="card-body">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="text-center">ID</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Customer</th>
                            <th class="text-center">Status Pesanan</th>
                            <th class="text-center">Metode Pembayaran</th>
                            <th class="text-center">Status Bayar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @foreach ($orders as $order)
                    <tr>
                        <td class="text-center">{{ $order->id }}</td>

                        {{-- TANGGAL --}}
                        <td class="text-center">
                            {{ $order->created_at->format('d M Y H:i') }}
                        </td>

                        <td class="text-center">
                            {{ $order->user->name ?? '-' }}
                        </td>

                        {{-- STATUS PESANAN --}}
                        <td class="text-center">
                            <span class="badge
                                @if($order->status == 'pending') bg-warning text-dark
                                @elseif($order->status == 'processing') bg-info
                                @elseif($order->status == 'shipped') bg-primary
                                @elseif($order->status == 'completed') bg-success
                                @elseif($order->status == 'cancelled') bg-danger
                                @endif">

                                @if($order->status == 'pending') Menunggu
                                @elseif($order->status == 'processing') Diproses
                                @elseif($order->status == 'shipped') Dikirim
                                @elseif($order->status == 'completed') Selesai
                                @elseif($order->status == 'cancelled') Dibatalkan
                                @else -
                                @endif
                            </span>
                        </td>

                        {{-- METODE PEMBAYARAN --}}
                        <td class="text-center">
                            {{ ucfirst($order->payment_method ?? '-') }}
                        </td>

                        {{-- STATUS PEMBAYARAN --}}
                        <td class="text-center">
                            @if($order->payment_status == 'paid')
                                <span class="badge bg-success">
                                    Dibayar
                                </span>
                            @elseif($order->payment_status == 'pending')
                                <span class="badge bg-warning text-dark">
                                    Menunggu Verifikasi
                                </span>
                            @elseif($order->payment_status == 'rejected')
                                <span class="badge bg-danger">
                                    Ditolak
                                </span>
                            @elseif($order->payment_status == 'unpaid')
                                <span class="badge bg-secondary">
                                    Belum Bayar
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Unknown
                                </span>

                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td>
                            {{-- APPROVE / REJECT --}}
                            @if($order->payment_status == 'processing')
                                <form action="{{ route('admin.payment.approve', $order->id) }}" method="POST" style="display:inline;">
                                   @csrf
                                    <button class="btn btn-sm btn-success">
                                        Approve
                                    </button>
                                </form>
                                <form action="{{ route('admin.payment.reject', $order->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">
                                        Reject
                                    </button>
                                </form>
                            @endif                            

                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-primary">
                                Detail
                            </a>

                            {{--<form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus?')"class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>--}}
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:15px;">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection