@extends('layouts.app')

@section('title', 'Profil & Status Keanggotaan')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header Halaman -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark fw-bold">Profil & Status Keanggotaan</h1>
            <p class="text-muted small mb-0">Kelola informasi akun, data anggota perpustakaan, dan pantau status keanggotaanmu.</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm px-3 py-2 rounded-pill">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
            <div class="fw-semibold small mb-1"><i class="fas fa-exclamation-triangle me-1"></i>Periksa kembali inputanmu:</div>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Hero Card: Kartu Anggota & Status -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden profil-hero">
        <div class="card-body p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-3 gap-md-4">
                        <div class="profil-avatar d-flex align-items-center justify-content-center rounded-4 flex-shrink-0">
                            <i class="fas fa-user-graduate fa-2x text-white"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h2 class="h4 fw-bold text-dark mb-0">
                                    {{ $siswa->nama_lengkap ?? $user->name }}
                                </h2>
                                <span class="badge bg-dark text-white rounded-pill px-3 py-1 text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                    {{ $user->role ?? 'siswa' }}
                                </span>
                            </div>

                            <div class="text-muted small d-flex flex-wrap gap-3">
                                @if ($siswa)
                                    <span><i class="fas fa-id-card me-1 text-secondary"></i>NIS: <strong>{{ $siswa->nis }}</strong></span>
                                    <span><i class="fas fa-school me-1 text-secondary"></i>{{ $siswa->kelas ?? '-' }} {{ $siswa->jurusan ? '• ' . $siswa->jurusan : '' }}</span>
                                @else
                                    <span><i class="fas fa-envelope me-1 text-secondary"></i>{{ $user->email }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <span class="text-muted text-uppercase fw-semibold small d-block mb-2">Status Keanggotaan</span>
                    @if ($adaTerlambat)
                        <span class="badge bg-danger text-white px-4 py-2 rounded-pill fs-6 shadow-sm">
                            <i class="fas fa-clock me-1"></i> {{ $statusKeanggotaan }}
                        </span>
                    @elseif ($siswa)
                        <span class="badge bg-success text-white px-4 py-2 rounded-pill fs-6 shadow-sm">
                            <i class="fas fa-check-circle me-1"></i> {{ $statusKeanggotaan }}
                        </span>
                    @else
                        <span class="badge bg-secondary text-white px-4 py-2 rounded-pill fs-6 shadow-sm">
                            <i class="fas fa-info-circle me-1"></i> {{ $statusKeanggotaan }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Ringkasan Angka Keanggotaan -->
            <div class="row g-3 mt-4 pt-4 border-top">
                <div class="col-md-4">
                    <div class="p-3 rounded-4 bg-light border border-light-subtle d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem;">Peminjaman Aktif</div>
                            <div class="h5 fw-bold text-dark mb-0 mt-1">{{ $jumlahDipinjamAktif }} <span class="fs-6 fw-normal text-muted">buku</span></div>
                        </div>
                        <div class="stat-icon-box bg-white text-dark shadow-sm">
                            <i class="fas fa-book-reader"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded-4 bg-light border border-light-subtle d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem;">Total Denda Berjalan</div>
                            <div class="h5 fw-bold {{ ($totalDenda ?? 0) > 0 ? 'text-danger' : 'text-dark' }} mb-0 mt-1">
                                Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="stat-icon-box bg-white text-dark shadow-sm">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded-4 bg-light border border-light-subtle d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem;">Email Terdaftar</div>
                            <div class="fw-bold text-dark text-truncate mt-1" style="max-width: 190px;" title="{{ $user->email }}">
                                {{ $user->email }}
                            </div>
                        </div>
                        <div class="stat-icon-box bg-white text-dark shadow-sm">
                            <i class="fas fa-at"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Update Data -->
    <form action="{{ route('profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">
            @if ($siswa)
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white py-3 px-4 border-bottom rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 fs-6">
                                <i class="fas fa-address-card me-2 text-secondary"></i>Data Anggota Siswa
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-muted">NIS (Nomor Induk Siswa)</label>
                                <input type="text" class="form-control bg-light fw-semibold" value="{{ $siswa->nis }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label fw-semibold small text-muted">Nama Lengkap</label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap"
                                       class="form-control rounded-3 @error('nama_lengkap') is-invalid @enderror"
                                       value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" required>
                                @error('nama_lengkap')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="kelas" class="form-label fw-semibold small text-muted">Kelas</label>
                                    <input type="text" id="kelas" name="kelas"
                                           class="form-control rounded-3 @error('kelas') is-invalid @enderror"
                                           value="{{ old('kelas', $siswa->kelas) }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="jurusan" class="form-label fw-semibold small text-muted">Jurusan</label>
                                    <input type="text" id="jurusan" name="jurusan"
                                           class="form-control rounded-3 @error('jurusan') is-invalid @enderror"
                                           value="{{ old('jurusan', $siswa->jurusan) }}">
                                </div>
                            </div>

                            <div class="mb-0">
                                <label for="telp" class="form-label fw-semibold small text-muted">No. Telepon / WhatsApp</label>
                                <input type="text" id="telp" name="telp"
                                       class="form-control rounded-3 @error('telp') is-invalid @enderror"
                                       value="{{ old('telp', $siswa->telp) }}" placeholder="Contoh: 081234567890">
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="{{ $siswa ? 'col-lg-6' : 'col-lg-8 mx-auto' }}">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white py-3 px-4 border-bottom rounded-top-4">
                        <h5 class="fw-bold text-dark mb-0 fs-6">
                            <i class="fas fa-user-shield me-2 text-secondary"></i>Pengaturan Akun & Keamanan
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small text-muted">Nama Tampilan Akun</label>
                            <input type="text" id="name" name="name"
                                   class="form-control rounded-3 @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small text-muted">Alamat Email</label>
                            <input type="email" id="email" name="email"
                                   class="form-control rounded-3 @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">
                        <div class="text-muted small mb-3">
                            <i class="fas fa-key me-1"></i> Kosongkan password jika tidak ingin mengubahnya.
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold small text-muted">Password Baru</label>
                                <input type="password" id="password" name="password"
                                       class="form-control rounded-3 @error('password') is-invalid @enderror"
                                       placeholder="Minimal 6 karakter">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold small text-muted">Konfirmasi Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control rounded-3" placeholder="Ulangi password baru">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end gap-2">
            <a href="{{ route('home') }}" class="btn btn-light border px-4 py-2 rounded-pill fw-semibold">Batal</a>
            <button type="submit" class="btn btn-dark px-4 py-2 rounded-pill fw-semibold shadow-sm">
                <i class="fas fa-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<style>
    .profil-hero {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fb 100%);
    }
    .profil-avatar {
        width: 68px;
        height: 68px;
        background: linear-gradient(135deg, #343a40 0%, #1f2429 100%);
        box-shadow: 0 0.5rem 1rem rgba(33, 37, 41, 0.15);
    }
    .stat-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .form-control:focus {
        border-color: #343a40;
        box-shadow: 0 0 0 0.2rem rgba(52, 58, 64, 0.12);
    }
</style>
@endsection
