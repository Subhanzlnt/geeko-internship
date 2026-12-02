<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - PT Geeko Komputer Indonesia</title>
    
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .navbar-brand {
            font-weight: 700;
            color: #0284c7 !important;
            letter-spacing: -0.5px;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.05);
        }
        .btn-primary {
            background-color: #0284c7;
            border-color: #0284c7;
        }
        .btn-primary:hover {
            background-color: #0369a1;
            border-color: #0369a1;
        }
        .nav-link {
            font-weight: 500;
            color: #475569;
        }
        .nav-link.active {
            color: #0284c7 !important;
            font-weight: 600;
        }
        .badge-role {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <i class="bi bi-laptop fs-4 text-primary"></i>
                <span>Geeko<span class="text-dark">Intern</span></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>

                    @if(auth()->user()->isIntern())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person-circle me-1"></i> Profil Saya
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('presences.*') ? 'active' : '' }}" href="{{ route('presences.index') }}">
                            <i class="bi bi-calendar-check me-1"></i> Absensi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('logbooks.*') ? 'active' : '' }}" href="{{ route('logbooks.index') }}">
                            <i class="bi bi-journal-text me-1"></i> Logbook
                        </a>
                    </li>

                    @if(auth()->user()->isAdmin() || auth()->user()->isMentor())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('mentor.monitoring') ? 'active' : '' }}" href="{{ route('mentor.monitoring') }}">
                                <i class="bi bi-shield-check me-1"></i> Monitoring
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('interns.*') ? 'active' : '' }}" href="{{ route('interns.index') }}">
                                <i class="bi bi-people me-1"></i> Data Siswa
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->isAdmin())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->is('admin/schools*', 'admin/cabang*', 'admin/customer-services*', 'admin/technicians*', 'admin/mentors*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-database me-1"></i> Data Master
                            </a>
                            <ul class="dropdown-menu shadow-sm border-0 rounded-3">
                                <li>
                                    <a class="dropdown-item py-2 {{ request()->is('admin/schools*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.schools.index') }}">
                                        <i class="bi bi-building me-2 text-primary"></i> Asal Sekolah / Kampus
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 {{ request()->is('admin/mentors*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.mentors.index') }}">
                                        <i class="bi bi-mortarboard me-2 text-primary"></i> Guru / Pembimbing
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item py-2 {{ request()->is('admin/cabang*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.buildings.index') }}">
                                        <i class="bi bi-geo-alt me-2 text-primary"></i> Tempat Magang (Cabang)
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 {{ request()->is('admin/customer-services*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.customer-services.index') }}">
                                        <i class="bi bi-headset me-2 text-primary"></i> Customer Service Cabang
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 {{ request()->is('admin/technicians*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.technicians.index') }}">
                                        <i class="bi bi-wrench me-2 text-primary"></i> Teknisi Cabang
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.recruitments.*') ? 'active' : '' }}" href="{{ route('admin.recruitments.index') }}">
                                <i class="bi bi-inbox me-1"></i> Pendaftar Magang
                            </a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('profile.edit') }}" class="text-decoration-none text-end d-none d-md-block">
                        <div class="fw-semibold text-dark">{{ auth()->user()->name }}</div>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle badge-role">
                            {{ auth()->user()->role }}
                        </span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            <!-- Flash Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center py-4 text-muted small border-top bg-white mt-5">
        <div class="container">
            &copy; {{ date('Y') }} PT Geeko Komputer Indonesia &bull; Developed by <span class="fw-semibold text-dark">Mochammad Subhan Zuliananta</span> &mdash; Bachelor of Information Systems, State University of Surabaya
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
