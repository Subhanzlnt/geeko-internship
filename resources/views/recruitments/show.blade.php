@extends('layouts.app')

@section('title', 'Review Pendaftaran Magang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 bg-white p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-file-earmark-person text-primary me-2"></i> Review Pengajuan Magang
                    </h5>
                    <span class="text-muted small">Diajukan pada: {{ $recruitment->created_at->translatedFormat('d F Y H:i') }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $recruitment->status === 'accepted' ? 'bg-success' : ($recruitment->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }} px-3 py-2 fs-6 rounded-pill">
                        {{ $recruitment->status_label }}
                    </span>
                    <a href="{{ route('admin.recruitments.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Nama Ketua / Perwakilan</small>
                        <span class="fw-semibold text-dark">{{ $recruitment->leader_name }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Kontak Ketua</small>
                        <span class="fw-semibold text-dark">{{ $recruitment->leader_phone }} ({{ $recruitment->leader_email }})</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Asal Sekolah / Kampus</small>
                        <span class="fw-semibold text-dark">{{ $recruitment->school_name }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Guru / Dosen Pembimbing</small>
                        <span class="fw-semibold text-dark">{{ $recruitment->mentor_name }} ({{ $recruitment->mentor_phone }})</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Durasi Rencana Magang</small>
                        <span class="fw-semibold text-dark">{{ $recruitment->duration_months }} Bulan</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Anggota Kelompok</small>
                        <span class="fw-semibold text-dark">{{ $recruitment->members ?: '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-dark mb-2">Berkas Persyaratan yang Diunggah</h6>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ asset('storage/' . $recruitment->cover_letter_file) }}" target="_blank" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Buka Surat Pengantar Sekolah (PDF)
                    </a>
                    @if($recruitment->proposal_file)
                        <a href="{{ asset('storage/' . $recruitment->proposal_file) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Buka Proposal Magang (PDF)
                        </a>
                    @endif
                </div>
            </div>

            <!-- Decision Form -->
            <div class="card border border-primary-subtle bg-primary-subtle p-3 mt-3">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-gear me-1"></i> Keputusan Permohonan Magang</h6>
                <form action="{{ route('admin.recruitments.updateStatus', $recruitment->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Upload Surat Balasan Resmi (PDF, Opsional)</label>
                        <input type="file" name="reply_letter" class="form-control form-control-sm bg-white" accept="application/pdf">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="status" value="accepted" class="btn btn-success btn-sm rounded-pill px-3">
                            <i class="bi bi-check-circle me-1"></i> Terima Permohonan Magang
                        </button>
                        <button type="submit" name="status" value="rejected" class="btn btn-danger btn-sm rounded-pill px-3">
                            <i class="bi bi-x-circle me-1"></i> Tolak Permohonan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
