@extends('admin.layouts.app')

@section('title', 'Pengaturan')

@section('content')

<div class="page-content">
    <div class="page-header mb-4">
        <h2 class="mb-1">⚙️ Pengaturan Sistem</h2>
        <p class="text-muted">
            Kelola informasi toko, keamanan akun, dan kategori produk.
        </p>
    </div>
    <div class="settings-grid">
        {{-- INFORMASI TOKO --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">🏪 Informasi Toko</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.general') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Nama Toko</label>
                        <input type="text" name="store_name" class="form-control" value="{{ old('store_name', auth()->user()->name) }}">
                    </div>

                    <div class="form-group">
                        <label>Email Toko</label>
                        <input type="email" name="store_email" class="form-control" value="{{ old('store_email', auth()->user()->email) }}">
                    </div>

                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="store_phone" class="form-control" value="{{ old('store_phone', auth()->user()->phone) }}">
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="store_address" class="form-control" rows="4">{{ old('store_address', auth()->user()->address) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        {{-- KEAMANAN --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">🔐 Keamanan Akun</h5>
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin:0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.settings.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Password Lama</label>
                        <input type="password" name="current_password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-warning">
                        Ganti Password
                    </button>
                </form>
            </div>

            {{-- KATEGORI --}}
            <div class="card" style="grid-column: span 2;">
                <div class="card-header">
                    <h5 class="card-title">Kelola Kategori Produk</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.settings.categories') }}">
                        @csrf
                        @method('PUT')

                        <div class="category-row">
                        <input type="text" name="categories[0][name]" class="form-control" value="Sapi">
                            <button type="submit" class="btn btn-success">
                                Tambah Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection