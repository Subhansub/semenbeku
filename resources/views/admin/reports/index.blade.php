@extends('admin.layouts.app')

@section('title', 'Laporan')

@section('page-title', 'Laporan Penjualan')
@section('page-subtitle', 'Ringkasan laporan tahunan')

@section('content')

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-label">Total Pendapatan</div>
        <div class="stat-value">
            Rp {{ number_format($summary['total_revenue']) }}
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Total Order</div>
        <div class="stat-value">{{ $summary['total_orders'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Total Produk</div>
        <div class="stat-value">{{ $summary['total_products'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Total Customer</div>
        <div class="stat-value">{{ $summary['total_users'] }}</div>
    </div>

</div>

{{-- GRAPH --}}
<div class="card mt-4">
    <div class="card-header">
        <div class="card-title">Grafik Penjualan</div>
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title"></div>
                <a href="{{ route('admin.reports.export') }}" class="btn btn-success">
                    Download Excel
                </a>
        </div>
    </div>
    <div class="card-body">
        <canvas id="salesChart" height="100"></canvas>
    </div>
</div>

{{-- TABLE --}}
<div class="card mt-4">
    <div class="card-header">
        <div class="card-title">Data Bulanan ({{ $year }})</div>
    </div>
    <div class="card-body table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th>Pendapatan</th>
                    <th>Order</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($months as $m)
                <tr>
                    <td>{{ $m['month'] }}</td>
                    <td>Rp {{ number_format($m['revenue']) }}</td>
                    <td>{{ $m['orders'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('salesChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [
            {
                label: 'Pendapatan',
                data: {!! json_encode($chartRevenue) !!},
                borderColor: '#3b82f6',
                tension: 0.4,
                fill: false,
                borderWidth: 3
            },
            {
                label: 'Jumlah Order',
                data: {!! json_encode($chartOrders) !!},
                borderColor: '#22c55e',
                tension: 0.4,
                fill: false,
                borderWidth: 3
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

@endsection