<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Dashboard') | CloudWorkspace</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('styles')
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper" class="border-end">
            <div class="sidebar-heading text-center">
                <a href="{{ route('landing') }}" class="text-decoration-none text-white d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-cloud-check-fill text-info fs-3"></i>
                    <h3 class="mb-0">CloudWorkspace</h3>
                </a>
                <small class="text-muted text-uppercase tracking-wider fs-9">Portal Kelompok</small>
            </div>
            
            <div class="list-group list-group-flush my-3">
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action {{ Route::is('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('anggota.index') }}" class="list-group-item list-group-item-action {{ Route::is('anggota.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Kelola Anggota
                </a>
                <a href="{{ route('monitoring') }}" class="list-group-item list-group-item-action {{ Route::is('monitoring') ? 'active' : '' }}">
                    <i class="bi bi-activity"></i> Monitoring Server
                </a>
                
                <hr class="mx-3 text-secondary my-3">
                <div class="px-4 text-xs text-muted mb-2 text-uppercase font-weight-bold" style="font-size: 0.75rem;">Halaman Publik</div>
                
                <a href="{{ route('profile') }}" class="list-group-item list-group-item-action {{ Route::is('profile') ? 'active' : '' }}" target="_blank">
                    <i class="bi bi-card-list"></i> Profil Kelompok <i class="bi bi-box-arrow-up-right ms-auto font-size-xs text-muted"></i>
                </a>
                <a href="{{ route('landing') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-house"></i> Landing Page
                </a>
                
                <hr class="mx-3 text-secondary my-3">
                
                <form action="{{ route('logout') }}" method="POST" class="px-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 py-2 d-flex align-items-center justify-content-center gap-2 rounded-3 border-0">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper" class="bg-light d-flex flex-column">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg main-navbar shadow-sm">
                <div class="container-fluid p-0">
                    <button class="btn btn-primary-gradient px-3 py-2" id="menu-toggle">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    
                    <h4 class="mb-0 ms-3 d-none d-md-inline-block font-weight-bold">
                        @yield('header_title', 'Admin Portal')
                    </h4>

                    <div class="ms-auto d-flex align-items-center gap-3">
                        <div class="d-none d-sm-flex flex-column text-end">
                            <span class="fw-bold text-dark">{{ Auth::user()->name }}</span>
                            <small class="text-muted" style="font-size: 0.75rem;">Administrator</small>
                        </div>
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 42px; height: 42px;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content Container -->
            <div class="content-container flex-grow-1 animate-fade-in">
                <!-- Notifications -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 p-3 d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 p-3 d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-info-circle-fill text-info fs-5"></i>
                        <div>{{ session('info') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 p-3 d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="bg-white border-top py-3 text-center text-muted mt-auto" style="font-size: 0.85rem;">
                <div class="container-fluid">
                    <p class="mb-0">&copy; {{ date('Y') }} <strong>CloudWorkspace</strong>. Dibuat untuk Tugas Komputasi Awan (SI4703).</p>
                </div>
            </footer>
        </div>
        <!-- /#page-content-wrapper -->
    </div>
    <!-- /#wrapper -->

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <!-- Sidebar Toggle Script -->
    <script>
        document.getElementById('menu-toggle').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('wrapper').classList.toggle('toggled');
        });
    </script>
    @yield('scripts')
</body>
</html>
