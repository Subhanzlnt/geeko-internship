@extends('layouts.app')

@section('title', 'Tambah Akun Guru & Pembimbing')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-md-9">
        <div class="card border-0 bg-white p-4 shadow-sm rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-person-plus-fill text-primary me-2"></i> Tambah Akun Guru / Pembimbing
                    </h5>
                    <p class="text-muted small mb-0">Buatkan akun untuk guru/dosen agar dapat memonitor siswa magang</p>
                </div>
                <a href="{{ route('admin.mentors.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 px-3 small border-0 mb-4 rounded-3">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon lengkapi data berikut:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.mentors.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Nama Lengkap Guru / Pembimbing <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nama Lengkap" required autofocus>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Alamat Email Login <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="guru@sekolah.sch.id" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="0812-xxxx-xxxx" required>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">Asal Sekolah / Instansi Binaan <span class="text-danger">*</span></label>
                        <a href="{{ route('admin.schools.create') }}" target="_blank" class="small text-decoration-none text-primary">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Sekolah Baru
                        </a>
                    </div>
                    <select name="school_id" class="form-select" required>
                        <option value="">-- Pilih Sekolah / Kampus --</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>
                                {{ $school->name }} @if($school->type) ({{ $school->type }}) @endif
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text small text-muted">Guru ini akan otomatis memonitor seluruh siswa magang dari sekolah yang dipilih di atas.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Password Akun <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>

                <hr class="my-4">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.mentors.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-semibold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Akun Guru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
