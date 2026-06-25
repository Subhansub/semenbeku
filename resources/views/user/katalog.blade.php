@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<section class="katalog" id="katalog" class="py-5 bg-light">
    <div class="container">
        <!-- HEADER -->
        <div class="text-center mb-4">
            <span class="badge bg-danger px-3 py-2 rounded-pill">
                Katalog Produk
            </span>
            <h2 class="fw-bold mt-3">
                Semen Beku <span class="text-danger">Berkualitas Tinggi</span>
            </h2>
            <p class="text-muted">
                Pilih produk unggulan dengan kualitas terbaik untuk peternakan Anda
            </p>
        </div>

        <!-- FILTER -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
            <button class="btn btn-danger btn-sm rounded-pill pill active" data-filter="semua">
                Semua
            </button>
            <button class="btn btn-outline-danger btn-sm rounded-pill pill" data-filter="sapi-potong">
                Sapi
            </button>
            <button class="btn btn-outline-danger btn-sm rounded-pill pill"
                    data-filter="kambing">
                Kambing
            </button>
            <button class="btn btn-outline-danger btn-sm rounded-pill pill"
                    data-filter="kerbau">
                Kerbau
            </button>
        </div>
        
        <!-- PRODUK GRID -->
        <div class="row g-3" id="produkGrid">
            @foreach($products as $product)
            <div class="col-6 col-md-4 col-lg-3 produk-item" data-kategori="{{ $product->category->slug ?? '' }}">
                <div class="card border-0 shadow-sm h-100 product-card">
                    <!-- GAMBAR -->
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-100 product-img" alt="{{ $product->name }}">
                        
                        <!-- BADGE -->
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                            {{ $product->category->name ?? '-' }}
                        </span>
                    </div>

                    <!-- BODY -->
                    <div class="card-body d-flex flex-column">
                        <!-- NAMA -->
                        <h6 class="fw-semibold mb-1 text-truncate">
                            {{ $product->name }}
                        </h6>

                        <!-- DESKRIPSI -->
                        <small class="text-muted mb-2">
                            {{ Str::limit($product->description, 60) }}
                        </small>

                        <!-- STOK -->
                        <small class="text-secondary mb-3">
                            Stok: {{ $product->stock }}
                        </small>

                        <!-- HARGA -->
                        <div class="d-flex align-items-end gap-1 mt-auto">
                            <div class="fw-bold text-danger fs-5">
                                Rp {{ number_format($product->price) }}
                            </div>
                            <small class="text-muted">
                                /dosis
                            </small>
                        </div>

                        <!-- FOOTER -->
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <!-- ACTION -->
                            <div class="d-flex gap-2 align-items-center">
                                <!-- PESAN / CHECKOUT -->
                                <form action="{{ route('cart.add') }}" method="POST" class="d-flex gap-2 align-items-center">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <!-- BUTTON -->
                                    @if($product->stock <= 0)
                                        <button class="btn btn-danger w-100" disabled>
                                            Stok Habis
                                        </button>
                                        @else
                                        <div>
                                            <label class="form-label">
                                                Jumlah
                                            </label>
                                            <input type="number" name="quantity" class="form-control" min="1" max="{{ $product->stock }}" value="1" required>
                                            <small class="text-muted">Stok tersedia: {{ $product->stock }}</small>
                                        </div>
                                        <button type="submit" class="btn btn-danger w-90"><i class="bi bi-bag-check"></i>Beli</button>
                                    @endif
                                </form>
                                <!-- KERANJANG -->
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="btn btn-outline-danger rounded-circle">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOAST SUCCESS --}}
            @if(session('success'))
            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                <div id="toastSuccess" class="toast align-items-center text-bg-success border-0" role="alert">
                    <div class="d-flex">
                        <div class="toast-body fw-semibold">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast">
                        </button>
                    </div>
                </div>
            </div>
            @endif
            
            @endforeach
        </div>
    </div>
</section>

<script>
/* FILTER */
document.querySelectorAll('.pill').forEach(pill => {

    pill.addEventListener('click', function () {

        document.querySelectorAll('.pill')
            .forEach(p => p.classList.remove('active'));

        this.classList.add('active');

        const filter = this.dataset.filter;

        document.querySelectorAll('.produk-item')
            .forEach(item => {

                if (
                    filter === 'semua' ||
                    item.dataset.kategori === filter
                ) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }

            });

    });

});


document.querySelectorAll('input[name="quantity"]')
.forEach(input => {

    input.addEventListener('input', function () {

        let max = parseInt(this.max);

        if (parseInt(this.value) > max) {

            this.value = max;

            alert('Jumlah melebihi stok tersedia');

        }

    });

});

@if(session('success'))

document.addEventListener('DOMContentLoaded', function () {

    const toastEl = document.getElementById('toastSuccess');

    if (toastEl) {

        const toast = new bootstrap.Toast(toastEl, {
            delay: 2000
        });

        toast.show();
    }

});

@endif

</script>

@endsection