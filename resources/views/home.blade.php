@extends('layouts.app')

@section('title', auth()->user()->role === 'admin' ? 'Dashboard' : 'Dashboard Siswa')
@push('style')
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet" />
@endpush
@section('content')
    @if(auth()->user()->role === 'admin')
        {{-- ========================================================= --}}
        {{-- DASBOR ADMIN  --}}
        {{-- ========================================================= --}}
        <div class="container-fluid px-4">
            <h1 class="mt-4">Dashboard</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Selamat datang, {{ Auth::user()->name }}</li>
            </ol>

            {{-- Ringkasan --}}
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary text-white mb-4">
                        <div class="card-body">
                            <div class="small">Total buku</div>
                            <div class="fs-2 fw-bold">{{ $totalBuku }}</div>
                        </div>
                        <div class="card-footer"><a class="small text-white stretched-link" href="{{ route('buku.index') }}">Lihat data</a></div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-success text-white mb-4">
                        <div class="card-body">
                            <div class="small">Total siswa</div>
                            <div class="fs-2 fw-bold">{{ $totalSiswa }}</div>
                        </div>
                        <div class="card-footer"><a class="small text-white stretched-link" href="{{ route('siswa.index') }}">Lihat data</a></div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-warning text-dark mb-4">
                        <div class="card-body">
                            <div class="small">Sedang dipinjam</div>
                            <div class="fs-2 fw-bold">{{ $sedangDipinjam }}</div>
                        </div>
                        <div class="card-footer"><a class="small text-dark stretched-link" href="{{ route('peminjaman.index') }}">Lihat data</a></div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-danger text-white mb-4">
                        <div class="card-body">
                            <div class="small">Denda belum dibayar</div>
                            <div class="fs-2 fw-bold">Rp{{ number_format($dendaBelumBayar, 0, ',', '.') }}</div>
                        </div>
                        <div class="card-footer"><a class="small text-white stretched-link" href="{{ route('denda.index') }}">Lihat data</a></div>
                    </div>
                </div>
            </div>

            {{-- Baris 1: grafik + aktivitas terbaru (admin) --}}
            @php $admin = Auth::user()->role === 'admin'; @endphp
            <div class="row g-3 mb-4">
                <div class="col-xl-{{ $admin ? 8 : 12 }}">
                    <div class="card h-100">
                        <div class="card-header"><i class="fas fa-chart-column me-1"></i> Grafik peminjaman per bulan</div>
                        <div class="card-body">
                            <div style="position:relative;height:300px">
                                <canvas id="grafikBulanan"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($admin)
                    <div class="col-xl-4">
                        <div class="card h-100 d-flex flex-column">
                            <div class="card-header"><i class="fas fa-clock-rotate-left me-1"></i> Aktivitas terbaru</div>
                            <ul class="list-group list-group-flush flex-grow-1 overflow-auto" style="max-height:356px">
                                @forelse ($aktivitas as $a)
                                    @php
                                        $ikon = ['login' => 'fa-right-to-bracket', 'tambah' => 'fa-plus', 'ubah' => 'fa-pen', 'hapus' => 'fa-trash'][$a->aksi] ?? 'fa-circle';
                                    @endphp
                                    <li class="list-group-item d-flex align-items-start">
                                        <i class="fas {{ $ikon }} fa-fw mt-1 me-2 text-secondary"></i>
                                        <div class="flex-grow-1">
                                            <div class="small">{{ $a->deskripsi }}</div>
                                            <div class="text-muted" style="font-size:.75rem">
                                                {{ $a->user->name ?? 'Sistem' }} &middot; {{ $a->created_at ? \Carbon\Carbon::parse($a->created_at)->diffForHumans() : '' }}
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li class="list-group-item text-muted text-center">Belum ada aktivitas tercatat.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Baris 2: denda belum dibayar + transaksi terbaru --}}
            <div class="row g-3 mb-4">
                <div class="col-xl-5">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-coins me-1"></i> Denda belum dibayar</span>
                            <a href="{{ route('denda.index', ['status' => 'belum_bayar']) }}" class="small">Lihat semua</a>
                        </div>
                        <ul class="list-group list-group-flush">
                            @forelse ($daftarDenda as $d)
                                @php $p = $d->pengembalian?->peminjaman; @endphp
                                <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                                    <span>
                                        {{ $p?->siswa?->nama_lengkap ?? 'Siswa Terhapus' }}
                                        <span class="text-muted">- {{ Str::limit($p?->buku?->judul ?? 'Buku Terhapus', 22) }}</span>
                                    </span>
                                    <strong class="text-nowrap">Rp{{ number_format($d->jumlah, 0, ',', '.') }}</strong>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-muted">Tidak ada denda yang belum dibayar.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="col-xl-7">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-table me-1"></i> Transaksi terbaru</span>
                            <a href="{{ route('peminjaman.index') }}" class="small">Lihat semua</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr><th style="width:40px">No</th><th>Anggota</th><th>Judul buku</th><th>Tgl pinjam</th><th>Status</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($transaksiTerbaru as $t)
                                        @php
                                            $tglKembali = $t->tanggal_kembali ? \Carbon\Carbon::parse($t->tanggal_kembali) : null;
                                            $tglPinjam  = $t->tanggal_peminjaman ? \Carbon\Carbon::parse($t->tanggal_peminjaman) : null;

                                            if ($t->status === 'dikembalikan') {
                                                $label = 'Dikembalikan';
                                                $kelas = 'bg-success';
                                            } elseif ($tglKembali && $tglKembali->lt(today())) {
                                                $label = 'Terlambat';
                                                $kelas = 'bg-danger';
                                            } else {
                                                $label = 'Dipinjam';
                                                $kelas = 'bg-warning text-dark';
                                            }
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $t->siswa->nama_lengkap ?? 'Siswa Terhapus' }}</td>
                                            <td>{{ $t->buku->judul ?? 'Buku Terhapus' }}</td>
                                            <td>{{ $tglPinjam ? $tglPinjam->format('d M Y') : '-' }}</td>
                                            <td><span class="badge {{ $kelas }}">{{ $label }}</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center text-muted">Belum ada transaksi.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @else
        {{-- ========================================================= --}}
        {{-- DASBOR SISWA (MODERN UI UPGRADE) --}}
        {{-- ========================================================= --}}
        <div class="container-fluid px-4 py-3">

            <!-- Judul Halaman -->
            <div class="mb-4">
                <h1 class="h3 mb-1 text-dark fw-bold">Dashboard Siswa</h1>
                <p class="text-muted small mb-0">Selamat datang kembali! Pantau aktivitas peminjaman buku perpustakaanmu di sini.</p>
            </div>

            <!-- 3 Kartu Ringkasan Atas (Modern & Hover Effect) -->
            <div class="row g-3 mb-4">
                <!-- Kartu 1: Sedang Dipinjam -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 card-hover">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted text-uppercase fw-semibold small d-block mb-1">Sedang Dipinjam</span>
                                <h2 class="fw-bold text-dark mb-0">
                                    {{ $totalDipinjam ?? '0' }} <span class="fs-6 fw-normal text-muted">buku</span>
                                </h2>
                            </div>
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                                <i class="fas fa-book-reader fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kartu 2: Jatuh Tempo Terdekat -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 card-hover">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted text-uppercase fw-semibold small d-block mb-1">Jatuh Tempo Terdekat</span>
                                <h5 class="fw-bold text-dark mb-0 mt-2">
                                    {{ $jatuhTempoTerdekat ?? '-' }}
                                </h5>
                            </div>
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                                <i class="fas fa-calendar-alt fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kartu 3: Total Denda -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 card-hover">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted text-uppercase fw-semibold small d-block mb-1">Total Denda</span>
                                <h3 class="fw-bold text-danger mb-0">
                                    Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}
                                </h3>
                            </div>
                            <div class="bg-light rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                                <i class="fas fa-wallet fa-lg text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian Bawah: Tabel Peminjaman Aktif (Modern Clean Card) -->
            <div class="row g-3">
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold text-dark mb-0"><i class="fas fa-list-ul me-2 text-primary"></i>Peminjaman Aktif</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light text-uppercase fs-7 text-muted">
                                        <tr>
                                            <th class="ps-4 py-3">Judul Buku</th>
                                            <th class="py-3">Tgl Pinjam</th>
                                            <th class="py-3">Jatuh Tempo</th>
                                            <th class="py-3">Status</th>
                                            <th class="pe-4 py-3">Denda</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($peminjamanAktif ?? [] as $item)
                                            <tr>
                                                <td class="ps-4 fw-semibold text-dark">{{ $item->buku->judul ?? 'Buku Terhapus' }}</td>
                                                <td>{{ $item->tanggal_peminjaman ? \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d/m/Y') : '-' }}</td>
                                                <td>{{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y H:i:s') : '-' }}</td>
                                                <td>
                                                    <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                                        {{ ucfirst($item->status) }}
                                                    </span>
                                                </td>
                                                <td class="pe-4 fw-semibold text-danger">Rp {{ number_format($item->denda ?? 0, 0, ',', '.') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-5">
                                                    <div class="mb-3 text-muted opacity-50">
                                                        <i class="fas fa-books fa-3x"></i>
                                                    </div>
                                                    <h6 class="fw-bold text-dark">Belum ada buku yang sedang dipinjam</h6>
                                                    <p class="text-muted small mb-3">Yuk, jelajahi daftar dan pinjam buku favoritmu di menu Buku!</p>
                                                    <a href="{{ route('siswa.buku.index') }}" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm">Pinjam Buku Sekarang</a>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CSS Pendukung Efek Hover Kartu -->
        <style>
            .card-hover {
                transition: all 0.3s ease;
            }
            .card-hover:hover {
                transform: translateY(-4px);
                box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.08) !important;
            }
        </style>
    @endif
@endsection

@if(auth()->user()->role === 'admin')
    @push('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
    @php
        $defaultGrafik = ['labels' => [], 'data' => []];
        $dataGrafik = $grafikBulanan ?? $defaultGrafik;
    @endphp

    const bulanan = @json($dataGrafik);

    new Chart(document.getElementById('grafikBulanan'), {
        type: 'bar',
        data: {
            labels: bulanan.labels,
            datasets: [{
                label: 'Peminjaman',
                data: bulanan.data,
                backgroundColor: '#3E4A56',
                borderRadius: 4,
            }],
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
        },
    });
    </script>
    @endpush
@endif