@extends('layouts.app')

@section('content')
<style>
    .book-card {
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }
    .book-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08) !important;
    }
    .book-card.active-book {
        border: 2px solid #2563eb !important;
        background-color: #f8faff;
    }
    .cover-box {
        height: 220px;
        background: linear-gradient(145deg, #f1f5f9 0%, #e2e8f0 100%);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cover-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .book-card:hover .cover-box img {
        transform: scale(1.05);
    }
    .detail-panel {
        position: sticky;
        top: 80px;
        border-radius: 16px;
        overflow: hidden;
    }
    .sinopsis-scroll {
        max-height: 160px;
        overflow-y: auto;
        line-height: 1.6;
        white-space: pre-line;
    }
    .sinopsis-scroll::-webkit-scrollbar {
        width: 5px;
    }
    .sinopsis-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
</style>

<div class="container-fluid px-4 py-4">
    <div class="row g-4">

        {{-- BAGIAN KIRI: DAFTAR BUKU & PENCARIAN (col-lg-8) --}}
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Daftar Buku</h3>
                    <p class="text-muted small mb-0">Temukan dan pinjam koleksi buku perpustakaan digital</p>
                </div>
            </div>

            {{-- FORM PENCARIAN & KATEGORI --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3">
                    <form action="{{ route('siswa.buku.index') }}" method="GET" class="row g-2">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input
                                    type="text"
                                    name="keyword"
                                    class="form-control bg-light border-start-0 ps-0"
                                    placeholder="Cari judul / penulis / kategori..."
                                    value="{{ request('keyword') }}"
                                >
                            </div>
                        </div>

                        <div class="col-md-4">
                            <select name="kategori_id" class="form-select bg-light">
                                <option value="">Semua Kategori</option>
                                @foreach ($kategori as $kat)
                                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary fw-semibold rounded-3">
                                Cari
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- GRID DAFTAR BUKU --}}
            <div class="row g-3">
                @forelse ($buku as $item)
                    @php
                        $isSelected = isset($detailBuku) && $detailBuku->id == $item->id;
                        // Cek otomatis lokasi gambar (public/assets/img atau storage)
                        $coverPath = null;
                        if ($item->cover) {
                            $coverPath = file_exists(public_path('assets/img/' . $item->cover))
                                ? asset('assets/img/' . $item->cover)
                                : asset('storage/' . $item->cover);
                        }
                    @endphp

                    <div class="col-sm-6 col-md-4">
                        <div class="card h-100 shadow-sm border-0 book-card {{ $isSelected ? 'active-book' : '' }}">
                            {{-- Cover Buku --}}
                            <div class="cover-box">
                                @if ($coverPath)
                                    <img src="{{ $coverPath }}" alt="Cover {{ $item->judul }}">
                                @else
                                    <div class="text-center text-muted p-3">
                                        <i class="fas fa-book fa-2x mb-2 opacity-50"></i>
                                        <div class="small fw-semibold">Cover</div>
                                    </div>
                                @endif

                                {{-- Badge Status di Pojok Kanan Atas --}}
                                <div class="position-absolute top-0 end-0 m-2">
                                    @if($item->stok > 0)
                                        <span class="badge rounded-pill bg-success shadow-sm px-2.5 py-1">Tersedia</span>
                                    @else
                                        <span class="badge rounded-pill bg-danger shadow-sm px-2.5 py-1">Dipinjam</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Isi Kartu --}}
                            <div class="card-body d-flex flex-column p-3">
                                <small class="text-primary fw-semibold mb-1" style="font-size: 0.75rem;">
                                    {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                </small>
                                <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $item->judul }}">
                                    {{ $item->judul }}
                                </h6>
                                <p class="text-muted small mb-3 text-truncate">
                                    {{ $item->pengarang }}
                                </p>

                                <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                    <span class="text-muted" style="font-size: 0.78rem;">
                                        Stok: <strong class="text-dark">{{ $item->stok }}</strong>
                                    </span>

                                    <a
                                        href="{{ route('siswa.buku.index', array_merge(request()->query(), ['detail_id' => $item->id])) }}"
                                        class="btn {{ $isSelected ? 'btn-primary' : 'btn-outline-primary' }} btn-sm rounded-pill px-3 fw-semibold"
                                    >
                                        {{ $isSelected ? 'Dipilih' : 'Detail' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 py-5 text-center">
                            <div class="text-muted">
                                <i class="fas fa-search fa-2x mb-3 opacity-25"></i>
                                <h6 class="fw-bold text-dark">Buku tidak ditemukan</h6>
                                <p class="small mb-0">Coba ubah kata kunci pencarian atau filter kategori.</p>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-center mt-4">
                {{ $buku->links() }}
            </div>
        </div>

        {{-- BAGIAN KANAN: DETAIL BUKU & FORM PINJAM (col-lg-4) --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm detail-panel">
                <div class="card-header bg-dark text-white py-3 px-4 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold fs-6">
                        <i class="fas fa-book-open me-2 text-primary"></i>Detail Buku
                    </h5>
                    @if ($detailBuku)
                        <span class="badge bg-primary rounded-pill">{{ $detailBuku->kategori->nama_kategori ?? 'Umum' }}</span>
                    @endif
                </div>

                <div class="card-body p-4">
                    @if ($detailBuku)
                        @php
                            $detailCover = null;
                            if ($detailBuku->cover) {
                                $detailCover = file_exists(public_path('assets/img/' . $detailBuku->cover))
                                    ? asset('assets/img/' . $detailBuku->cover)
                                    : asset('storage/' . $detailBuku->cover);
                            }
                        @endphp

                        {{-- Cover Detail --}}
                        <div class="text-center mb-3">
                            @if ($detailCover)
                                <div class="d-inline-block shadow rounded-3 overflow-hidden border" style="width: 145px; height: 205px;">
                                    <img
                                        src="{{ $detailCover }}"
                                        alt="Cover {{ $detailBuku->judul }}"
                                        class="w-100 h-100"
                                        style="object-fit: cover;"
                                    >
                                </div>
                            @else
                                <div class="bg-light p-4 text-muted border rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 145px; height: 205px;">
                                    <span class="small">Cover</span>
                                </div>
                            @endif
                        </div>

                        <div class="text-center mb-3">
                            <h5 class="fw-bold text-dark mb-1">{{ $detailBuku->judul }}</h5>
                            <p class="text-muted small mb-0">{{ $detailBuku->pengarang }}</p>
                        </div>

                        {{-- Metadata Buku dalam Kotak Rapi --}}
                        <div class="bg-light rounded-3 p-3 mb-3 small">
                            <div class="d-flex justify-content-between py-1 border-bottom">
                                <span class="text-muted">Penerbit</span>
                                <span class="fw-semibold text-dark text-end">{{ $detailBuku->penerbit ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1 border-bottom">
                                <span class="text-muted">Tahun Terbit</span>
                                <span class="fw-semibold text-dark">{{ $detailBuku->tahun_terbit ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1 border-bottom">
                                <span class="text-muted">Lokasi Rak</span>
                                <span class="fw-semibold text-dark">{{ $detailBuku->lokasi_rak ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between pt-1">
                                <span class="text-muted">Stok Tersedia</span>
                                <span class="fw-bold {{ ($detailBuku->stok ?? 0) > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $detailBuku->stok ?? 0 }} eksemplar
                                </span>
                            </div>
                        </div>

                        {{-- Sinopsis dengan Scroll --}}
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase text-muted mb-2">Deskripsi / Sinopsis</h6>
                            <p class="text-secondary small sinopsis-scroll mb-0">{{ $detailBuku->sinopsis ?? 'Deskripsi atau sinopsis belum tersedia untuk buku ini.' }}</p>
                        </div>

                        {{-- TOMBOL AWAL: PINJAM BUKU --}}
                        <div class="d-grid gap-2" id="box-tombol-pinjam">
                            @if($detailBuku->stok > 0)
                                <button type="button" class="btn btn-primary fw-bold py-2 rounded-3 shadow-sm w-100" onclick="tampilkanFormPinjam()">
                                    <i class="fas fa-hand-holding-heart me-1"></i> PINJAM BUKU
                                </button>
                            @else
                                <button type="button" class="btn btn-secondary fw-bold py-2 rounded-3 w-100" disabled>
                                    STOK HABIS
                                </button>
                            @endif

                            <a href="{{ route('siswa.buku.index') }}" class="btn btn-light border btn-sm rounded-3 text-muted py-2">
                                Tutup Detail
                            </a>
                        </div>

                        {{-- CARD FORM PINJAM --}}
                        <div id="card-form-pinjam" class="card border-primary border-opacity-25 rounded-3 mt-3 bg-light p-3" style="display: none;">
                            <h6 class="fw-bold mb-3 text-primary small text-uppercase">
                                <i class="fas fa-edit me-1"></i> Form Peminjaman Buku
                            </h6>
                            <form action="{{ route('peminjaman.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="siswa_id" value="{{ $siswaId ?? '' }}">
                                <input type="hidden" name="buku_id" value="{{ $detailBuku->id }}">

                                {{-- Input Jumlah dengan Tombol + - --}}
                                <div class="mb-3 text-start">
                                    <label class="form-label fw-bold small text-dark mb-1">Jumlah Pinjam:</label>
                                    <div class="input-group input-group-sm">
                                        <button type="button" class="btn btn-outline-secondary px-3" onclick="kurangiJumlah()">-</button>
                                        <input type="number" id="input-jumlah-buku" name="jumlah" class="form-control text-center fw-bold bg-white" value="1" min="1" max="{{ $detailBuku->stok }}" readonly>
                                        <button type="button" class="btn btn-outline-secondary px-3" onclick="tambahJumlah({{ $detailBuku->stok }})">+</button>
                                    </div>
                                    <small class="text-muted" style="font-size: 0.72rem;">Maksimal: {{ $detailBuku->stok }} eksemplar</small>
                                </div>

                                {{-- Input Tanggal Kembali --}}
                                <div class="mb-3 text-start">
                                    <label class="form-label fw-bold small text-dark mb-1">Tanggal Pengembalian:</label>
                                    <input type="date" name="tanggal_kembali" class="form-control form-control-sm" min="{{ date('Y-m-d') }}" required>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm fw-bold w-100 py-2" onclick="return confirm('Konfirmasi pinjam buku ini?')">
                                        Konfirmasi
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm w-100 py-2" onclick="sembunyikanFormPinjam()">
                                        Batal
                                    </button>
                                </div>
                            </form>
                        </div>

                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-book-reader fa-3x mb-3 opacity-25"></i>
                            <p class="small mb-0">Pilih salah satu buku di sebelah kiri untuk melihat detail dan meminjam.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

{{-- SCRIPT JAVASCRIPT UNTUK INTERAKSI TOMBOL FORM PINJAM --}}
<script>
    function tampilkanFormPinjam() {
        document.getElementById('box-tombol-pinjam').style.display = 'none';
        document.getElementById('card-form-pinjam').style.display = 'block';
    }

    function sembunyikanFormPinjam() {
        document.getElementById('card-form-pinjam').style.display = 'none';
        document.getElementById('box-tombol-pinjam').style.display = 'grid';
    }

    function tambahJumlah(maxStok) {
        let input = document.getElementById('input-jumlah-buku');
        let val = parseInt(input.value);
        if (val < maxStok) {
            input.value = val + 1;
        }
    }

    function kurangiJumlah() {
        let input = document.getElementById('input-jumlah-buku');
        let val = parseInt(input.value);
        if (val > 1) {
            input.value = val - 1;
        }
    }
</script>
@endsection