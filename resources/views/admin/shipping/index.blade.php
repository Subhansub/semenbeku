@extends('admin.layouts.app')
@section('title', 'Pengiriman')
@section('page-title', 'Pengiriman')
@section('page-subtitle', 'Daftar pengiriman pesanan')
@section('content')

<div class="card">
    <div class="card-header">
        <div class="card-title">Data Pengiriman</div>
        <a href="{{ route('admin.shipping.create') }}" class="btn btn-primary">
            + Tambah
        </a>
    </div>
    <div class="card-body table-wrapper">
        <table class="data-table text-center">
            <thead">
                <tr>
                    <th class="text-center">Order ID</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Customer</th>
                    <th class="text-center">Alamat</th>
                    <th class="text-center">Kurir</th>
                    <th class="text-center">layanan</th>
                    <th class="text-center">No Resi</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($shippings as $ship)
                <tr>
                    {{-- ORDER ID --}}
                    <td>
                        <strong>{{ $ship->order_id }}</strong>
                    </td>

                    {{-- TANGGAL --}}
                    <td >
                        {{ $ship->created_at->format('d M Y H:i') }}
                    </td>

                    {{-- CUSTOMER --}}
                    <td>
                        {{ data_get($ship, 'order.user.name', '-') }}
                    </td>

                    <td>
                        {{$ship->destination_address ?? $ship->order->shipping_address ?? $ship->order->customer->address ?? '-'}}
                    </td>
                    {{-- KURIR --}}
                    <td>
                        {{ $ship->courier  ?? '-' }}
                    </td>
                    <td>
                        {{ $ship->service ?? '-' }}
                    </td>
                    {{-- RESI --}}
                    <td>
                        {{ $ship->tracking_number ?? '-' }}
                    </td>
                    {{-- STATUS --}}
                    <td>
                        @php
                            $status = strtolower($ship->status);
                        @endphp

                        @if($status == 'preparing')
                            <span class="badge bg-secondary">Packing</span>

                        @elseif($status == 'picked_up')
                            <span class="badge bg-info">Dikirim</span>

                        @elseif($status == 'in_transit')
                            <span class="badge bg-primary">Dalam <br> Perjalanan</span>

                        @elseif($status == 'delivered')
                            <span class="badge bg-success">Selesai</span>

                        @elseif($status == 'failed')
                            <span class="badge bg-danger">Gagal</span>

                        @else
                            <span class="badge bg-dark">{{ ucfirst($ship->status) }}</span>
                        @endif
                    </td>

                    {{-- INI DIA --}}
                    <td class="text-start">
                        <a href="{{ route('admin.shipping.edit', $ship->id) }}" class="btn btn-sm btn-primary">
                            Update
                        </a>
                        {{--<form action="{{ route('admin.shipping.destroy', $ship->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>--}}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top:15px;">
            {{ $shippings->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection