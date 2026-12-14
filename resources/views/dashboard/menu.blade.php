@extends('layouts.app')

@section('title', 'Menu Makanan & Minuman')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10">

        {{-- ============ HEADER ============ --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-pink-300">Save Point PlayStation</p>
                <h1 class="mt-1 text-3xl font-extrabold text-white">Menu Makanan &amp; Minuman</h1>
                <p class="mt-1 text-sm text-slate-400">
                    Lapar atau haus saat main? Masukkan ke keranjang, pilih metode pembayaran, lalu checkout.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @php
                    // Warna tombol saat AKTIF (diklik). Saat tidak aktif selalu putih.
                    $kategoriTombol = [
                        ['key' => null,    'label' => 'Semua',   'count' => $jumlah['semua'], 'warna' => '#ffffff'],
                        ['key' => 'food',  'label' => 'Makanan', 'count' => $jumlah['food'],  'warna' => '#ffd21f'],
                        ['key' => 'drink', 'label' => 'Minuman', 'count' => $jumlah['drink'], 'warna' => '#54c8ff'],
                    ];
                @endphp

                @foreach ($kategoriTombol as $tombol)
                    @php $aktif = $kategori === $tombol['key']; @endphp
                    <a href="{{ route('menu', $tombol['key'] ? ['kategori' => $tombol['key']] : []) }}"
                       class="btn-hard rounded-xl px-4 py-2 text-sm font-extrabold text-[#10131a]"
                       style="background: {{ $aktif ? $tombol['warna'] : '#ffffff' }};"
                       @if ($aktif) aria-current="page" @endif>
                        {{ $tombol['label'] }}
                        <span class="ml-1 rounded-md border-2 border-[#10131a] bg-white px-1.5 text-xs">{{ $tombol['count'] }}</span>
                    </a>
                @endforeach

            </div>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-2xl sticker p-4 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mt-6 rounded-2xl sticker p-4 text-sm font-semibold text-red-600">{{ $errors->first() }}</div>
        @endif

        {{-- ============ TOMBOL KERANJANG (sticky di atas) ============ --}}
        @php $jmlKeranjang = ($keranjang ?? collect())->sum('qty'); $totalKeranjang = ($keranjang ?? collect())->sum('subtotal'); @endphp
        <div style="position:sticky;top:.75rem;z-index:30;margin-top:1.5rem;display:flex;justify-content:flex-end">
            <button type="button" id="btn-keranjang" class="btn-hard" style="background:#ffd21f;color:#10131a;border-radius:999px;padding:.6rem 1.1rem;font-weight:800;font-size:.95rem;display:inline-flex;align-items:center;gap:.5rem">
                <span aria-hidden="true">🛒</span> Keranjang
                <span style="background:#ff4b2e;color:#fff;border:2px solid #10131a;border-radius:999px;padding:0 .5rem;font-size:.8rem;line-height:1.4">{{ $jmlKeranjang }}</span>
                @if ($jmlKeranjang > 0)
                    <span style="font-size:.85rem">Rp{{ number_format($totalKeranjang, 0, ',', '.') }}</span>
                @endif
            </button>
        </div>

        {{-- ============ DAFTAR MENU (dari database) ============ --}}
        <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($menus as $m)
                <div class="flex flex-col rounded-2xl sticker p-6 backdrop-blur">
                    <div class="flex items-start gap-4">
                        @if (!empty($m->gambar))
                            <img src="{{ asset($m->gambar) }}" alt="{{ $m->name }}" class="h-14 w-14 shrink-0 rounded-xl border-2 border-[#10131a] object-cover">
                        @else
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border-2 border-[#10131a] bg-[#ffd21f]/30 text-2xl">
                                {{ $m->category === 'food' ? '🍜' : '🥤' }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-extrabold" style="background: {{ $m->category === 'food' ? '#ffd21f' : '#54c8ff' }}; border: 2px solid #10131a; color: #10131a;">
                                {{ $m->category === 'food' ? 'Makanan' : 'Minuman' }}
                            </span>
                            <h3 class="mt-1.5 font-semibold text-slate-100">{{ $m->name }}</h3>
                        </div>
                    </div>

                    <p class="mt-3 flex-1 text-xs text-slate-500">{{ $m->description }}</p>

                    @php $habis = ($m->stock ?? 0) <= 0 || (isset($m->is_available) && ! $m->is_available); @endphp
                    <div class="mt-4 flex items-end justify-between gap-3">
                        <div>
                            <p class="text-2xl font-extrabold text-pink-300">
                                Rp{{ number_format($m->price, 0, ',', '.') }}<span class="text-xs font-medium text-slate-500">{{ $m->category === 'food' ? '/porsi' : '/minuman' }}</span>
                            </p>
                            <p class="mt-1 text-xs font-semibold text-slate-400">Stok: {{ $m->stock ?? 0 }}</p>
                        </div>
                        @if ($habis)
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-extrabold" style="background: #ff4b2e; border: 2px solid #10131a; color: #fff;">
                                Habis
                            </span>
                        @endif
                    </div>

                    @if (! $habis)
                        <form method="POST" action="{{ route('menu.keranjang.tambah', $m) }}" class="mt-3 flex items-center gap-2">
                            @csrf
                            <input type="number" name="qty" value="1" min="1" max="{{ $m->stock }}"
                                   class="w-20 rounded-lg border-2 border-[#10131a] bg-white px-2 py-1.5 text-center text-sm font-bold text-[#10131a]"
                                   aria-label="Jumlah">
                            <button type="submit"
                                    class="btn-hard flex-1 rounded-lg bg-[#ffd21f] px-3 py-1.5 text-sm font-extrabold text-[#10131a]">
                                + Keranjang
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-400">Menu belum tersedia.</p>
            @endforelse
        </div>


        {{-- ============ POP-UP KERANJANG ============ --}}
        <div id="modal-keranjang" style="display:none;position:fixed;inset:0;z-index:9998;background:rgba(0,0,0,.7);align-items:center;justify-content:center;padding:1rem">
            <div class="kotak-keranjang" style="width:100%;max-width:520px;max-height:88vh;overflow-y:auto;border-radius:1rem;background:#fff;overflow-x:hidden;border:3px solid #10131a;box-shadow:6px 6px 0 rgba(16,19,26,.9)">
                <div style="background:#0b2ea6;color:#fff;font-weight:800;padding:.75rem 1rem;letter-spacing:.05em;display:flex;align-items:center;justify-content:space-between">
                    <span>🛒 KERANJANG SAYA</span>
                    <button type="button" id="keranjang-tutup" aria-label="Tutup keranjang" style="background:#ffd21f;color:#10131a;border:2px solid #10131a;border-radius:999px;width:1.9rem;height:1.9rem;font-weight:900;line-height:1">✕</button>
                </div>
            @if (($keranjang ?? collect())->isEmpty())
                <div class="p-6 text-center text-sm font-semibold" style="color:#10131a;">
                    <p style="font-size:2rem">🛒</p>
                    <p class="mt-2">Keranjang masih kosong.</p>
                    <p class="mt-1 text-xs" style="color:#64748b;">Tambahkan makanan atau minuman dari daftar menu, lalu checkout di sini.</p>
                </div>
            @else
                <div>
                    <ul class="divide-y divide-slate-200">
                        @foreach ($keranjang as $item)
                            <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                                <div>
                                    <p class="text-sm font-bold" style="color:#10131a;">{{ $item->menu->name }}</p>
                                    <p class="text-xs" style="color:#64748b;">Rp{{ number_format($item->menu->price, 0, ',', '.') }} x {{ $item->qty }} = <b>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</b></p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <form method="POST" action="{{ route('menu.keranjang.ubah', $item->menu) }}" class="flex items-center gap-1">
                                        @csrf
                                        <input type="number" name="qty" value="{{ $item->qty }}" min="0" max="{{ $item->menu->stock }}"
                                               class="w-16 rounded-lg border-2 border-[#10131a] bg-white px-2 py-1 text-center text-sm font-bold" style="color:#10131a;" aria-label="Jumlah">
                                        <button type="submit" class="btn-hard rounded-lg bg-white px-2.5 py-1 text-xs font-extrabold" style="color:#10131a;">Ubah</button>
                                    </form>
                                    <form method="POST" action="{{ route('menu.keranjang.hapus', $item->menu) }}">
                                        @csrf
                                        <button type="submit" class="btn-hard rounded-lg px-2.5 py-1 text-xs font-extrabold" style="background:#ff4b2e;color:#fff;">Hapus</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="border-t-2 border-[#10131a] px-5 py-4">
                        <p class="flex items-center justify-between text-base font-extrabold" style="color:#10131a;">
                            <span>Total</span>
                            <span>Rp{{ number_format($keranjang->sum('subtotal'), 0, ',', '.') }}</span>
                        </p>
                        <form method="POST" action="{{ route('menu.checkout') }}" class="mt-4">
                            @csrf
                            <p class="text-sm font-bold" style="color:#10131a;">Metode pembayaran</p>
                            <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-3">
                                <label class="flex cursor-pointer items-center gap-2 rounded-xl border-2 border-[#10131a] bg-white px-3 py-2.5 text-sm font-extrabold" style="color:#10131a;">
                                    <input type="radio" name="payment_method" value="tunai" checked> Tunai di Kasir
                                </label>
                                <label class="flex cursor-pointer items-center gap-2 rounded-xl border-2 border-[#10131a] px-3 py-2.5 text-sm font-extrabold" style="background:#5ce8b5;color:#10131a;">
                                    <input type="radio" name="payment_method" value="qris"> QRIS
                                </label>
                                <label class="flex cursor-pointer items-center gap-2 rounded-xl border-2 border-[#10131a] px-3 py-2.5 text-sm font-extrabold" style="background:#54c8ff;color:#10131a;">
                                    <input type="radio" name="payment_method" value="e-wallet"> E-Wallet
                                </label>
                            </div>
                            <p class="mt-2 text-xs" style="color:#64748b;">E-Wallet: ShopeePay, DANA, OVO. QRIS bisa discan semua e-wallet dan m-banking.</p>
                            <button type="submit" class="btn-hard mt-4 w-full rounded-xl bg-[#ffd21f] px-4 py-3 text-base font-extrabold" style="color:#10131a;">
                                Checkout &middot; Rp{{ number_format($keranjang->sum('subtotal'), 0, ',', '.') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif
            </div>
        </div>

        {{-- ============ PESANAN SAYA ============ --}}
        @if (($pesananSaya ?? collect())->isNotEmpty())
            <div class="mt-10">
                <h2 class="text-lg font-bold text-white">Pesanan Saya</h2>
                <div class="mt-4 overflow-hidden rounded-2xl sticker">
                    <ul class="divide-y divide-slate-200">
                        @foreach ($pesananSaya as $o)
                            <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                                <div>
                                    <p class="text-sm font-bold text-slate-800">{{ $o->menu_name }} <span class="font-semibold text-slate-500">x{{ $o->qty }}</span></p>
                                    <p class="text-xs text-slate-400">{{ $o->created_at?->translatedFormat('d M Y, H:i') }} &middot; Rp{{ number_format($o->total, 0, ',', '.') }}</p>
                                </div>
                                <span class="flex flex-wrap items-center gap-2">
                                    @php $metode = $o->payment_method ?? 'tunai'; $lunas = ($o->payment_status ?? 'pending') === 'paid'; @endphp
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-extrabold" style="background: {{ $lunas ? '#5ce8b5' : '#ffffff' }}; border: 2px solid #10131a; color: #10131a;">
                                        {{ $metode === 'tunai' ? 'Tunai di Kasir' : strtoupper($metode) }} &middot; {{ $lunas ? 'Lunas' : 'Belum Bayar' }}
                                    </span>
                                    @if (! $lunas && $metode !== 'tunai' && ! empty($o->checkout_id))
                                        <button type="button" data-menu-bayar="{{ $metode }}" data-checkout="{{ $o->checkout_id }}"
                                                class="btn-hard rounded-lg px-3 py-1.5 text-xs font-extrabold" style="background:{{ $metode === 'qris' ? '#5ce8b5' : '#54c8ff' }};color:#10131a;">
                                            Bayar {{ $metode === 'qris' ? 'QRIS' : 'E-Wallet' }}
                                        </button>
                                    @endif
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-extrabold" style="background: {{ $o->status === 'done' ? '#5ce8b5' : '#ffd21f' }}; border: 2px solid #10131a; color: #10131a;">
                                        {{ $o->status === 'done' ? 'Selesai' : 'Sedang Disiapkan' }}
                                    </span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
<script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<style>
    #modal-qris-menu { opacity: 0; transition: opacity .35s ease; }
    #modal-qris-menu .kotak-qris { transform: scale(.9) translateY(14px); transition: transform .4s cubic-bezier(.2,1.4,.4,1); }
    #modal-qris-menu.tampil { opacity: 1; }
    #modal-qris-menu.tampil .kotak-qris { transform: scale(1) translateY(0); }
    #modal-keranjang { opacity: 0; transition: opacity .3s ease; }
    #modal-keranjang .kotak-keranjang { transform: scale(.92) translateY(14px); transition: transform .35s cubic-bezier(.2,1.4,.4,1); }
    #modal-keranjang.tampil { opacity: 1; }
    #modal-keranjang.tampil .kotak-keranjang { transform: scale(1) translateY(0); }
</style>
<div id="modal-qris-menu" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.7);align-items:center;justify-content:center;padding:1rem">
    <div class="kotak-qris" style="width:100%;max-width:340px;border-radius:1rem;background:#fff;padding:0 0 1.25rem;text-align:center;overflow:hidden;border:3px solid #10131a">
        <p style="background:#0b2ea6;color:#fff;font-weight:800;padding:.75rem;letter-spacing:.05em">SAVE POINT PLAYSTATION</p>
        <p style="margin-top:.75rem;font-weight:700;color:#0f172a">Bayar pakai QRIS</p>
        <p id="qris-menu-amount" style="margin-top:.25rem;font-size:1.25rem;font-weight:800;color:#10131a"></p>
        <img id="qris-menu-img" alt="Kode QRIS" style="margin:.75rem auto 0;width:224px;max-width:100%">
        <p style="margin-top:.75rem;font-size:.75rem;color:#64748b;padding:0 1rem">Scan dengan e-wallet atau m-banking apa pun. Halaman ini berubah sendiri begitu pembayaran masuk.</p>
        <p id="qris-menu-status" style="margin-top:.5rem;display:inline-block;border-radius:999px;background:#ffd21f;border:2px solid #10131a;padding:.15rem .75rem;font-size:.75rem;font-weight:800;color:#10131a">Menunggu pembayaran...</p>
        <div><button type="button" id="qris-menu-tutup"
            style="margin-top:1rem;border:1px solid #cbd5e1;border-radius:.5rem;padding:.375rem 1rem;font-size:.75rem;font-weight:600;color:#334155;background:#fff">Tutup</button></div>
    </div>
</div>
<script>
(function () {
    // ===== Pop-up keranjang =====
    var modalK = document.getElementById('modal-keranjang');
    function bukaKeranjang() {
        modalK.style.display = 'flex';
        requestAnimationFrame(function () { modalK.classList.add('tampil'); });
        document.body.style.overflow = 'hidden';
    }
    function tutupKeranjang() {
        modalK.classList.remove('tampil');
        setTimeout(function () { modalK.style.display = 'none'; }, 250);
        document.body.style.overflow = '';
    }
    document.getElementById('btn-keranjang').addEventListener('click', bukaKeranjang);
    document.getElementById('keranjang-tutup').addEventListener('click', tutupKeranjang);
    modalK.addEventListener('click', function (e) { if (e.target === modalK) { tutupKeranjang(); } });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { tutupKeranjang(); } });
    @if (session('buka_keranjang'))
        bukaKeranjang();
    @endif

    var modal = document.getElementById('modal-qris-menu');
    var img = document.getElementById('qris-menu-img');
    var amountEl = document.getElementById('qris-menu-amount');
    var statusEl = document.getElementById('qris-menu-status');
    var timer = null;
    var checkoutAktif = null;
    var sudahLunas = false;
    function batalkanCheckout() {
        if (!checkoutAktif || sudahLunas) { return; }
        var id = checkoutAktif;
        checkoutAktif = null;
        fetch('/menu/checkout/' + id + '/batal', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
        }).then(function (r) { return r.json(); })
        .then(function () { location.reload(); })
        .catch(function () { location.reload(); });
    }
    function tutup() {
        modal.classList.remove('tampil');
        setTimeout(function () { modal.style.display = 'none'; }, 300);
        if (timer) { clearInterval(timer); timer = null; }
        // Tutup tanpa bayar = batal: item kembali ke keranjang.
        batalkanCheckout();
    }
    document.getElementById('qris-menu-tutup').addEventListener('click', tutup);

    function bayarQris(checkoutId) {
        checkoutAktif = checkoutId; sudahLunas = false;
        fetch('/menu/checkout/' + checkoutId + '/bayar-qris', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
        }).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
        .then(function (res) {
            if (!res.ok || !res.j.qr_url) { alert(res.j.error || 'Gagal membuat QRIS.'); return; }
            img.src = res.j.qr_url;
            amountEl.textContent = 'Rp' + Number(res.j.amount).toLocaleString('id-ID');
            statusEl.textContent = 'Menunggu pembayaran...';
            modal.style.display = 'flex';
            requestAnimationFrame(function () { modal.classList.add('tampil'); });
            timer = setInterval(function () {
                fetch(res.j.status_url, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (j) {
                        if (j.paid) { sudahLunas = true; statusEl.textContent = 'Lunas!'; setTimeout(function () { location.reload(); }, 800); }
                    }).catch(function () {});
            }, 4000);
        }).catch(function () { alert('Koneksi bermasalah, coba lagi.'); });
    }

    function bayarEwallet(checkoutId) {
        checkoutAktif = checkoutId; sudahLunas = false;
        fetch('/menu/checkout/' + checkoutId + '/bayar-ewallet', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
        }).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
        .then(function (res) {
            if (!res.ok || !res.j.token) { alert(res.j.error || 'Gagal membuat pembayaran.'); return; }
            window.snap.pay(res.j.token, {
                onSuccess: function () { sudahLunas = true; location.reload(); },
                onPending: function () { location.reload(); },
                onError: function () { alert('Pembayaran gagal, item kembali ke keranjang.'); batalkanCheckout(); },
                onClose: function () { batalkanCheckout(); },
            });
        }).catch(function () { alert('Koneksi bermasalah, coba lagi.'); });
    }

    document.querySelectorAll('[data-menu-bayar]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (btn.dataset.menuBayar === 'qris') { bayarQris(btn.dataset.checkout); }
            else { bayarEwallet(btn.dataset.checkout); }
        });
    });

    @if (session('checkout_bayar'))
        var auto = @json(session('checkout_bayar'));
        if (auto.method === 'qris') { bayarQris(auto.id); } else { bayarEwallet(auto.id); }
    @endif
})();
</script>
@endpush
