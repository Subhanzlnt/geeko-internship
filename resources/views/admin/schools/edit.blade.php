@extends('layouts.app')

@section('title', 'Edit Sekolah / Universitas')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="card border-0 bg-white p-4 shadow-sm rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Edit Data Instansi (Sekolah / Kampus)
                    </h5>
                    <p class="text-muted small mb-0">{{ $school->name }} (ID #{{ $school->id }})</p>
                </div>
                <a href="{{ route('admin.schools.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- Stats badges -->
            <div class="row g-2 mb-4">
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3 border d-flex align-items-center gap-3">
                        <div class="bg-primary-subtle text-primary rounded-circle p-2 fs-4">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Siswa Magang Terdaftar</div>
                            <div class="fw-bold fs-5 text-dark">{{ $school->intern_profiles_count }} Peserta</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3 border d-flex align-items-center gap-3">
                        <div class="bg-secondary-subtle text-secondary rounded-circle p-2 fs-4">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Guru / Dosen Pembimbing</div>
                            <div class="fw-bold fs-5 text-dark">{{ $school->mentors_count }} Orang</div>
                        </div>
                    </div>
                </div>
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

            <form action="{{ route('admin.schools.update', $school->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-secondary">
                            Nama Sekolah / Universitas <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $school->name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">
                            Kategori / Jenjang Instansi
                        </label>
                        <select name="type" class="form-select">
                            <option value="SMK" {{ old('type', $school->type) == 'SMK' ? 'selected' : '' }}>SMK (Sekolah Menengah Kejuruan)</option>
                            <option value="Universitas" {{ old('type', $school->type) == 'Universitas' ? 'selected' : '' }}>Universitas / Institut</option>
                            <option value="Politeknik" {{ old('type', $school->type) == 'Politeknik' ? 'selected' : '' }}>Politeknik / Vokasi</option>
                            <option value="SMA / MA" {{ old('type', $school->type) == 'SMA / MA' ? 'selected' : '' }}>SMA / MA</option>
                            <option value="Lainnya" {{ old('type', $school->type) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">
                            No. Telepon / WhatsApp Humas
                        </label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $school->phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">
                            Email Resmi Instansi 
                        </label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $school->email) }}">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">
                        Alamat Lengkap Instansi
                    </label>
                    <textarea name="address" rows="3" class="form-control">{{ old('address', $school->address) }}</textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                    <a href="{{ route('admin.schools.index') }}" class="btn btn-light rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-check-lg me-1"></i> Perbarui Data Instansi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
