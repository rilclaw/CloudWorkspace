@extends('layouts.app')

@section('title', 'Monitoring Server')
@section('header_title', 'Status Sistem & Server')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h5 class="fw-bold mb-0">Pemantauan Node Server</h5>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">Statistik dan status server terkini dari lingkungan CloudWorkspace.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Server Environment Info -->
    <div class="col-lg-6">
        <div class="glass-card border-0 p-4 h-100 shadow-sm">
            <h5 class="fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-cpu text-primary"></i> Detail Lingkungan Server
            </h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle border-0">
                    <tbody>
                        <tr>
                            <td class="text-muted border-0 ps-0" style="width: 200px;">Nama Server</td>
                            <td class="fw-bold border-0 text-dark">: {{ $serverName }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted border-0 ps-0">Environment Mode</td>
                            <td class="fw-bold border-0 text-dark">
                                : <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1.5 text-uppercase fw-semibold" style="font-size: 0.75rem;">{{ $environment }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted border-0 ps-0">PHP Version</td>
                            <td class="fw-bold border-0 text-dark">: PHP {{ $phpVersion }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted border-0 ps-0">Server Port</td>
                            <td class="fw-bold border-0 text-dark">: {{ $serverPort }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted border-0 ps-0">HTTP Protocol</td>
                            <td class="fw-bold border-0 text-dark">: {{ $serverProtocol }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted border-0 ps-0">Waktu Server Saat Ini</td>
                            <td class="fw-bold border-0 text-dark" id="live-time-utc">: {{ $serverTime }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- DB Connectivity and Member Stats -->
    <div class="col-lg-6">
        <div class="glass-card border-0 p-4 h-100 shadow-sm">
            <h5 class="fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-database-gear text-info"></i> Status Koneksi & Database
            </h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-0">
                    <tbody>
                        <tr>
                            <td class="text-muted border-0 ps-0" style="width: 200px;">Status Database</td>
                            <td class="fw-bold border-0">
                                : <span class="badge bg-{{ $dbBadge }}-subtle text-{{ $dbBadge }} rounded-pill px-2.5 py-1.5 fw-semibold" style="font-size: 0.75rem;"><i class="bi bi-circle-fill" style="font-size: 0.6rem;"></i> {{ $dbStatus }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted border-0 ps-0">Database Driver</td>
                            <td class="fw-bold border-0 text-dark">: {{ strtoupper($dbDriver) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted border-0 ps-0">Nama Database</td>
                            <td class="fw-bold border-0 text-dark">: <code>{{ $dbName }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted border-0 ps-0">Jumlah Data Anggota</td>
                            <td class="fw-bold border-0 text-dark">: {{ $totalAnggota }} Anggota terdaftar</td>
                        </tr>
                        <tr>
                            <td class="text-muted border-0 ps-0">Server Host IP</td>
                            <td class="fw-bold border-0 text-dark">: {{ request()->server('SERVER_ADDR') ?? '127.0.0.1' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Live update the time text
    function updateLiveTime() {
        const timeText = document.getElementById('live-time-utc');
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        timeText.textContent = `: ${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
    }
    setInterval(updateLiveTime, 1000);
</script>
@endsection
