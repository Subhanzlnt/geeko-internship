@extends('layouts.app')

@section('title', 'Daftar Pendaftar Magang')

@section('content')
<div class="card border-0 bg-white p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1 text-dark">
                <i class="bi bi-inbox text-primary me-2"></i> Pengajuan Pendaftaran Magang
            </h5>
            <p class="text-muted small mb-0">Daftar permohonan magang dari sekolah & universitas</p>
        </div>
    </div>

    <!-- Filter Status -->
    <form method="GET" action="{{ route('admin.recruitments.index') }}" class="row g-2 mb-4 bg-light p-3 rounded-3">
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status Pengajuan</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Review</option>
                <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Diterima</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-filter me-1"></i> Filter
            </button>
            <a href="{{ route('admin.recruitments.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                Reset
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Nama Perwakilan</th>
                    <th>Sekolah / Kampus</th>
                    <th>Kontak WhatsApp</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th>Berkas Surat Jalan</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recruitments as $r)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-semibold text-dark">{{ $r->leader_name }}</div>
                            <small class="text-muted">{{ $r->leader_email }}</small>
                        </td>
                        <td>
                            <div class="text-dark">{{ $r->school_name }}</div>
                            <small class="text-muted">Pembimbing: {{ $r->mentor_name }}</small>
                        </td>
                        <td>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $r->leader_phone) }}" target="_blank" class="text-success text-decoration-none small fw-medium">
                                <i class="bi bi-whatsapp me-1"></i> {{ $r->leader_phone }}
                            </a>
                        </td>
                        <td>{{ $r->duration_months }} Bulan</td>
                        <td>
                            <span class="badge {{ $r->status === 'accepted' ? 'bg-success' : ($r->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $r->status_label }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ asset('storage/' . $r->cover_letter_file) }}" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1 small">
                                <i class="bi bi-file-earmark-pdf me-1"></i> Surat Jalan
                            </a>
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.recruitments.show', $r->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                Review <i class="bi bi-arrow-right"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                            Belum ada pendaftaran magang yang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $recruitments->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
