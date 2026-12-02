@extends('layouts.app')

@section('title', 'Tulis Logbook Harian')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-md-10">
        <div class="card border-0 bg-white shadow-sm p-4 rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Tulis Logbook Harian
                    </h5>
                    <p class="text-muted small mb-0">Catat pengerjaan teknis, kode reparasi, kerusakan, dan pendampingan kerja Anda</p>
                </div>
                <a href="{{ route('logbooks.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- Informasi Penempatan Cabang -->
            @if($studentBranch)
                <div class="alert alert-light border border-primary-subtle py-2 px-3 small rounded-3 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                    <div>
                        <i class="bi bi-geo-alt-fill text-primary me-1"></i> Penempatan Cabang: <b class="text-primary">{{ $studentBranch->name }}</b>
                        <span class="text-muted ms-1">(Kolom CS dan Teknisi otomatis disesuaikan dengan cabang ini)</span>
                    </div>
                    @if((auth()->user()->isAdmin() || auth()->user()->isMentor()) && count($allBuildings) > 0)
                        <form method="GET" class="d-inline-flex align-items-center gap-1">
                            <span class="small text-muted text-nowrap">Filter Cabang:</span>
                            <select name="branch_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                @foreach($allBuildings as $b)
                                    <option value="{{ $b->id }}" {{ $studentBranchId == $b->id ? 'selected' : '' }}>
                                        {{ $b->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @endif
                </div>
            @elseif(auth()->user()->isIntern())
                <div class="alert alert-warning py-3 px-3 small border-0 mb-4 rounded-3 d-flex align-items-center gap-3">
                    <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i>
                    <div>
                        <div class="fw-bold text-dark">Akun Anda Belum Ditempatkan di Cabang Geeko oleh Admin</div>
                        <div class="text-secondary">Administrator Geeko akan meninjau profil Anda dan menentukan penempatan cabang magang. Pilihan Customer Service dan Teknisi akan aktif otomatis setelah penempatan ditentukan.</div>
                    </div>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger py-2 px-3 small border-0 mb-4 rounded-3">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon lengkapi formulir dengan benar:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="logbook-form" action="{{ route('logbooks.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Nama Siswa (Readonly) & Tanggal Aktivitas -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">
                            <i class="bi bi-person me-1"></i> Nama Siswa / Praktikan
                        </label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->name }}" readonly disabled style="cursor: not-allowed;">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">
                            <i class="bi bi-calendar-event me-1"></i> Tanggal Aktivitas <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="log_date" class="form-control" value="{{ old('log_date', date('Y-m-d')) }}" required>
                    </div>
                </div>

                <!-- Kode Reparasi & Kerusakan -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary" for="repair_code">
                        <i class="bi bi-upc-scan me-1"></i> Kode Reparasi
                    </label>
                    <input type="text" id="repair_code" name="repair_code" class="form-control" 
                           placeholder="Isi dengan kode reparasi yang di kerjakan (misal: GKUK000001 atau nama kegiatan jika tidak ada)" 
                           value="{{ old('repair_code') }}">
                    <div class="form-text small text-muted">Isi dengan nomor nota / kode reparasi unit servis yang sedang dikerjakan.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary" for="description">
                        <i class="bi bi-tools me-1"></i> Kerusakan <span class="text-danger">*</span>
                    </label>
                    <textarea id="description" name="description" rows="4" class="form-control" 
                              placeholder="Windows Blue Screen, Cleaning, Keyboard rusak" required>{{ old('description') }}</textarea>
                </div>

                <!-- Customer Service & Teknisi Dropdown -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary" for="cs_name">
                            <i class="bi bi-headset me-1"></i> Nama Customer Service
                        </label>
                        <select class="form-select" id="cs_name" name="cs_name">
                            <option value="" selected>Pilih Customer Service</option>
                            @foreach($customerServices as $cs)
                                <option value="{{ $cs->name }}" {{ old('cs_name') == $cs->name ? 'selected' : '' }}>
                                    {{ $cs->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary" for="technician_name">
                            <i class="bi bi-wrench-adjustable me-1"></i> Nama Teknisi
                        </label>
                        <select class="form-select" id="technician_name" name="technician_name">
                            <option value="" selected>Pilih Teknisi</option>
                            @foreach($technicians as $tech)
                                <option value="{{ $tech->name }}" {{ old('technician_name') == $tech->name ? 'selected' : '' }}>
                                    {{ $tech->name }}{{ $tech->division ? ', ' . $tech->division : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Turunan Jobdesk (Jenis Job Desk -> Job Desk Cascading) -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary" for="jenis_job">
                            <i class="bi bi-diagram-3 me-1"></i> Jenis Job Desk <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="jenis_job" name="jenis_job" required>
                            <option value="" selected>Pilih Jenis Jobdesk</option>
                            @foreach($jobCategories as $category)
                                <option value="{{ $category->id }}" {{ old('jenis_job') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary d-flex justify-content-between align-items-center" for="pengerjaan">
                            <span><i class="bi bi-list-task me-1"></i> Job Desk <span class="text-danger">*</span></span>
                            <span id="point-badge" class="badge bg-success-subtle text-success border border-success-subtle d-none">
                                <i class="bi bi-star-fill me-1"></i><span id="point-text">0 Poin</span>
                            </span>
                        </label>
                        <select class="form-select" id="pengerjaan" name="job_id" required disabled>
                            <option value="" selected>Pilih Jenis Jobdesk Terlebih Dahulu</option>
                        </select>
                    </div>
                </div>

                <!-- Bukti Foto -->
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary" for="foto">
                        <i class="bi bi-camera me-1"></i> Bukti Foto (Dokumentasi Kegiatan)
                    </label>
                    <input type="file" id="foto" name="photo" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp, image/gif">
                    <div class="form-text small text-muted">Format file: JPG, PNG, GIF, atau WebP (Maksimal 5MB).</div>
                </div>

                <!-- Digital Signature Pads (TTD 1: CS & TTD 2: Teknisi) -->
                <div class="row g-3 mb-4">
                    <!-- TTD 1: Customer Service (CS) -->
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-pen me-1"></i> Tanda Tangan Customer Service (CS)</span>
                            <button type="button" id="clear-signature-cs" class="btn btn-link btn-sm p-0 text-decoration-none text-danger small">
                                <i class="bi bi-arrow-counterclockwise"></i> Ulangi
                            </button>
                        </label>
                        <div class="border rounded-3 bg-light overflow-hidden text-center position-relative" style="cursor: crosshair;">
                            <canvas id="signature-pad-cs" width="600" height="180" class="w-100 bg-white" style="display: block;"></canvas>
                            <div id="sig-placeholder-cs" class="position-absolute top-50 start-50 translate-middle text-muted small pointer-events-none opacity-50" style="pointer-events: none;">
                                <i class="bi bi-pencil-fill me-1"></i> Goreskan tanda tangan CS di sini
                            </div>
                        </div>
                        <input type="hidden" name="signature" id="signature-input-cs">
                    </div>

                    <!-- TTD 2: Teknisi -->
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-pen me-1"></i> Tanda Tangan Teknisi</span>
                            <button type="button" id="clear-signature-tech" class="btn btn-link btn-sm p-0 text-decoration-none text-danger small">
                                <i class="bi bi-arrow-counterclockwise"></i> Ulangi
                            </button>
                        </label>
                        <div class="border rounded-3 bg-light overflow-hidden text-center position-relative" style="cursor: crosshair;">
                            <canvas id="signature-pad-tech" width="600" height="180" class="w-100 bg-white" style="display: block;"></canvas>
                            <div id="sig-placeholder-tech" class="position-absolute top-50 start-50 translate-middle text-muted small pointer-events-none opacity-50" style="pointer-events: none;">
                                <i class="bi bi-pencil-fill me-1"></i> Goreskan tanda tangan Teknisi di sini
                            </div>
                        </div>
                        <input type="hidden" name="signature_technician" id="signature-input-tech">
                    </div>
                </div>

                <!-- Catatan Tambahan (Opsional) -->
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary" for="notes">
                        <i class="bi bi-chat-left-text me-1"></i> Catatan <span class="text-muted fw-normal">(Opsional)</span>
                    </label>
                    <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Tambahkan catatan dari CS, teknisi, atau keterangan tambahan lainnya jika ada...">{{ old('notes') }}</textarea>
                </div>

                <!-- Action Buttons -->
                <hr class="my-4">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('logbooks.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" id="btnsimpan" class="btn btn-primary rounded-pill px-5 fw-semibold shadow-sm">
                        <i class="bi bi-check-circle me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Master data job desk mapping from database
    const jobData = @json($jobCategoryMap);

    const jenisSelect = document.getElementById('jenis_job');
    const jobSelect = document.getElementById('pengerjaan');
    const pointBadge = document.getElementById('point-badge');
    const pointText = document.getElementById('point-text');
    const oldJobId = "{{ old('job_id') }}";

    function updateJobOptions(selectedCatId, preselectedJobId = null) {
        jobSelect.innerHTML = '';

        if (!selectedCatId || !jobData[selectedCatId] || jobData[selectedCatId].length === 0) {
            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = 'Pilih Jenis Jobdesk Terlebih Dahulu';
            jobSelect.appendChild(defaultOpt);
            jobSelect.disabled = true;
            pointBadge.classList.add('d-none');
            return;
        }

        const placeholderOpt = document.createElement('option');
        placeholderOpt.value = '';
        placeholderOpt.textContent = 'Pilih Jobdesk';
        jobSelect.appendChild(placeholderOpt);

        const jobs = jobData[selectedCatId];
        jobs.forEach(job => {
            const opt = document.createElement('option');
            opt.value = job.id;
            opt.textContent = `${job.name} (+${job.points} Poin)`;
            opt.dataset.points = job.points;
            if (preselectedJobId && String(job.id) === String(preselectedJobId)) {
                opt.selected = true;
                pointText.textContent = `+${job.points} Poin`;
                pointBadge.classList.remove('d-none');
            }
            jobSelect.appendChild(opt);
        });

        jobSelect.disabled = false;
    }

    jenisSelect.addEventListener('change', function() {
        pointBadge.classList.add('d-none');
        updateJobOptions(this.value);
    });

    jobSelect.addEventListener('change', function() {
        const selectedOption = jobSelect.options[jobSelect.selectedIndex];
        if (selectedOption && selectedOption.dataset.points) {
            pointText.textContent = `+${selectedOption.dataset.points} Poin`;
            pointBadge.classList.remove('d-none');
        } else {
            pointBadge.classList.add('d-none');
        }
    });

    // Check if there was an old value after validation error
    if (jenisSelect.value) {
        updateJobOptions(jenisSelect.value, oldJobId);
    }

    // Reusable Canvas Signature Pad initializer for TTD 1 (CS) & TTD 2 (Teknisi)
    function initSignaturePad(canvasId, clearBtnId, inputId, placeholderId) {
        const canvas = document.getElementById(canvasId);
        const ctx = canvas.getContext('2d');
        const clearBtn = document.getElementById(clearBtnId);
        const sigInput = document.getElementById(inputId);
        const sigPlaceholder = document.getElementById(placeholderId);

        let isDrawing = false;
        let hasDrawn = false;

        ctx.strokeStyle = '#0284c7';
        ctx.lineWidth = 2.5;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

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
            if (sigPlaceholder) sigPlaceholder.style.display = 'none';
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

        // Touch support for Mobile/Tablet devices
        canvas.addEventListener('touchstart', startDraw, { passive: false });
        canvas.addEventListener('touchmove', draw, { passive: false });
        canvas.addEventListener('touchend', stopDraw);

        clearBtn.addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            hasDrawn = false;
            if (sigPlaceholder) sigPlaceholder.style.display = 'block';
            sigInput.value = '';
        });

        return {
            exportToInput() {
                if (hasDrawn) {
                    sigInput.value = canvas.toDataURL('image/png');
                }
            }
        };
    }

    const padCs = initSignaturePad('signature-pad-cs', 'clear-signature-cs', 'signature-input-cs', 'sig-placeholder-cs');
    const padTech = initSignaturePad('signature-pad-tech', 'clear-signature-tech', 'signature-input-tech', 'sig-placeholder-tech');

    const form = document.getElementById('logbook-form');
    form.addEventListener('submit', () => {
        padCs.exportToInput();
        padTech.exportToInput();
    });
</script>
@endpush
