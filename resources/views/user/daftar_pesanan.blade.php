@extends('user.layouts.layouts')

@section('content')

<div class="container my-5">
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h4>📋 Daftar Pesanan Saya</h4>
        </div>
        <div class="card-body">
            <!-- Form Lacak -->
            <form method="POST" action="{{ route('user.lacak') }}" class="row g-3 mb-4">
                @csrf
                <div class="col-md-8">
                    <input type="text" name="phone" class="form-control" placeholder="Masukkan nomor telepon untuk melihat pesanan" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-danger w-100">Lacak Pesanan</button>
                </div>
            </form>

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($orders->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td>{{ $order->order_code }}</td>
                                <td>{{ $order->user->name ?? '-' }}</td>
                                <td>{{ $order->product->name ?? '-' }}</td>
                                <td>{{ $order->quantity }} dosis</td>
                                <td>Rp {{ number_format($order->total_price,0,',','.') }}</td>
                                <td>
                                    <span class="badge 
                                        @if($order->status == 'pending') bg-warning
                                        @elseif($order->status == 'processing') bg-info
                                        @elseif($order->status == 'shipped') bg-primary
                                        @elseif($order->status == 'completed') bg-success
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($order->status == 'pending')
                                    <form action="{{ route('user.batal', $order->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin batalkan?')">Batal</button>
                                    </form>
                                    @else
                                    <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $orders->links() }}
            @else
                <div class="alert alert-info">Belum ada pesanan. <a href="{{ route('user.form') }}" class="alert-link">Pesan sekarang</a></div>
            @endif
        </div>
    </div>
</div>
@endsection