@extends('layouts.app')

@section('title', 'Profil Pribadi Siswa Magang')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-md-10">
        <!-- Status Penempatan Alert Card -->
        @if($user->isIntern())
            @php
                $profile = $user->internProfile;
                $hasPlacement = $profile && $profile->building_id;
            @endphp

            @if($hasPlacement)
                <div class="card border-0 bg-success-subtle border-start border-success border-4 p-4 rounded-4 shadow-sm mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success text-white p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                            <i class="bi bi-geo-alt-fill fs-4"></i>
                        </div>
                        <div>
                            <span class="badge bg-success px-3 py-1 rounded-pill mb-1">Penempatan Aktif</span>
                            <h5 class="fw-bold text-dark mb-1">
                                Cabang Penempatan: {{ $profile->building->name }}
                            </h5>
                            <p class="text-secondary small mb-0">
                                <i class="bi bi-pin-map me-1"></i> {{ $profile->building->address }} 
                                @if($profile->shift)
                                    | <i class="bi bi-clock me-1"></i> Shift: <b>{{ $profile->shift->name }}</b> ({{ substr($profile->shift->time_in, 0, 5) }} - {{ substr($profile->shift->time_out, 0, 5) }} WIB)
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="card border-0 bg-warning-subtle border-start border-warning border-4 p-4 rounded-4 shadow-sm mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-warning text-dark p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                            <i class="bi bi-hourglass-split fs-4"></i>
                        </div>
                        <div>
                            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-1">Menunggu Penempatan</span>
                            <h5 class="fw-bold text-dark mb-1">
                                Penempatan Cabang Magang Belum Ditentukan
                            </h5>
                            <p class="text-secondary small mb-0">
                                Administrator Geeko akan menentukan cabang penempatan dan shift kerja Anda segera. Pastikan Anda telah melengkapi seluruh data pribadi di bawah ini.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        @endif

        <!-- Card Form Profil -->
        <div class="card border-0 bg-white shadow-sm p-4 rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-person-circle text-primary me-2"></i> Data Profil Pribadi
                    </h5>
                    <p class="text-muted small mb-0">Lengkapi identitas diri, asal sekolah, dan informasi kontak Anda</p>
                </div>
                @if($user->isIntern() && $user->internProfile && $user->internProfile->intern_code)
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill font-monospace">
                        <i class="bi bi-qr-code me-1"></i> {{ $user->internProfile->intern_code }}
                    </span>
                @endif
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show small border-0 mb-4 rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show small border-0 mb-4 rounded-3" role="alert">
                    <i class="bi bi-info-circle-fill me-1"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger py-2 px-3 small border-0 mb-4 rounded-3">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon perbaiki data berikut:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Foto Profil / Avatar -->
                <div class="d-flex align-items-center gap-3 mb-4 p-3 bg-light rounded-3">
                    <div class="position-relative">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" class="rounded-circle border border-2 border-white shadow-sm" width="70" height="70" style="object-fit: cover;">
                        @else
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4 shadow-sm" style="width: 70px; height: 70px;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <label class="form-label small fw-semibold text-secondary mb-1">Unggah Foto Profil</label>
                        <input type="file" name="avatar" class="form-control form-control-sm" accept="image/png, image/jpeg, image/webp">
                        <div class="form-text small text-muted">Format: JPG, PNG, atau WebP (Maksimal 2MB).</div>
                    </div>
                </div>

                <!-- Nama Lengkap & Email -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Alamat Email (Akun Login)</label>
                        <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly disabled style="cursor: not-allowed;">
                        <div class="form-text small text-muted">Email tidak dapat diubah karena merupakan identitas akun login.</div>
                    </div>
                </div>

                <!-- Nomor HP / WhatsApp -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Nomor WhatsApp / HP Aktif <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-whatsapp text-success"></i></span>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="0812-xxxx-xxxx" required>
                    </div>
                </div>

                @if($user->isIntern())
                    <!-- Asal Sekolah / Kampus & Kelas/Jurusan -->
                    @php
                        $currentSchoolId = old('school_id', $user->internProfile->school_id ?? null);
                    @endphp
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Asal Sekolah / Kampus</label>
                            <select name="school_id" id="school_id" class="form-select">
                                <option value="">-- Pilih Sekolah / Kampus --</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}" {{ $currentSchoolId == $school->id ? 'selected' : '' }}>
                                        {{ $school->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text small text-muted">Sekolah tidak ada di daftar? Isi di bawah ini:</div>
                            <input type="text" name="new_school_name" class="form-control form-control-sm mt-1" placeholder="Atau ketik nama sekolah baru jika belum ada">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Kelas / Jurusan</label>
                            <input type="text" name="class_name" class="form-control" value="{{ old('class_name', $user->internProfile->class_name ?? '') }}" placeholder="XII RPL 1 atau S1 Teknik Informatika">
                        </div>
                    </div>

                    <!-- Tempat & Tanggal Lahir -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Tempat Lahir</label>
                            <input type="text" name="birth_place" class="form-control" value="{{ old('birth_place', $user->internProfile->birth_place ?? '') }}" placeholder="Surabaya">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Tanggal Lahir</label>
                            <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $user->internProfile && $user->internProfile->birth_date ? $user->internProfile->birth_date->format('Y-m-d') : '') }}">
                        </div>
                    </div>
                @endif

                <hr class="my-4">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Kembali ke Dashboard
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-semibold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
