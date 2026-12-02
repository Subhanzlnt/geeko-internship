@extends('layouts.app')

@section('title', 'Manajemen Customer Service Cabang')

@section('content')
<div class="card border-0 bg-white p-4 shadow-sm rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1 text-dark">
                <i class="bi bi-headset text-primary me-2"></i> Master Customer Service (CS) Cabang
            </h5>
            <p class="text-muted small mb-0">Daftar Customer Service sesuai penempatan cabang Geeko untuk input logbook siswa</p>
        </div>
        <a href="{{ route('admin.customer-services.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Customer Service
        </a>
    </div>

    <!-- Filter & Search Form -->
    <form method="GET" action="{{ route('admin.customer-services.index') }}" class="row g-2 mb-4 bg-light p-3 rounded-3">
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
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama CS atau nomor HP..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-search me-1"></i> Filter
            </button>
            <a href="{{ route('admin.customer-services.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                Reset
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Nama Customer Service</th>
                    <th>Penempatan Cabang Geeko</th>
                    <th>Nomor WhatsApp / Kontak</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customerServices as $cs)
                    <tr>
                        <td class="ps-3 fw-semibold text-dark">
                            <i class="bi bi-person-circle text-primary me-1"></i> {{ $cs->name }}
                        </td>
                        <td>
                            @if($cs->building)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    <i class="bi bi-geo-alt-fill me-1"></i> {{ $cs->building->name }}
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Semua Cabang / Pusat</span>
                            @endif
                        </td>
                        <td>
                            @if($cs->phone && $cs->phone !== '-')
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $cs->phone) }}" target="_blank" class="text-decoration-none text-success small fw-semibold">
                                    <i class="bi bi-whatsapp me-1"></i> {{ $cs->phone }}
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1 align-items-center">
                                <a href="{{ route('admin.customer-services.edit', $cs->id) }}" class="btn btn-sm btn-outline-warning rounded-circle" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.customer-services.destroy', $cs->id) }}" method="POST" onsubmit="return confirm('Hapus CS ini?');">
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
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="bi bi-headset fs-1 d-block mb-2 text-secondary"></i>
                            Tidak ada data Customer Service yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $customerServices->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
