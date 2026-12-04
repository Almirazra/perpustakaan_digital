<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanModel;
use App\Models\PengembalianModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    // Menampilkan daftar riwayat pengembalian buku
    public function index()
    {
        $pengembalians = PengembalianModel::with(['peminjaman.siswa', 'peminjaman.buku'])
            ->latest()
            ->get();

        return view('pages.pengembalian.index', compact('pengembalians'));
    }

    // Memproses pengembalian buku dari data peminjaman
    public function store(Request $request, int $peminjaman_id)
    {
        $request->validate([
            'tanggal_pengembalian' => 'nullable|date',
        ]);

        $peminjaman = PeminjamanModel::findOrFail($peminjaman_id);

        if ($peminjaman->status === 'dikembalikan') {
            return redirect()->back()->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }

        $keterlambatan = 0;
        $denda = 0;

        DB::transaction(function () use ($request, $peminjaman, &$keterlambatan, &$denda) {
            $tanggalKembali = $request->filled('tanggal_pengembalian')
                ? Carbon::parse($request->input('tanggal_pengembalian'))
                : Carbon::now();

            $tanggalJatuhTempo = Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();
            $status = 'tepat_waktu';

            // Bandingkan per tanggal (jam diabaikan)
            if ($tanggalKembali->copy()->startOfDay()->greaterThan($tanggalJatuhTempo)) {
                $keterlambatan = (int) $tanggalJatuhTempo->diffInDays(
                    $tanggalKembali->copy()->startOfDay(),
                    true
                );
                $denda = $keterlambatan * (int) config('perpustakaan.denda_per_hari', 1000);
                $status = 'terlambat';
            }

            PengembalianModel::create([
                'peminjaman_id'        => $peminjaman->id,
                'tanggal_pengembalian' => $tanggalKembali,
                'keterlambatan'        => $keterlambatan,
                'denda'                => $denda,
                'status'               => $status,
            ]);

            $peminjaman->update([
                'status' => 'dikembalikan',
            ]);

            $peminjaman->buku?->increment('stok', $peminjaman->jumlah);
        });

        return redirect()
            ->route('pengembalian.index')
            ->with(
                'success',
                'Buku berhasil dikembalikan. Keterlambatan: ' . $keterlambatan .
                ' hari, Denda: Rp ' . number_format($denda, 0, ',', '.')
            );
    }

    // Menghapus data riwayat pengembalian
    public function destroy(int $id)
    {
        $pengembalian = PengembalianModel::findOrFail($id);

        DB::transaction(function () use ($pengembalian) {
            $peminjaman = $pengembalian->peminjaman;

            if ($peminjaman) {
                $peminjaman->update([
                    'status' => 'dipinjam',
                ]);

                $peminjaman->buku?->decrement('stok', $peminjaman->jumlah);
            }

            $pengembalian->delete();
        });

        return redirect()
            ->route('pengembalian.index')
            ->with('success', 'Riwayat pengembalian berhasil dihapus.');
    }
}
