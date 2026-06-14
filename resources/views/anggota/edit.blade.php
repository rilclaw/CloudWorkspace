@extends('layouts.app')

@section('title', 'Edit Anggota')
@section('header_title', 'Kelola Anggota')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <a href="{{ route('anggota.index') }}" class="text-decoration-none text-muted d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="glass-card border-0 p-4.5 p-sm-5 shadow-sm">
            <h4 class="fw-bold text-dark mb-4">Edit Data Anggota</h4>

            <form action="{{ route('anggota.update', $anggota->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Photo Upload Section -->
                    <div class="col-md-4 mb-4 mb-md-0 text-center">
                        <label class="form-label fw-bold text-dark d-block">Foto Profil</label>
                        <div class="photo-upload-container d-inline-block w-100" onclick="document.getElementById('foto-input').click()">
                            <div id="photo-preview-box">
                                @if($anggota->foto)
                                    <img src="{{ asset($anggota->foto) }}" class="photo-preview" alt="Foto {{ $anggota->nama }}">
                                @else
                                    <div class="placeholder-photo"><i class="bi bi-camera"></i></div>
                                @endif
                            </div>
                            <small class="text-muted d-block mt-2">Klik untuk Ubah Foto</small>
                            <small class="text-muted d-block text-xs" style="font-size: 0.75rem;">Format: JPG, PNG, WEBP (Maks. 2MB)</small>
                            <input type="file" name="foto" id="foto-input" class="d-none @error('foto') is-invalid @enderror" accept="image/*" onchange="previewImage(this)">
                        </div>
                        @error('foto')
                            <div class="text-danger mt-1 text-xs" style="font-size: 0.85rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Input Fields Section -->
                    <div class="col-md-8">
                        <!-- Nama Lengkap -->
                        <div class="mb-3">
                            <label for="nama" class="form-label fw-bold text-dark" style="font-size: 0.9rem;">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control py-2.5 rounded-3 @error('nama') is-invalid @enderror" placeholder="Masukkan nama lengkap" value="{{ old('nama', $anggota->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- NIM -->
                        <div class="mb-3">
                            <label for="nim" class="form-label fw-bold text-dark" style="font-size: 0.9rem;">NIM</label>
                            <input type="text" name="nim" id="nim" class="form-control py-2.5 rounded-3 @error('nim') is-invalid @enderror" placeholder="Contoh: 102022330310" value="{{ old('nim', $anggota->nim) }}" required>
                            @error('nim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kelas -->
                        <div class="mb-3">
                            <label for="kelas" class="form-label fw-bold text-dark" style="font-size: 0.9rem;">Kelas</label>
                            <input type="text" name="kelas" id="kelas" class="form-control py-2.5 rounded-3 @error('kelas') is-invalid @enderror" placeholder="Contoh: SI4703" value="{{ old('kelas', $anggota->kelas) }}" required>
                            @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Role / Peran Kelompok -->
                        <div class="mb-4">
                            <label for="role" class="form-label fw-bold text-dark" style="font-size: 0.9rem;">Peran dalam Kelompok</label>
                            <input type="text" name="role" id="role" class="form-control py-2.5 rounded-3 @error('role') is-invalid @enderror" placeholder="Contoh: Cloud Architect" value="{{ old('role', $anggota->role) }}" required>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary-gradient px-4 py-2.5 rounded-3 d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle"></i> Perbarui Data
                            </button>
                            <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary px-4 py-2.5 rounded-3">
                                Batal
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function previewImage(input) {
        const previewBox = document.getElementById('photo-preview-box');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewBox.innerHTML = `<img src="${e.target.result}" class="photo-preview" alt="Pratinjau Foto">`;
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            // Keep the previous image if it was there or revert to default
            @if($anggota->foto)
                previewBox.innerHTML = `<img src="{{ asset($anggota->foto) }}" class="photo-preview" alt="Foto {{ $anggota->nama }}">`;
            @else
                previewBox.innerHTML = `<div class="placeholder-photo"><i class="bi bi-camera"></i></div>`;
            @endif
        }
    }
</script>
@endsection
