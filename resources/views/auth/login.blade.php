<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PT Geeko Komputer Indonesia</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: 1px solid #bae6fd;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(2, 132, 199, 0.1), 0 8px 10px -6px rgba(2, 132, 199, 0.1);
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
            <div class="col-md-5 col-lg-4">
                <div class="card login-card bg-white p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary p-3 rounded-circle mb-3">
                            <i class="bi bi-laptop fs-1"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-1">Geeko Internship</h4>
                        <p class="text-muted small">Sistem Informasi Absensi & Logbook</p>
                    </div>

                    @if(session('info'))
                        <div class="alert alert-info py-2 small border-0" role="alert">
                            {{ session('info') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger py-2 small border-0" role="alert">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control bg-light border-start-0" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label small text-muted" for="remember">Ingat Saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3 mb-3">
                            Masuk ke Sistem <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </form>

                    <div class="text-center border-top pt-3 mt-2">
                        <div class="mb-2">
                            <span class="text-muted small">Belum punya akun siswa?</span>
                            <a href="{{ route('register') }}" class="text-decoration-none fw-semibold small text-primary d-block mt-1">
                                <i class="bi bi-person-plus-fill me-1"></i> Buat Akun Siswa Magang
                            </a>
                        </div>
                        <div class="pt-2 border-top">
                            <span class="text-muted small">Ingin mengajukan magang baru?</span>
                            <a href="{{ route('recruitments.create') }}" class="text-decoration-none small text-secondary d-block mt-1">
                                <i class="bi bi-file-earmark-text me-1"></i> Form Pengajuan Magang (Proposal)
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Seeded accounts quick reference for local development -->
                <div class="card mt-3 bg-white border-0 shadow-sm p-3 small text-muted">
                    <div class="fw-semibold text-dark mb-1"><i class="bi bi-key me-1"></i> Akun Uji Coba (Seeder):</div>
                    <div>• <b>Admin</b>: <code>admin@geeko.com</code> / <code>password123</code></div>
                    <div>• <b>Pembimbing</b>: <code>mentor@geeko.com</code> / <code>password123</code></div>
                    <div>• <b>Siswa</b>: <code>intern@geeko.com</code> / <code>password123</code></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
