<?php

namespace App\Http\Controllers;

use App\Models\SiswaModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    private function resolveSiswa($user): ?SiswaModel
    {
        if (! $user) {
            return null;
        }

        $nisDariEmail = trim((string) strstr((string) $user->email, '@', true));
        $kandidatNis = array_values(array_filter([
            $nisDariEmail,
            trim((string) $user->email),
        ]));

        if (! empty($kandidatNis)) {
            $byNis = SiswaModel::whereIn('nis', $kandidatNis)->first();
            if ($byNis) {
                return $byNis;
            }
        }

        if (! empty($user->name)) {
            $namaLower = mb_strtolower(trim((string) $user->name));
            $byNama = SiswaModel::whereRaw('LOWER(TRIM(nama_lengkap)) = ?', [$namaLower])->first();
            if ($byNama) {
                return $byNama;
            }
        }

        return null;
    }

    public function index()
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'siswa', 403, 'Halaman profil hanya tersedia untuk siswa.');

        $siswa = $this->resolveSiswa($user);

        $jumlahDipinjamAktif = 0;
        $totalDenda = 0;
        $adaTerlambat = false;
        $statusKeanggotaan = $siswa ? 'Aktif' : 'Data Siswa Belum Tertaut';

        if ($siswa) {
            $peminjamans = $siswa->peminjamans()
                ->whereIn('status', ['dipinjam', 'terlambat', 'pending'])
                ->get();

            $jumlahDipinjamAktif = $peminjamans->sum(function ($item) {
                return (int) ($item->jumlah ?? 1);
            });

            $totalDenda = $peminjamans->sum(function ($item) {
                return (int) ($item->denda ?? 0);
            });

            foreach ($peminjamans as $pinjam) {
                $jatuhTempo = $pinjam->tanggal_kembali
                    ? Carbon::parse($pinjam->tanggal_kembali)->startOfDay()
                    : null;

                if ($pinjam->status === 'terlambat' || ($jatuhTempo && now()->startOfDay()->greaterThan($jatuhTempo))) {
                    $adaTerlambat = true;
                    break;
                }
            }

            if ($adaTerlambat) {
                $statusKeanggotaan = 'Perlu Perhatian (Ada Keterlambatan)';
            }
        }

        return view('pages.profil.index', compact(
            'user',
            'siswa',
            'statusKeanggotaan',
            'jumlahDipinjamAktif',
            'totalDenda',
            'adaTerlambat'
        ));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'siswa', 403, 'Halaman profil hanya tersedia untuk siswa.');

        $siswa = $this->resolveSiswa($user);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ];

        if ($siswa) {
            $rules = array_merge($rules, [
                'nama_lengkap' => ['required', 'string', 'max:255'],
                'kelas' => ['nullable', 'string', 'max:50'],
                'jurusan' => ['nullable', 'string', 'max:100'],
                'telp' => ['nullable', 'string', 'max:25'],
            ]);
        }

        $validated = $request->validate($rules);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $user->update($userData);

        if ($siswa) {
            $siswa->update([
                'nama_lengkap' => $validated['nama_lengkap'],
                'kelas' => $validated['kelas'] ?? $siswa->kelas,
                'jurusan' => $validated['jurusan'] ?? $siswa->jurusan,
                'telp' => $validated['telp'] ?? $siswa->telp,
            ]);

            return redirect()->route('profil.index')
                ->with('success', 'Profil akun dan data anggota siswa berhasil diperbarui.');
        }

        return redirect()->route('profil.index')
            ->with('success', 'Profil akun diperbarui, namun data siswa belum ditemukan untuk dicocokkan.');
    }
}
