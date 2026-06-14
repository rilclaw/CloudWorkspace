@extends('layouts.app')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard')

@section('content')
<!-- Welcome Banner -->
<div class="row mb-4">
    <div class="col-12">
        <div class="glass-card border-0 p-4 shadow-sm text-white gradient-bg position-relative overflow-hidden" style="border-radius: 20px;">
            <div class="z-1 position-relative">
                <h2 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p class="mb-0 opacity-85">Anda berada di portal manajemen awan CloudWorkspace. Pantau status infrastruktur dan kelola kelompok di sini.</p>
            </div>
            <!-- Decorative circle -->
            <div class="position-absolute bg-white opacity-10 rounded-circle" style="width: 250px; height: 250px; right: -50px; top: -100px;"></div>
        </div>
    </div>
</div>

<!-- Stats widgets -->
<div class="row g-4 mb-4">
    <!-- Total Anggota -->
    <div class="col-sm-6 col-lg-3">
        <div class="glass-card border-0 p-4 h-100 shadow-sm d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="text-muted text-uppercase mb-0" style="font-size: 0.8rem; font-weight: 700; letter-spacing: 0.5px;">Total Anggota</h6>
                <div class="stat-icon bg-light-primary text-primary">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div>
                <h2 class="fw-extrabold mb-1" style="font-size: 2.25rem;">{{ $totalAnggota }}</h2>
                <span class="text-muted style-xs" style="font-size: 0.8rem;">Mahasiswa SI-47-03</span>
            </div>
        </div>
    </div>

    <!-- Status Database -->
    <div class="col-sm-6 col-lg-3">
        <div class="glass-card border-0 p-4 h-100 shadow-sm d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="text-muted text-uppercase mb-0" style="font-size: 0.8rem; font-weight: 700; letter-spacing: 0.5px;">Status Database</h6>
                <div class="stat-icon">
                    <i class="bi bi-database text-{{ $dbBadge }}"></i>
                </div>
            </div>
            <div>
                <h2 class="fw-extrabold mb-1 text-{{ $dbBadge }}" style="font-size: 2.25rem;">{{ $dbStatus }}</h2>
                <span class="text-muted style-xs" style="font-size: 0.8rem;">{{ $dbMessage }}</span>
            </div>
        </div>
    </div>

    <!-- Server Aktif -->
    <div class="col-sm-6 col-lg-3">
        <div class="glass-card border-0 p-4 h-100 shadow-sm d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="text-muted text-uppercase mb-0" style="font-size: 0.8rem; font-weight: 700; letter-spacing: 0.5px;">Server Aktif</h6>
                <div class="stat-icon">
                    <i class="bi bi-hdd-network text-info"></i>
                </div>
            </div>
            <div>
                <h2 class="fw-extrabold mb-1" style="font-size: 1.5rem; word-break: break-all;">{{ $serverIp }}</h2>
                <span class="text-muted style-xs" style="font-size: 0.8rem;" title="{{ $serverSoftware }}">{{ Str::limit($serverSoftware, 25) }}</span>
            </div>
        </div>
    </div>

    <!-- Waktu Server -->
    <div class="col-sm-6 col-lg-3">
        <div class="glass-card border-0 p-4 h-100 shadow-sm d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="text-muted text-uppercase mb-0" style="font-size: 0.8rem; font-weight: 700; letter-spacing: 0.5px;">Waktu Server</h6>
                <div class="stat-icon">
                    <i class="bi bi-clock-history text-warning"></i>
                </div>
            </div>
            <div>
                <h2 class="fw-extrabold mb-1" id="live-clock" style="font-size: 2.25rem;">{{ $serverTime }}</h2>
                <span class="text-muted style-xs" style="font-size: 0.8rem;">{{ $serverDate }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Quick Actions -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="glass-card border-0 p-4 shadow-sm h-100">
            <h5 class="fw-bold mb-3">Akses Pintasan</h5>
            <div class="d-grid gap-2">
                <a href="{{ route('anggota.create') }}" class="btn btn-primary-gradient py-3 rounded-3 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-person-plus"></i> Tambah Anggota Baru
                </a>
                <a href="{{ route('anggota.index') }}" class="btn btn-outline-primary py-3 rounded-3 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-person-workspace"></i> Kelola Data Anggota
                </a>
                <a href="{{ route('monitoring') }}" class="btn btn-outline-secondary py-3 rounded-3 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-activity"></i> Monitoring Server Lengkap
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Info assignment -->
    <div class="col-md-6 col-lg-8 mb-4">
        <div class="glass-card border-0 p-4 shadow-sm h-100">
            <h5 class="fw-bold mb-3">Informasi Proyek Komputasi Awan</h5>
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted py-2 ps-0" style="width: 150px;">Nama Proyek</td>
                            <td class="fw-semibold py-2">: CloudWorkspace Portal</td>
                        </tr>
                        <tr>
                            <td class="text-muted py-2 ps-0">Mata Kuliah</td>
                            <td class="fw-semibold py-2">: Komputasi Awan (Cloud Computing)</td>
                        </tr>
                        <tr>
                            <td class="text-muted py-2 ps-0">Kelas</td>
                            <td class="fw-semibold py-2">: SI-47-03</td>
                        </tr>
                        <tr>
                            <td class="text-muted py-2 ps-0">Teknologi Web</td>
                            <td class="fw-semibold py-2">: Laravel 12 (MVC), PHP 8.3, MySQL, Bootstrap 5</td>
                        </tr>
                        <tr>
                            <td class="text-muted py-2 ps-0">Penyedia Awan</td>
                            <td class="fw-semibold py-2">: XAMPP (Localhost Deployment Simulation)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Live update the clock in client browser
    function updateClock() {
        const clockElement = document.getElementById('live-clock');
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        clockElement.textContent = `${hours}:${minutes}:${seconds}`;
    }
    
    setInterval(updateClock, 1000);
</script>
@endsection
