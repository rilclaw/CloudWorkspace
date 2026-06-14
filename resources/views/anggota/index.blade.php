@extends('layouts.app')

@section('title', 'Kelola Anggota')
@section('header_title', 'Data Anggota Kelompok')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-sm-6 mb-3 mb-sm-0">
        <h5 class="fw-bold mb-0">Daftar Anggota Kelompok</h5>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">Kelola seluruh profil dan peran anggota kelompok.</p>
    </div>
    <div class="col-sm-6 text-sm-end">
        <a href="{{ route('anggota.create') }}" class="btn btn-primary-gradient px-4 py-2.5 rounded-3 d-inline-flex align-items-center gap-2">
            <i class="bi bi-person-plus"></i> Tambah Anggota
        </a>
    </div>
</div>

<!-- Search & Data Table -->
<div class="row">
    <div class="col-12">
        <div class="glass-card border-0 p-4 shadow-sm">
            <!-- Search bar -->
            <form action="{{ route('anggota.index') }}" method="GET" class="mb-4">
                <div class="row g-2 justify-content-end">
                    <div class="col-md-5 col-lg-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari nama, NIM, kelas..." value="{{ request('search') }}">
                            @if(request('search'))
                                <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary d-flex align-items-center"><i class="bi bi-x-lg"></i></a>
                            @endif
                            <button type="submit" class="btn btn-primary px-3">Cari</button>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light text-muted uppercase fs-8" style="font-weight: 700;">
                        <tr>
                            <th scope="col" style="width: 80px;" class="ps-3">Foto</th>
                            <th scope="col">Nama</th>
                            <th scope="col">NIM</th>
                            <th scope="col">Kelas</th>
                            <th scope="col">Peran Kelompok</th>
                            <th scope="col" style="width: 150px;" class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggota as $item)
                            <tr>
                                <td class="ps-3">
                                    @if($item->foto)
                                        <img src="{{ asset($item->foto) }}" alt="Foto {{ $item->nama }}" class="rounded-circle object-fit-cover" style="width: 45px; height: 45px; border: 2px solid #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
                                    @else
                                        <div class="rounded-circle bg-light-primary d-flex align-items-center justify-content-center fw-bold text-primary" style="width: 45px; height: 45px; font-size: 1.1rem; border: 2px solid #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
                                            {{ strtoupper(substr($item->nama, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <h6 class="mb-0 fw-bold text-dark">{{ $item->nama }}</h6>
                                </td>
                                <td>
                                    <code class="text-secondary fw-semibold">{{ $item->nim }}</code>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1.5 fw-semibold" style="font-size: 0.8rem;">{{ $item->kelas }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1.5 fw-semibold" style="font-size: 0.8rem;">{{ $item->role }}</span>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('anggota.edit', $item->id) }}" class="btn btn-sm btn-outline-primary rounded-2 d-flex align-items-center gap-1 px-2.5 py-1.5" title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('anggota.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data anggota {{ $item->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-2 d-flex align-items-center gap-1 px-2.5 py-1.5" title="Hapus">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-1 d-block mb-3 text-gray-300"></i>
                                    @if($search)
                                        Tidak ada hasil ditemukan untuk pencarian "<strong>{{ $search }}</strong>"
                                    @else
                                        Belum ada data anggota kelompok. Klik <strong>Tambah Anggota</strong> untuk menambahkan data baru.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($anggota->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <span class="text-muted" style="font-size: 0.85rem;">
                        Menampilkan {{ $anggota->firstItem() }} - {{ $anggota->lastItem() }} dari {{ $anggota->total() }} data
                    </span>
                    <div>
                        {{ $anggota->appends(request()->input())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
