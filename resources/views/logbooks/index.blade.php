@extends('layouts.app')

@section('title', 'Daftar Logbook Magang')

@section('content')
<div class="card border-0 bg-white p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1 text-dark">
                <i class="bi bi-journal-text text-primary me-2"></i> Logbook Harian
            </h5>
            <p class="text-muted small mb-0">Catatan aktivitas dan laporan harian siswa magang</p>
        </div>
        @if(auth()->user()->isIntern())
            <a href="{{ route('logbooks.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-plus-lg me-1"></i> Buat Logbook Baru
            </a>
        @endif
    </div>

    <!-- Filter Status -->
    @if(auth()->user()->isAdmin() || auth()->user()->isMentor())
        <form method="GET" action="{{ route('logbooks.index') }}" class="row g-2 mb-4 bg-light p-3 rounded-3">
            <div class="col-md-4">
                <label class="form-label small text-secondary">Tanggal Aktivitas</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small text-secondary">Status Verifikasi</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Menunggu Review</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Perlu Revisi</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-filter me-1"></i> Filter
                </button>
                <a href="{{ route('logbooks.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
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
                    <th>Jenis Pekerjaan</th>
                    <th>Deskripsi Ringkas</th>
                    <th>Dokumentasi</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logbooks as $log)
                    <tr>
                        <td class="ps-3 fw-semibold text-dark">
                            {{ $log->log_date->translatedFormat('d F Y') }}
                        </td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isMentor())
                            <td>
                                <div class="fw-semibold text-dark">{{ $log->user->name }}</div>
                            </td>
                        @endif
                        <td>
                            <span class="badge bg-light text-dark border">{{ $log->work_type }}</span>
                        </td>
                        <td>{{ Str::limit($log->description, 60) }}</td>
                        <td>
                            @if($log->photo)
                                <a href="{{ asset('storage/' . $log->photo) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $log->photo) }}" class="rounded border shadow-sm" width="40" height="40" style="object-fit: cover;">
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="{{ $log->status_badge_class }}">{{ $log->status_label }}</span>
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('logbooks.show', $log->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="bi bi-eye me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-journal-x fs-1 d-block mb-2 text-secondary"></i>
                            Tidak ada catatan logbook yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $logbooks->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
