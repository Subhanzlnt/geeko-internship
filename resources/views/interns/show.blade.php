@extends('layouts.app')

@section('title', 'Detail Siswa Magang')

@section('content')
<div class="row g-4">
    <!-- Profile Info Card -->
    <div class="col-md-4">
        <div class="card border-0 bg-white p-4">
            <div class="text-center mb-4">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center fs-1 mb-2" style="width: 80px; height: 80px;">
                    <i class="bi bi-person"></i>
                </div>
                <h5 class="fw-bold text-dark mb-0">{{ $intern->name }}</h5>
                <span class="text-primary fw-semibold small">{{ $intern->internProfile?->intern_code ?? '-' }}</span>
                <div class="mt-2">
                    <span class="badge {{ $intern->internProfile?->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($intern->internProfile?->status ?? 'active') }}
                    </span>
                </div>
            </div>

            <div class="border-top pt-3 small">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Email:</span>
                    <span class="fw-medium text-dark">{{ $intern->email }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">No. HP:</span>
                    <span class="fw-medium text-dark">{{ $intern->phone }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Asal Sekolah:</span>
                    <span class="fw-medium text-dark">{{ $intern->internProfile?->school?->name ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Kelas:</span>
                    <span class="fw-medium text-dark">{{ $intern->internProfile?->class_name ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Tempat, Tgl Lahir:</span>
                    <span class="fw-medium text-dark">{{ $intern->internProfile?->birth_place ?? '-' }}, {{ $intern->internProfile?->birth_date?->translatedFormat('d M Y') ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Gedung Magang:</span>
                    <span class="fw-medium text-dark">{{ $intern->internProfile?->building?->name ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">Shift Kerja:</span>
                    <span class="fw-medium text-dark">{{ $intern->internProfile?->shift?->name ?? '-' }}</span>
                </div>
            </div>

            <div class="mt-4 d-grid gap-2">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('interns.edit', $intern->id) }}" class="btn btn-outline-warning btn-sm rounded-pill">
                        <i class="bi bi-pencil me-1"></i> Edit Data Siswa
                    </a>
                @endif
                <a href="{{ route('interns.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>

    <!-- Presences & Logbooks History -->
    <div class="col-md-8">
        <!-- Kehadiran -->
        <div class="card border-0 bg-white mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-calendar-check text-primary me-2"></i> Riwayat Kehadiran (30 Hari Terakhir)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Tanggal</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Foto Selfie</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($intern->presences as $p)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $p->presence_date->translatedFormat('d M Y') }}</td>
                                <td>{{ $p->time_in ?? '-' }}</td>
                                <td>{{ $p->time_out ?? '-' }}</td>
                                <td><span class="{{ $p->status_badge_class }}">{{ $p->status_label }}</span></td>
                                <td class="text-end pe-3">
                                    @if($p->picture_in)
                                        <a href="{{ asset('storage/' . $p->picture_in) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $p->picture_in) }}" class="rounded border" width="35" height="35" style="object-fit: cover;">
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada rekaman kehadiran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Logbook -->
        <div class="card border-0 bg-white">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-journal-text text-primary me-2"></i> Logbook Harian Terakhir</h6>
            </div>
            <div class="p-3">
                @forelse($intern->logbooks as $log)
                    <div class="p-3 bg-light rounded-3 mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-dark">{{ $log->work_type }}</span>
                            @if($log->job_point > 0)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">+{{ $log->job_point }} Poin</span>
                            @endif
                        </div>
                        <p class="text-muted small mb-1">{{ Str::limit($log->description, 100) }}</p>
                        <small class="text-secondary"><i class="bi bi-calendar3 me-1"></i> {{ $log->log_date->translatedFormat('d F Y') }}</small>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">Belum ada catatan logbook.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
