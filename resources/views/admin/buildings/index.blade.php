@extends('layouts.app')

@section('title', 'Manajemen Tempat Magang / Cabang Geeko')

@section('content')
<div class="card border-0 bg-white p-4 shadow-sm rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1 text-dark">
                <i class="bi bi-geo-alt-fill text-primary me-2"></i> Tempat Magang (Cabang Geeko)
            </h5>
            <p class="text-muted small mb-0">Kelola daftar cabang, alamat, koordinat absensi, serta pemetaan CS & teknisi</p>
        </div>
        <a href="{{ route('admin.buildings.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Cabang Baru
        </a>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.buildings.index') }}" class="row g-2 mb-4 bg-light p-3 rounded-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama cabang atau alamat..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-search me-1"></i> Cari
            </button>
            <a href="{{ route('admin.buildings.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                Reset
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode & Nama Cabang</th>
                    <th>Alamat Cabang</th>
                    <th>Radius Absen</th>
                    <th>Siswa Magang</th>
                    <th>CS / Teknisi</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buildings as $b)
                    <tr>
                        <td class="ps-3">
                            <span class="badge bg-light text-primary border font-monospace">{{ $b->code ?: 'CBG-' . $b->id }}</span>
                            <div class="fw-bold text-dark mt-1">{{ $b->name }}</div>
                            <small class="text-muted"><i class="bi bi-telephone me-1"></i> {{ $b->phone ?: '-' }}</small>
                        </td>
                        <td>
                            <small class="text-secondary d-block" style="max-width: 280px;">{{ $b->address ?: '-' }}</small>
                            <small class="text-muted font-monospace" style="font-size: 0.75rem;">
                                Lat: {{ $b->latitude }}, Lng: {{ $b->longitude }}
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary border">
                                <i class="bi bi-broadcast me-1"></i> {{ $b->radius_meters }} meter
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                {{ $b->intern_profiles_count }} Siswa
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle me-1">
                                {{ $b->customer_services_count }} CS
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                {{ $b->technicians_count }} Teknisi
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1 align-items-center">
                                <a href="{{ route('admin.buildings.edit', $b->id) }}" class="btn btn-sm btn-outline-warning rounded-circle" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.buildings.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Hapus cabang ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-geo fs-1 d-block mb-2 text-secondary"></i>
                            Belum ada cabang / tempat magang yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $buildings->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
