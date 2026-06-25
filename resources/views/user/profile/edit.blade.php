@extends('user.layouts.layouts')

@section('content')

<section class="py-5 bg-light">
    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card border-0 shadow rounded-4">

                    <div class="card-body p-4">

                        <h3 class="fw-bold mb-4">
                            Data Diri & Alamat Pengiriman
                        </h3>

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST"
                              action="{{ route('profile.update') }}">

                            @csrf
                            @method('PUT')

                            <div class="row g-3">

                                <!-- NAMA -->
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Nama Lengkap *
                                    </label>

                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           value="{{ old('name', auth()->user()->name) }}"
                                           required>
                                </div>

                                <!-- TELEPON -->
                                <div class="col-md-6">
                                    <label class="form-label">
                                        No. Telepon *
                                    </label>

                                    <input type="text"
                                           name="phone"
                                           class="form-control"
                                           value="{{ old('phone', auth()->user()->phone) }}"
                                           required>
                                </div>

                                <!-- EMAIL -->
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Email
                                    </label>

                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           value="{{ old('email', auth()->user()->email) }}">
                                </div>

                                <!-- INSTANSI -->
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Instansi
                                    </label>

                                    <input type="text"
                                           name="instansi"
                                           class="form-control"
                                           value="{{ old('instansi', auth()->user()->instansi) }}">
                                </div>

                                <!-- ALAMAT -->
                                <div class="col-12 mt-4">
                                    <h5 class="fw-bold">
                                        Alamat Pengiriman
                                    </h5>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        Alamat Lengkap *
                                    </label>

                                    <textarea name="address"
                                              class="form-control"
                                              rows="3"
                                              required>{{ old('address', auth()->user()->address) }}</textarea>
                                </div>

                                <!-- PROVINSI -->
                                <div class="col-md-4">
                                    <label class="form-label">
                                        Provinsi *
                                    </label>

                                    <input type="text"
                                           name="province"
                                           class="form-control"
                                           value="{{ old('province', auth()->user()->province) }}"
                                           required>
                                </div>

                                <!-- KOTA -->
                                <div class="col-md-4">
                                    <label class="form-label">
                                        Kota *
                                    </label>

                                    <input type="text"
                                           name="city"
                                           class="form-control"
                                           value="{{ old('city', auth()->user()->city) }}"
                                           required>
                                </div>

                                <!-- KODE POS -->
                                <div class="col-md-4">
                                    <label class="form-label">
                                        Kode Pos
                                    </label>

                                    <input type="text"
                                           name="kode_pos"
                                           class="form-control"
                                           value="{{ old('kode_pos', auth()->user()->kode_pos) }}">
                                </div>

                                <!-- BUTTON -->
                                <div class="col-12 mt-4">

                                    <button type="submit"
                                            class="btn btn-danger px-4 rounded-pill">

                                        Simpan Data

                                    </button>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection