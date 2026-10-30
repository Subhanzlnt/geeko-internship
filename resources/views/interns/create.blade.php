@extends('layouts.app')

@section('title', 'Tambah Siswa Magang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-person-plus text-primary me-2"></i> Tambah Siswa Magang
                    </h5>
                    <p class="text-muted small mb-0">Daftarkan akun siswa magang baru ke sistem</p>
                </div>
                <a href="{{ route('interns.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    Kembali
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 small border-0 mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('interns.store') }}" method="POST">
                @csrf
                <h6 class="fw-bold text-primary mb-3">1. Akun Login Siswa</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Ahmad Fauzi" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="ahmad@email.com" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">No. WhatsApp / HP <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="08123456789" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Password Awal <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3">2. Biodata & Asal Sekolah</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Asal Sekolah <span class="text-danger">*</span></label>
                        <select name="school_id" class="form-select" required>
                            <option value="">Pilih Sekolah</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>
                                    {{ $school->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Kelas / Jurusan <span class="text-danger">*</span></label>
                        <input type="text" name="class_name" class="form-control" value="{{ old('class_name') }}" placeholder="Contoh: XII Rekayasa Perangkat Lunak 2" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Tempat Lahir <span class="text-danger">*</span></label>
                        <input type="text" name="birth_place" class="form-control" value="{{ old('birth_place') }}" placeholder="Kota kelahiran" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}" required>
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3">3. Penempatan & Jam Kerja</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Lokasi Gedung / Kantor <span class="text-danger">*</span></label>
                        <select name="building_id" class="form-select" required>
                            <option value="">Pilih Gedung</option>
                            @foreach($buildings as $building)
                                <option value="{{ $building->id }}" {{ old('building_id') == $building->id ? 'selected' : '' }}>
                                    {{ $building->name }} (Radius: {{ $building->radius_meters }}m)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Shift Jam Kerja <span class="text-danger">*</span></label>
                        <select name="shift_id" class="form-select" required>
                            <option value="">Pilih Shift</option>
                            @foreach($shifts as $shift)
                                <option value="{{ $shift->id }}" {{ old('shift_id') == $shift->id ? 'selected' : '' }}>
                                    {{ $shift->name }} ({{ $shift->time_in }} - {{ $shift->time_out }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('interns.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Data Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
