@extends('layouts.app')

@section('title', 'Monitoring Siswa Magang')

@section('content')
<div class="d-flex flex-column gap-4">
    <!-- Header & Filter -->
    <div class="card border-0 bg-white p-4 shadow-sm rounded-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill mb-2">
                    <i class="bi bi-shield-check me-1"></i> Dashboard Monitoring Pembimbing
                </span>
                <h4 class="fw-bold mb-1 text-dark">
                    Monitoring Aktivitas & Progres Siswa Magang
                </h4>
                <p class="text-muted small mb-0">
                    @if($currentSchool)
                        Menampilkan siswa magang dari: <b class="text-primary">{{ $currentSchool->name }}</b>
                    @else
                        Menampilkan seluruh siswa magang dari semua sekolah
                    @endif
                </p>
            </div>

            @if(auth()->user()->isAdmin())
                <form method="GET" action="{{ route('mentor.monitoring') }}" class="d-flex align-items-center gap-2">
                    <select name="school_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Sekolah --</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}" {{ $selectedSchoolId == $school->id ? 'selected' : '' }}>
                                {{ $school->name }}
                            </option>
                        @endforeach
                    </select>
                    @if($selectedSchoolId)
                        <a href="{{ route('mentor.monitoring') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 text-nowrap">
                            Reset
                        </a>
                    @endif
                </form>
            @endif
        </div>
    </div>

    <!-- 4 Stats Counter Cards -->
    <div class="row g-3">
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 bg-white p-3 shadow-sm rounded-4 d-flex flex-row align-items-center gap-3">
                <div class="bg-primary-subtle text-primary p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Siswa Binaan</div>
                    <h4 class="fw-bold text-dark mb-0">{{ $totalStudents }} <span class="small fs-6 fw-normal text-muted">Siswa</span></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 bg-white p-3 shadow-sm rounded-4 d-flex flex-row align-items-center gap-3">
                <div class="bg-success-subtle text-success p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-person-check-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Hadir Hari Ini</div>
                    <h4 class="fw-bold text-success mb-0">{{ $presentTodayCount }} <span class="small fs-6 fw-normal text-muted">/ {{ $totalStudents }}</span></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 bg-white p-3 shadow-sm rounded-4 d-flex flex-row align-items-center gap-3">
                <div class="bg-info-subtle text-info p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-journal-text fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Logbook Masuk</div>
                    <h4 class="fw-bold text-dark mb-0">{{ $totalLogbooksCount }} <span class="small fs-6 fw-normal text-muted">Laporan</span></h4>
                </div>
            </div>
        </div>
        {{-- <div class="col-md-3 col-sm-6">
            <div class="card border-0 bg-white p-3 shadow-sm rounded-4 d-flex flex-row align-items-center gap-3">
                <div class="bg-warning-subtle text-warning p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-star-fill fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Akumulasi Poin</div>
                    <h4 class="fw-bold text-dark mb-0">{{ number_format($totalPointsEarned) }} <span class="small fs-6 fw-normal text-muted">Poin</span></h4>
                </div>
            </div>
        </div> --}}
    </div>

    <!-- Tabs Content -->
    <div class="card border-0 bg-white p-4 shadow-sm rounded-4">
        <ul class="nav nav-pills mb-4 border-bottom pb-3 gap-2" id="monitoringTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-4" id="students-tab" data-bs-toggle="pill" data-bs-target="#tab-students" type="button" role="tab">
                    <i class="bi bi-people me-1"></i> Daftar Siswa & Penempatan ({{ $totalStudents }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4" id="presences-tab" data-bs-toggle="pill" data-bs-target="#tab-presences" type="button" role="tab">
                    <i class="bi bi-calendar-check me-1"></i> Presensi Hari Ini ({{ $presentTodayCount }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4" id="logbooks-tab" data-bs-toggle="pill" data-bs-target="#tab-logbooks" type="button" role="tab">
                    <i class="bi bi-journal-code me-1"></i> Logbook & Kerusakan Terkini ({{ $recentLogbooks->count() }})
                </button>
            </li>
        </ul>

        <div class="tab-content" id="monitoringTabsContent">
            <!-- TAB 1: DAFTAR SISWA -->
            <div class="tab-pane fade show active" id="tab-students" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Siswa Magang</th>
                                <th>Asal Sekolah & Kelas</th>
                                <th>Penempatan Cabang Geeko</th>
                                <th>Status Hari Ini</th>
                                <th>Total Poin</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($interns as $intern)
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center gap-2">
                                            @if($intern->avatar)
                                                <img src="{{ asset('storage/' . $intern->avatar) }}" class="rounded-circle border" width="40" height="40" style="object-fit: cover;">
                                            @else
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                                    {{ strtoupper(substr($intern->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $intern->name }}</div>
                                                <small class="text-muted">{{ $intern->internProfile?->intern_code ?? '-' }} | {{ $intern->phone ?: '-' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-dark">{{ $intern->internProfile?->school?->name ?? '-' }}</div>
                                        <small class="text-muted">Kelas: {{ $intern->internProfile?->class_name ?? '-' }}</small>
                                    </td>
                                    <td>
                                        @if($intern->internProfile?->building)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                <i class="bi bi-geo-alt-fill me-1"></i> {{ $intern->internProfile->building->name }}
                                            </span>
                                            <div class="text-muted small mt-1">Shift: {{ $intern->internProfile->shift?->name ?? '-' }}</div>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                                <i class="bi bi-hourglass-split me-1"></i> Menunggu Penempatan
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($intern->today_presence)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                <i class="bi bi-check-circle-fill me-1"></i> Hadir ({{ substr($intern->today_presence->time_in, 0, 5) }})
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                                <i class="bi bi-dash-circle me-1"></i> Belum Absen
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 font-monospace fw-bold">
                                            +{{ number_format($intern->total_points) }} Pts
                                        </span>
                                        <div class="text-muted small mt-1">{{ $intern->total_logs }} Logbook</div>
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('interns.show', $intern->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="bi bi-eye me-1"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-people fs-1 d-block mb-2 text-secondary"></i>
                                        Belum ada siswa magang pada kategori sekolah ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 2: PRESENSI HARI INI -->
            <div class="tab-pane fade" id="tab-presences" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Siswa Magang</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Foto Selfie</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($presencesToday as $presence)
                                <tr>
                                    <td class="ps-3 fw-semibold text-dark">
                                        {{ $presence->user->name }}
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-monospace">
                                            {{ $presence->time_in ? substr($presence->time_in, 0, 5) . ' WIB' : '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-monospace">
                                            {{ $presence->time_out ? substr($presence->time_out, 0, 5) . ' WIB' : 'Belum Pulang' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($presence->picture_in)
                                            <a href="{{ asset('storage/' . $presence->picture_in) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $presence->picture_in) }}" class="rounded border shadow-sm" width="40" height="40" style="object-fit: cover;">
                                            </a>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $presence->status === 'ontime' ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ strtoupper($presence->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $presence->notes ?: '-' }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-calendar-x fs-1 d-block mb-2 text-secondary"></i>
                                        Belum ada data presensi siswa yang masuk hari ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 3: LOGBOOK TERKINI -->
            <div class="tab-pane fade" id="tab-logbooks" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tanggal</th>
                                <th>Siswa Magang</th>
                                <th>Kode Reparasi</th>
                                <th>Job Desk (Pengerjaan)</th>
                                <th>Kerusakan</th>
                                <th>Dokumentasi</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLogbooks as $log)
                                <tr>
                                    <td class="ps-3 fw-semibold text-dark">
                                        {{ $log->log_date->translatedFormat('d M Y') }}
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $log->user->name }}</div>
                                    </td>
                                    <td>
                                        @if($log->repair_code || $log->customer_name)
                                            <span class="badge bg-light text-primary border font-monospace">
                                                {{ $log->repair_code ?: $log->customer_name }}
                                            </span>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small fw-semibold text-dark">{{ $log->job_detail ?: $log->work_type }}</div>
                                        @if($log->job_point > 0)
                                            <span class="badge bg-success-subtle text-success py-0 px-2 mt-1">+{{ $log->job_point }} Poin</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-secondary">{{ Str::limit($log->damage_description ?: $log->description, 45) }}</small>
                                    </td>
                                    <td>
                                        @if($log->photo)
                                            <a href="{{ asset('storage/' . $log->photo) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $log->photo) }}" class="rounded border shadow-sm" width="40" height="40" style="object-fit: cover;">
                                            </a>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('logbooks.show', $log->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="bi bi-eye me-1"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-journal-x fs-1 d-block mb-2 text-secondary"></i>
                                        Belum ada riwayat logbook yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
