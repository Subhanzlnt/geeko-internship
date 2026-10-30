<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Magang Online - PT Geeko Komputer Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
        }
        .form-card {
            border: 1px solid #bae6fd;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(2, 132, 199, 0.1);
        }
        .btn-primary {
            background-color: #0284c7;
            border-color: #0284c7;
        }
        .btn-primary:hover {
            background-color: #0369a1;
            border-color: #0369a1;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary p-3 rounded-circle mb-3">
                        <i class="bi bi-mortarboard fs-1"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">Pendaftaran Magang / Praktik Kerja Lapangan (PKL)</h3>
                    <p class="text-muted">PT Geeko Komputer Indonesia - Membuka kesempatan magang IT & Komputer</p>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Sudah Terdaftar? Masuk di Sini
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm p-4 text-center mb-4 rounded-3">
                        <i class="bi bi-check-circle-fill fs-1 text-success d-block mb-2"></i>
                        <h5 class="fw-bold text-success mb-2">Pengiriman Berhasil!</h5>
                        <p class="mb-0 text-secondary">{{ session('success') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-3">
                        <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon perbaiki data berikut:</h6>
                        <ul class="mb-0 ps-3 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Application Form -->
                <div class="card form-card bg-white p-4 p-md-5 mb-5">
                    <form action="{{ route('recruitments.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Bagian 1: Data Ketua Kelompok -->
                        <h5 class="fw-bold text-primary border-bottom pb-2 mb-3">
                            <i class="bi bi-person-badge me-2"></i> 1. Data Ketua / Perwakilan
                        </h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Nama Lengkap Ketua <span class="text-danger">*</span></label>
                                <input type="text" name="leader_name" class="form-control" value="{{ old('leader_name') }}" placeholder="Contoh: Rian Pratama" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Email Aktif <span class="text-danger">*</span></label>
                                <input type="email" name="leader_email" class="form-control" value="{{ old('leader_email') }}" placeholder="rian@gmail.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Nomor WhatsApp/HP <span class="text-danger">*</span></label>
                                <input type="text" name="leader_phone" class="form-control" value="{{ old('leader_phone') }}" placeholder="08123456789" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Alamat Rumah</label>
                                <input type="text" name="leader_address" class="form-control" value="{{ old('leader_address') }}" placeholder="Alamat lengkap tempat tinggal">
                            </div>
                        </div>

                        <!-- Bagian 2: Data Sekolah & Pembimbing -->
                        <h5 class="fw-bold text-primary border-bottom pb-2 mb-3">
                            <i class="bi bi-building me-2"></i> 2. Asal Sekolah & Guru Pembimbing
                        </h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Nama Sekolah / Kampus <span class="text-danger">*</span></label>
                                <input type="text" name="school_name" class="form-control" value="{{ old('school_name') }}" placeholder="Contoh: SMKN 1 Surabaya" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Alamat Sekolah</label>
                                <input type="text" name="school_address" class="form-control" value="{{ old('school_address') }}" placeholder="Kota / Alamat sekolah">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Nama Guru/Dosen Pembimbing <span class="text-danger">*</span></label>
                                <input type="text" name="mentor_name" class="form-control" value="{{ old('mentor_name') }}" placeholder="Nama guru pendamping magang" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">No. HP Guru Pembimbing <span class="text-danger">*</span></label>
                                <input type="text" name="mentor_phone" class="form-control" value="{{ old('mentor_phone') }}" placeholder="Nomor kontak guru" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Durasi Magang (Bulan) <span class="text-danger">*</span></label>
                                <input type="number" name="duration_months" class="form-control" value="{{ old('duration_months', 3) }}" min="1" max="12" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Anggota Tim (Pisahkan koma)</label>
                                <input type="text" name="members" class="form-control" value="{{ old('members') }}" placeholder="Misal: Andi, Citra, Budi">
                            </div>
                        </div>

                        <!-- Bagian 3: Unggah Berkas Persyaratan -->
                        <h5 class="fw-bold text-primary border-bottom pb-2 mb-3">
                            <i class="bi bi-file-earmark-pdf me-2"></i> 3. Berkas Persyaratan (PDF Only)
                        </h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">
                                    Surat Pengantar Magang (Resmi Sekolah) <span class="text-danger">*</span>
                                </label>
                                <input type="file" name="cover_letter" class="form-control" accept="application/pdf" required>
                                <small class="text-muted">Format file wajib <b>.PDF</b> (Maksimal 5MB).</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">
                                    Proposal Magang (Opsional)
                                </label>
                                <input type="file" name="proposal" class="form-control" accept="application/pdf">
                                <small class="text-muted">Format file wajib <b>.PDF</b> (Maksimal 10MB).</small>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-semibold py-3 shadow-sm">
                                <i class="bi bi-send-fill me-2"></i> Kirim Formulir Pendaftaran Magang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
