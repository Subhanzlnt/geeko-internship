@extends('layouts.app')

@section('title', 'Manajemen Data Siswa Magang')

@section('content')
<div class="card border-0 bg-white p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1 text-dark">
                <i class="bi bi-people text-primary me-2"></i> Data Siswa Magang
            </h5>
            @if(auth()->user()->isMentor())
                <p class="text-muted small mb-0">
                    Monitoring peserta magang dari instansi binaan:
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1">
                        <i class="bi bi-building me-1"></i> {{ $mentorSchool?->name ?? 'Instansi Belum Ditentukan' }}
                    </span>
                </p>
            @else
                <p class="text-muted small mb-0">Kelola akun, penempatan gedung kantor, dan shift kerja siswa magang</p>
            @endif
        </div>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('interns.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-person-plus-fill me-1"></i> Tambah Siswa Magang
            </a>
        @endif
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('interns.index') }}" class="row g-2 mb-4 bg-light p-3 rounded-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama atau email siswa..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-search me-1"></i> Cari
            </button>
            <a href="{{ route('interns.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                Reset
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode Siswa</th>
                    <th>Nama & Kontak</th>
                    <th>Asal Sekolah & Kelas</th>
                    <th>Penempatan Cabang</th>
                    <th>Shift Kerja</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($interns as $intern)
                    <tr>
                        <td class="ps-3 fw-semibold text-primary font-monospace">
                            {{ $intern->internProfile?->intern_code ?? '-' }}
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $intern->name }}</div>
                            <small class="text-muted">{{ $intern->email }} | {{ $intern->phone ?: '-' }}</small>
                        </td>
                        <td>
                            <div class="text-dark">{{ $intern->internProfile?->school?->name ?? '-' }}</div>
                            <small class="text-muted">Kelas: {{ $intern->internProfile?->class_name ?? '-' }}</small>
                        </td>
                        <td>
                            @if($intern->internProfile?->building)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    <i class="bi bi-geo-alt-fill me-1"></i> {{ $intern->internProfile->building->name }}
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                    <i class="bi bi-hourglass-split me-1"></i> Belum Ditempatkan
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $intern->internProfile?->shift?->name ?? 'Belum Ditentukan' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $intern->internProfile?->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($intern->internProfile?->status ?? 'active') }}
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1 align-items-center">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('interns.edit', $intern->id) }}" class="btn btn-sm btn-outline-warning rounded-pill px-2" title="Atur Penempatan Cabang">
                                        <i class="bi bi-geo-alt me-1"></i> Penempatan
                                    </a>
                                @endif
                                <a href="{{ route('interns.show', $intern->id) }}" class="btn btn-sm btn-outline-primary {{ auth()->user()->isMentor() ? 'rounded-pill px-3' : 'rounded-circle' }}" title="Detail">
                                    <i class="bi bi-eye"></i>@if(auth()->user()->isMentor())<span class="ms-1">Detail</span>@endif
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <form action="{{ route('interns.destroy', $intern->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2 text-secondary"></i>
                            Tidak ada data siswa magang yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $interns->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
