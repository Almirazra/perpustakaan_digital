@extends('layouts.app')


@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">Peminjaman Aktif</h1>
            <p class="text-muted small mb-0">Kelola buku yang sedang kamu pinjam dan pantau status buku perpustakaan.</p>
        </div>
        <a href="{{ route('siswa.riwayat.index') }}" class="btn btn-dark btn-sm">
            <i class="fas fa-history me-1"></i> Lihat Riwayat
        </a>
    </div>

    <!-- CARD 1: PEMINJAMAN SAYA -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold"><i class="fas fa-book-reader me-2"></i>Buku yang Sedang Kamu Pinjam</span>
            <span class="badge bg-secondary">{{ $peminjamans->count() }} Buku</span>
        </div>
        <div class="card-body p-0">
            @if($peminjamans->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-books fa-3x text-muted mb-3"></i>
                    <h5 class="fw-bold text-dark">Tidak Ada Peminjaman Aktif</h5>
                    <p class="text-muted small mb-3">Kamu sedang tidak meminjam buku apa pun saat ini.</p>
                    <a href="{{ route('siswa.buku.index') }}" class="btn btn-dark btn-sm px-4">Pinjam Buku Sekarang</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Buku</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status / Denda</th>
                                <th class="text-center pe-4">Aksi (Pengembalian)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjamans as $item)
                                @php
    $tanggalPinjam = $item->tanggal_peminjaman
        ? \Carbon\Carbon::parse($item->tanggal_peminjaman)->startOfDay()
        : null;

    $tanggalJatuhTempo = $item->tanggal_kembali
        ? \Carbon\Carbon::parse($item->tanggal_kembali)->startOfDay()
        : null;

    $hariIni = now()->startOfDay();

    // Positif = sisa hari menuju jatuh tempo, 0 = hari ini, negatif = lewat jatuh tempo
    $selisihHari = $tanggalJatuhTempo
        ? (int) $hariIni->diffInDays($tanggalJatuhTempo, false)
        : null;

    $terlambat = $selisihHari !== null && $selisihHari < 0;
    $dendaEst  = $terlambat
        ? abs($selisihHari) * (int) config('perpustakaan.denda_per_hari', 1000) * (int) $item->jumlah
        : 0;
@endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            @if($item->buku && $item->buku->cover)
                                                <img src="{{ asset('assets/img/' . $item->buku->cover) }}" alt="Cover" class="rounded me-3 border" style="width: 60px; height: 80px; object-fit: contain;">
                                            @else
                                                <div class="bg-secondary bg-opacity-25 rounded d-flex align-items-center justify-content-center me-3 text-muted small" style="width: 60px; height: 80px;">Cover</div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark">{{ $item->buku->judul ?? 'Judul Tidak Tersedia' }}</div>
                                                <div class="text-muted small">{{ $item->buku->pengarang ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="fw-semibold">{{ $item->jumlah }}</span> eks</td>
                                    <td>{{ $tanggalPinjam ? $tanggalPinjam->format('d/m/Y') : '-' }}</td>
<td>{{ $tanggalJatuhTempo ? $tanggalJatuhTempo->format('d/m/Y') : '-' }}</td>
<td>
    @if($selisihHari === null)
        <span class="badge bg-secondary mb-1">Tanpa Jatuh Tempo</span>
    @elseif($terlambat)
        <span class="badge bg-danger mb-1">Terlambat ({{ abs($selisihHari) }} hari)</span>
        <div class="text-danger small fw-semibold">Est. Denda: Rp {{ number_format($dendaEst, 0, ',', '.') }}</div>
    @elseif($selisihHari === 0)
        <span class="badge bg-warning text-dark mb-1">Jatuh Tempo Hari Ini</span>
        <div class="text-muted small">Tanpa Denda</div>
    @elseif($selisihHari <= 2)
        <span class="badge bg-info text-dark mb-1">Segera Kembali ({{ $selisihHari }} hari lagi)</span>
        <div class="text-muted small">Tanpa Denda</div>
    @else
        <span class="badge bg-success mb-1">Dipinjam ({{ $selisihHari }} hari lagi)</span>
        <div class="text-muted small">Aman</div>
    @endif
</td>
                                    <td class="text-center pe-4">
                                        {{-- Cek apakah statusnya sudah pending --}}
                                        @if(isset($item->status) && $item->status == 'pending')
                                            <span class="badge bg-secondary px-3 py-2">Pending (Menunggu Admin)</span>
                                        @else
                                            {{-- Tombol centang untuk mengajukan pengembalian --}}
                                            <form action="{{ route('siswa.peminjaman.ajukan-kembali', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengembalikan buku ini?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success btn-sm px-3" title="Ajukan Pengembalian Buku">
                                                    <i class="fas fa-check"></i> Kembalikan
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

    <!-- CARD 2: STATUS BUKU SEDANG DIPINJAM SISWA LAIN (TRANSPARANSI) -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-secondary text-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold"><i class="fas fa-id-card me-2"></i>Status Peminjaman Siswa Lain (Transparansi Buku Keluar)</span>
            <span class="badge bg-dark">{{ $pinjamanLain->count() }} Buku</span>
        </div>
        <div class="card-body p-0">
            @if($pinjamanLain->isEmpty())
                <div class="text-center py-4 text-muted small">
                    Tidak ada siswa lain yang sedang meminjam buku saat ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Buku</th>
                                <th>Peminjam (Siswa)</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th>Estimasi Kembali</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pinjamanLain as $lain)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            @if($lain->buku && $lain->buku->cover)
                                                <img src="{{ asset('assets/img/' . $lain->buku->cover) }}" alt="Cover" class="rounded me-3 border" style="width: 60px; height: 80px; object-fit: contain;">
                                            @else
                                                <div class="bg-secondary bg-opacity-25 rounded d-flex align-items-center justify-content-center me-3 text-muted small" style="width: 60px; height: 80px;">Cover</div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark">{{ optional($lain->buku)->judul ?? 'Judul Tidak Tersedia' }}</div>
                                                <div class="text-muted small">{{ optional($lain->buku)->pengarang ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-primary">{{ optional($lain->siswa)->nama_lengkap ?? 'Siswa' }}</span>
                                    </td>
                                    <td>{{ $lain->jumlah }} eks</td>
                                    <td>{{ $lain->tanggal_peminjaman ? \Carbon\Carbon::parse($lain->tanggal_peminjaman)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $lain->tanggal_kembali ? \Carbon\Carbon::parse($lain->tanggal_kembali)->format('d/m/Y') : '-' }}</td>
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


{{-- ===== Gaya khusus halaman Peminjaman (sesuai palet) ===== --}}
@push('style')
<style>
    /* judul: class text-dark di Blade memakai !important */
    .container-fluid h1.text-dark { color: var(--c-ink) !important; }

    /* header kartu utama: hitam -> ink */
    .card-header.bg-dark {
        background-color: var(--c-ink) !important;
        color: var(--c-sand) !important;
        border-bottom: 0;
    }
    /* header kartu kedua: abu-abu -> sand (sama seperti halaman lain) */
    .card-header.bg-secondary {
        background-color: var(--c-sand) !important;
        color: var(--c-ink) !important;
        border-bottom: 1px solid var(--c-fog);
    }

    /* badge "N Buku" seragam */
    .card-header .badge {
        padding: .4em .75em;
        border-radius: 999px;
        transition: transform .2s ease;
    }
    .card-header.bg-dark .badge      { background-color: var(--c-sand) !important; color: var(--c-ink) !important; }
    .card-header.bg-secondary .badge { background-color: var(--c-ink) !important;  color: #fff !important; }
    .card:hover .card-header .badge  { transform: scale(1.06); }

    /* ===== TOMBOL (khusus halaman ini) ===== */
    .container-fluid .btn {
        border-radius: .5rem;
        font-weight: 600;
        letter-spacing: .01em;
        transition: background-color .2s ease, border-color .2s ease,
                    transform .18s ease, box-shadow .2s ease;
    }
    .container-fluid .btn-sm { padding: .45rem .95rem; font-size: .875rem; }

    .btn-dark, .btn-success {
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .12), 0 1px 2px rgba(62, 74, 86, .3);
    }
    .btn-dark:hover, .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .12), 0 8px 16px rgba(62, 74, 86, .28);
    }
    .btn-dark:active, .btn-success:active {
        transform: translateY(0);
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, .25);
    }
    /* cincin fokus keyboard yang jelas */
    .container-fluid .btn:focus-visible {
        outline: 0;
        box-shadow: 0 0 0 3px var(--c-mist), 0 0 0 5px var(--c-slate);
    }

    /* animasi ikon di dalam tombol */
    .btn i { transition: transform .22s ease; }
    .btn-dark:hover .fa-history     { transform: rotate(-25deg); }
    .btn-dark:hover .fa-arrow-right { transform: translateX(4px); }
    .btn-success:hover .fa-check    { transform: scale(1.25); }

    /* label "Pending" di tabel: tampil seperti tombol nonaktif yang tenang */
    td .badge.bg-secondary {
        background-color: var(--c-fog) !important;
        color: var(--c-ink) !important;
        border-radius: .5rem;
    }

    /* tampilan kosong: div.text-center di dalam .card-body */
    .card-body > .text-center i[class*="fa-"] {
        color: var(--c-slate) !important;
        animation: muncul .45s ease both;
    }
    .card-body > .text-center h5 { color: var(--c-ink) !important; }
    @keyframes muncul { from { opacity: 0; transform: scale(.88); } to { opacity: 1; transform: none; } }

    /* tombol "Kembalikan": sand hangat + teks ink (menonjol di tabel biru keabuan) */
    .btn-success {
        --bs-btn-color: var(--c-ink);
        --bs-btn-bg: var(--c-sand);
        --bs-btn-border-color: #cdb29c;
        --bs-btn-hover-color: var(--c-ink);
        --bs-btn-hover-bg: #dcc3ae;
        --bs-btn-hover-border-color: #bf9f86;
        --bs-btn-active-color: var(--c-ink);
        --bs-btn-active-bg: #d3b9a4;
        --bs-btn-active-border-color: #bf9f86;
        --bs-btn-focus-shadow-rgb: 201, 173, 150;
        /* alternatif hijau kalem: ganti nilai bg/border di atas dengan #5f8f74
           (hover #4e7a62) dan --bs-btn-color / --bs-btn-hover-color dengan #fff */
    }
</style>
@endpush
