<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\Request;

class AdminPegawaiController extends Controller
{
    public function index()
    {
        $pegawai = User::where('role', 'pegawai')->orderBy('name')->get();
        $namaById = $pegawai->keyBy(fn ($p) => (string) $p->_id);

        $absensi = Absensi::whereIn('user_id', $pegawai->map(fn ($p) => (string) $p->_id)->all())
            ->orderByDesc('jam_masuk')
            ->limit(50)
            ->get();

        return view('admin.pegawai.index', [
            'pegawai' => $pegawai,
            'namaById' => $namaById,
            'absensi' => $absensi,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        if (User::where('email', $data['email'])->exists()) {
            return back()->withErrors(['email' => 'Email ini sudah terdaftar.'])->withInput();
        }

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'pegawai',
            'poin' => 0,
        ]);

        return back()->with('success', 'Pegawai ' . $data['name'] . ' berhasil ditambahkan.');
    }

    public function destroy(User $pegawai)
    {
        if ($pegawai->role !== 'pegawai') {
            abort(404);
        }

        $nama = $pegawai->name;
        $pegawai->delete();

        return back()->with('success', 'Pegawai ' . $nama . ' berhasil dihapus.');
    }
}