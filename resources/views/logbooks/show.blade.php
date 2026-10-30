@extends('layouts.app')

@section('title', 'Detail Logbook')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 bg-white p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-file-earmark-text text-primary me-2"></i> Detail Logbook Harian
                    </h5>
                    <span class="text-muted small">Diajukan oleh: <b>{{ $logbook->user->name }}</b></span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="{{ $logbook->status_badge_class }} px-3 py-2 fs-6 rounded-pill">
                        {{ $logbook->status_label }}
                    </span>
                    <a href="{{ route('logbooks.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Tanggal Pelaksanaan</small>
                        <span class="fw-semibold text-dark">{{ $logbook->log_date->translatedFormat('l, d F Y') }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Jenis Pekerjaan</small>
                        <span class="fw-semibold text-dark">{{ $logbook->work_type }}</span>
                    </div>
                </div>
                @if($logbook->customer_name)
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block">Customer / Klien</small>
                            <span class="fw-semibold text-dark">{{ $logbook->customer_name }}</span>
                        </div>
                    </div>
                @endif
                @if($logbook->technician_name)
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block">Teknisi Pendamping</small>
                            <span class="fw-semibold text-dark">{{ $logbook->technician_name }}</span>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-dark mb-2">Deskripsi Aktivitas Pekerjaan</h6>
                <div class="p-3 bg-light rounded-3 text-secondary lh-base" style="white-space: pre-line;">
                    {{ $logbook->description }}
                </div>
            </div>

            @if($logbook->photo)
                <div class="mb-4">
                    <h6 class="fw-bold text-dark mb-2">Foto Dokumentasi Kegiatan</h6>
                    <a href="{{ asset('storage/' . $logbook->photo) }}" target="_blank">
                        <img src="{{ asset('storage/' . $logbook->photo) }}" class="img-fluid rounded border shadow-sm" style="max-height: 350px;">
                    </a>
                </div>
            @endif

            @if($logbook->signature_intern)
                <div class="mb-4">
                    <h6 class="fw-bold text-dark mb-2">Tanda Tangan Siswa</h6>
                    <img src="{{ asset('storage/' . $logbook->signature_intern) }}" class="bg-white border rounded p-2" width="200" height="80">
                </div>
            @endif

            @if($logbook->mentor_feedback)
                <div class="alert alert-secondary border-0 mb-4">
                    <h6 class="fw-bold text-dark mb-1"><i class="bi bi-chat-left-quote me-1"></i> Catatan / Feedback Pembimbing:</h6>
                    <p class="mb-0 small">{{ $logbook->mentor_feedback }}</p>
                </div>
            @endif

            <!-- Review Action for Admin/Mentor -->
            @if((auth()->user()->isAdmin() || auth()->user()->isMentor()) && $logbook->status === 'submitted')
                <div class="card border border-warning-subtle bg-warning-subtle p-3 mt-4">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-check2-circle me-1"></i> Verifikasi Logbook Siswa</h6>
                    <form action="{{ route('logbooks.review', $logbook->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-secondary">Catatan Pembimbing (Opsional)</label>
                            <textarea name="mentor_feedback" rows="2" class="form-control form-control-sm bg-white" placeholder="Beri masukan, apresiasi, atau alasan revisi..."></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="status" value="approved" class="btn btn-success btn-sm rounded-pill px-3">
                                <i class="bi bi-check-lg me-1"></i> Setujui Logbook
                            </button>
                            <button type="submit" name="status" value="rejected" class="btn btn-danger btn-sm rounded-pill px-3">
                                <i class="bi bi-x-lg me-1"></i> Minta Revisi
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
