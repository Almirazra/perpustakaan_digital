@extends('layouts.app')

@section('content')
<style>
    .stat-card {
        border-radius: 14px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06) !important;
    }
    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
    }
    .active-table th {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        font-weight: 700;
        border-bottom-width: 1px;
        padding-top: 0.9rem;
        padding-bottom: 0.9rem;
    }
    .active-table td {
        padding-top: 1rem;
        padding-bottom: 1rem;
    }
    .book-thumb {
        width: 52px;
        height: 72px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    .avatar-mini {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>

@php
    $totalPinjamAktif = $peminjamans->sum('jumlah');
    $totalEstimasiDenda = 0;
    $jumlahTerlambat = 0;

    foreach ($peminjamans as $p) {
        $rawTempo = $p->tanggal_kembali ?? $p->tanggal_pengembalian;
        if ($rawTempo) {
            $tempo = \Carbon\Carbon::parse($rawTempo);
            $diff = now()->startOfDay()->diffInDays($tempo->startOfDay(), false);
            if ($diff < 0) {
                $jumlahTerlambat++;
                $totalEstimasiDenda += abs($diff) * 1000 * $p->jumlah;
            }
        }
    }
@endphp

<div class="container-fluid px-4 py-4">
    {{-- Header Halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark fw-bold">Peminjaman Aktif</h1>
            <p class="text-muted small mb-0">Kelola buku yang sedang kamu pinjam dan pantau status buku perpustakaan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('siswa.buku.index') }}" class="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold shadow-sm">
                <i class="fas fa-plus me-1"></i> Pinjam Buku
            </a>
            <a href="{{ route('siswa.riwayat.index') }}" class="btn btn-outline-dark btn-sm rounded-3 px-3 py-2 fw-semibold">
                <i class="fas fa-history me-1"></i> Lihat Riwayat
            </a>
        </div>
    </div>

    {{-- Kartu Ringkasan Cepat --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Buku Dipinjam</div>
                        <div class="h5 fw-bold text-dark mb-0">{{ $totalPinjamAktif }} <span class="fs-6 fw-normal text-muted">Eksemplar</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="stat-icon {{ $jumlahTerlambat > 0 ? 'bg-danger bg-opacity-10 text-danger' : 'bg-warning bg-opacity-10 text-warning' }} me-3">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Status Terlambat</div>
                        <div class="h5 fw-bold {{ $jumlahTerlambat > 0 ? 'text-danger' : 'text-dark' }} mb-0">
                            {{ $jumlahTerlambat }} <span class="fs-6 fw-normal text-muted">Transaksi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="stat-icon {{ $totalEstimasiDenda > 0 ? 'bg-danger bg-opacity-10 text-danger' : 'bg-success bg-opacity-10 text-success' }} me-3">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Estimasi Denda Berjalan</div>
                        <div class="h5 fw-bold {{ $totalEstimasiDenda > 0 ? 'text-danger' : 'text-success' }} mb-0">
                            Rp {{ number_format($totalEstimasiDenda, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CARD 1: PEMINJAMAN SAYA --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-dark text-white py-3 px-4 d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="fas fa-book-reader text-primary me-2"></i>Buku yang Sedang Kamu Pinjam</span>
            <span class="badge bg-primary rounded-pill px-3">{{ $peminjamans->count() }} Buku</span>
        </div>
        <div class="card-body p-0">
            @if($peminjamans->isEmpty())
                <div class="text-center py-5 px-3">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                        <i class="fas fa-book-open fa-2x text-muted opacity-50"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Tidak Ada Peminjaman Aktif</h5>
                    <p class="text-muted small mb-3">Kamu sedang tidak meminjam buku apa pun saat ini.</p>
                    <a href="{{ route('siswa.buku.index') }}" class="btn btn-primary btn-sm rounded-3 px-4 py-2 fw-semibold">
                        Pinjam Buku Sekarang
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 active-table">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Informasi Buku</th>
                                <th class="text-center">Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status & Denda</th>
                                <th class="text-end pe-4">Aksi Pengembalian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjamans as $item)
                                @php
                                    $rawTanggalTempo = $item->tanggal_kembali ?? $item->tanggal_pengembalian;
                                    $tglJatuhTempo = $rawTanggalTempo ? \Carbon\Carbon::parse($rawTanggalTempo) : null;
                                    $selisihHari = $tglJatuhTempo ? now()->startOfDay()->diffInDays($tglJatuhTempo->startOfDay(), false) : 0;
                                    $terlambat = $tglJatuhTempo && $selisihHari < 0;
                                    $dendaEst = $terlambat ? abs($selisihHari) * 1000 * $item->jumlah : 0;

                                    $coverUrl = null;
                                    if ($item->buku && $item->buku->cover) {
                                        $coverUrl = file_exists(public_path('assets/img/' . $item->buku->cover))
                                            ? asset('assets/img/' . $item->buku->cover)
                                            : asset('storage/' . $item->buku->cover);
                                    }
                                @endphp
                                <tr>
                                    {{-- Buku --}}
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            @if($coverUrl)
                                                <img src="{{ $coverUrl }}" alt="Cover {{ $item->buku->judul }}" class="book-thumb me-3 border">
                                            @else
                                                <div class="bg-light border rounded-3 d-flex align-items-center justify-content-center me-3 text-muted" style="width: 52px; height: 72px;">
                                                    <i class="fas fa-book opacity-50"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark mb-1">{{ $item->buku->judul ?? 'Judul Tidak Tersedia' }}</div>
                                                <div class="text-muted small">{{ $item->buku->pengarang ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Jumlah --}}
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-semibold">
                                            {{ $item->jumlah }} eks
                                        </span>
                                    </td>

                                    {{-- Tanggal Pinjam --}}
                                    <td class="small text-dark">
                                        <i class="far fa-calendar-alt text-primary me-1"></i>
                                        {{ $item->tanggal_peminjaman ? \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d M Y') : '-' }}
                                    </td>

                                    {{-- Jatuh Tempo --}}
                                    <td class="small {{ $terlambat ? 'text-danger fw-bold' : 'text-dark' }}">
                                        <i class="far fa-calendar-check {{ $terlambat ? 'text-danger' : 'text-muted' }} me-1"></i>
                                        {{ $tglJatuhTempo ? $tglJatuhTempo->format('d M Y') : '-' }}
                                    </td>

                                    {{-- Status & Denda --}}
                                    <td>
                                        @if($terlambat)
                                            <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 mb-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>Terlambat ({{ abs($selisihHari) }} hari)
                                            </span>
                                            <div class="text-danger small fw-bold">Est. Denda: Rp {{ number_format($dendaEst, 0, ',', '.') }}</div>
                                        @elseif($selisihHari <= 2)
                                            <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-2.5 py-1 mb-1">
                                                <i class="fas fa-hourglass-end me-1"></i>Segera Kembali ({{ $selisihHari }} hari lagi)
                                            </span>
                                            <div class="text-muted" style="font-size: 0.78rem;">Tanpa Denda</div>
                                        @else
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1 mb-1">
                                                <i class="fas fa-check-circle me-1"></i>Dipinjam
                                            </span>
                                            <div class="text-muted" style="font-size: 0.78rem;">Sisa {{ $selisihHari }} hari &middot; Aman</div>
                                        @endif
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="text-end pe-4">
                                        @if(isset($item->status) && $item->status == 'pending')
                                            <span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle px-3 py-2 fw-semibold">
                                                <i class="fas fa-spinner fa-spin me-1"></i> Menunggu Konfirmasi Admin
                                            </span>
                                        @else
                                            <form action="{{ route('siswa.peminjaman.ajukan-kembali', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengajukan pengembalian buku ini?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 py-1.5 fw-semibold shadow-sm" title="Ajukan Pengembalian Buku">
                                                    <i class="fas fa-check me-1"></i> Kembalikan
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- CARD 2: STATUS BUKU SEDANG DIPINJAM SISWA LAIN (TRANSPARANSI) --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-secondary text-white py-3 px-4 d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="fas fa-users me-2"></i>Status Peminjaman Siswa Lain (Transparansi Buku Keluar)</span>
            <span class="badge bg-dark rounded-pill px-3">{{ $pinjamanLain->count() }} Buku</span>
        </div>
        <div class="card-body p-0">
            @if($pinjamanLain->isEmpty())
                <div class="text-center py-4 px-3 text-muted small">
                    <i class="fas fa-info-circle me-1"></i> Tidak ada siswa lain yang sedang meminjam buku saat ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 active-table">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Informasi Buku</th>
                                <th>Peminjam (Siswa)</th>
                                <th class="text-center">Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th class="pe-4">Estimasi Kembali</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pinjamanLain as $lain)
                                @php
                                    $coverLain = null;
                                    if ($lain->buku && $lain->buku->cover) {
                                        $coverLain = file_exists(public_path('assets/img/' . $lain->buku->cover))
                                            ? asset('assets/img/' . $lain->buku->cover)
                                            : asset('storage/' . $lain->buku->cover);
                                    }
                                    $namaPeminjam = optional($lain->siswa)->nama_lengkap ?? 'Siswa';
                                    $estimasiKembali = $lain->tanggal_kembali ?? $lain->tanggal_pengembalian;
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            @if($coverLain)
                                                <img src="{{ $coverLain }}" alt="Cover {{ optional($lain->buku)->judul }}" class="book-thumb me-3 border">
                                            @else
                                                <div class="bg-light border rounded-3 d-flex align-items-center justify-content-center me-3 text-muted" style="width: 52px; height: 72px;">
                                                    <i class="fas fa-book opacity-50"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark mb-1">{{ optional($lain->buku)->judul ?? 'Judul Tidak Tersedia' }}</div>
                                                <div class="text-muted small">{{ optional($lain->buku)->pengarang ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="avatar-mini bg-primary bg-opacity-10 text-primary">
                                                {{ strtoupper(substr($namaPeminjam, 0, 1)) }}
                                            </span>
                                            <span class="fw-semibold text-dark">{{ $namaPeminjam }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border px-2.5 py-1 fw-semibold">{{ $lain->jumlah }} eks</span>
                                    </td>
                                    <td class="small text-muted">
                                        {{ $lain->tanggal_peminjaman ? \Carbon\Carbon::parse($lain->tanggal_peminjaman)->format('d M Y') : '-' }}
                                    </td>
                                    <td class="small fw-semibold text-dark pe-4">
                                        {{ $estimasiKembali ? \Carbon\Carbon::parse($estimasiKembali)->format('d M Y') : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection