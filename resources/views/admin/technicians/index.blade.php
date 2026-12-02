@extends('layouts.app')

@section('title', 'Manajemen Teknisi Cabang')

@section('content')
<div class="card border-0 bg-white p-4 shadow-sm rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1 text-dark">
                <i class="bi bi-wrench-adjustable text-primary me-2"></i> Master Teknisi Cabang
            </h5>
            <p class="text-muted small mb-0">Daftar Teknisi dan divisinya sesuai penempatan cabang Geeko</p>
        </div>
        <a href="{{ route('admin.technicians.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Teknisi Baru
        </a>
    </div>

    <!-- Filter & Search Form -->
    <form method="GET" action="{{ route('admin.technicians.index') }}" class="row g-2 mb-4 bg-light p-3 rounded-3">
        <div class="col-md-4">
            <select name="building_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Cabang Geeko --</option>
                @foreach($buildings as $b)
                    <option value="{{ $b->id }}" {{ request('building_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama teknisi, divisi, atau nomor HP..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-search me-1"></i> Filter
            </button>
            <a href="{{ route('admin.technicians.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                Reset
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Nama Teknisi</th>
                    <th>Divisi Keahlian</th>
                    <th>Penempatan Cabang Geeko</th>
                    <th>Nomor WhatsApp / Kontak</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($technicians as $tech)
                    <tr>
                        <td class="ps-3 fw-semibold text-dark">
                            <i class="bi bi-person-fill text-primary me-1"></i> {{ $tech->name }}
                        </td>
                        <td>
                            @php
                                $badgeClass = match($tech->division) {
                                    'Hardware' => 'bg-danger-subtle text-danger border-danger-subtle',
                                    'Software' => 'bg-primary-subtle text-primary border-primary-subtle',
                                    'Software/Hardware', 'Hardware/Software' => 'bg-purple-subtle text-purple border-purple-subtle',
                                    'Owner' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                    default => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                };
                            @endphp
                            <span class="badge border {{ $badgeClass }}">
                                {{ $tech->division ?: 'Umum' }}
                            </span>
                        </td>
                        <td>
                            @if($tech->building)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    <i class="bi bi-geo-alt-fill me-1"></i> {{ $tech->building->name }}
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Semua Cabang / Pusat</span>
                            @endif
                        </td>
                        <td>
                            @if($tech->phone && $tech->phone !== '-')
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $tech->phone) }}" target="_blank" class="text-decoration-none text-success small fw-semibold">
                                    <i class="bi bi-whatsapp me-1"></i> {{ $tech->phone }}
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1 align-items-center">
                                <a href="{{ route('admin.technicians.edit', $tech->id) }}" class="btn btn-sm btn-outline-warning rounded-circle" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.technicians.destroy', $tech->id) }}" method="POST" onsubmit="return confirm('Hapus teknisi ini?');">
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
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-wrench fs-1 d-block mb-2 text-secondary"></i>
                            Tidak ada data teknisi yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $technicians->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
