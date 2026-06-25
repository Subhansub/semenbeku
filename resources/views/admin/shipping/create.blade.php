@extends('admin.layouts.app')

@section('content')

<div class="container mt-4">
    <h3>Buat Pengiriman</h3>
    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('admin.shipping.store') }}" method="POST">
                @csrf

                {{-- ORDER --}}
                <div class="mb-3">
                    <label>Pilih Order</label>
                    <select name="order_id" class="form-control" required>
                        <option value="">-- Pilih Order --</option>

                        @foreach($orders as $order)
                            <option value="{{ $order->id }}">
                                #{{ $order->id }} - {{ $order->user->name ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- KURIR --}}
                <div class="mb-3">
                    <label>Kurir</label>
                    <input type="text" name="courier" class="form-control" placeholder="JNE / J&T / SiCepat">
                </div>
                {{-- LAYANAN --}}
                <div class="mb-3">
                    <label>Layanan</label>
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

                {{-- RESI --}}
                <div class="mb-3">
                    <label>No Resi</label>
                    <input type="text" name="tracking_number" class="form-control">
                </div>

                {{-- ALAMAT ASAL --}}
                <div class="mb-3">
                    <label>Alamat Asal</label>
                    <textarea name="origin_address" class="form-control"></textarea>
                </div>

                {{-- ALAMAT TUJUAN --}}
                <div class="mb-3">
                    <label>Alamat Tujuan</label>
                    <textarea name="destination_address" class="form-control"></textarea>
                </div>

                <button class="btn btn-primary">
                    Simpan Pengiriman
                </button>

                <a href="{{ route('admin.shipping.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

@endsection