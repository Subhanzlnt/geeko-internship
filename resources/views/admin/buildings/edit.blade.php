@extends('layouts.app')

@section('title', 'Edit Tempat Magang / Cabang Geeko')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="card border-0 bg-white p-4 shadow-sm rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Edit Tempat Magang (Cabang Geeko)
                    </h5>
                    <p class="text-muted small mb-0">{{ $building->name }} ({{ $building->code ?: 'CBG-' . $building->id }})</p>
                </div>
                <a href="{{ route('admin.buildings.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 px-3 small border-0 mb-4 rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.buildings.update', $building->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-secondary">Nama Cabang / Tempat Magang <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $building->name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Kode Cabang</label>
                        <input type="text" name="code" class="form-control" value="{{ old('code', $building->code) }}">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-secondary">Alamat Lengkap Cabang</label>
                        <textarea name="address" rows="2" class="form-control">{{ old('address', $building->address) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">No. Telepon Kantor</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $building->phone) }}">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Latitude (Garis Lintang) <span class="text-danger">*</span></label>
                        <input type="number" step="0.00000001" name="latitude" class="form-control" value="{{ old('latitude', $building->latitude) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Longitude (Garis Bujur) <span class="text-danger">*</span></label>
                        <input type="number" step="0.00000001" name="longitude" class="form-control" value="{{ old('longitude', $building->longitude) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Radius Absensi (Meter) <span class="text-danger">*</span></label>
                        <input type="number" name="radius_meters" class="form-control" value="{{ old('radius_meters', $building->radius_meters) }}" min="10" max="5000" required>
                    </div>
                </div>

                <hr class="my-4">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.buildings.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-semibold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan Cabang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
