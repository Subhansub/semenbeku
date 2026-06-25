@extends('admin.layouts.app')

@section('content')

<div class="container mt-4">
    <h3>Tambah Customer</h3>
    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('admin.customers.store') }}" method="POST">
                @csrf

                {{-- NAMA --}}
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                {{-- TELEPON --}}
                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                {{-- ALAMAT --}}
                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="address" class="form-control"></textarea>
                </div>

                {{-- KOTA --}}
                <div class="mb-3">
                    <label>Kota</label>
                    <input type="text" name="city" class="form-control">
                </div>

                {{-- PROVINSI --}}
                <div class="mb-3">
                    <label>Provinsi</label>
                    <input type="text" name="province" class="form-control">
                </div>

                {{-- TIPE --}}
                <div class="mb-3">
                    <label>Tipe Customer</label>
                    <select name="type" class="form-control" required>
                        <option value="individual">Individual</option>
                        <option value="company">Company</option>
                        <option value="cooperative">Cooperative</option>
                    </select>
                </div>

                {{-- PERUSAHAAN --}}
                <div class="mb-3">
                    <label>Nama Perusahaan</label>
                    <input type="text" name="company_name" class="form-control">
                </div>

                {{-- NPWP --}}
                {{--<div class="mb-3">
                    <label>NPWP</label>
                    <input type="text" name="npwp" class="form-control">
                </div>--}}

                <button class="btn btn-primary">
                    Simpan Customer
                </button>
            </form>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>

@endsection