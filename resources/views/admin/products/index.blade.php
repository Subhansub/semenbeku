@extends('admin.layouts.app')

@section('title', 'Produk')
@section('page-title', 'Manajemen Produk')
@section('page-subtitle', 'Kelola produk semen beku dan stok tersedia')

@section('topbar-actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5"  y1="12" x2="19" y2="12"/>
        </svg>
        Tambah Produk
    </a>
@endsection

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / Produk
@endsection

@section('content')

<div class="card">
    {{-- Search & Filter --}}
    <div class="search-bar">
        <form method="GET" action="{{ route('admin.products.index') }}"
              style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;width:100%">
            <div class="search-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="search" class="search-input" placeholder="Cari produk atau SKU..." value="{{ request('search') }}">
            </div>

            <select name="category_id" class="form-control" style="width:auto;padding:9px 12px">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                            {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <select name="stock_filter" class="form-control" style="width:auto;padding:9px 12px">
                <option value="">Semua Stok</option>
                <option value="low" {{ request('stock_filter') === 'low' ? 'selected' : '' }}>Stok Rendah</option>
                <option value="ok"  {{ request('stock_filter') === 'ok'  ? 'selected' : '' }}>Stok Aman</option>
            </select>

            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['search', 'category_id', 'stock_filter']))
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="table-wrapper">
        <table class="data-table text-center">
            <thead>
                <tr>
                    <th style="width:50px">ID</th>
                    <th class="text-center">Produk</th>
                    <th class="text-center">SKU</th>
                    <th class="text-center">Kategori</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Motilitas</th>
                    <th class="text-center">Status</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td style="color:var(--muted)">{{ $product->id }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                style="width:36px;height:36px;object-fit:cover;
                                border-radius:8px;border:1px solid var(--border)">
                            @else
                                <div style="width:36px;height:36px;border-radius:8px; background:var(--card2);display:flex;
                                align-items:center;justify-content:center;font-size:18px">🧊</div>
                            @endif
                            <div>
                                <div style="font-weight:600;font-size:13px">{{ $product->name }}</div>
                                <div style="font-size:11px;color:var(--muted)">
                                    {{ Str::limit($product->breed, 20) }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <code style="font-size:11px;background:var(--card2); padding:2px 6px;border-radius:4px">{{ $product->sku }}</code>
                    </td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td style="font-weight:600">{{ $product->formatted_price }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <span style="font-weight:600;
                                         color:{{ $product->is_low_stock ? '#f87171' : 'var(--text)' }}">
                                {{ number_format($product->stock) }}
                            </span>
                            @if($product->is_low_stock)
                                <span class="badge badge-danger">Rendah</span>
                            @endif
                        </div>
                    </td>
                    <td>{{ $product->motility ? $product->motility . '%' : '-' }}</td>
                    <td>
                        <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-gray' }}">
                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;justify-content:center">
                            <a href="{{ route('admin.products.show', $product) }}"
                               class="btn btn-secondary btn-icon btn-sm" title="Detail">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary btn-icon btn-sm" title="Edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-icon btn-sm" title="Hapus">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                         width="14" height="14">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6l-1 14H6L5 6"/>
                                        <path d="M10 11v6M14 11v6"/>
                                        <path d="M9 6V4h6v2"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:40px;color:var(--muted)">
                        <div style="font-size:32px;margin-bottom:8px">🧊</div>
                            Belum ada produk.
                        <a href="{{ route('admin.products.create') }}" style="color:var(--accent)">
                            Tambah sekarang
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="card-footer" style="display:flex;align-items:center;justify-content:space-between">
        <span style="color:var(--muted);font-size:12px">
            Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }}
            dari {{ $products->total() }} produk
        </span>
        <div style="display:flex;gap:6px">
            @if($products->onFirstPage())
                <span class="page-btn" style="opacity:.4">←</span>
            @else
                <a href="{{ $products->previousPageUrl() }}" class="page-btn">←</a>
            @endif

            @foreach($products->getUrlRange(
                max(1, $products->currentPage() - 2),
                min($products->lastPage(), $products->currentPage() + 2)
            ) as $page => $url)
                <a href="{{ $url }}"
                   class="page-btn {{ $page == $products->currentPage() ? 'active' : '' }}">
                    {{ $page }}
                </a>
            @endforeach

            @if($products->hasMorePages())
                <a href="{{ $products->nextPageUrl() }}" class="page-btn">→</a>
            @else
                <span class="page-btn" style="opacity:.4">→</span>
            @endif
        </div>
    </div>
</div>

@endsection