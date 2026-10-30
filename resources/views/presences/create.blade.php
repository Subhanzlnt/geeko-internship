@extends('layouts.app')

@section('title', 'Kamera Absensi Selfie & Lokasi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-camera me-1 text-primary"></i> 
                    {{ ($presenceToday && !$presenceToday->time_out) ? 'Absensi Pulang' : 'Absensi Masuk' }}
                </h5>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </a>
            </div>

            <!-- GPS Status Alert -->
            <div id="gps-status" class="alert alert-warning py-2 small d-flex align-items-center gap-2 mb-3">
                <div class="spinner-border spinner-border-sm text-warning" role="status"></div>
                <span>Mendeteksi koordinat lokasi GPS Anda...</span>
            </div>

            <!-- Camera Viewport -->
            <div class="position-relative bg-dark rounded-3 overflow-hidden text-center mb-3" style="min-height: 320px;">
                <video id="webcam-video" autoplay playsinline class="w-100 h-100 object-fit-cover" style="transform: scaleX(-1);"></video>
                <canvas id="snapshot-canvas" class="d-none"></canvas>
                <div id="camera-loading" class="position-absolute top-50 start-50 translate-middle text-white text-center">
                    <div class="spinner-border text-light mb-2"></div>
                    <div class="small">Mengakses kamera depan...</div>
                </div>
            </div>

            <!-- Captured Image Preview (Hidden initially) -->
            <div id="preview-container" class="d-none text-center mb-3">
                <img id="captured-preview" class="img-fluid rounded border shadow-sm" style="max-height: 250px;">
                <div class="mt-2">
                    <button type="button" id="btn-retake" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Ambil Ulang Foto
                    </button>
                </div>
            </div>

            <!-- Attendance Form -->
            <form id="attendance-form" action="{{ ($presenceToday && !$presenceToday->time_out) ? route('presences.storeOut') : route('presences.store') }}" method="POST">
                @csrf
                <input type="hidden" name="image" id="input-image">
                <input type="hidden" name="latitude" id="input-latitude">
                <input type="hidden" name="longitude" id="input-longitude">

                @if(!($presenceToday && !$presenceToday->time_out))
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Catatan (Opsional)</label>
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Misal: Hadir tepat waktu / piket laboratorium">
                    </div>
                @endif

                <div class="d-grid gap-2">
                    <button type="button" id="btn-capture" class="btn btn-primary py-2 fw-semibold rounded-pill shadow-sm" disabled>
                        <i class="bi bi-camera-fill me-1"></i> Ambil Foto & Kirim Absensi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const video = document.getElementById('webcam-video');
    const canvas = document.getElementById('snapshot-canvas');
    const cameraLoading = document.getElementById('camera-loading');
    const gpsStatus = document.getElementById('gps-status');
    const btnCapture = document.getElementById('btn-capture');
    const btnRetake = document.getElementById('btn-retake');
    const previewContainer = document.getElementById('preview-container');
    const capturedPreview = document.getElementById('captured-preview');
    const attendanceForm = document.getElementById('attendance-form');

    let isGpsReady = false;
    let stream = null;

    // 1. Inisialisasi Kamera HTML5
    async function startCamera() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                audio: false
            });
            video.srcObject = stream;
            cameraLoading.classList.add('d-none');
            checkReadyState();
        } catch (err) {
            cameraLoading.innerHTML = '<div class="text-danger"><i class="bi bi-exclamation-circle fs-3 d-block mb-1"></i>Izin kamera ditolak atau perangkat tidak mendukung.</div>';
        }
    }

    // 2. Inisialisasi Geolocation (GPS)
    function getLocation() {
        if (!navigator.geolocation) {
            gpsStatus.className = 'alert alert-danger py-2 small';
            gpsStatus.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Browser tidak mendukung Geolocation GPS.';
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                document.getElementById('input-latitude').value = lat;
                document.getElementById('input-longitude').value = lng;
                isGpsReady = true;

                gpsStatus.className = 'alert alert-success py-2 small d-flex align-items-center gap-2';
                gpsStatus.innerHTML = `<i class="bi bi-geo-alt-fill text-success"></i> Lokasi GPS Terkunci: <b>${lat.toFixed(6)}, ${lng.toFixed(6)}</b>`;
                checkReadyState();
            },
            (error) => {
                gpsStatus.className = 'alert alert-danger py-2 small';
                gpsStatus.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Akses lokasi ditolak. Harap izinkan akses lokasi GPS browser Anda.';
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    function checkReadyState() {
        if (isGpsReady && stream) {
            btnCapture.disabled = false;
        }
    }

    // 3. Snapshot Foto & Submit Form
    btnCapture.addEventListener('click', () => {
        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;
        const ctx = canvas.getContext('2d');
        // Mirror flip
        ctx.translate(canvas.width, 0);
        ctx.scale(-1, 1);
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
        document.getElementById('input-image').value = dataUrl;

        // Tampilkan loading di tombol lalu submit
        btnCapture.disabled = true;
        btnCapture.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan Absensi...';
        attendanceForm.submit();
    });

    // Jalankan kamera dan GPS saat halaman dimuat
    startCamera();
    getLocation();
</script>
@endpush
