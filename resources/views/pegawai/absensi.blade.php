@extends('layouts.app')

@section('title', 'Absen Pegawai')

@section('content')
<style>
    .inp { width: 100%; border: 3px solid #10131a; border-radius: 12px; padding: .6rem .9rem; background: #ffffff; color: #10131a; font-size: .875rem; }
    .inp-wrap { position: relative; }
    .inp-wrap .inp { padding-right: 4.5rem; }
    .toggle-pw { position: absolute; right: .6rem; top: 50%; transform: translateY(-50%); font-size: .75rem; font-weight: 800; color: #0b2ea6; background: transparent; border: 0; cursor: pointer; }

    .aksi-row { display: flex; gap: .75rem; flex-wrap: wrap; }
    .aksi-opt { position: relative; flex: 1 1 140px; }
    .aksi-opt input { position: absolute; opacity: 0; pointer-events: none; }
    .aksi-card {
        display: flex; align-items: center; gap: .6rem; cursor: pointer;
        border: 3px solid #10131a; border-radius: 14px; padding: .6rem .9rem;
        background: #ffffff; color: #10131a; font-weight: 800; font-size: .875rem;
        box-shadow: 4px 4px 0 #10131a;
    }
    .aksi-dot { width: 14px; height: 14px; flex-shrink: 0; border: 2px solid #10131a; border-radius: 9999px; background: #ffffff; }
    .aksi-opt input:checked + .aksi-card { background: #ffd21f; }
    .aksi-opt input:checked + .aksi-card .aksi-dot { background: #10131a; box-shadow: inset 0 0 0 3px #ffd21f; }
    .aksi-opt input:focus-visible + .aksi-card { outline: 3px solid #0b2ea6; outline-offset: 2px; }

    .jam-live { margin-top: .25rem; font-size: .8rem; font-weight: 700; color: rgba(16,19,26,.7); }
</style>
<section class="mx-auto max-w-3xl px-4 py-10">
    <a href="{{ route('dashboard.pegawai') }}" data-goto class="mb-6 inline-flex items-center gap-2 text-sm text-white/75 transition hover:text-pink-300">
        <span>←</span> Kembali ke Dashboard
    </a>

    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-pink-300">Save Point PlayStation</p>
    <h1 class="mt-1 text-3xl font-extrabold text-white">Absen Pegawai</h1>
    <p class="mt-1 text-sm text-slate-400">Isi nama, email, dan password akun, lalu pilih Absen Masuk atau Absen Keluar.</p>

    @if (session('success'))
        <div class="sticker mt-6 rounded-2xl p-4 text-sm font-semibold" style="color:#0a7a3d">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="sticker mt-6 rounded-2xl p-4 text-sm font-semibold" style="color:#b3261e">{{ $errors->first() }}</div>
    @endif

    <div class="sticker mt-8 rounded-3xl p-6" style="color:#10131a">
        <form method="POST" action="{{ route('pegawai.absensi.store') }}" class="flex flex-col gap-3">
            @csrf

            <input class="inp" type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama" required>
            <input class="inp" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>

            <div class="inp-wrap">
                <input class="inp" id="passwordAbsen" type="password" name="password" placeholder="Password" required>
                <button type="button" class="toggle-pw" id="togglePw" aria-label="Lihat password">Lihat</button>
            </div>

            <div class="mt-2">
                <p class="mb-2 text-sm font-bold" style="color:#10131a">Jenis Absen</p>
                <div class="aksi-row">
                    <label class="aksi-opt">
                        <input type="radio" name="aksi" value="masuk" required {{ old('aksi') === 'masuk' ? 'checked' : '' }}>
                        <span class="aksi-card"><span class="aksi-dot"></span>Absen Masuk</span>
                    </label>
                    <label class="aksi-opt">
                        <input type="radio" name="aksi" value="keluar" {{ old('aksi') === 'keluar' ? 'checked' : '' }}>
                        <span class="aksi-card"><span class="aksi-dot"></span>Absen Keluar</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-hard mt-3 rounded-full bg-[#ffd21f] px-5 py-3 font-display font-extrabold" style="color:#10131a">Catat Absen</button>
            <p class="jam-live" id="jamLive">Waktu sekarang WIB: --:--:--</p>
        </form>
    </div>

    <div class="sticker mt-8 rounded-3xl p-6" style="color:#10131a">
        <h2 class="font-display text-lg font-extrabold uppercase">Riwayat Absen</h2>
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
                    @forelse ($riwayat as $r)
                        <tr class="border-b" style="border-color:rgba(16,19,26,.1)">
                            <td class="py-2 font-semibold">{{ $r->nama }}</td>
                            <td class="py-2">{{ $r->tanggal }}</td>
                            <td class="py-2">{{ $r->jam_masuk?->timezone('Asia/Jakarta')->format('H:i') ?? '-' }} WIB</td>
                            <td class="py-2">{{ $r->jam_keluar ? $r->jam_keluar->timezone('Asia/Jakarta')->format('H:i') . ' WIB' : 'Belum keluar' }}</td>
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
        // Tampilkan / sembunyikan password
        var pw = document.getElementById('passwordAbsen');
        var btn = document.getElementById('togglePw');
        if (pw && btn) {
            btn.addEventListener('click', function () {
                var lihat = pw.type === 'password';
                pw.type = lihat ? 'text' : 'password';
                btn.textContent = lihat ? 'Sembunyikan' : 'Lihat';
                btn.setAttribute('aria-label', lihat ? 'Sembunyikan password' : 'Lihat password');
            });
        }

        // Jam real-time zona WIB (Asia/Jakarta)
        var jam = document.getElementById('jamLive');
        if (jam) {
            var fmt = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
            });
            var tick = function () { jam.textContent = 'Waktu sekarang WIB: ' + fmt.format(new Date()); };
            tick();
            setInterval(tick, 1000);
        }
    })();
</script>
@endsection