@extends('layouts.app')

@section('title', 'Tulis Logbook Harian')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Tulis Logbook Harian
                    </h5>
                    <p class="text-muted small mb-0">Catat tugas, proyek, dan kendala yang dikerjakan hari ini</p>
                </div>
                <a href="{{ route('logbooks.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    Kembali
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 small border-0 mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="logbook-form" action="{{ route('logbooks.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Tanggal Aktivitas <span class="text-danger">*</span></label>
                        <input type="date" name="log_date" class="form-control" value="{{ old('log_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Jenis Pekerjaan <span class="text-danger">*</span></label>
                        <select name="work_type" class="form-select" required>
                            <option value="">Pilih Jenis Pekerjaan</option>
                            <option value="Pengembangan Aplikasi (Coding)" {{ old('work_type') == 'Pengembangan Aplikasi (Coding)' ? 'selected' : '' }}>Pengembangan Aplikasi (Coding)</option>
                            <option value="Perbaikan Hardware / Komputer" {{ old('work_type') == 'Perbaikan Hardware / Komputer' ? 'selected' : '' }}>Perbaikan Hardware / Komputer</option>
                            <option value="Instalasi Jaringan & Server" {{ old('work_type') == 'Instalasi Jaringan & Server' ? 'selected' : '' }}>Instalasi Jaringan & Server</option>
                            <option value="Maintenance & Servis" {{ old('work_type') == 'Maintenance & Servis' ? 'selected' : '' }}>Maintenance & Servis</option>
                            <option value="Lainnya" {{ old('work_type') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nama Customer / Klien (Opsional)</label>
                        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" placeholder="Misal: PT Maju Jaya">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Teknisi Pendamping (Opsional)</label>
                        <input type="text" name="technician_name" class="form-control" value="{{ old('technician_name') }}" placeholder="Misal: Mas Adi (Senior Tech)">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Deskripsi Rinci Pekerjaan <span class="text-danger">*</span></label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Tuliskan aktivitas yang dilakukan, tools/software yang digunakan, serta kendala yang dihadapi..." required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Unggah Foto Dokumentasi (Opsional)</label>
                    <input type="file" name="photo" class="form-control" accept="image/png, image/jpeg, image/webp">
                    <small class="text-muted">Format file: JPG, PNG, atau WebP (Maksimal 3MB).</small>
                </div>

                <!-- Digital Signature Pad -->
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary d-flex justify-content-between align-items-center">
                        <span>Tanda Tangan Digital Siswa</span>
                        <button type="button" id="clear-signature" class="btn btn-link btn-sm p-0 text-decoration-none text-danger">
                            <i class="bi bi-trash"></i> Bersihkan Tanda Tangan
                        </button>
                    </label>
                    <div class="border rounded-3 bg-light overflow-hidden text-center" style="cursor: crosshair;">
                        <canvas id="signature-pad" width="500" height="150" class="w-100 bg-white"></canvas>
                    </div>
                    <small class="text-muted">Goreskan tanda tangan Anda pada kotak kanvas di atas.</small>
                    <input type="hidden" name="signature" id="signature-input">
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('logbooks.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                    <button type="submit" id="btn-submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-send me-1"></i> Simpan & Kirim Logbook
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const canvas = document.getElementById('signature-pad');
    const ctx = canvas.getContext('2d');
    const clearBtn = document.getElementById('clear-signature');
    const form = document.getElementById('logbook-form');
    const sigInput = document.getElementById('signature-input');

    let isDrawing = false;
    let hasDrawn = false;

    ctx.strokeStyle = '#0284c7';
    ctx.lineWidth = 2.5;
    ctx.lineCap = 'round';

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return {
            x: (clientX - rect.left) * (canvas.width / rect.width),
            y: (clientY - rect.top) * (canvas.height / rect.height)
        };
    }

    function startDraw(e) {
        isDrawing = true;
        hasDrawn = true;
        const pos = getPos(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
        e.preventDefault();
    }

    function draw(e) {
        if (!isDrawing) return;
        const pos = getPos(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        e.preventDefault();
    }

    function stopDraw() {
        isDrawing = false;
    }

    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDraw);
    canvas.addEventListener('mouseleave', stopDraw);

    // Touch support for Mobile/Tablet
    canvas.addEventListener('touchstart', startDraw);
    canvas.addEventListener('touchmove', draw);
    canvas.addEventListener('touchend', stopDraw);

    clearBtn.addEventListener('click', () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasDrawn = false;
    });

    form.addEventListener('submit', () => {
        if (hasDrawn) {
            sigInput.value = canvas.toDataURL('image/png');
        }
    });
</script>
@endpush
