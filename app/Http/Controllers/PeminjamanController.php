<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanModel;
use App\Models\PengembalianModel;
use App\Models\SiswaModel;
use App\Models\BukuModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // (Admin) Menampilkan daftar data peminjaman & pengajuan pending
    public function index()
    {
        $peminjamans = PeminjamanModel::with(['siswa', 'buku', 'pengembalian'])->latest()->get();
        return view('pages.peminjaman.index', compact('peminjamans'));
    }

    // (Admin) Menampilkan form tambah peminjaman
    public function create()
    {
        $siswas = SiswaModel::all();
        $bukus = BukuModel::all();
        return view('pages.peminjaman.create', compact('siswas', 'bukus'));
    }

    // (Admin) Menyimpan data peminjaman baru
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'buku_id'  => 'required',
            'jumlah'   => 'required|integer|min:1',
        ]);

        $buku = BukuModel::findOrFail($request->buku_id);

        if ($buku->stok < $request->jumlah) {
            return back()->withInput()->with('error', 'Stok buku tidak cukup. Sisa: ' . $buku->stok);
        }

        DB::transaction(function () use ($request, $buku)  {
            PeminjamanModel::create([
                'siswa_id' => $request->siswa_id,
                'buku_id' => $request->buku_id,
                'tanggal_peminjaman' => now(),
                'tanggal_pengembalian' => now()->addDays(config('perpustakaan.durasi_pinjam_hari', 7)),
                'jumlah' => $request->jumlah,
                'status' => 'dipinjam',
            ]);
            $buku->decrement('stok', $request->jumlah);
        });

        $user = Auth::user();
        $siswaCek = SiswaModel::where('nama_lengkap', $user->name)->first();

        if ($siswaCek || $user->role === 'siswa') {
            return redirect()->route('siswa.peminjaman.index')->with('success', 'Buku berhasil dipinjam!');
        }

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil ditambahkan.');
    }

    // (Admin) Menghapus data peminjaman
    public function destroy(int $id)
    {
        $peminjaman = PeminjamanModel::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }

    // (Siswa) Menampilkan daftar peminjaman aktif milik siswa yang login
    public function peminjamanSiswa()
    {
        $user = Auth::user();
        $siswa = SiswaModel::where('nama_lengkap', $user->name)->first();

        $peminjamans = collect();
        if ($siswa) {
            $peminjamans = PeminjamanModel::with(['buku', 'pengembalian'])
                ->where('siswa_id', $siswa->id)
                ->whereIn('status', ['dipinjam', 'pending']) // Hanya tampilkan yang statusnya masih aktif dipinjam atau pending
                ->latest()
                ->get();
        }

        $pinjamanLain = PeminjamanModel::with(['buku', 'siswa'])
            ->where('status', 'dipinjam')
            ->when($siswa, function($query) use ($siswa) {
                return $query->where('siswa_id', '!=', $siswa->id);
            })
            ->latest()
            ->get();

        return view('pages.siswa_member.peminjaman', compact('peminjamans', 'pinjamanLain'));
    }

    // (Siswa) Menampilkan riwayat peminjaman (yang sudah dikembalikan)
    public function riwayatSiswa()
    {
        $user = Auth::user();
        $siswa = SiswaModel::where('nama_lengkap', $user->name)->first();

        $riwayats = collect();

        if ($siswa) {
            $riwayats = PeminjamanModel::with(['buku', 'pengembalian'])
                ->where('siswa_id', $siswa->id)
                ->whereIn('status', ['dikembalikan']) // Hanya yang sudah dikonfirmasi admin
                ->latest()
                ->get();
        }

        return view('pages.siswa_member.riwayat', compact('riwayats'));
    }

    // (Siswa) Mengajukan pengembalian buku (status berubah jadi 'pending')
    public function ajukanKembali($id)
    {
        $peminjaman = PeminjamanModel::findOrFail($id);

        $peminjaman->update([
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Pengajuan pengembalian berhasil dikirim. Menunggu konfirmasi admin.');
    }

    // (Admin) Mengonfirmasi pengembalian (status jadi 'dikembalikan', stok bertambah,
    // dan membuat record di tabel pengembalians supaya muncul di halaman Pengembalian)
    public function konfirmasiPengembalian($id)
    {
        $peminjaman = PeminjamanModel::findOrFail($id);

        // Cegah konfirmasi ganda
        if ($peminjaman->status === 'dikembalikan') {
            return redirect()->back()->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($peminjaman) {
            // 1. Hitung keterlambatan & denda (jam diabaikan, bandingkan per tanggal)
            $tanggalPengembalian = Carbon::now();
            $tanggalJatuhTempo   = Carbon::parse($peminjaman->tanggal_pengembalian)->startOfDay();

            $keterlambatan = 0;
            $denda = 0;
            $statusPengembalian = 'tepat_waktu';

            if ($tanggalPengembalian->copy()->startOfDay()->greaterThan($tanggalJatuhTempo)) {
                $keterlambatan = (int) $tanggalJatuhTempo->diffInDays($tanggalPengembalian->copy()->startOfDay(), true);
                $denda = $keterlambatan * config('perpustakaan.denda_per_hari');
                $statusPengembalian = 'terlambat';
            }

            // 2. Simpan record ke tabel pengembalians
            PengembalianModel::create([
                'peminjaman_id'        => $peminjaman->id,
                'tanggal_pengembalian' => $tanggalPengembalian,
                'keterlambatan'        => $keterlambatan,
                'denda'                => $denda,
                'status'               => $statusPengembalian,
            ]);

            // 3. Update status jadi dikembalikan
            $peminjaman->update([
                'status' => 'dikembalikan'
            ]);

            // 4. Kembalikan stok buku
            $buku = BukuModel::findOrFail($peminjaman->buku_id);
            $buku->stok += $peminjaman->jumlah;
            $buku->save();
        });

        return redirect()->back()->with('success', 'Pengembalian buku berhasil dikonfirmasi.');
    }
}
