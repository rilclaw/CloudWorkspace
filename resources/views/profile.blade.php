@extends('layouts.auth')

@section('title', 'Profil Kelompok - CloudWorkspace')

@section('content')
<!-- Header Area -->
<div class="row mb-5 text-center">
    <div class="col-12">
        <a href="{{ route('landing') }}" class="text-decoration-none d-flex align-items-center justify-content-center gap-2 mb-3">
            <i class="bi bi-cloud-check-fill text-primary fs-2"></i>
            <span class="fs-4 text-dark fw-bold">CloudWorkspace</span>
        </a>
        <h1 class="fw-extrabold text-dark display-5 mb-2">Profil Anggota Kelompok</h1>
        <p class="text-muted lead mx-auto" style="max-width: 600px;">
            Tugas Akhir Mata Kuliah Komputasi Awan (Cloud Computing) - Program Studi Sistem Informasi Kelas SI-47-03.
        </p>
        <div class="d-flex justify-content-center gap-2 mt-3">
            <a href="{{ route('landing') }}" class="btn btn-outline-secondary px-3 py-2 rounded-pill bg-white border-light shadow-sm">
                <i class="bi bi-house"></i> Beranda
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary-gradient px-3 py-2 rounded-pill">
                    <i class="bi bi-speedometer2"></i> Dashboard Admin
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary-gradient px-3 py-2 rounded-pill">
                    <i class="bi bi-box-arrow-in-right"></i> Login Portal
                </a>
            @endauth
        </div>
    </div>
</div>

<!-- Group Members Grid -->
<div class="row justify-content-center g-4">
    @forelse($members as $member)
        <div class="col-md-6 col-lg-4">
            <div class="glass-card user-card border-0 shadow-lg text-center">
                <!-- Photo frame -->
                @if($member->foto)
                    <img src="{{ asset($member->foto) }}" alt="Foto {{ $member->nama }}" class="user-card-img">
                @else
                    <div class="rounded-circle bg-light-primary text-primary d-flex align-items-center justify-content-center fw-bold mx-auto mb-4" style="width: 110px; height: 110px; font-size: 2.75rem; border: 4px solid #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
                        {{ strtoupper(substr($member->nama, 0, 1)) }}
                    </div>
                @endif

                <!-- Peran badge -->
                <span class="badge-role">{{ $member->role }}</span>

                <!-- Name & NIM -->
                <h5 class="fw-bold text-dark mb-1">{{ $member->nama }}</h5>
                <p class="text-primary fw-semibold mb-2" style="font-size: 0.95rem;">NIM. {{ $member->nim }}</p>

                <!-- Class tag -->
                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 0.8rem;">
                    Kelas {{ $member->kelas }}
                </span>
            </div>
        </div>
    @empty
        <div class="col-md-8 text-center py-5">
            <div class="glass-card border-0 p-5 shadow-sm">
                <i class="bi bi-people fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted mb-0">Belum ada data anggota kelompok yang ditambahkan.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection
