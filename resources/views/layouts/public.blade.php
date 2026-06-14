<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'CloudWorkspace')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('styles')
    
    <style>
        .public-navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.4);
            transition: var(--transition);
        }
        
        .nav-link {
            font-weight: 550;
            color: var(--text-main);
            transition: var(--transition);
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
        }
        
        .nav-link:hover {
            color: var(--primary);
            background-color: rgba(79, 70, 229, 0.05);
        }
        
        .section-padding {
            padding: 5rem 0;
        }
    </style>
</head>
<body class="bg-light position-relative" style="overflow-x: hidden;">
    <!-- Floating Background Blobs -->
    <div class="circle-glow"></div>
    <div class="circle-glow-2"></div>
    
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg public-navbar sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark fs-4" href="{{ route('landing') }}">
                <i class="bi bi-cloud-check-fill text-primary fs-3"></i>
                <span>CloudWorkspace</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ Route::is('landing') ? '#beranda' : route('landing') }}"><i class="bi bi-house-door me-1"></i> Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ Route::is('landing') ? '#fitur' : route('landing') . '#fitur' }}"><i class="bi bi-cpu me-1"></i> Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ Route::is('landing') ? '#monitoring' : route('landing') . '#monitoring' }}"><i class="bi bi-activity me-1"></i> Node Status</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ Route::is('landing') ? '#tim' : route('landing') . '#tim' }}"><i class="bi bi-people me-1"></i> Tim Pengembang</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary-gradient px-4 py-2 rounded-3 d-flex align-items-center gap-2">
                            <i class="bi bi-speedometer2"></i> Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary-gradient px-4 py-2 rounded-3 d-flex align-items-center gap-2">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk Portal
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main>
        @if(session('success'))
            <div class="container mt-4">
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 p-3 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if(session('info'))
            <div class="container mt-4">
                <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm rounded-4 p-3 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-info-circle-fill text-info fs-5"></i>
                    <div>{{ session('info') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white border-top py-5 mt-5 position-relative z-1">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <h5 class="fw-bold d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                        <i class="bi bi-cloud-check-fill text-info fs-4"></i> CloudWorkspace
                    </h5>
                    <p class="text-muted mb-0 mt-2">Portal manajemen awan dan server node tugas Komputasi Awan SI-47-03.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="text-muted mb-1" style="font-size: 0.85rem;">&copy; {{ date('Y') }} CloudWorkspace. All rights reserved.</p>
                    <small class="text-secondary">Dibuat menggunakan Laravel 12, MySQL, dan Bootstrap 5.</small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @yield('scripts')
</body>
</html>
