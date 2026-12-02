@extends('layouts.app')

@section('title', 'Master Data Sekolah & Universitas')

@section('content')
<div class="card border-0 bg-white p-4 shadow-sm rounded-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1 text-dark">
                <i class="bi bi-building text-primary me-2"></i> Master Data Sekolah & Universitas
            </h5>
            <p class="text-muted small mb-0">Kelola daftar instansi pendidikan (SMK, SMA, Universitas, Politeknik) asal peserta magang</p>
        </div>
        <a href="{{ route('admin.schools.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm text-nowrap">
            <i class="bi bi-plus-lg me-1"></i> Tambah Sekolah / Kampus
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-4 py-2 px-3 small" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search & Filter Form -->
    <form method="GET" action="{{ route('admin.schools.index') }}" class="row g-2 mb-4 bg-light p-3 rounded-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama instansi, alamat, email, atau telepon..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select form-select-sm">
                <option value="">-- Semua Kategori Instansi --</option>
                <option value="SMK" {{ request('type') == 'SMK' ? 'selected' : '' }}>SMK (Kejuruan)</option>
                <option value="Universitas" {{ request('type') == 'Universitas' ? 'selected' : '' }}>Universitas / Institut</option>
                <option value="Politeknik" {{ request('type') == 'Politeknik' ? 'selected' : '' }}>Politeknik / Vokasi</option>
                <option value="SMA / MA" {{ request('type') == 'SMA / MA' ? 'selected' : '' }}>SMA / MA</option>
                <option value="Lainnya" {{ request('type') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-search me-1"></i> Cari & Filter
            </button>
            <a href="{{ route('admin.schools.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                Reset
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" style="width: 50px;">No</th>
                    <th>Nama Instansi Pendidikan</th>
                    <th>Kategori</th>
                    <th>Kontak & Email</th>
                    <th>Alamat</th>
                    <th>Siswa Magang</th>
                    <th>Guru / Pembimbing</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schools as $index => $school)
                    <tr>
                        <td class="ps-3 text-muted small">
                            {{ $schools->firstItem() + $index }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; font-size: 0.95rem;">
                                    <i class="bi bi-mortarboard"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $school->name }}</div>
                                    <small class="text-muted">Terdaftar: {{ $school->created_at ? $school->created_at->format('d M Y') : '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $typeBadge = match($school->type) {
                                    'Universitas' => 'bg-info-subtle text-info-emphasis border-info-subtle',
                                    'Politeknik' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                    'SMK' => 'bg-success-subtle text-success border-success-subtle',
                                    'SMA / MA' => 'bg-primary-subtle text-primary border-primary-subtle',
                                    default => 'bg-secondary-subtle text-secondary border-secondary-subtle'
                                };
                            @endphp
                            <span class="badge border {{ $typeBadge }}">
                                {{ $school->type ?: 'Instansi' }}
                            </span>
                        </td>
                        <td>
                            <div class="small">
                                @if($school->phone)
                                    <div>
                                        <i class="bi bi-telephone text-primary me-1"></i>
                                        <a href="tel:{{ $school->phone }}" class="text-decoration-none text-dark">{{ $school->phone }}</a>
                                    </div>
                                @endif
                                @if($school->email)
                                    <div>
                                        <i class="bi bi-envelope text-secondary me-1"></i>
                                        <a href="mailto:{{ $school->email }}" class="text-decoration-none text-muted">{{ $school->email }}</a>
                                    </div>
                                @endif
                                @if(!$school->phone && !$school->email)
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <small class="text-secondary d-inline-block text-truncate" style="max-width: 250px;" title="{{ $school->address }}">
                                {{ $school->address ?: '-' }}
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                <i class="bi bi-people me-1"></i> {{ $school->intern_profiles_count }} Siswa
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">
                                <i class="bi bi-person-badge me-1"></i> {{ $school->mentors_count }} Pembimbing
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1 align-items-center">
                                <a href="{{ route('admin.schools.edit', $school->id) }}" class="btn btn-sm btn-outline-warning rounded-circle" title="Edit Data Instansi">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.schools.destroy', $school->id) }}" method="POST" onsubmit="return confirm('Hapus instansi ({{ addslashes($school->name) }})? Siswa dan pembimbing terkait akan dipisahkan dari sekolah ini.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus Instansi">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-building-slash fs-1 d-block mb-2 text-secondary"></i>
                            Belum ada data sekolah atau universitas yang sesuai pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $schools->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
