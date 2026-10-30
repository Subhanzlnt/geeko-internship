@extends('layouts.app')

@section('title', 'Riwayat Absensi')

@section('content')
<div class="card border-0 bg-white p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1 text-dark">
                <i class="bi bi-calendar-check text-primary me-2"></i> Riwayat Absensi
            </h5>
            <p class="text-muted small mb-0">Daftar rekaman absensi kehadiran siswa magang</p>
        </div>
        @if(auth()->user()->isIntern())
            <a href="{{ route('presences.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-camera-fill me-1"></i> Buka Kamera Absen
            </a>
        @endif
    </div>

    <!-- Filter (Admin/Mentor) -->
    @if(auth()->user()->isAdmin() || auth()->user()->isMentor())
        <form method="GET" action="{{ route('presences.index') }}" class="row g-2 mb-4 bg-light p-3 rounded-3">
            <div class="col-md-4">
                <label class="form-label small text-secondary">Tanggal</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small text-secondary">Status Kehadiran</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="ontime" {{ request('status') == 'ontime' ? 'selected' : '' }}>Tepat Waktu</option>
                    <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Terlambat</option>
                    <option value="very_late" {{ request('status') == 'very_late' ? 'selected' : '' }}>Sangat Terlambat</option>
                    <option value="permit" {{ request('status') == 'permit' ? 'selected' : '' }}>Izin</option>
                    <option value="sick" {{ request('status') == 'sick' ? 'selected' : '' }}>Sakit</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-filter me-1"></i> Filter
                </button>
                <a href="{{ route('presences.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    Reset
                </a>
            </div>
        </form>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Tanggal</th>
                    @if(auth()->user()->isAdmin() || auth()->user()->isMentor())
                        <th>Siswa Magang</th>
                    @endif
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                    <th>Foto Selfie</th>
                    <th class="text-end pe-3">Peta Lokasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($presences as $p)
                    <tr>
                        <td class="ps-3 fw-semibold text-dark">
                            {{ $p->presence_date->translatedFormat('d F Y') }}
                        </td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isMentor())
                            <td>
                                <div class="fw-semibold text-dark">{{ $p->user->name }}</div>
                                <small class="text-muted">{{ $p->user->internProfile?->school?->name ?? '-' }}</small>
                            </td>
                        @endif
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-box-arrow-in-right text-success me-1"></i> {{ $p->time_in ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-box-arrow-left text-danger me-1"></i> {{ $p->time_out ?? 'Belum pulang' }}
                            </span>
                        </td>
                        <td>
                            <span class="{{ $p->status_badge_class }}">
                                {{ $p->status_label }}
                            </span>
                        </td>
                        <td>
                            @if($p->picture_in)
                                <a href="{{ asset('storage/' . $p->picture_in) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $p->picture_in) }}" class="rounded shadow-sm border" width="45" height="45" style="object-fit: cover;">
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            @if($p->latitude_in && $p->longitude_in)
                                <a href="https://maps.google.com/?q={{ $p->latitude_in }},{{ $p->longitude_in }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">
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
                            Tidak ada riwayat absensi yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $presences->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
