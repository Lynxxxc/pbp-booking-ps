@extends('layouts.app')

@section('title', 'Kelola Booking')

@section('content')
    @php
        $statusStyle = [
            'pending'   => 'border-amber-400/40 bg-amber-400/10 text-amber-300',
            'confirmed' => 'border-sky-400/40 bg-sky-400/10 text-sky-300',
            'active'    => 'border-pink-400/40 bg-pink-400/10 text-pink-300',
            'done'      => 'border-emerald-400/40 bg-emerald-400/10 text-emerald-300',
            'cancelled' => 'border-red-400/40 bg-red-400/10 text-red-300',
        ];
        $statusLabel = [
            'pending'   => 'Menunggu',
            'confirmed' => 'Dikonfirmasi',
            'active'    => 'Sedang Main',
            'done'      => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
    @endphp

    <section class="mx-auto max-w-7xl px-4 py-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-pink-300">Save Point PlayStation</p>
                <h1 class="mt-1 text-3xl font-extrabold text-white">Kelola Booking</h1>
                <p class="mt-1 text-sm text-slate-400">Konfirmasi, check-in, dan selesaikan penyewaan dari sini.</p>
            </div>
            <a href="{{ route('pegawai.walkin') }}"
               class="rounded-xl bg-pink-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-pink-500">
                + Booking Walk-in
            </a>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-xl border border-emerald-400/40 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-300">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mt-8 overflow-x-auto rounded-2xl sticker backdrop-blur">
            <table class="w-full min-w-[860px] text-left text-sm">
                <thead class="text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Penyewa</th>
                        <th class="px-5 py-3 font-semibold">Unit</th>
                        <th class="px-5 py-3 font-semibold">Jadwal</th>
                        <th class="px-5 py-3 font-semibold">Total</th>
                        <th class="px-5 py-3 font-semibold">Pembayaran</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pink-300/10">
                    @forelse ($bookings as $b)
                        @php
                            $penyewa = $users->get((string) $b->user_id);
                            $unit = $units->get((string) $b->ps_unit_id);
                            $pay = $payments->get((string) $b->_id);
                            $durasi = $b->start_time->diffInHours($b->end_time);
                        @endphp
                        <tr class="transition hover:bg-pink-300/5">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-100">{{ $penyewa->name ?? 'Pengguna' }}</p>
                                <p class="text-xs text-slate-500">{{ $penyewa->email ?? '' }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-300">{{ $unit->name ?? 'Unit' }}</td>
                            <td class="px-5 py-3.5 text-slate-300">
                                {{ $b->start_time->translatedFormat('d M Y') }}
                                <span class="block text-xs text-slate-500">{{ $b->start_time->format('H:i') }}–{{ $b->end_time->format('H:i') }} ({{ $durasi }} jam)</span>
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-slate-100">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-slate-300">
                                @if ($pay)
                                    {{ strtoupper($pay->method) }}
                                    <span class="block text-xs {{ $pay->status === 'paid' ? 'text-emerald-300' : 'text-amber-300' }}">{{ $pay->status === 'paid' ? 'Lunas' : ($pay->status === 'refunded' ? 'Refund' : 'Belum dibayar') }}</span>
                                @else
                                    <span class="text-slate-500">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold {{ $statusStyle[$b->status] ?? 'border-slate-600 text-slate-300' }}">
                                    {{ $statusLabel[$b->status] ?? ucfirst($b->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex justify-end gap-2">

                                    @if ($pay && $pay->status !== 'paid' && ($pay->method ?? null) === 'cash')
                                        <form method="POST" action="{{ route('pegawai.booking.tandai-lunas', $b) }}" data-confirm="Tandai pembayaran tunai ini lunas?">
                                            @csrf
                                            <button type="submit" class="btn-hard rounded-lg px-3 py-1.5 text-xs font-extrabold" style="background:#22c55e;color:#10131a !important">Tandai Lunas</button>
                                        </form>
                                    @endif
                                    @if ($pay && $pay->status !== 'paid' && ($pay->method ?? null) === 'qris')
                                        <button type="button" data-qr-url="{{ route('booking.bayar-qris', $b) }}" class="btn-hard rounded-lg px-3 py-1.5 text-xs font-extrabold" style="background:#22c55e;color:#10131a !important">Tampilkan QR</button>
                                    @endif
                                    @if ($b->status === 'pending')
                                        <form method="POST" action="{{ route('pegawai.booking.konfirmasi', $b) }}" data-confirm="Konfirmasi booking ini? Email pemberitahuan akan dikirim ke penyewa.">
                                            @csrf
                                            <button type="submit" class="btn-hard rounded-lg px-3 py-1.5 text-xs font-extrabold" style="background:#38bdf8;color:#10131a !important">Konfirmasi</button>
                                        </form>
                                    @elseif ($b->status === 'confirmed')
                                        <form method="POST" action="{{ route('pegawai.booking.checkin', $b) }}"
                                              data-confirm="Check-in penyewa ini? Unit ditandai sedang dipakai.">
                                            @csrf
                                            <button type="submit" class="btn-hard rounded-lg px-3 py-1.5 text-xs font-extrabold" style="background:#ff4b2e;color:#fff !important">Check-in</button>
                                        </form>
                                    @elseif ($b->status === 'active')
                                        <form method="POST" action="{{ route('pegawai.booking.selesai', $b) }}"
                                              data-confirm="Selesaikan penyewaan ini? Unit kembali tersedia dan poin diberikan.">
                                            @csrf
                                            <button type="submit" class="btn-hard rounded-lg px-3 py-1.5 text-xs font-extrabold" style="background:#22c55e;color:#10131a !important">Selesai</button>
                                        </form>
                                    @endif
                                    @if ($pay && ($pay->refund_status ?? null) === 'diminta')
                                        <form method="POST" action="{{ route('pegawai.refund.setujui', $b) }}"
                                              data-confirm="Setujui refund Rp {{ number_format($pay->amount, 0, ',', '.') }}? Dana dikembalikan lewat Midtrans dan booking dibatalkan.">
                                            @csrf
                                            <button type="submit" class="btn-hard rounded-lg px-3 py-1.5 text-xs font-extrabold" style="background:#ffb020;color:#10131a !important">Setujui Refund</button>
                                        </form>
                                        <form method="POST" action="{{ route('pegawai.refund.tolak', $b) }}"
                                              data-confirm="Tolak permintaan refund ini?">
                                            @csrf
                                            <button type="submit" class="btn-hard rounded-lg px-3 py-1.5 text-xs font-extrabold" style="background:#ff4b2e;color:#fff !important">Tolak</button>
                                        </form>
                                    @elseif (! in_array($b->status, ['pending', 'confirmed', 'active'], true) && ! ($pay && $pay->status !== 'paid' && in_array($pay->method ?? null, ['cash', 'qris'], true)))
                                        <span class="text-xs text-slate-500">—</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-500">
                                <p class="text-3xl">🎮</p>
                                <p class="mt-2">Belum ada booking masuk.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div id="qr-modal" style="display:none;position:fixed;inset:0;z-index:80;background:rgba(16,19,26,.65);align-items:center;justify-content:center;padding:1rem">
        <div class="sticker" style="background:#fff;border-radius:24px;padding:0 0 24px;max-width:360px;width:100%;text-align:center;overflow:hidden;color:#10131a">
            <div style="background:#0b2ea6;padding:18px 24px 14px">
                <p style="color:#ffd21f;font-weight:900;font-size:18px;letter-spacing:.02em">SAVE POINT PLAYSTATION</p>
                <p style="color:#fff;font-weight:700;font-size:13px;margin-top:2px">Scan QRIS untuk Membayar</p>
            </div>
            <p id="qr-amount" style="margin-top:18px;font-size:30px;font-weight:900;color:#10131a"></p>
            <img id="qr-img" alt="QRIS" style="width:250px;height:250px;margin:10px auto 4px;display:block">
            <p style="font-size:13px;font-weight:600;color:#475569;padding:0 24px">Buka aplikasi e-wallet atau m-banking, lalu scan kode di atas. Nominal sudah terisi otomatis.</p>
            <p id="qr-status" style="margin-top:12px;display:inline-block;background:#fef3c7;border:2px solid #10131a;border-radius:999px;padding:5px 14px;font-size:13px;font-weight:800;color:#10131a">Menunggu pembayaran…</p>
            <div><button type="button" id="qr-close" class="btn-hard mt-4 rounded-lg px-5 py-2 text-sm font-extrabold" style="background:#ff4b2e;color:#fff !important">Tutup</button></div>
        </div>
    </div>
    <script>
    (function () {
        var modal = document.getElementById('qr-modal');
        var img = document.getElementById('qr-img');
        var amountEl = document.getElementById('qr-amount');
        var statusEl = document.getElementById('qr-status');
        var timer = null;
        function close() { modal.style.display = 'none'; if (timer) clearInterval(timer); }
        document.getElementById('qr-close').addEventListener('click', close);
        modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
        document.querySelectorAll('[data-qr-url]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var url = btn.getAttribute('data-qr-url');
                btn.disabled = true;
                fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
                }).then(function (r) { return r.json(); }).then(function (data) {
                    btn.disabled = false;
                    if (!data.qr_url) { alert(data.error || 'Gagal membuat QRIS.'); return; }
                    img.src = data.qr_url;
                    amountEl.textContent = 'Rp ' + Number(data.amount).toLocaleString('id-ID');
                    statusEl.textContent = 'Menunggu pembayaran…';
                    modal.style.display = 'flex';
                    if (timer) clearInterval(timer);
                    timer = setInterval(function () {
                        fetch(data.status_url, { headers: { 'Accept': 'application/json' } })
                            .then(function (r) { return r.json(); })
                            .then(function (st) {
                                if (st.paid) {
                                    statusEl.textContent = 'Lunas ✓';
                                    clearInterval(timer);
                                    setTimeout(function () { window.location.reload(); }, 1200);
                                }
                            });
                    }, 4000);
                }).catch(function () { btn.disabled = false; alert('Gagal membuat QRIS, coba lagi.'); });
            });
        });
    })();
    </script>
@endsection

@push('scripts')
<script>
    // AFRIAN_AUTO_REFRESH: halaman dimuat ulang otomatis tiap 30 detik (hanya saat tab terlihat)
    setInterval(function () {
        if (!document.hidden) { location.reload(); }
    }, 30000);
</script>
@endpush
