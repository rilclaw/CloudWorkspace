@extends('layouts.auth')

@section('title', 'Login Administrator - CloudWorkspace')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="text-center mb-4">
            <a href="{{ route('landing') }}" class="text-decoration-none d-flex align-items-center justify-content-center gap-2 mb-2">
                <i class="bi bi-cloud-check-fill text-primary fs-1"></i>
                <h2 class="text-dark fw-bold mb-0">CloudWorkspace</h2>
            </a>
            <p class="text-muted">Masuk ke Portal Administrator</p>
        </div>

        <div class="glass-card border-0 p-5 shadow-lg">
            @if(session('info'))
                <div class="alert alert-info border-0 rounded-3 p-3 mb-4 d-flex align-items-center gap-2" role="alert" style="font-size: 0.9rem;">
                    <i class="bi bi-info-circle-fill fs-5"></i>
                    <div>{{ session('info') }}</div>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="form-label fw-bold text-dark" style="font-size: 0.9rem;">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" id="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" placeholder="admin@cloudworkspace.com" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="form-label fw-bold text-dark" style="font-size: 0.9rem;">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror" placeholder="••••••••" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="mb-4 d-flex align-items-center justify-content-between">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label text-muted" for="remember" style="font-size: 0.9rem;">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary-gradient w-100 py-3 rounded-3 mb-3 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
                </button>
                
                <a href="{{ route('landing') }}" class="btn btn-link w-100 text-decoration-none text-muted" style="font-size: 0.9rem;">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
