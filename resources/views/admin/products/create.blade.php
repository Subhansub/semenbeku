@extends('admin.layouts.app')

@section('title', isset($product) ? 'Edit Produk' : 'Tambah Produk')
@section('page-title', isset($product) ? 'Edit Produk' : 'Tambah Produk Baru')
@section('page-subtitle', 'Isi informasi lengkap produk semen beku')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <a href="{{ route('admin.products.index') }}">Produk</a> /
    {{ isset($product) ? 'Edit' : 'Tambah' }}
@endsection

@section('content')

<form method="POST"
      action="{{ isset($product) ? route('admin.products.update', $product): route('admin.products.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if(isset($product)) @method('PUT') @endif

    <div class="grid-2">

        {{-- Kolom Kiri --}}
        <div style="display:flex;flex-direction:column;gap:20px">

            {{-- Informasi Dasar --}}
            <div class="card">
                <div class="card-header"><span class="card-title">Informasi Dasar</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Nama Produk *</label>
                        <input type="text" name="name" class="form-control" required value="{{ old('name', $product->name ?? '') }}" placeholder="cth. Semen Beku LN Limousin Import">
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div> {{-- <div class="form-row">--}}
                        <div class="form-group">
                            <label class="form-label">SKU *</label>
                            <input type="text" name="sku" class="form-control" required value="{{ old('sku', $product->sku ?? '') }}" placeholder="SB-LIM-001"
                                {{ isset($product) ? 'readonly' : '' }} style="{{ isset($product) ? 'opacity:.6' : '' }}">
                            @error('sku') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kategori *</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Deskripsi singkat produk...">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Spesifikasi Teknis --}}
            <div class="card">
                <div class="card-header"><span class="card-title">Spesifikasi Teknis</span></div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Ras / Breed</label>
                            <input type="text" name="breed" class="form-control" value="{{ old('breed', $product->breed ?? '') }}" placeholder="cth. Limousin, Simental, Angus">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Asal Negara</label>
                            <input type="text" name="origin" class="form-control" value="{{ old('origin', $product->origin ?? '') }}" placeholder="cth. Australia, Amerika Serikat">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Motilitas (%)</label>
                            <input type="number" name="motility" class="form-control" step="0.1" min="0" max="100"
                                value="{{ old('motility', $product->motility ?? '') }}" placeholder="cth. 40.5">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Konsentrasi (juta/ml)</label>
                            <input type="number" name="concentration" class="form-control" step="0.01" min="0"
                                value="{{ old('concentration', $product->concentration ?? '') }}" placeholder="cth. 25.00">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div style="display:flex;flex-direction:column;gap:20px">

            {{-- Harga & Stok --}}
            <div class="card">
                <div class="card-header"><span class="card-title">Harga & Stok</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Harga per Straw (Rp) *</label>
                        <input type="number" name="price" class="form-control" required min="0" step="500" value="{{ old('price', $product->price ?? '') }}" placeholder="cth. 150000">
                        @error('price') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Stok (straw) *</label>
                            <input type="number" name="stock" class="form-control" required min="0" value="{{ old('stock', $product->stock ?? 0) }}">
                            @error('stock') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Stok Minimum (alert)</label>
                            <input type="number" name="min_stock" class="form-control" min="0" value="{{ old('min_stock', $product->min_stock ?? 50) }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Gambar --}}
            <div class="card">
                <div class="card-header"><span class="card-title">Gambar Produk</span></div>
                <div class="card-body">
                    @if(isset($product) && $product->image)
                        <div style="margin-bottom:14px;border-radius:10px; overflow:hidden;border:1px solid var(--border)">
                            <img src="{{ $product->image_url }}" alt="Gambar produk" style="width:100%;height:160px;object-fit:cover">
                        </div>
                    @endif
                    <label class="form-label">Upload Gambar</label>
                    <input type="file" name="image" accept="image/*" class="form-control" onchange="previewImage(this)">
                    <div id="imagePreview" style="margin-top:10px;display:none;border-radius:10px; overflow:hidden;border:1px solid var(--border)">
                        <img id="previewImg" style="width:100%;height:160px;object-fit:cover">
                    </div>
                    <div style="margin-top:6px;font-size:11px;color:var(--muted)">
                        JPG, PNG, WebP — maks. 2MB
                    </div>
                </div>
            </div>

            {{-- Status --}}
            <div class="card">
                <div class="card-header"><span class="card-title">Status Produk</span></div>
                <div class="card-body">
                    <label style="display:flex;align-items:center;gap:12px;cursor:pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--accent)">
                        <div>
                            <div style="font-size:13px;font-weight:600">Produk Aktif</div>
                            <div style="font-size:11px;color:var(--muted)">Produk akan ditampilkan di halaman pemesanan</div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Actions --}}
            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary" style="flex:1">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         width="15" height="15">
                        <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    {{ isset($product) ? 'Simpan Perubahan' : 'Tambah Produk' }}
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush