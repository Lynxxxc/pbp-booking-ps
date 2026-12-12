<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AbsensiController extends Controller
{
    /** Nama dibandingkan tanpa spasi dan tanpa perbedaan huruf besar-kecil. */
    private function normal(?string $s): string
    {
        return strtolower(preg_replace('/\s+/', '', (string) $s));
    }

    public function index()
    {
        $riwayat = Absensi::where('user_id', (string) auth()->user()->_id)
            ->orderByDesc('jam_masuk')
            ->limit(30)
            ->get();

        return view('pegawai.absensi', ['riwayat' => $riwayat]);
    }

    public function store()
    {
        $data = request()->validate([
            'aksi' => ['required', 'in:masuk,keluar'],
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $akun = auth()->user();

        // Verifikasi memakai akun yang login (email + password). Nama hanya dicatat.
        $cocok = strcasecmp(trim($data['email']), (string) $akun->email) === 0
            && Hash::check($data['password'], $akun->password);

        if (! $cocok) {
            return back()
                ->withErrors(['absen' => 'Email atau password tidak cocok dengan akun ini.'])
                ->withInput(request()->only('aksi', 'nama', 'email'));
        }

        // Nama harus sudah didaftarkan admin di Kelola Pegawai (role pegawai).
        $pegawaiTerdaftar = User::where('role', 'pegawai')
            ->get()
            ->first(fn ($u) => $this->normal($u->name) === $this->normal($data['nama']));

        if (! $pegawaiTerdaftar) {
            return back()
                ->withErrors(['absen' => 'Nama "' . trim($data['nama']) . '" belum terdaftar. Minta admin menambahkannya di Kelola Pegawai.'])
                ->withInput(request()->only('aksi', 'nama', 'email'));
        }

        // Pakai nama yang tersimpan di database supaya penulisannya konsisten.
        $nama = (string) $pegawaiTerdaftar->name;
        $sekarang = now('Asia/Jakarta');

        // Absen masuk yang belum ditutup untuk nama yang sama.
        $terbuka = Absensi::where('user_id', (string) $akun->_id)
            ->whereNull('jam_keluar')
            ->orderByDesc('jam_masuk')
            ->get()
            ->first(fn ($a) => $this->normal($a->nama) === $this->normal($nama));

        if ($data['aksi'] === 'masuk') {
            if ($terbuka) {
                return back()
                    ->withErrors(['absen' => $nama . ' masih punya absen masuk yang belum keluar. Pilih "Keluar" untuk menutupnya.'])
                    ->withInput(request()->only('aksi', 'nama', 'email'));
            }

            Absensi::create([
                'user_id' => (string) $akun->_id,
                'nama' => $nama,
                'tanggal' => $sekarang->toDateString(),
                'jam_masuk' => $sekarang,
                'jam_keluar' => null,
            ]);

            return redirect()->route('pegawai.absensi')
                ->with('success', $nama . ' - jam masuk tercatat: ' . $sekarang->format('H:i') . '.');
        }

        // aksi = keluar
        if (! $terbuka) {
            return back()
                ->withErrors(['absen' => 'Belum ada absen masuk untuk ' . $nama . '. Pilih "Masuk" dulu.'])
                ->withInput(request()->only('aksi', 'nama', 'email'));
        }

        $terbuka->update(['jam_keluar' => $sekarang]);

        return redirect()->route('pegawai.absensi')
            ->with('success', $nama . ' - jam keluar tercatat: ' . $sekarang->format('H:i') . '.');
    }
}