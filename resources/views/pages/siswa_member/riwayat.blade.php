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
    .history-table th {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        font-weight: 700;
        border-bottom-width: 1px;
        padding-top: 0.9rem;
        padding-bottom: 0.9rem;
    }
    .history-table td {
        padding-top: 1rem;
        padding-bottom: 1rem;
    }
    .book-thumb {
        width: 48px;
        height: 66px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
</style>

@php
    $totalTransaksi = $riwayats->count();
    $totalEksemplar = $riwayats->sum('jumlah');
    $totalDenda = $riwayats->sum(function ($item) {
        return optional($item->pengembalian)->denda ?? 0;
    });
@endphp

<div class="container-fluid px-4 py-4">
    {{-- Header Halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark fw-bold">Riwayat Peminjaman</h1>
            <p class="text-muted small mb-0">Daftar buku yang sudah pernah kamu pinjam dan kembalikan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('siswa.buku.index') }}" class="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold shadow-sm">
                <i class="fas fa-book-open me-1"></i> Katalog Buku
            </a>
            <a href="{{ route('siswa.peminjaman.index') }}" class="btn btn-outline-dark btn-sm rounded-3 px-3 py-2 fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Peminjaman Aktif
            </a>
        </div>
    </div>

    {{-- Kartu Ringkasan Statistik --}}
    @if($riwayats->isNotEmpty())
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm stat-card">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                            <i class="fas fa-history"></i>
                        </div>
                        <div>
                            <div class="text-muted small fw-semibold">Total Riwayat</div>
                            <div class="h5 fw-bold text-dark mb-0">{{ $totalTransaksi }} <span class="fs-6 fw-normal text-muted">Transaksi</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm stat-card">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                            <i class="fas fa-book"></i>
                        </div>
                        <div>
                            <div class="text-muted small fw-semibold">Total Buku Dibaca</div>
                            <div class="h5 fw-bold text-dark mb-0">{{ $totalEksemplar }} <span class="fs-6 fw-normal text-muted">Eksemplar</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm stat-card">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="stat-icon {{ $totalDenda > 0 ? 'bg-danger bg-opacity-10 text-danger' : 'bg-secondary bg-opacity-10 text-secondary' }} me-3">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div>
                            <div class="text-muted small fw-semibold">Total Denda Dibayar</div>
                            <div class="h5 fw-bold {{ $totalDenda > 0 ? 'text-danger' : 'text-dark' }} mb-0">
                                Rp {{ number_format($totalDenda, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Card Tabel Riwayat Peminjaman --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-dark text-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center">
                <i class="fas fa-archive text-primary me-2"></i>
                <span class="fw-bold">Arsip Riwayat Transaksi</span>
                <span class="badge bg-primary rounded-pill ms-2" id="badge-jumlah-riwayat">{{ $totalTransaksi }} Riwayat</span>
            </div>

            {{-- Filter & Pencarian Cepat --}}
            @if($riwayats->isNotEmpty())
                <div class="d-flex flex-wrap gap-2">
                    <div class="input-group input-group-sm" style="width: 230px;">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="cari-riwayat" class="form-control border-start-0 ps-0" placeholder="Cari judul atau penulis...">
                    </div>
                    <select id="filter-denda" class="form-select form-select-sm" style="width: 155px;">
                        <option value="semua">Semua Status</option>
                        <option value="tanpa-denda">Tanpa Denda</option>
                        <option value="ada-denda">Ada Denda</option>
                    </select>
                </div>
            @endif
        </div>

        <div class="card-body p-0">
            @if($riwayats->isEmpty())
                <div class="text-center py-5 px-3">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                        <i class="fas fa-folder-open fa-2x text-muted opacity-50"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Belum Ada Riwayat</h5>
                    <p class="text-muted small mb-3">Kamu belum memiliki riwayat pengembalian buku. Yuk mulai pinjam buku pertamamu!</p>
                    <a href="{{ route('siswa.buku.index') }}" class="btn btn-primary btn-sm rounded-3 px-4 py-2 fw-semibold">
                        Jelajahi Katalog Buku
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 history-table" id="tabel-riwayat">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Informasi Buku</th>
                                <th class="text-center">Jumlah</th>
                                <th>Waktu Pinjam & Kembali</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Denda</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayats as $item)
                                @php
                                    $coverUrl = null;
                                    if ($item->buku && $item->buku->cover) {
                                        $coverUrl = file_exists(public_path('assets/img/' . $item->buku->cover))
                                            ? asset('assets/img/' . $item->buku->cover)
                                            : asset('storage/' . $item->buku->cover);
                                    }

                                    $tglPinjam = $item->tanggal_peminjaman;
                                    $tglKembali = optional($item->pengembalian)->created_at ?? $item->updated_at;
                                    $durasiHari = ($tglPinjam && $tglKembali) ? max(1, $tglPinjam->diffInDays($tglKembali)) : null;
                                    $nominalDenda = optional($item->pengembalian)->denda ?? 0;
                                @endphp

                                <tr class="baris-riwayat" data-denda="{{ $nominalDenda > 0 ? 'ada-denda' : 'tanpa-denda' }}">
                                    {{-- Buku --}}
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            @if($coverUrl)
                                                <img src="{{ $coverUrl }}" alt="Cover {{ $item->buku->judul }}" class="book-thumb me-3 border">
                                            @else
                                                <div class="bg-light border rounded-3 d-flex align-items-center justify-content-center me-3 text-muted" style="width: 48px; height: 66px;">
                                                    <i class="fas fa-book opacity-50"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark mb-1 judul-buku">{{ $item->buku->judul ?? 'Judul Tidak Tersedia' }}</div>
                                                <div class="text-muted small d-flex flex-wrap align-items-center gap-2 penulis-buku">
                                                    <span>{{ $item->buku->pengarang ?? '-' }}</span>
                                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                                        {{ optional(optional($item->buku)->kategori)->nama_kategori ?? 'Umum' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Jumlah --}}
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-semibold">
                                            {{ $item->jumlah }} eks
                                        </span>
                                    </td>

                                    {{-- Tanggal Pinjam & Kembali --}}
                                    <td>
                                        <div class="small text-dark">
                                            <i class="far fa-calendar-alt text-primary me-1"></i>
                                            <strong>Pinjam:</strong> {{ $tglPinjam ? $tglPinjam->format('d M Y') : '-' }}
                                        </div>
                                        <div class="small text-muted mt-1">
                                            <i class="far fa-calendar-check text-success me-1"></i>
                                            <strong>Kembali:</strong> {{ $tglKembali ? $tglKembali->format('d M Y') : '-' }}
                                            @if($durasiHari)
                                                <span class="text-secondary">({{ $durasiHari }} hari)</span>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Status --}}
                                    <td class="text-center">
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-semibold">
                                            <i class="fas fa-check-circle me-1"></i>Dikembalikan
                                        </span>
                                    </td>

                                    {{-- Denda --}}
                                    <td class="text-end">
                                        @if($nominalDenda > 0)
                                            <span class="badge bg-danger-subtle text-danger px-2.5 py-1.5 fw-bold">
                                                Rp {{ number_format($nominalDenda, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-muted small fw-semibold">Rp 0</span>
                                        @endif
                                    </td>

                                    {{-- Aksi Cepat --}}
                                    <td class="text-end pe-4">
                                        @if($item->buku)
                                            <a href="{{ route('siswa.buku.index', ['detail_id' => $item->buku->id]) }}"
                                               class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold"
                                               title="Lihat detail & pinjam buku ini lagi">
                                                <i class="fas fa-redo-alt me-1" style="font-size: 0.72rem;"></i> Pinjam Lagi
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pesan saat hasil filter kosong --}}
                <div id="pesan-filter-kosong" class="text-center py-4 text-muted small" style="display: none;">
                    Tidak ada riwayat transaksi yang cocok dengan pencarian atau filter Anda.
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Script Filter & Pencarian Cepat --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputCari = document.getElementById('cari-riwayat');
        const selectDenda = document.getElementById('filter-denda');
        const barisList = document.querySelectorAll('.baris-riwayat');
        const pesanKosong = document.getElementById('pesan-filter-kosong');
        const badgeJumlah = document.getElementById('badge-jumlah-riwayat');

        if (!inputCari || !selectDenda) return;

        function filterTabel() {
            const kataKunci = inputCari.value.toLowerCase().trim();
            const statusDenda = selectDenda.value;
            let tampilCount = 0;

            barisList.forEach(function (baris) {
                const judul = baris.querySelector('.judul-buku').textContent.toLowerCase();
                const penulis = baris.querySelector('.penulis-buku').textContent.toLowerCase();
                const denda = baris.getAttribute('data-denda');

                const cocokKata = judul.includes(kataKunci) || penulis.includes(kataKunci);
                const cocokDenda = (statusDenda === 'semua') || (denda === statusDenda);

                if (cocokKata && cocokDenda) {
                    baris.style.display = '';
                    tampilCount++;
                } else {
                    baris.style.display = 'none';
                }
            });

            if (badgeJumlah) {
                badgeJumlah.textContent = tampilCount + ' Riwayat';
            }
            if (pesanKosong) {
                pesanKosong.style.display = tampilCount === 0 ? 'block' : 'none';
            }
        }

        inputCari.addEventListener('input', filterTabel);
        selectDenda.addEventListener('change', filterTabel);
    });
</script>
@endsection