@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Pengiriman</h4>
        <a href="{{ route('admin.shipping.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.shipping.update', $shipping->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kurir</label>
                <input type="text" name="courier" class="form-control" value="{{ $shipping->courier }}">
            </div>
            <div class="mb-3">
                <label>Layanan</label>

                <select name="service" class="form-control">

                    <option value="REG"
                        {{ $shipping->service == 'REG' ? 'selected' : '' }}>
                        REG
                    </option>

                    <option value="Express"
                        {{ $shipping->service == 'Express' ? 'selected' : '' }}>
                        Express
                    </option>

                    <option value="Same Day"
                        {{ $shipping->service == 'Same Day' ? 'selected' : '' }}>
                        Same Day
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label>No Resi</label>
                <input type="text" name="tracking_number" class="form-control" value="{{ $shipping->tracking_number }}">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="preparing" {{ $shipping->status == 'preparing' ? 'selected' : '' }}>Packing</option>
                    <option value="picked_up" {{ $shipping->status == 'picked_up' ? 'selected' : '' }}>Pengiriman</option>
                    <option value="in_transit" {{ $shipping->status == 'in_transit' ? 'selected' : '' }}>Dalam Perjalanan</option>
                    <option value="delivered" {{ $shipping->status == 'delivered' ? 'selected' : '' }}>Selesai</option>
                    <option value="failed" {{ $shipping->status == 'failed' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
            <button class="btn btn-success">Simpan</button>
        </form>
    </div>
    </div>
</div>
@endsection