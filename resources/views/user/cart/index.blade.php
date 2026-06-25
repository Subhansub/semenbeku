@extends('user.layouts.layouts')

@section('body-class', 'page-katalog')

@section('content')

<div class="cart-wrap">
    <div class="container" style="max-width: 960px;">
        <div class="mb-4">
            <div class="icon-box">
                🛒
            </div>
            <h2 class="text-white fw-bold">
                Keranjang Belanja
            </h2>
        </div>

        @if($cart && $cart->items->count() > 0)

            @php
                $totalQty = $cart->items->sum(function ($i) {
                    return $i->qty ?? $i->quantity ?? 1;
                });
            @endphp

            <form action="{{ route('cart.checkout.selected') }}" method="POST">
                @csrf
                <div class="cart-layout">
                    {{-- LIST PRODUK --}}
                    <div class="card-box">
                        <div class="card-box-header">
                            <div class="d-flex align-items-center gap-2">
                                <input type="checkbox" id="checkAll" class="item-check">
                                <span>
                                    🏪 Produk Saya
                                </span>
                            </div>
                            <span class="item-count-badge">
                                {{ $totalQty }} item
                            </span>
                        </div>

                        @foreach($cart->items as $item)
                            @php
                                $product = $item->product;

                                $qty = $item->qty ?? $item->quantity ?? 1;

                                $price = $item->price ?? 0;

                                $total = $price * $qty;
                            @endphp

                            <div class="item-row">

                                {{-- CHECKBOX --}}
                                <input type="checkbox" name="selected_items[]" value="{{ $item->id }}" class="item-check item-checkbox" data-price="{{ $price }}" data-qty="{{ $qty }}">

                                {{-- GAMBAR --}}
                                @if($product && $product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="item-thumb" alt="{{ $product->name }}">
                                @else
                                    <div class="item-thumb">
                                        🛍️
                                    </div>
                                @endif

                                {{-- INFO --}}
                                <div class="item-info">
                                    <div class="item-name">
                                        {{ $product->name ?? 'Produk tidak ditemukan' }}
                                    </div>
                                    <div class="item-price-each">
                                        Rp {{ number_format($price, 0, ',', '.') }} / pcs
                                    </div>
                                    <div class="item-qty">
                                        Qty: {{ $qty }}
                                    </div>
                                </div>

                                {{-- TOTAL --}}
                                <div class="item-right">
                                    <div class="item-total">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </div>

                                    {{-- HAPUS --}}
                                    <button type="button" class="btn-hapus"
                                        onclick="removeItem('{{ route('cart.remove', $item->product_id) }}')">
                                        🗑️ Hapus
                                    </button>
                                </div>
                            </div>
                        @endforeach
                </div>

                {{-- RINGKASAN --}}
                <div class="summary-box">
                    <div class="summary-title">
                        Ringkasan Belanja
                    </div>
                    <div class="summary-row">
                        <span>Total Produk</span>
                        <span id="selectedQty">
                            0 item
                        </span>
                    </div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="selectedSubtotal">
                            Rp 0
                        </span>
                    </div>

                    <div class="summary-row">
                        <span>Ongkir</span>
                        <span style="color:#15803d;font-weight:600">
                            Gratis
                        </span>
                    </div>

                    <div class="summary-row total">
                        <span>Total Pembayaran</span>
                        <span id="selectedTotal">
                            Rp 0
                        </span>
                    </div>

                    {{-- CHECKOUT --}}
                    <button type="submit" class="btn-checkout" onclick="return validateCheckout()">
                        ✅ Checkout Sekarang
                    </button>
            </form>
                    {{-- KOSONGKAN --}}
                    <form action="{{ route('cart.clear') }}" method="POST">

                        @csrf

                        <button type="submit" class="btn-clear">
                                🗑️ Kosongkan Keranjang
                        </button>
                    </form>
                </div>
            </div>

        @else
            <div class="empty-cart">
                <div class="empty-icon">
                    🛒
                </div>
                <p class="mb-0 fs-5">
                    Keranjang kamu masih kosong
                </p>
            </div>
        @endif
    </div>
</div>

{{-- HIDDEN REMOVE FORM --}}
<form id="remove-form" method="POST" style="display:none;">
    @csrf
</form>

{{-- SCRIPT --}}
<script>

    function validateCheckout()
    {
        const checked =
            document.querySelectorAll('.item-checkbox:checked');

        if (checked.length === 0) {

            alert('Pilih minimal 1 produk terlebih dahulu');

            return false;
        }

        return true;
    }

    function removeItem(url)
    {
        const form =
            document.getElementById('remove-form');

        form.action = url;

        form.submit();
    }

    const checkAll =
        document.getElementById('checkAll');

    const itemCheckboxes =
        document.querySelectorAll('.item-checkbox');

    const selectedQty =
        document.getElementById('selectedQty');

    const selectedSubtotal =
        document.getElementById('selectedSubtotal');

    const selectedTotal =
        document.getElementById('selectedTotal');

    // CHECK ALL
    checkAll.addEventListener('change', function () {

        itemCheckboxes.forEach(function (checkbox) {

            checkbox.checked = checkAll.checked;

        });

        updateSummary();

    });

    // CHECKBOX ITEM
    itemCheckboxes.forEach(function (checkbox) {

        checkbox.addEventListener('change', function () {

            updateSummary();

            const totalItems =
                itemCheckboxes.length;

            const checkedItems =
                document.querySelectorAll('.item-checkbox:checked').length;

            checkAll.checked =
                totalItems === checkedItems;

        });

    });

    // UPDATE TOTAL
    function updateSummary()
    {
        let totalQty = 0;

        let totalPrice = 0;

        document.querySelectorAll('.item-checkbox:checked')
            .forEach(function (checkbox) {

                const price =
                    parseInt(checkbox.dataset.price);

                const qty =
                    parseInt(checkbox.dataset.qty);

                totalQty += qty;

                totalPrice += price * qty;

            });

        selectedQty.innerText =
            totalQty + ' item';

        selectedSubtotal.innerText =
            'Rp ' + totalPrice.toLocaleString('id-ID');

        selectedTotal.innerText =
            'Rp ' + totalPrice.toLocaleString('id-ID');
    }

    // LOAD AWAL
    updateSummary();

</script>

@endsection