@extends('layouts.app')

@section('title', 'Dashboard Administrator')

@section('content')
<div class="row g-3 mb-4">
    <!-- Stat 1: Total Interns -->
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-medium">Total Siswa Aktif</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalInterns }}</h3>
                </div>
                <div class="bg-primary-subtle text-primary p-3 rounded-circle">
                    <i class="bi bi-people fs-4"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top">
                <a href="{{ route('interns.index') }}" class="small text-primary text-decoration-none fw-medium">
                    Lihat semua siswa <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 2: Presences Today -->
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-medium">Absen Hadir Hari Ini</span>
                    <h3 class="fw-bold text-success mt-1 mb-0">{{ $presencesToday }}</h3>
                </div>
                <div class="bg-success-subtle text-success p-3 rounded-circle">
                    <i class="bi bi-calendar-check fs-4"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top">
                <a href="{{ route('presences.index') }}" class="small text-success text-decoration-none fw-medium">
                    Data kehadiran hari ini <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 3: Late Today -->
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-medium">Siswa Terlambat</span>
                    <h3 class="fw-bold text-warning mt-1 mb-0">{{ $lateToday }}</h3>
                </div>
                <div class="bg-warning-subtle text-warning p-3 rounded-circle">
                    <i class="bi bi-clock-history fs-4"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top">
                <span class="small text-muted">Perlu pembinaan shift</span>
            </div>
        </div>
    </div>

    <!-- Stat 4: Pending Logbooks -->
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-medium">Logbook Butuh Review</span>
                    <h3 class="fw-bold text-danger mt-1 mb-0">{{ $pendingLogbooks }}</h3>
                </div>
                <div class="bg-danger-subtle text-danger p-3 rounded-circle">
                    <i class="bi bi-journal-text fs-4"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top">
                <a href="{{ route('logbooks.index', ['status' => 'submitted']) }}" class="small text-danger text-decoration-none fw-medium">
                    Verifikasi sekarang <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Table: Presences Today -->
<div class="card border-0 bg-white">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-dark">
            <i class="bi bi-clock me-2 text-primary"></i> Aktivitas Absensi Hari Ini ({{ \Carbon\Carbon::today()->translatedFormat('d F Y') }})
        </h5>
        <a href="{{ route('presences.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            Lihat Riwayat Lengkap
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Siswa Magang</th>
                    <th>Sekolah</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                    <th>Foto Selfie</th>
                    <th class="text-end pe-4">Lokasi GPS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPresences as $presence)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-semibold text-dark">{{ $presence->user->name }}</div>
                            <small class="text-muted">{{ $presence->user->internProfile?->intern_code ?? '-' }}</small>
                        </td>
                        <td>{{ $presence->user->internProfile?->school?->name ?? '-' }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-box-arrow-in-right text-success me-1"></i> {{ $presence->time_in ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-box-arrow-left text-danger me-1"></i> {{ $presence->time_out ?? 'Belum pulang' }}
                            </span>
                        </td>
                        <td>
                            <span class="{{ $presence->status_badge_class }}">
                                {{ $presence->status_label }}
                            </span>
                        </td>
                        <td>
                            @if($presence->picture_in)
                                <a href="{{ asset('storage/' . $presence->picture_in) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $presence->picture_in) }}" class="rounded shadow-sm border" width="45" height="45" style="object-fit: cover;">
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            @if($presence->latitude_in && $presence->longitude_in)
                                <a href="https://maps.google.com/?q={{ $presence->latitude_in }},{{ $presence->longitude_in }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Maps
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                            Belum ada siswa yang melakukan absensi hari ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
