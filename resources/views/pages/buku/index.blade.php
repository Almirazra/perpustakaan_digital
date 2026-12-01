@extends('layouts.app')

@section('title', 'Buku')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Buku</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-book me-1"></i> Data Buku</span>
            <a href="{{ route('buku.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah Buku
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:50px">No</th>
                            <th>Cover</th>
                            <th>Judul Buku</th>
                            <th>Kategori</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Sinopsis</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center" style="width:150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($buku as $index => $item)
                            <tr>
                                <td class="text-center">{{ $buku->firstItem() + $index }}</td>
                                <td class="text-center">
                                    @if ($item->cover)
                                        <img src="{{ asset('storage/' . $item->cover) }}"
                                             alt="Cover {{ $item->judul }}"
                                             style="width: 40px; height: 50px; object-fit: contain;"
                                             class="rounded border">
                                    @else
                                        <span class="text-muted small">No Cover</span>
                                    @endif
                                </td>
                                <td>{{ $item->judul }}</td>
                                <td>{{ $item->kategori ? $item->kategori->nama_kategori : '-' }}</td>
                                <td>{{ $item->pengarang }}</td>
                                <td>{{ $item->penerbit }}</td>
                                <td>{{ $item->sinopsis }}</td>
                                <td class="text-center">{{ $item->tahun_terbit }}</td>
                                <td class="text-center">
                                    @if ($item->stok > 0)
                                        <span class="badge bg-success">{{ $item->stok }}</span>
                                    @else
                                        <span class="badge bg-danger">Habis</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{-- Tombol tetap sama: Ubah kuning, Hapus merah --}}
                                    <a href="{{ route('buku.edit', $item->id) }}" class="btn btn-warning btn-sm text-white">Ubah</a>
                                    <button type="button" class="btn btn-danger btn-sm btn-hapus"
                                            data-url="{{ route('buku.destroy', $item->id) }}"
                                            data-nama="{{ $item->judul }}">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">Data buku belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $buku->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<form id="formHapus" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('script')
<script>
document.addEventListener('click', (e) => {
    const tombol = e.target.closest('.btn-hapus');
    if (!tombol) return;

    Swal.fire({
        title: 'Hapus buku?',
        text: '"' + tombol.dataset.nama + '" akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3E4A56',
        cancelButtonColor: '#74879A',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal',
    }).then((hasil) => {
        if (hasil.isConfirmed) {
            const f = document.getElementById('formHapus');
            f.action = tombol.dataset.url;
            f.submit();
        }
    });
});

@if (session('success'))
    Swal.fire({ icon: 'success', title: @json(session('success')), confirmButtonColor: '#3E4A56', timer: 2000, showConfirmButton: false });
@endif
@if (session('error'))
    Swal.fire({ icon: 'error', title: 'Gagal', text: @json(session('error')), confirmButtonColor: '#3E4A56' });
@endif
</script>
@endpush
