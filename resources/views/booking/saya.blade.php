@extends('layouts.app')

@section('title', 'Booking Saya')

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
            'pending'   => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'active'    => 'Sedang Main',
            'done'      => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
    @endphp

    <section class="mx-auto max-w-7xl px-4 py-10">
        <p class="text-xs font-semibold uppercase tracking-[0.35em] text-pink-300">Save Point PlayStation</p>
        <h1 class="mt-1 text-3xl font-extrabold text-white">Booking Saya</h1>
        <p class="mt-1 text-sm text-slate-400">Riwayat dan status booking milikmu.</p>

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

        <div class="mt-8 space-y-4" id="daftar-booking">
            @forelse ($bookings as $b)
                @php
                    $unit = $units->get((string) $b->ps_unit_id);
                    $pay = $payments->get((string) $b->_id);
                    $durasi = $b->start_time->diffInHours($b->end_time);
                @endphp
                <div class="kartu-booking flex flex-col gap-4 rounded-2xl sticker p-5 backdrop-blur md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-lg font-bold text-white">{{ $unit->name ?? 'Unit' }}</p>
                        <p class="mt-0.5 text-sm text-slate-400">
                            {{ $b->start_time->translatedFormat('l, d M Y') }} &middot;
                            {{ $b->start_time->format('H:i') }}–{{ $b->end_time->format('H:i') }} ({{ $durasi }} jam)
                        </p>
                        <p class="mt-1 text-sm text-slate-300">
                            Total <span class="font-bold text-pink-300">Rp {{ number_format($b->total_price, 0, ',', '.') }}</span>
                            @if ($pay)
                                &middot; {{ strtoupper($pay->method) }} — {{ $pay->status === 'paid' ? 'Lunas' : ($pay->status === 'refunded' ? 'Dana dikembalikan' : 'Belum dibayar') }}
                            @endif
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-end gap-2">
                        <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $statusStyle[$b->status] ?? 'border-slate-600 text-slate-300' }}">
                            {{ $statusLabel[$b->status] ?? ucfirst($b->status) }}
                        </span>
                        @if ($pay && $pay->status !== 'paid' && ! in_array($b->status, ['cancelled', 'done'], true))
                            <button type="button" data-qris="{{ route('booking.bayar-qris', $b) }}"
                                class="rounded-lg px-3 py-1.5 text-xs font-semibold text-white" style="background:#059669;border:2px solid #10131a;box-shadow:3px 3px 0 #10131a;white-space:nowrap;min-width:92px;text-align:center">
                                QRIS
                            </button>
                            <button type="button" data-bayar="{{ route('booking.bayar', $b) }}"
                                class="rounded-lg px-3 py-1.5 text-xs font-semibold text-white" style="background:#0284c7;border:2px solid #10131a;box-shadow:3px 3px 0 #10131a;white-space:nowrap;min-width:92px;text-align:center">
                                Bayar Online
                            </button>
                        @endif
                        @if ($pay && $pay->status === 'paid' && $pay->midtrans_order_id && ! in_array($b->status, ['active', 'done', 'cancelled'], true))
                            @if (($pay->refund_status ?? null) === 'diminta')
                                <span class="rounded-lg px-3 py-1.5 text-xs font-semibold" style="background:#fef3c7;border:2px solid #10131a;color:#92400e;white-space:nowrap">Refund diproses</span>
                            @else
                                <form method="POST" action="{{ route('booking.refund', $b) }}"
                                      data-confirm="Minta refund untuk booking ini? Dana dikembalikan setelah disetujui pegawai.">
                                    @csrf
                                    <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-white"
                                        style="background:#d97706;border:2px solid #10131a;box-shadow:3px 3px 0 #10131a;white-space:nowrap;min-width:92px;text-align:center">Minta Refund</button>
                                </form>
                            @endif
                        @endif
                        @if (in_array($b->status, ['pending', 'confirmed'], true) && $b->start_time->gt(now()))
                            <form method="POST" action="{{ route('booking.batal', $b) }}"
                                  data-confirm="Batalkan booking ini?">
                                @csrf
                                <button type="submit" class="rounded-lg border border-red-400/40 px-3 py-1.5 text-xs font-semibold text-red-300 transition hover:bg-red-400/10">
                                    Batalkan
                                </button>
                            </form>
                        @endif
                        @if ($b->status === 'done' && ! isset($reviews[(string) $b->_id]))
                            <form method="POST" action="{{ route('booking.review', $b) }}" class="mt-4 rounded-2xl border-2 border-[#10131a] bg-white p-4" style="color:#10131a">
                                @csrf
                                <p class="text-sm font-extrabold">Gimana pengalaman mainnya? Beri rating</p>
                                <div class="mt-2 flex items-center gap-1" data-star-group>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" data-star="{{ $i }}" style="font-size:26px;line-height:1;color:#cbd5e1;background:none;border:none;cursor:pointer;padding:0 2px">★</button>
                                    @endfor
                                    <input type="hidden" name="rating" value="5">
                                </div>
                                <textarea name="komentar" rows="2" maxlength="500" placeholder="Tulis ulasanmu (opsional)" class="mt-3 w-full rounded-xl border-2 border-[#10131a] px-3 py-2 text-sm" style="color:#10131a"></textarea>
                                <button type="submit" class="btn-hard mt-3 rounded-full px-5 py-2 text-sm font-extrabold" style="background:#ffd21f;color:#10131a !important">Kirim Review</button>
                            </form>
                        @elseif ($b->status === 'done' && isset($reviews[(string) $b->_id]))
                            <p class="mt-3 text-sm font-bold">Rating kamu: <span style="color:#f59e0b">{{ str_repeat('★', (int) $reviews[(string) $b->_id]->rating) }}</span></p>
                        @endif

                    </div>
                </div>
            @empty
                <div class="rounded-2xl sticker px-5 py-12 text-center text-slate-500 backdrop-blur">
                    <p class="text-3xl">🎮</p>
                    <p class="mt-2">Kamu belum punya booking.</p>
                    <a href="{{ route('home') }}#paket" data-goto class="mt-4 inline-block rounded-xl bg-pink-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-pink-500">
                        Lihat Katalog Unit
                    </a>
                </div>
            @endforelse
        </div>
    </section>

    <script>
    document.querySelectorAll('[data-star-group]').forEach(function (group) {
        var input = group.querySelector('input[name="rating"]');
        var stars = group.querySelectorAll('[data-star]');
        function paint(n) { stars.forEach(function (st) { st.style.color = Number(st.dataset.star) <= n ? '#f59e0b' : '#cbd5e1'; }); }
        stars.forEach(function (st) {
            st.addEventListener('click', function () { input.value = st.dataset.star; paint(Number(st.dataset.star)); });
        });
        paint(5);
    });
    </script>
@endsection

@push('scripts')
<script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    // Tombol Bayar Online: minta token Snap ke server, lalu buka popup Midtrans.
    // Status lunas ditentukan notifikasi Midtrans ke server, bukan popup ini.
    document.querySelectorAll('[data-bayar]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.disabled = true;
            btn.textContent = 'Memproses...';
            fetch(btn.dataset.bayar, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
                .then(function (res) {
                    if (!res.ok || !res.j.token) {
                        alert(res.j.error || 'Gagal membuat pembayaran.');
                        btn.disabled = false;
                        btn.textContent = 'Bayar Online';
                        return;
                    }
                    window.snap.pay(res.j.token, {
                        onSuccess: function () { location.reload(); },
                        onPending: function () { location.reload(); },
                        onError: function () { alert('Pembayaran gagal, coba lagi.'); location.reload(); },
                        onClose: function () {
                            btn.disabled = false;
                            btn.textContent = 'Bayar Online';
                        },
                    });
                })
                .catch(function () {
                    alert('Koneksi bermasalah, coba lagi.');
                    btn.disabled = false;
                    btn.textContent = 'Bayar Online';
                });
        });
    });
</script>
<style>
    html, body { overflow-x: hidden; }
    .kartu-booking { transition: transform .65s cubic-bezier(.22,.9,.3,1), opacity .65s ease; will-change: transform; }
    #modal-qris { opacity: 0; transition: opacity .35s ease; }
    #modal-qris .kotak-qris { transform: scale(.9) translateY(14px); transition: transform .4s cubic-bezier(.2,1.4,.4,1); }
    #modal-qris.tampil { opacity: 1; }
    #modal-qris.tampil .kotak-qris { transform: scale(1) translateY(0); }
</style>
<div id="modal-qris" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.7);align-items:center;justify-content:center;padding:1rem">
    <div class="kotak-qris" style="width:100%;max-width:320px;border-radius:1rem;background:#fff;padding:1.25rem;text-align:center">
        <p style="font-weight:700;color:#0f172a">Bayar pakai QRIS</p>
        <p id="qris-amount" style="margin-top:.25rem;font-size:.875rem;color:#64748b"></p>
        <img id="qris-img" alt="Kode QRIS" style="margin:.75rem auto 0;width:224px;max-width:100%">
        <p style="margin-top:.75rem;font-size:.75rem;color:#64748b">Scan dengan e-wallet atau m-banking apa pun. Halaman ini berubah sendiri begitu pembayaran masuk.</p>
        <button type="button" id="qris-tutup"
            style="margin-top:1rem;border:1px solid #cbd5e1;border-radius:.5rem;padding:.375rem 1rem;font-size:.75rem;font-weight:600;color:#334155;background:#fff">Tutup</button>
    </div>
</div>
<script>
    // Tombol QRIS: minta kode QR ke server, tampilkan modal, pantau status lunas.
    (function () {
        var modal = document.getElementById('modal-qris');
        var img = document.getElementById('qris-img');
        var amountEl = document.getElementById('qris-amount');
        var timer = null;

        var kartu = document.querySelectorAll('.kartu-booking');

        function gerbangBuka() {
            kartu.forEach(function (k, i) {
                k.style.transitionDelay = (i * 70) + 'ms';
                k.style.transform = 'translateX(' + (i % 2 === 0 ? '-115%' : '115%') + ')';
                k.style.opacity = '0';
            });
        }
        function gerbangTutup() {
            kartu.forEach(function (k, i) {
                k.style.transitionDelay = (i * 50) + 'ms';
                k.style.transform = '';
                k.style.opacity = '';
            });
        }

        function tutup() {
            modal.classList.remove('tampil');
            setTimeout(function () { modal.style.display = 'none'; }, 300);
            gerbangTutup();
            if (timer) { clearInterval(timer); timer = null; }
        }
        document.getElementById('qris-tutup').addEventListener('click', tutup);

        document.querySelectorAll('[data-qris]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                btn.disabled = true;
                btn.textContent = 'Memproses...';
                fetch(btn.dataset.qris, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                })
                    .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
                    .then(function (res) {
                        btn.disabled = false;
                        btn.textContent = 'QRIS';
                        if (!res.ok || !res.j.qr_url) {
                            alert(res.j.error || 'Gagal membuat QRIS.');
                            return;
                        }
                        img.src = res.j.qr_url;
                        amountEl.textContent = 'Rp' + Number(res.j.amount).toLocaleString('id-ID');
                        gerbangBuka();
                        setTimeout(function () {
                            modal.style.display = 'flex';
                            requestAnimationFrame(function () { modal.classList.add('tampil'); });
                        }, 480);
                        timer = setInterval(function () {
                            fetch(res.j.status_url, { headers: { 'Accept': 'application/json' } })
                                .then(function (r) { return r.json(); })
                                .then(function (j) { if (j.paid) { location.reload(); } })
                                .catch(function () {});
                        }, 5000);
                    })
                    .catch(function () {
                        btn.disabled = false;
                        btn.textContent = 'QRIS';
                        alert('Koneksi bermasalah, coba lagi.');
                    });
            });
        });
    })();
</script>
<script>
    // AFRIAN_AUTO_REFRESH: halaman dimuat ulang otomatis tiap 30 detik (hanya saat tab terlihat)
    setInterval(function () {
        if (!document.hidden) { location.reload(); }
    }, 30000);
</script>
@endpush
