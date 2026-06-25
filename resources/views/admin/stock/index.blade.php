@extends('admin.layouts.app')

@section('title', 'Stok & Inventori')

@section('page-title', 'Stok & Inventori')
@section('page-subtitle', 'Manajemen stok produk')

@section('content')

<div class="stats-grid">

    <!-- TOTAL PRODUK -->
    <div class="stat-card">
        <div class="stat-label">Total Produk</div>
        <div class="stat-value">
            {{ $products->total() }}
        </div>
    </div>

    <!-- STOK KRITIS -->
    <div class="stat-card">
        <div class="stat-label">Stok Kritis</div>
        <div class="stat-value">
            {{ $criticals }}
        </div>
    </div>

</div>

<div class="card">

    <!-- HEADER -->
    <div class="card-header d-flex justify-content-between align-items-center">

        <div class="card-title">
            Daftar Produk
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="btn btn-primary btn-sm">

            <i class="bi bi-plus-circle"></i>
            Tambah Produk

        </a>

    </div>

    <!-- BODY -->
    <div class="card-body table-wrapper">

        <table class="data-table">

            <thead>

                <tr>
                    <th width="70">ID</th>
                    <th>Produk</th>
                    <th width="120">Harga</th>
                    <th width="100">Stok</th>
                    <th width="100">Minimum</th>
                    <th width="160">Status</th>
                    <th width="250">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($products as $product)

                <tr>

                    <!-- ID -->
                    <td>
                        #{{ $product->id }}
                    </td>

                    <!-- PRODUK -->
                    <td>

                        <div class="d-flex align-items-center gap-3">

                            <!-- GAMBAR -->
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="55" height="55" style="object-fit:cover; border-radius:10px;">

                            <!-- DETAIL -->
                            <div>
                                <div style="font-weight:600;">
                                    {{ $product->name }}
                                </div>
                                <small style="opacity:.7;">
                                    SKU:
                                    {{ $product->sku }}
                                </small>
                            </div>
                        </div>
                    </td>

                    <!-- HARGA -->
                    <td>
                        Rp
                        {{ number_format($product->price) }}
                    </td>

                    <!-- STOK -->
                    <td>
                        <strong>
                            {{ $product->stock }}
                        </strong>
                    </td>

                    <!-- MINIMUM -->
                    <td>
                        {{ $product->min_stock }}
                    </td>

                    <!-- STATUS -->
                    <td>
                        @if($product->stock <= 0)
                            <span class="badge bg-danger">
                                Stok Habis
                            </span>
                        @elseif($product->stock <= $product->min_stock)

                            <span class="badge bg-warning text-dark">
                                Stok Menipis
                            </span>

                        @else

                            <span class="badge bg-success">
                                Stok Aman
                            </span>

                        @endif

                    </td>

                    <!-- AKSI -->
                    <td>

                        <div class="d-flex flex-wrap gap-2">
                            <!-- EDIT -->
                            <a href="{{ route('admin.products.edit', $product->id) }}"
                               class="btn btn-primary btn-sm">
                               Update

                            </a>

                            <!-- HAPUS -->
                            <form
                                action="{{ route('admin.products.destroy', $product->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>
                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7"
                        style="text-align:center; padding:25px;">

                        Tidak ada data produk

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <!-- PAGINATION -->
        <div style="margin-top:20px;">
            {{ $products->links() }}
        </div>

    </div>

</div>

@endsection