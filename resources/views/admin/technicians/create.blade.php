@extends('layouts.app')

@section('title', 'Tambah Teknisi Cabang')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="card border-0 bg-white p-4 shadow-sm rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-wrench-adjustable text-primary me-2"></i> Tambah Teknisi Baru
                    </h5>
                    <p class="text-muted small mb-0">Tugaskan teknisi dan divisi pada cabang penempatan Geeko tertentu</p>
                </div>
                <a href="{{ route('admin.technicians.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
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

            <form action="{{ route('admin.technicians.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Nama Teknisi <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Misal: Ahmad Syahrul" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Divisi Keahlian</label>
                    <select name="division" class="form-select">
                        <option value="Hardware" {{ old('division') == 'Hardware' ? 'selected' : '' }}>Hardware</option>
                        <option value="Software" {{ old('division') == 'Software' ? 'selected' : '' }}>Software</option>
                        <option value="Software/Hardware" {{ old('division') == 'Software/Hardware' ? 'selected' : '' }}>Software / Hardware</option>
                        <option value="Design" {{ old('division') == 'Design' ? 'selected' : '' }}>Design</option>
                        <option value="Owner" {{ old('division') == 'Owner' ? 'selected' : '' }}>Owner / Supervisor</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Penempatan Cabang Geeko <span class="text-danger">*</span></label>
                    <select name="branch_id" class="form-select" required>
                        <option value="">-- Pilih Cabang Penempatan --</option>
                        @foreach($buildings as $b)
                            <option value="{{ $b->id }}" {{ old('branch_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text small text-muted">Siswa yang ditempatkan di cabang ini akan melihat teknisi ini pada formulir logbook.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Nomor WhatsApp / HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="081234567890">
                </div>

                <hr class="my-4">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.technicians.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-semibold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Teknisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
