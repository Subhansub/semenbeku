<section class="d-flex justify-content-center">

    <div class="card border-0 shadow-lg rounded-4 w-100">
        <div class="card-body p-4">

            <!-- HEADER -->
            <header class="mb-3 text-center">

                <h4 class="fw-bold text-dark">
                    Data Diri & Alamat
                </h4>

                <p class="text-muted small mb-0">
                    Lengkapi data untuk mempercepat proses pembelian
                </p>

            </header>

            <!-- FORM -->
            <form method="post"
                  action="{{ route('profile.update') }}"
                  class="space-y-3">

                @csrf
                @method('patch')

                <!-- GRID 1 -->
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               class="form-control form-control-sm"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">No. Telepon *</label>
                        <input type="text"
                               name="phone"
                               value="{{ old('phone', $user->phone) }}"
                               class="form-control form-control-sm"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               class="form-control form-control-sm">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Instansi</label>
                        <input type="text"
                               name="instansi"
                               value="{{ old('instansi', $user->instansi) }}"
                               class="form-control form-control-sm">
                    </div>

                </div>

                <!-- ALAMAT -->
                <div class="mt-3">

                    <label class="form-label fw-semibold">
                        Alamat Pengiriman
                    </label>

                    <textarea name="address"
                              rows="2"
                              class="form-control form-control-sm"
                              required>{{ old('address', $user->address) }}</textarea>

                </div>

                <!-- GRID 2 -->
                <div class="row g-3 mt-1">

                    <div class="col-md-4">
                        <label class="form-label">Provinsi *</label>
                        <input type="text"
                               name="province"
                               value="{{ old('province', $user->province) }}"
                               class="form-control form-control-sm"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Kota *</label>
                        <input type="text"
                               name="city"
                               value="{{ old('city', $user->city) }}"
                               class="form-control form-control-sm"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Kode Pos</label>
                        <input type="text"
                               name="kode_pos"
                               value="{{ old('kode_pos', $user->kode_pos) }}"
                               class="form-control form-control-sm">
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-between align-items-center mt-4">

                    <button class="btn btn-success btn-sm px-4">
                        Simpan Data
                    </button>

                    @if (session('status') === 'profile-updated')
                        <small class="text-success">
                            Data berhasil disimpan
                        </small>
                    @endif

                </div>

            </form>

        </div>
    </div>

</section>