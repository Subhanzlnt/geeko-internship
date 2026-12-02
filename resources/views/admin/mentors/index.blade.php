@extends('layouts.app')

@section('title', 'Manajemen Akun Guru & Pembimbing')

@section('content')
<div class="card border-0 bg-white p-4 shadow-sm rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1 text-dark">
                <i class="bi bi-mortarboard-fill text-primary me-2"></i> Akun Guru & Pembimbing Sekolah
            </h5>
            <p class="text-muted small mb-0">Kelola akun guru / pembimbing lapangan untuk monitoring siswa magang</p>
        </div>
        <a href="{{ route('admin.mentors.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Guru / Pembimbing
        </a>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.mentors.index') }}" class="row g-2 mb-4 bg-light p-3 rounded-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama, email, atau kontak guru..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-search me-1"></i> Cari
            </button>
            <a href="{{ route('admin.mentors.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                Reset
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Nama Pembimbing</th>
                    <th>Email Login</th>
                    <th>Nomor WhatsApp</th>
                    <th>Asal Sekolah / Instansi</th>
                    <th>Tanggal Terdaftar</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mentors as $mentor)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px;">
                                    {{ strtoupper(substr($mentor->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $mentor->name }}</div>
                                    <span class="badge bg-secondary-subtle text-secondary py-0 px-2" style="font-size: 0.7rem;">GURU PEMBIMBING</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-dark">{{ $mentor->email }}</span>
                        </td>
                        <td>
                            @if($mentor->phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $mentor->phone) }}" target="_blank" class="text-decoration-none text-success small fw-semibold">
                                    <i class="bi bi-whatsapp me-1"></i> {{ $mentor->phone }}
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                <i class="bi bi-building me-1"></i> {{ $mentor->school?->name ?? 'Belum Ditentukan' }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">{{ $mentor->created_at->translatedFormat('d M Y') }}</small>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1 align-items-center">
                                <a href="{{ route('admin.mentors.edit', $mentor->id) }}" class="btn btn-sm btn-outline-warning rounded-circle" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.mentors.destroy', $mentor->id) }}" method="POST" onsubmit="return confirm('Hapus akun guru/pembimbing ini?');">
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
                            <i class="bi bi-mortarboard fs-1 d-block mb-2 text-secondary"></i>
                            Belum ada akun guru / pembimbing yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $mentors->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
