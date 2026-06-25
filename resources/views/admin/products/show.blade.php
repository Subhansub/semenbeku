@extends('admin.layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0 fw-bold">Detail Produk</h3>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
            ← Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="row g-4">

                {{-- LEFT: IMAGE --}}
                <div class="col-md-4">
                    <div class="bg-light rounded-4 p-3 text-center h-100 d-flex align-items-center justify-content-center">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}"
                                 class="img-fluid rounded-3"
                                 style="max-height: 320px; object-fit: cover;">
                        @else
                            <span class="text-muted">Tidak ada gambar</span>
                        @endif
                    </div>
                </div>

                {{-- RIGHT: INFO --}}
                <div class="col-md-8">

                    {{-- TITLE + STATUS --}}
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h4 class="fw-bold mb-1">{{ $product->name }}</h4>
                            <small class="text-muted">SKU: {{ $product->sku }}</small>
                        </div>

                        @if($product->is_active)
                            <span class="badge bg-success px-3 py-2 rounded-pill">Aktif</span>
                        @else
                            <span class="badge bg-danger px-3 py-2 rounded-pill">Nonaktif</span>
                        @endif
                    </div>

                    {{-- PRICE CARD --}}
                    <div class="p-3 rounded-4 text-white mb-3"
                         style="background: linear-gradient(135deg, #0d6efd, #0a58ca);">
                        <div class="small opacity-75">Harga Produk</div>
                        <h3 class="mb-0 fw-bold">
                            Rp {{ number_format($product->price) }}
                        </h3>
                    </div>

                    {{-- INFO GRID --}}
                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3">
                                <div class="text-muted small">Kategori</div>
                                <div class="fw-semibold">{{ $product->category->name ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3">
                                <div class="text-muted small">Stok</div>
                                <div class="fw-semibold">{{ $product->stock }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3">
                                <div class="text-muted small">Breed</div>
                                <div class="fw-semibold">{{ $product->breed ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3">
                                <div class="text-muted small">Origin</div>
                                <div class="fw-semibold">{{ $product->origin ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3">
                                <div class="text-muted small">Motility</div>
                                <div class="fw-semibold">{{ $product->motility ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3">
                                <div class="text-muted small">Concentration</div>
                                <div class="fw-semibold">{{ $product->concentration ?? '-' }}</div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            {{-- DESCRIPTION --}}
            <div class="mt-4">
                <div class="border-top pt-3">
                    <h6 class="fw-bold mb-2">Deskripsi Produk</h6>
                    <p class="text-muted mb-0" style="line-height: 1.8;">
                        {{ $product->description ?? 'Tidak ada deskripsi' }}
                    </p>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection