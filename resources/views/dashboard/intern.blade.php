@extends('layouts.app')

@section('title', 'Dashboard Siswa Magang')

@section('content')
@if(!auth()->user()->internProfile?->building_id)
    <div class="alert alert-warning border-0 rounded-4 shadow-sm mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 p-3">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-warning text-dark p-2 rounded-circle">
                <i class="bi bi-hourglass-split fs-4"></i>
            </div>
            <div>
                <div class="fw-bold text-dark">Penempatan Cabang Magang: Menunggu Penempatan oleh Admin</div>
                <div class="small text-secondary">Administrator Geeko akan menentukan cabang penempatan dan shift kerja Anda. Silakan lengkapi profil Anda jika belum lengkap.</div>
            </div>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn btn-warning btn-sm rounded-pill px-3 fw-semibold text-nowrap">
            <i class="bi bi-person-fill-gear me-1"></i> Cek Profil Pribadi
        </a>
    </div>
@endif

<div class="row g-4 mb-4">
    <!-- Profile & Shift Card -->
    <div class="col-md-5">
        <div class="card p-4 border-0 bg-white h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fs-2" style="width: 60px; height: 60px;">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">{{ auth()->user()->name }}</h5>
                    <span class="text-primary fw-semibold small">{{ auth()->user()->internProfile?->intern_code ?? 'GKO-INTERN' }}</span>
                </div>
            </div>

            <div class="border-top pt-3">
                <div class="d-flex justify-content-between py-1 small">
                    <span class="text-muted">Asal Sekolah:</span>
                    <span class="fw-semibold text-dark">{{ auth()->user()->internProfile?->school?->name ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-1 small">
                    <span class="text-muted">Kelas:</span>
                    <span class="fw-semibold text-dark">{{ auth()->user()->internProfile?->class_name ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-1 small">
                    <span class="text-muted">Lokasi Magang:</span>
                    <span class="fw-semibold text-dark">{{ auth()->user()->internProfile?->building?->name ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-1 small">
                    <span class="text-muted">Jam Kerja Shift:</span>
                    <span class="fw-semibold text-dark">
                        {{ auth()->user()->internProfile?->shift ? auth()->user()->internProfile->shift->time_in . ' - ' . auth()->user()->internProfile->shift->time_out : '-' }}
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-1 mt-1 pt-2 border-top small">
                    <span class="text-muted">Total Poin Siswa:</span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold">
                        <i class="bi bi-star-fill me-1"></i> {{ number_format($totalPoints ?? 0, 0, ',', '.') }} Poin
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Action Card -->
    <div class="col-md-7">
        <div class="card p-4 border-0 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-camera me-1 text-primary"></i> Absensi Hari Ini
                </h5>
                <span class="text-muted small">{{ \Carbon\Carbon::today()->translatedFormat('l, d F Y') }}</span>
            </div>

            @if(!$presenceToday)
                <div class="p-4 bg-light rounded-3 text-center my-auto">
                    <div class="text-muted mb-2">Anda belum melakukan absensi masuk hari ini.</div>
                    <a href="{{ route('presences.create') }}" class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm">
                        <i class="bi bi-camera-fill me-2"></i> Buka Kamera Absen Masuk
                    </a>
                </div>
            @elseif($presenceToday && !$presenceToday->time_out)
                <div class="p-4 bg-success-subtle border border-success-subtle rounded-3 text-center my-auto">
                    <div class="d-inline-flex p-2 bg-success text-white rounded-circle mb-2">
                        <i class="bi bi-check-lg fs-4"></i>
                    </div>
                    <h5 class="fw-bold text-success mb-1">Sudah Absen Masuk</h5>
                    <p class="text-muted small mb-3">
                        Waktu Masuk: <b>{{ $presenceToday->time_in }}</b> (Status: <span class="{{ $presenceToday->status_badge_class }}">{{ $presenceToday->status_label }}</span>)
                    </p>
                    <a href="{{ route('presences.create') }}" class="btn btn-danger rounded-pill px-4 shadow-sm">
                        <i class="bi bi-box-arrow-left me-1"></i> Buka Kamera Absen Pulang
                    </a>
                </div>
            @else
                <div class="p-4 bg-light rounded-3 text-center my-auto">
                    <div class="text-success fs-1 mb-2"><i class="bi bi-check-circle-fill"></i></div>
                    <h5 class="fw-bold text-dark mb-1">Absensi Hari Ini Lengkap</h5>
                    <p class="text-muted small mb-0">
                        Masuk: <b>{{ $presenceToday->time_in }}</b> | Pulang: <b>{{ $presenceToday->time_out }}</b>
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Recent Logbooks and Presence -->
<div class="row g-4">
    <!-- Recent Presences -->
    <div class="col-md-6">
        <div class="card border-0 bg-white">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark">Riwayat Kehadiran Terakhir</h6>
                <a href="{{ route('presences.index') }}" class="small text-primary text-decoration-none">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Tanggal</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th class="text-end pe-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPresences as $p)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $p->presence_date->translatedFormat('d M Y') }}</td>
                                <td>{{ $p->time_in ?? '-' }}</td>
                                <td>{{ $p->time_out ?? '-' }}</td>
                                <td class="text-end pe-3">
                                    <span class="{{ $p->status_badge_class }}">{{ $p->status_label }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada data kehadiran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Logbooks -->
    <div class="col-md-6">
        <div class="card border-0 bg-white">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark">Catatan Logbook Terakhir</h6>
                <a href="{{ route('logbooks.create') }}" class="btn btn-sm btn-primary rounded-pill px-3">
                    <i class="bi bi-plus-lg me-1"></i> Tulis Logbook
                </a>
            </div>
            <div class="p-3">
                @forelse($recentLogbooks as $log)
                    <div class="p-3 bg-light rounded-3 mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-dark">{{ $log->work_type }}</span>
                            @if($log->job_point > 0)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">+{{ $log->job_point }} Poin</span>
                            @endif
                        </div>
                        <p class="text-muted small mb-1">{{ Str::limit($log->description, 80) }}</p>
                        <small class="text-secondary"><i class="bi bi-calendar3 me-1"></i> {{ $log->log_date->translatedFormat('d F Y') }}</small>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">
                        Belum ada catatan logbook yang dibuat.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
