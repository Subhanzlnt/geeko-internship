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
                    @if(auth()->user()->isAdmin())
                        <form action="{{ route('logbooks.destroy', $logbook->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus logbook ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('logbooks.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block"><i class="bi bi-calendar-event me-1"></i> Tanggal Pelaksanaan</small>
                        <span class="fw-semibold text-dark">{{ $logbook->log_date->translatedFormat('l, d F Y') }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block"><i class="bi bi-upc-scan me-1"></i> Kode Reparasi</small>
                        <span class="fw-semibold text-primary font-monospace">{{ $logbook->repair_code ?: ($logbook->customer_name ?: '-') }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block"><i class="bi bi-diagram-3 me-1"></i> Jenis Job Desk</small>
                        <span class="fw-semibold text-dark">{{ $logbook->job_category ?: 'Umum / Lainnya' }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted d-block"><i class="bi bi-list-task me-1"></i> Job Desk (Pengerjaan)</small>
                            @if($logbook->job_point > 0)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">+{{ $logbook->job_point }} Poin</span>
                            @endif
                        </div>
                        <span class="fw-semibold text-dark">{{ $logbook->job_detail ?: $logbook->work_type }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block"><i class="bi bi-headset me-1"></i> Nama Customer Service</small>
                        <span class="fw-semibold text-dark">{{ $logbook->cs_name ?: '-' }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block"><i class="bi bi-wrench-adjustable me-1"></i> Nama Teknisi</small>
                        <span class="fw-semibold text-dark">{{ $logbook->technician_name ?: '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-tools me-1 text-primary"></i> Kerusakan & Keterangan Problem</h6>
                <div class="p-3 bg-light rounded-3 text-secondary lh-base" style="white-space: pre-line;">
                    {{ $logbook->damage_description ?: $logbook->description }}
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

            @if($logbook->signature_intern || $logbook->signature_mentor)
                <div class="row g-3 mb-4">
                    @if($logbook->signature_intern)
                        <div class="col-md-6">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-pen me-1 text-primary"></i> Tanda Tangan Customer Service (CS)</h6>
                            <div class="bg-light border rounded-3 p-3 text-center">
                                <img src="{{ asset('storage/' . $logbook->signature_intern) }}" class="bg-white border rounded p-2 img-fluid" style="max-height: 110px;">
                                @if($logbook->cs_name)
                                    <div class="small fw-semibold text-secondary mt-2">{{ $logbook->cs_name }}</div>
                                @endif
                            </div>
                        </div>
                    @endif
                    @if($logbook->signature_mentor)
                        <div class="col-md-6">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-pen me-1 text-primary"></i> Tanda Tangan Teknisi</h6>
                            <div class="bg-light border rounded-3 p-3 text-center">
                                <img src="{{ asset('storage/' . $logbook->signature_mentor) }}" class="bg-white border rounded p-2 img-fluid" style="max-height: 110px;">
                                @if($logbook->technician_name)
                                    <div class="small fw-semibold text-secondary mt-2">{{ $logbook->technician_name }}</div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <div class="mb-2">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-chat-left-text me-1 text-primary"></i> Catatan</h6>
                <div class="p-3 bg-light rounded-3 text-secondary lh-base" style="white-space: pre-line;">{{ $logbook->mentor_feedback ?: 'Tidak ada catatan.' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
