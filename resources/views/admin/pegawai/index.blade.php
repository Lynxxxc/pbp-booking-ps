@extends('layouts.app')

@section('title', 'Kelola Pegawai')

@section('content')
<style>
    .inp { width: 100%; border: 3px solid #10131a; border-radius: 12px; padding: .6rem .9rem; background: #ffffff; color: #10131a; font-size: .875rem; }
    .inp-wrap { position: relative; }
    .inp-wrap .inp { padding-right: 4.5rem; }
    .toggle-pw { position: absolute; right: .6rem; top: 50%; transform: translateY(-50%); font-size: .75rem; font-weight: 800; color: #0b2ea6; background: transparent; border: 0; cursor: pointer; }
</style>
<section class="mx-auto max-w-6xl px-4 py-10">
    <a href="{{ route('dashboard.admin') }}" data-goto class="mb-6 inline-flex items-center gap-2 text-sm text-white/75 transition hover:text-pink-300">
        <span>←</span> Kembali ke Dashboard Admin
    </a>

    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-pink-300">Save Point PlayStation</p>
    <h1 class="mt-1 text-3xl font-extrabold text-white">Kelola Pegawai</h1>
    <p class="mt-1 text-sm text-slate-400">Tambah atau hapus akun pegawai, dan lihat riwayat absen mereka.</p>

    @if (session('success'))
        <div class="sticker mt-6 rounded-2xl p-4 text-sm font-semibold" style="color:#0a7a3d">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="sticker mt-6 rounded-2xl p-4 text-sm font-semibold" style="color:#b3261e">{{ $errors->first() }}</div>
    @endif

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        {{-- Tambah pegawai --}}
        <div class="sticker rounded-3xl p-6" style="color:#10131a">
            <h2 class="font-display text-lg font-extrabold uppercase">Tambah Pegawai</h2>
            <form method="POST" action="{{ route('admin.pegawai.store') }}" class="mt-4 flex flex-col gap-3">
                @csrf
                <input class="inp" type="text" name="name" value="{{ old('name') }}" placeholder="Nama pegawai" required>
                <input class="inp" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
                <div class="inp-wrap">
                    <input class="inp" id="passwordAdmin" type="password" name="password" placeholder="Password (min. 6 karakter)" required>
                    <button type="button" class="toggle-pw" id="togglePwAdmin" aria-label="Lihat password">Lihat</button>
                </div>
                <button type="submit" class="btn-hard mt-2 rounded-full bg-[#ffd21f] px-5 py-2.5 font-display font-extrabold" style="color:#10131a">Tambah Pegawai</button>
            </form>
        </div>

        {{-- Daftar pegawai --}}
        <div class="sticker rounded-3xl p-6 lg:col-span-2" style="color:#10131a">
            <h2 class="font-display text-lg font-extrabold uppercase">Daftar Pegawai</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b-2 text-left" style="border-color:rgba(16,19,26,.2)">
                            <th class="py-2">Nama</th>
                            <th class="py-2">Email</th>
                            <th class="py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pegawai as $p)
                            <tr class="border-b" style="border-color:rgba(16,19,26,.1)">
                                <td class="py-2 font-semibold">{{ $p->name }}</td>
                                <td class="py-2">{{ $p->email }}</td>
                                <td class="py-2 text-right">
                                    <form method="POST" action="{{ route('admin.pegawai.destroy', $p) }}" data-confirm="Hapus pegawai {{ $p->name }}?" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hard rounded-full px-3 py-1 text-xs font-extrabold text-white" style="background:#ff4b2e;padding:1px 8px !important;font-size:10px !important;line-height:1.4 !important;box-shadow:2px 2px 0 #10131a;color:#fff !important">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-6 text-center" style="color:rgba(16,19,26,.6)">Belum ada pegawai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Riwayat absen --}}
    <div class="sticker mt-8 rounded-3xl p-6" style="color:#10131a">
        <h2 class="font-display text-lg font-extrabold uppercase">Riwayat Absen Pegawai</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b-2 text-left" style="border-color:rgba(16,19,26,.2)">
                        <th class="py-2">Nama</th>
                        <th class="py-2">Tanggal</th>
                        <th class="py-2">Jam Masuk</th>
                        <th class="py-2">Jam Keluar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absensi as $a)
                        <tr class="border-b" style="border-color:rgba(16,19,26,.1)">
                            <td class="py-2 font-semibold">{{ $a->nama ?? ($namaById[$a->user_id]->name ?? '-') }}</td>
                            <td class="py-2">{{ $a->tanggal }}</td>
                            <td class="py-2">{{ $a->jam_masuk?->timezone('Asia/Jakarta')->format('H:i') ?? '-' }}</td>
                            <td class="py-2">{{ $a->jam_keluar?->timezone('Asia/Jakarta')->format('H:i') ?? 'Belum keluar' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center" style="color:rgba(16,19,26,.6)">Belum ada data absen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
    (function () {
        var pw = document.getElementById('passwordAdmin');
        var btn = document.getElementById('togglePwAdmin');
        if (!pw || !btn) return;
        btn.addEventListener('click', function () {
            var lihat = pw.type === 'password';
            pw.type = lihat ? 'text' : 'password';
            btn.textContent = lihat ? 'Sembunyikan' : 'Lihat';
            btn.setAttribute('aria-label', lihat ? 'Sembunyikan password' : 'Lihat password');
        });
    })();
</script>
@endsection