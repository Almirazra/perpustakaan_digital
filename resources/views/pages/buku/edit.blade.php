@extends('layouts.app')

@section('title', 'Ubah Buku')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Ubah buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('buku.index') }}">Buku</a></li>
        <li class="breadcrumb-item active">Ubah</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">Form ubah buku</div>
        <div class="card-body">
            <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data"
                  onsubmit="let b = this.querySelector('button[type=submit]'); b.disabled = true; b.innerHTML = 'Menyimpan...';">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Buku</label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required>
                    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="kategori_id" class="form-label">Kategori</label>
                    <select class="form-select form-control @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id', $buku->kategori_id) == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="pengarang" class="form-label">Pengarang</label>
                        <input type="text" class="form-control @error('pengarang') is-invalid @enderror" id="pengarang" name="pengarang" value="{{ old('pengarang', $buku->pengarang) }}" required>
                        @error('pengarang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="penerbit" class="form-label">Penerbit</label>
                        <input type="text" class="form-control @error('penerbit') is-invalid @enderror" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required>
                        @error('penerbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                        <input type="number" class="form-control @error('tahun_terbit') is-invalid @enderror" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required>
                        @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="stok" class="form-label">Stok Buku</label>
                        <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" required>
                        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="lokasi_rak" class="form-label">Lokasi Rak</label>
                        <input type="text" class="form-control @error('lokasi_rak') is-invalid @enderror" id="lokasi_rak" name="lokasi_rak" value="{{ old('lokasi_rak', $buku->lokasi_rak) }}">
                        @error('lokasi_rak') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="sinopsis" class="form-label">Deskripsi / Sinopsis</label>
                    <textarea class="form-control @error('sinopsis') is-invalid @enderror" id="sinopsis" name="sinopsis" rows="4">{{ old('sinopsis', $buku->sinopsis) }}</textarea>
                    @error('sinopsis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label for="cover" class="form-label">Cover Buku</label>
                    <div class="mb-2">
                        <img id="previewCover"
                             src="{{ $buku->cover ? asset('storage/' . $buku->cover) : '' }}"
                             class="rounded border {{ $buku->cover ? '' : 'd-none' }}"
                             style="height: 100px; object-fit: contain;" alt="Cover">
                    </div>
                    <input type="file" name="cover" id="cover" accept="image/*" class="form-control @error('cover') is-invalid @enderror">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah cover.</small>
                    @error('cover') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
document.getElementById('cover').addEventListener('change', function () {
    const img = document.getElementById('previewCover');
    const file = this.files[0];
    if (!file) return;
    img.src = URL.createObjectURL(file);
    img.classList.remove('d-none');
});
</script>
@endpush
