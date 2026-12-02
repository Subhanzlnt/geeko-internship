@extends('layouts.app')

@section('title', 'Edit Data Siswa Magang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Edit Data Siswa Magang
                    </h5>
                    <p class="text-muted small mb-0">{{ $intern->name }} ({{ $intern->internProfile?->intern_code ?? '-' }})</p>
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

            <form action="{{ route('interns.update', $intern->id) }}" method="POST">
                @csrf
                @method('PUT')

                <h6 class="fw-bold text-primary mb-3">1. Akun Login Siswa</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $intern->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $intern->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">No. WhatsApp / HP <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $intern->phone) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Password Baru (Kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3">2. Biodata & Asal Sekolah</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-semibold text-secondary mb-0">Asal Sekolah / Kampus</label>
                            <a href="{{ route('admin.schools.create') }}" target="_blank" class="small text-decoration-none text-primary">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Baru
                            </a>
                        </div>
                        <select name="school_id" class="form-select">
                            <option value="">-- Belum Memilih Sekolah / Kampus --</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" {{ old('school_id', $intern->internProfile?->school_id) == $school->id ? 'selected' : '' }}>
                                    {{ $school->name }} @if($school->type) ({{ $school->type }}) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Kelas / Jurusan</label>
                        <input type="text" name="class_name" class="form-control" value="{{ old('class_name', $intern->internProfile?->class_name) }}" placeholder="Misal: XII RPL 1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Tempat Lahir</label>
                        <input type="text" name="birth_place" class="form-control" value="{{ old('birth_place', $intern->internProfile?->birth_place) }}" placeholder="Surabaya">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Tanggal Lahir</label>
                        <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $intern->internProfile?->birth_date?->format('Y-m-d')) }}">
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-geo-alt-fill me-1"></i> 3. Penempatan Cabang Geeko & Shift Kerja</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Tempat Magang (Cabang Geeko)</label>
                        <select name="building_id" class="form-select">
                            <option value="">-- Belum Ditempatkan --</option>
                            @foreach($buildings as $building)
                                <option value="{{ $building->id }}" {{ old('building_id', $intern->internProfile?->building_id) == $building->id ? 'selected' : '' }}>
                                    {{ $building->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text small text-muted">CS & Teknisi logbook akan otomatis mengikuti cabang ini.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Shift Jam Kerja</label>
                        <select name="shift_id" class="form-select">
                            <option value="">-- Belum Ditentukan --</option>
                            @foreach($shifts as $shift)
                                <option value="{{ $shift->id }}" {{ old('shift_id', $intern->internProfile?->shift_id) == $shift->id ? 'selected' : '' }}>
                                    {{ $shift->name }} ({{ substr($shift->time_in, 0, 5) }} - {{ substr($shift->time_out, 0, 5) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Status Magang <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="active" {{ old('status', $intern->internProfile?->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="alumni" {{ old('status', $intern->internProfile?->status) == 'alumni' ? 'selected' : '' }}>Alumni</option>
                            <option value="inactive" {{ old('status', $intern->internProfile?->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('interns.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
