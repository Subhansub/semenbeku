@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data penjualan semen beku — ' . now()->isoFormat('dddd, D MMMM YYYY'))

@section('topbar-actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Tambah Produk
    </a>
@endsection

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
@endsection

@section('content')

{{-- STAT CARDS --}}
<div class="stats-grid">
    <div class="stat-card" style="--stat-color:#3b82f6; --stat-bg:rgba(59,130,246,.15)">
        <div class="stat-icon-wrap">💰</div>
        <div class="stat-value">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
        <div class="stat-label">Pendapatan Bulan Ini</div>
        <div class="stat-trend trend-up">
            ↑ {{ $stats['revenue_growth'] }}% vs bulan lalu
        </div>
    </div>

    <div class="stat-card" style="--stat-color:#10b981; --stat-bg:rgba(16,185,129,.15)">
        <div class="stat-icon-wrap">📦</div>
        <div class="stat-value">{{ number_format($stats['orders_total']) }}</div>
        <div class="stat-label">Total Pesanan Aktif</div>
        <div class="stat-trend trend-up">
            ↑ {{ $stats['orders_growth'] }}% vs bulan lalu
        </div>
    </div>

    <div class="stat-card" style="--stat-color:#f59e0b; --stat-bg:rgba(245,158,11,.15)">
        <div class="stat-icon-wrap">🧪</div>
        <div class="stat-value">{{ number_format($stats['straw_available']) }}</div>
        <div class="stat-label">Straw Semen Tersedia</div>
        <div class="stat-trend {{ $stats['straw_trend'] >= 0 ? 'trend-up' : 'trend-down' }}">
            {{ $stats['straw_trend'] >= 0 ? '↑' : '↓' }} {{ abs($stats['straw_trend']) }}% dari kemarin
        </div>
    </div>

    <div class="stat-card" style="--stat-color:#06b6d4; --stat-bg:rgba(6,182,212,.15)">
        <div class="stat-icon-wrap">🐄</div>
        <div class="stat-value">{{ number_format($stats['customers']) }}</div>
        <div class="stat-label">Pelanggan Terdaftar</div>
        <div class="stat-trend trend-up">
            +{{ $stats['new_customers'] }} pelanggan baru bulan ini
        </div>
    </div>
</div>

{{-- ROW 2 --}}
<div class="grid-2" style="margin-bottom:24px">

    {{-- Pesanan Terbaru --}}
    <div class="card text-white">
        <div class="card-header">
            <span class="card-title">Pesanan Terbaru</span>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               style="color:var(--accent);font-weight:600">
                                #{{ $order->id }}
                            </a>
                        </td>

                        <td>{{ $order->user->name ?? '-' }}</td>

                        <td style="max-width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                            {{ $order->product->name ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>

                        <td>
                            <span class="badge
                                @if($order->status == 'pending') bg-warning text-dark
                                @elseif($order->status == 'processing') bg-info
                                @elseif($order->status == 'shipped') bg-primary
                                @elseif($order->status == 'completed') bg-success
                                @elseif($order->status == 'cancelled') bg-danger
                                @else bg-secondary
                                @endif">
                
                                @if($order->status == 'pending')
                                    Menunggu
                                @elseif($order->status == 'processing')
                                    Diproses
                                @elseif($order->status == 'shipped')
                                Dikirim
                                @elseif($order->status == 'completed')
                                Selesai
                                @elseif($order->status == 'cancelled')
                                Dibatalkan
                                @else
                                    {{ ucfirst($order->status) }}
                                @endif
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-primary">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:var(--muted);padding:28px">
                            Belum ada pesanan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kategori & Grafik --}}
    <div style="display:flex;flex-direction:column;gap:20px">
        <div class="card text-white">
            <div class="card-header"><span class="card-title">Penjualan per Kategori</span></div>
            <div class="card-body">
                @foreach($salesByCategory as $item)
                <div style="margin-bottom:14px">
                    <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:5px">
                        <span style="color:var(--muted)">{{ $item['name'] }}</span>
                        <span style="font-weight:600">{{ $item['percentage'] }}%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar progress-{{ $item['color'] }}" style="width:{{ $item['percentage'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">Grafik Penjualan Mingguan</span></div>
            <div class="card-body" style="padding-bottom:10px">
                <canvas id="weeklyChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ROW 3--}}
<div class="grid-3">

    {{-- Stok Kritis --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Stok Kritis</span>
            <a href="{{ route('admin.stock.index') }}" class="btn btn-danger btn-sm">Restock</a>
        </div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:10px">
            @forelse($criticalStock as $item)
            <div style="display:flex;align-items:center;gap:12px;padding:10px; background:var(--card2);border-radius:10px">
                <div style="width:36px;height:36px;border-radius:8px; background:rgba(239,68,68,.15);display:flex; align-items:center;justify-content:center;
                    font-size:18px;flex-shrink:0">❄️</div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:600;  white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        {{ $item->name }}
                    </div>
                    <div style="font-size:11px;color:var(--muted)">{{ $item->stock }} straw tersisa</div>
                </div>
                <span class="badge {{ $item->stock < 50 ? 'badge-danger' : 'badge-warning' }}">
                    {{ $item->stock < 50 ? 'Kritis' : 'Rendah' }}
                </span>
            </div>
            @empty
            <div style="text-align:center;color:var(--muted);padding:20px;font-size:13px">
                ✅ Semua stok dalam kondisi aman
            </div>
            @endforelse
        </div>
    </div>

    {{-- Top Pelanggan --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Pelanggan Terbaik</span>
            <a href="{{ route('admin.customers.index') }}"
               style="font-size:12px;color:var(--accent);text-decoration:none">Lihat Semua</a>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Order</th>
                        <th>Tipe</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topCustomers as $customer)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px">
                                <div style="width:28px;height:28px;border-radius:50%; background:linear-gradient(135deg,#3b82f6,#8b5cf6);
                                        display:flex;align-items:center;justify-content:center; font-size:10px;font-weight:700;flex-shrink:0">
                                    {{ strtoupper(substr($customer->name, 0, 2)) }}
                                </div>
                                <span style="font-size:12px">{{ Str::limit($customer->name, 14) }}</span>
                            </div>
                        </td>
                        <td style="font-weight:600">{{ $customer->orders_count }}</td>
                        <td>
                            @if($customer->orders_count >= 10)
                                <span class="badge badge-success">VIP</span>
                            @elseif($customer->orders_count >= 5)
                                <span class="badge badge-info">Reguler</span>
                            @else
                                <span class="badge badge-warning">Baru</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:20px">
                        Belum ada data
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Aktivitas Terkini --}}
    <div class="card">
        <div class="card-header"><span class="card-title">Aktivitas Terkini</span></div>
        <div class="card-body">
            <div class="activity-feed">
                @forelse($activities as $activity)
                <div class="activity-item">
                    <div class="activity-dot" style="background:{{ $activity->color ?? '#3b82f6' }}"></div>
                    <div>
                        <div class="activity-text">{{ $activity->description }}</div>
                        <div class="activity-time">{{ $activity->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                @empty
                <div style="text-align:center;color:var(--muted);padding:20px;font-size:13px">
                    Belum ada aktivitas
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('weeklyChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($weeklyLabels),
        datasets: [{
            label: 'Penjualan (Rp)',
            data: @json($weeklyData),
            backgroundColor: 'rgba(59,130,246,.6)',
            borderColor: '#3b82f6',
            borderWidth: 1,
            borderRadius: 5,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => 'Rp ' + ctx.raw.toLocaleString('id-ID')
            }
            }
        },
        scales: {
            x: {
                grid: { color: 'rgba(255,255,255,.05)' },
                ticks: { color: '#94a3b8', font: { size: 11 } }
            },
            y: {
                grid: { color: 'rgba(255,255,255,.05)' },
                ticks: {
                    color: '#94a3b8',
                    font: { size: 11 },
                    callback: v => 'Rp ' + (v / 1000) + 'K'
                }
            }
        }
    }
});
</script>
@endpush