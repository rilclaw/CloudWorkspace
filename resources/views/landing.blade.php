@extends('layouts.public')

@section('title', 'Welcome to CloudWorkspace')

@section('content')
<!-- Hero Section -->
<section id="beranda" class="section-padding d-flex align-items-center" style="min-height: calc(100vh - 80px); padding-top: 3rem; padding-bottom: 4rem;">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Left Info Column -->
            <div class="col-lg-6 text-center text-lg-start">
                <div class="d-inline-flex align-items-center gap-2 mb-3 bg-white px-3 py-2 rounded-pill shadow-sm border border-light">
                    <i class="bi bi-shield-check text-primary"></i>
                    <span class="fw-bold text-dark text-xs text-uppercase tracking-wider" style="font-size: 0.75rem;">Proyek Komputasi Awan (SI-47-03)</span>
                </div>
                
                <h1 class="display-3 fw-bold mb-3 tracking-tight text-dark" style="line-height: 1.15;">
                    Monitor & Manage Your <br>
                    <span class="gradient-text">CloudWorkspace</span>
                </h1>
                
                <p class="lead text-muted mb-4 fs-5 pe-lg-3">
                    Dashboard monitoring infrastruktur server lokal dan direktori keanggotaan terintegrasi yang dikembangkan untuk proyek mata kuliah Komputasi Awan (SI-47-03). Sistem ini menyediakan visualisasi real-time status database MySQL, metrik penggunaan resource node server, serta modul administrasi aman untuk pengelolaan anggota kelompok.
                </p>
                
                <!-- Status Badges -->
                <div class="d-flex flex-wrap gap-2 mb-4 justify-content-center justify-content-lg-start">
                    <span class="badge bg-{{ $dbBadge }}-subtle text-{{ $dbBadge }} border border-{{ $dbBadge }}-subtle rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5" style="font-size: 0.85rem;">
                        <i class="bi bi-circle-fill" style="font-size: 0.6rem;"></i> DB: {{ $dbStatus }}
                    </span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5" style="font-size: 0.85rem;">
                        <i class="bi bi-cpu"></i> Server: {{ $serverName }}
                    </span>
                </div>

                <!-- Action Button Group -->
                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary-gradient px-4 py-3 rounded-3 d-flex align-items-center gap-2 fs-6">
                            <i class="bi bi-speedometer2"></i> Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary-gradient px-4 py-3 rounded-3 d-flex align-items-center gap-2 fs-6">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk Admin Portal
                        </a>
                    @endauth
                    <a href="#tim" class="btn btn-outline-dark px-4 py-3 rounded-3 d-flex align-items-center gap-2 fs-6 bg-white shadow-sm border-light">
                        <i class="bi bi-people"></i> Tim Pengembang
                    </a>
                </div>
                
                <!-- Tech Badge list -->
                <div class="mt-4 pt-3">
                    <small class="text-uppercase tracking-wider text-muted fw-bold d-block mb-2.5" style="font-size: 0.75rem;">Teknologi Utama:</small>
                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-2">
                        <span class="badge bg-light text-secondary border px-2.5 py-1.5 rounded-2 fw-semibold">Laravel 12.x</span>
                        <span class="badge bg-light text-secondary border px-2.5 py-1.5 rounded-2 fw-semibold">PHP 8.3</span>
                        <span class="badge bg-light text-secondary border px-2.5 py-1.5 rounded-2 fw-semibold">MySQL 10.4</span>
                        <span class="badge bg-light text-secondary border px-2.5 py-1.5 rounded-2 fw-semibold">Bootstrap 5.3</span>
                    </div>
                </div>
            </div>
            
            <!-- Right Widget Column -->
            <div class="col-lg-6">
                <!-- Node Monitor Widget -->
                <div class="card bg-dark border-0 shadow-lg p-1 text-white rounded-4 overflow-hidden position-relative">
                    <!-- Glow decoration inside dark widget -->
                    <div class="position-absolute rounded-circle" style="width: 150px; height: 150px; background: rgba(79, 70, 229, 0.25); filter: blur(30px); top:-50px; right:-50px;"></div>
                    
                    <div class="card-body p-4 position-relative z-1">
                        <!-- Widget Header -->
                        <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-secondary pb-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-hdd-stack text-info fs-4"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">ACTIVE NODE MONITOR</h6>
                                    <small class="text-muted text-xs uppercase" style="font-size: 0.75rem;">Node-01 Console</small>
                                </div>
                            </div>
                            <span class="badge bg-success rounded-pill px-2.5 py-1.5 d-inline-flex align-items-center gap-1.5 fw-bold" style="font-size: 0.75rem; box-shadow: 0 0 10px rgba(40, 167, 69, 0.4);">
                                <span class="spinner-grow spinner-grow-sm text-white" role="status" style="width: 8px; height: 8px;"></span> ONLINE
                            </span>
                        </div>
                        
                        <!-- Grid Stats -->
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="p-3 bg-secondary bg-opacity-25 rounded-3 border border-secondary border-opacity-25">
                                    <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Node Host Address</small>
                                    <span class="fw-bold text-light">{{ $serverIp }}:8000</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 bg-secondary bg-opacity-25 rounded-3 border border-secondary border-opacity-25">
                                    <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">MySQL Link Status</small>
                                    <span class="fw-bold text-{{ $dbBadge }} d-flex align-items-center gap-1">
                                        <i class="bi bi-check-circle-fill"></i> {{ $dbStatus }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 bg-secondary bg-opacity-25 rounded-3 border border-secondary border-opacity-25">
                                    <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Cluster Developers</small>
                                    <span class="fw-bold text-light">{{ $totalAnggota }} Active Students</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 bg-secondary bg-opacity-25 rounded-3 border border-secondary border-opacity-25">
                                    <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">System Runtime Time</small>
                                    <span class="fw-bold text-warning" id="hero-clock">--:--:--</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Terminal Log Widget -->
                        <div>
                            <small class="text-muted text-uppercase fw-bold d-block mb-2" style="font-size: 0.75rem;"><i class="bi bi-terminal"></i> Terminal Logs:</small>
                            <div class="p-3 bg-black rounded-3 font-monospace" style="font-size: 0.8rem; height: 130px; overflow-y: hidden; border: 1px solid rgba(255,255,255,0.1); color: #00ff66;">
                                <div class="mb-1 opacity-50">&gt; initial handshake node server handshake ok</div>
                                <div class="mb-1 opacity-75">&gt; mysql active connection initialized on port 3306</div>
                                <div class="mb-1">&gt; fetch database table schema `anggotas` ... (3 records)</div>
                                <div class="mb-1 text-info">&gt; laravel framework version 12.x boot complete</div>
                                <div id="live-console-log" class="text-warning">&gt; listening on port 8000 for incoming routes...</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Feature Showcase Section -->
<section id="fitur" class="section-padding bg-white border-top border-bottom">
    <div class="container">
        <!-- Section Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark">Fitur Utama Platform</h2>
            <div class="bg-primary rounded-pill mx-auto my-3" style="width: 60px; height: 4px;"></div>
            <p class="text-muted lead mx-auto" style="max-width: 600px;">Fitur modular dan spesifikasi integrasi yang dikembangkan untuk mendukung presentasi yang komprehensif.</p>
        </div>
        
        <div class="row g-4">
            <!-- Feature Card 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3 text-center transition-all bg-light">
                    <div class="card-body">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 60px; height: 60px;">
                            <i class="bi bi-people fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-3">CRUD Anggota</h5>
                        <p class="text-muted mb-0 style-sm" style="font-size: 0.9rem;">
                            Pengelolaan lengkap data mahasiswa meliputi Nama, NIM, Kelas, Peran kelompok, serta unggahan berkas foto profil yang disimpan langsung pada public path.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Feature Card 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3 text-center transition-all bg-light">
                    <div class="card-body">
                        <div class="bg-info bg-opacity-10 text-info rounded-4 d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 60px; height: 60px;">
                            <i class="bi bi-activity fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-3">Server Monitor</h5>
                        <p class="text-muted mb-0 style-sm" style="font-size: 0.9rem;">
                            Pemantauan runtime server, status database MySQL, waktu server terkalibrasi, hingga visualisasi mock utilisasi RAM, CPU, dan beban penyimpanan.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Feature Card 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3 text-center transition-all bg-light">
                    <div class="card-body">
                        <div class="bg-success bg-opacity-10 text-success rounded-4 d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 60px; height: 60px;">
                            <i class="bi bi-shield-lock fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-3">Portal Terproteksi</h5>
                        <p class="text-muted mb-0 style-sm" style="font-size: 0.9rem;">
                            Akses dashboard administratif dilindungi dengan middleware Auth. Menggunakan Session Guard bawaan Laravel untuk proteksi CRUD dan monitoring.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Feature Card 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3 text-center transition-all bg-light">
                    <div class="card-body">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-4 d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 60px; height: 60px;">
                            <i class="bi bi-phone fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-3">Antarmuka Premium</h5>
                        <p class="text-muted mb-0 style-sm" style="font-size: 0.9rem;">
                            Desain menggunakan paduan variabel harmonis Bootstrap 5, glassmorphism cards, micro-animations, serta layout yang sepenuhnya responsif diakses dari perangkat manapun.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section id="tim" class="section-padding position-relative z-1" style="background: radial-gradient(circle at 90% 80%, rgba(224, 242, 254, 0.4) 0%, rgba(243, 244, 246, 0) 70%);">
    <div class="container">
        <!-- Section Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark">Tim Pengembang</h2>
            <div class="bg-primary rounded-pill mx-auto my-3" style="width: 60px; height: 4px;"></div>
            <p class="text-muted lead mx-auto" style="max-width: 600px;">Daftar pengembang di balik pembuatan aplikasi portal manajemen awan CloudWorkspace.</p>
        </div>
        
        <div class="row justify-content-center g-4">
            <!-- Member 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="glass-card user-card border-0 shadow-lg text-center p-5">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold mx-auto mb-4" style="width: 100px; height: 100px; font-size: 2.25rem; border: 4px solid #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.06);">
                        FL
                    </div>
                    <span class="badge-role mb-3">Project Manager & Systems Analyst</span>
                    <h5 class="fw-bold text-dark mb-1">Frixtho A C Latumahina</h5>
                    <p class="text-primary fw-semibold mb-3">NIM. 102022300029</p>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 0.8rem;">SI4703</span>
                </div>
            </div>
            
            <!-- Member 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="glass-card user-card border-0 shadow-lg text-center p-5">
                    <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center fw-bold mx-auto mb-4" style="width: 100px; height: 100px; font-size: 2.25rem; border: 4px solid #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.06);">
                        NM
                    </div>
                    <span class="badge-role mb-3" style="background-color: rgba(14, 165, 233, 0.1); color: #0ea5e9;">Cloud DevOps Engineer</span>
                    <h5 class="fw-bold text-dark mb-1">Naufal Rahmat Muzakky</h5>
                    <p class="text-info fw-semibold mb-3">NIM. 102022300167</p>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 0.8rem;">SI4703</span>
                </div>
            </div>

            <!-- Member 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="glass-card user-card border-0 shadow-lg text-center p-5">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center fw-bold mx-auto mb-4" style="width: 100px; height: 100px; font-size: 2.25rem; border: 4px solid #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.06);">
                        GD
                    </div>
                    <span class="badge-role mb-3" style="background-color: rgba(34, 197, 94, 0.1); color: #22c55e;">Cloud Infrastructure Architect / Dev</span>
                    <h5 class="fw-bold text-dark mb-1">Ghifari Derriel AryaSatya</h5>
                    <p class="text-success fw-semibold mb-3">NIM. 102022330310</p>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 0.8rem;">SI4703</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Live update for the clock on Hero widget
    function updateHeroClock() {
        const clockElement = document.getElementById('hero-clock');
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        clockElement.textContent = `${hours}:${minutes}:${seconds}`;
    }
    setInterval(updateHeroClock, 1000);
    updateHeroClock();

    // Mock logs simulation
    const logs = [
        "&gt; listening on port 8000 for incoming routes...",
        "&gt; DB handshake: heartbeat response check ok",
        "&gt; API monitoring response latency: 12ms",
        "&gt; user cache session token verified",
        "&gt; cluster active node running healthy"
    ];
    let logIndex = 0;
    
    function appendConsoleLog() {
        const consoleEl = document.getElementById('live-console-log');
        consoleEl.innerHTML = logs[logIndex];
        logIndex = (logIndex + 1) % logs.length;
    }
    setInterval(appendConsoleLog, 4000);
</script>
@endsection
