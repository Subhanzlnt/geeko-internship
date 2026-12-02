@extends('layouts.app')

@section('title', 'Tambah Sekolah / Universitas Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="card border-0 bg-white p-4 shadow-sm rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-building-add text-primary me-2"></i> Tambah Instansi (Sekolah / Kampus)
                    </h5>
                    <p class="text-muted small mb-0">Daftarkan sekolah atau universitas asal peserta magang baru</p>
                </div>
                <a href="{{ route('admin.schools.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 px-3 small border-0 mb-4 rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.schools.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-secondary">
                            Nama Sekolah / Universitas <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="SMK Negeri 1 Surabaya / Universitas Negeri Surabaya" required autofocus>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">
                            Kategori / Jenjang Instansi
                        </label>
                        <select name="type" class="form-select">
                            <option value="SMK" {{ old('type') == 'SMK' ? 'selected' : '' }}>SMK (Sekolah Menengah Kejuruan)</option>
                            <option value="Universitas" {{ old('type') == 'Universitas' ? 'selected' : '' }}>Universitas / Institut</option>
                            <option value="Politeknik" {{ old('type') == 'Politeknik' ? 'selected' : '' }}>Politeknik / Vokasi</option>
                            <option value="SMA / MA" {{ old('type') == 'SMA / MA' ? 'selected' : '' }}>SMA / MA</option>
                            <option value="Lainnya" {{ old('type') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">
                            No. Telepon / WhatsApp Humas
                        </label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="031--xxxxxxx atau 0812-xxxx-xxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">
                            Email Resmi Instansi 
                        </label>
                        <input type="" name="email" class="form-control" value="{{ old('email') }}" placeholder="instansi@domain.com">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">
                        Alamat Lengkap Instansi
                    </label>
                    <textarea name="address" rows="3" class="form-control" placeholder="Jl. Raya No. XX, Kelurahan, Kecamatan, Kota / Kabupaten...">{{ old('address') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.schools.index') }}" class="btn btn-light rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Instansi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
