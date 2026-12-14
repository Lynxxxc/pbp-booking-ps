@extends('layouts.app')

@section('title', 'Booking ' . $unit->name)

@section('content')
@php $mulaiDefault = now()->ceilMinute(30); $tertunda = $tertunda ?? []; @endphp
<section class="mx-auto max-w-2xl px-4 py-12">
    <a href="{{ route('home') }}#paket" data-goto
       class="mb-6 inline-flex items-center gap-2 text-sm text-white/75 transition hover:text-pink-300">
        <span>←</span> Kembali ke Katalog
    </a>

    <div class="rounded-3xl sticker p-8 shadow-2xl shadow-black/60 backdrop-blur-xl">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="font-display text-3xl font-bold uppercase tracking-wide text-pink-300">{{ $unit->name }}</h1>
                <p class="mt-1 text-sm text-white/70">{{ $unit->type }} &middot; {{ $unit->description }}</p>
            </div>
            <div class="text-right">
                <p class="text-2xl font-extrabold text-white">Rp {{ number_format($unit->price_per_hour, 0, ',', '.') }}</p>
                <p class="text-xs text-white/50">per jam</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        @if (auth()->user()?->email === 'tamu@savepoint.local')
            <div class="mt-5 rounded-xl border border-amber-400/40 bg-amber-400/10 px-4 py-3 text-sm text-amber-200">
                Kamu masuk sebagai <strong>tamu</strong> — form ini bisa dilihat, tapi untuk menyelesaikan booking kamu perlu login atau daftar dengan akun sendiri.
            </div>
        @endif

        <form method="POST" action="{{ route('booking.store', $unit) }}" class="mt-6 space-y-4" data-loading="MEMBUAT BOOKING...">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="tanggal" class="block text-sm font-semibold text-white">Tanggal Main</label>
                    <input id="tanggal" name="tanggal" type="date" required
                           value="{{ old('tanggal', $tertunda['tanggal'] ?? $mulaiDefault->format('Y-m-d')) }}"
                           min="{{ now()->format('Y-m-d') }}"
                           class="mt-2 w-full rounded-xl border border-[#10131a]/30 bg-white px-4 py-3 text-sm font-medium text-[#10131a] transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
                </div>
                <div>
                    <label for="jam_mulai" class="block text-sm font-semibold text-white">Jam Mulai</label>
                    <input id="jam_mulai" name="jam_mulai" type="time" required
                           value="{{ old('jam_mulai', $tertunda['jam_mulai'] ?? $mulaiDefault->format('H:i')) }}"
                           class="mt-2 w-full rounded-xl border border-[#10131a]/30 bg-white px-4 py-3 text-sm font-medium text-[#10131a] transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
                </div>
            </div>

            <div>
                <label for="durasi" class="block text-sm font-semibold text-white">Durasi</label>
                <select id="durasi" name="durasi" required
                        class="mt-2 w-full rounded-xl border border-[#10131a]/30 bg-white px-4 py-3 text-sm font-medium text-[#10131a] transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" @selected((int) old('durasi', $tertunda['durasi'] ?? 2) === $i)>{{ $i }} jam</option>
                    @endfor
                </select>
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-white">Nomor HP / WhatsApp <span class="font-normal text-white/45">(opsional)</span></label>
                <input id="phone" name="phone" type="tel"
                       value="{{ old('phone', $tertunda['phone'] ?? auth()->user()->phone ?? '') }}"
                       placeholder="Contoh: 0812xxxxxxx"
                       class="mt-2 w-full rounded-xl border border-[#10131a]/30 bg-white px-4 py-3 text-sm font-medium text-[#10131a] transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
                <p class="mt-1 text-xs text-white/45">Untuk pemberitahuan status booking. Nomor ini tersimpan di profilmu untuk booking berikutnya.</p>
            </div>

            <div>
                <span class="block text-sm font-semibold text-white">Metode Pembayaran</span>
                <style>
                    .metode-card { display:flex; align-items:center; gap:.6rem; cursor:pointer;
                        border:2px solid #10131a; border-radius:.9rem; background:#fff;
                        padding:.7rem .9rem; font-size:.85rem; font-weight:700; color:#10131a;
                        box-shadow:3px 3px 0 #10131a; transition:transform .15s ease, background .15s ease; }
                    .metode-card:active { transform:translate(2px,2px); box-shadow:1px 1px 0 #10131a; }
                    .metode-card .titik { width:18px; height:18px; flex:none; border-radius:9999px;
                        border:2px solid #10131a; background:#fff; position:relative; }
                    .metode-card:has(input:checked) { background:#ffd23f; }
                    .metode-card:has(input:checked) .titik::after { content:''; position:absolute;
                        inset:3px; border-radius:9999px; background:#10131a; }
                    .metode-card input { position:absolute; opacity:0; pointer-events:none; }
                </style>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.6rem;margin-top:.5rem">
                    <label class="metode-card">
                        <input type="radio" name="metode" value="cash" required @checked(old('metode', $tertunda['metode'] ?? 'cash') === 'cash')>
                        <span class="titik"></span> Tunai
                    </label>
                    <label class="metode-card">
                        <input type="radio" name="metode" value="qris" @checked(old('metode', $tertunda['metode'] ?? null) === 'qris')>
                        <span class="titik"></span> QRIS
                    </label>
                    <label class="metode-card">
                        <input type="radio" name="metode" value="e-wallet" @checked(old('metode', $tertunda['metode'] ?? null) === 'e-wallet')>
                        <span class="titik"></span> E-Wallet
                    </label>
                </div>
                <p class="mt-1 text-xs text-white/45">Pembayaran dicatat sebagai menunggu; pegawai menandai lunas setelah kamu membayar.</p>
            </div>

            @php $poinSaya = (int) (auth()->user()->poin ?? 0); @endphp
            <div class="rounded-xl sticker px-4 py-3">
                <label class="flex cursor-pointer items-start gap-3 {{ $poinSaya > 0 ? '' : 'opacity-60' }}">
                    <input id="pakai_poin" name="pakai_poin" type="checkbox" value="1"
                           {{ $poinSaya > 0 ? '' : 'disabled' }}
                           @checked(old('pakai_poin'))
                           class="mt-1 h-4 w-4 accent-[#0b2ea6]">
                    <span class="text-sm">
                        <span class="block font-bold" style="color:#10131a">Pakai poin loyalty</span>
                        <span id="saldoPoin" class="block text-xs" style="color:rgba(16,19,26,.6)">Kamu punya {{ number_format($poinSaya, 0, ',', '.') }} poin</span>
                    </span>
                </label>
            </div>

            <div class="flex flex-col gap-2 rounded-xl sticker px-4 py-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm" style="color:rgba(16,19,26,.7)">Subtotal</span>
                    <span id="subtotal" class="text-sm font-semibold" style="color:#10131a">Rp {{ number_format($unit->price_per_hour * 2, 0, ',', '.') }}</span>
                </div>
                <div id="diskonRow" class="hidden items-center justify-between">
                    <span class="text-sm" style="color:rgba(16,19,26,.7)">Poin dipakai</span>
                    <span id="diskon" class="text-sm font-bold" style="color:#0a7a3d">- 0 poin</span>
                </div>
                <div class="flex items-center justify-between border-t-2 border-dashed pt-2" style="border-color:rgba(16,19,26,.2)">
                    <span class="text-sm font-semibold" style="color:rgba(16,19,26,.7)">Total bayar</span>
                    <span id="total" class="text-xl font-extrabold" style="color:#0b2ea6">Rp {{ number_format($unit->price_per_hour * 2, 0, ',', '.') }}</span>
                </div>
            </div>

            <button type="submit"
                    class="flex w-full items-center justify-center gap-2.5 rounded-xl bg-pink-600 px-5 py-3.5 text-base font-bold text-white transition hover:-translate-y-0.5 hover:bg-pink-500 active:scale-[0.99]">
                Buat Booking
            </button>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const harga = {{ (int) $unit->price_per_hour }};
        const rupiahPerPoin = {{ \App\Models\Booking::RUPIAH_PER_POIN }};
        const poinSaya = {{ $poinSaya ?? 0 }};
        const durasi = document.getElementById('durasi');
        const pakai = document.getElementById('pakai_poin');
        const saldoEl = document.getElementById('saldoPoin');
        const subtotalEl = document.getElementById('subtotal');
        const diskonRow = document.getElementById('diskonRow');
        const diskonEl = document.getElementById('diskon');
        const totalEl = document.getElementById('total');
        const rp = (n) => 'Rp ' + n.toLocaleString('id-ID');
        const angka = (n) => n.toLocaleString('id-ID');

        const update = () => {
            const subtotal = harga * parseInt(durasi.value || '0', 10);
            let diskon = 0;
            let poinTerpakai = 0;
            if (pakai && pakai.checked && poinSaya > 0) {
                // Poin langsung dipotong: pakai sebanyak yang dibutuhkan, maksimal sebesar subtotal.
                poinTerpakai = Math.min(poinSaya, Math.ceil(subtotal / rupiahPerPoin));
                diskon = Math.min(poinTerpakai * rupiahPerPoin, subtotal);
                poinTerpakai = Math.ceil(diskon / rupiahPerPoin);
            }
            const aktif = diskon > 0;

            // Subtotal dicoret saat poin dipakai, lalu poin dipakai tampil di bawahnya.
            subtotalEl.style.textDecoration = aktif ? 'line-through' : 'none';
            subtotalEl.style.opacity = aktif ? '0.55' : '1';
            subtotalEl.textContent = rp(subtotal);

            diskonRow.classList.toggle('hidden', !aktif);
            diskonRow.classList.toggle('flex', aktif);
            diskonEl.textContent = '- ' + angka(poinTerpakai) + ' poin (' + rp(diskon) + ')';

            totalEl.textContent = rp(subtotal - diskon);
            saldoEl.textContent = 'Kamu punya ' + angka(poinSaya - poinTerpakai) + ' poin';
        };
        durasi.addEventListener('change', update);
        if (pakai) pakai.addEventListener('change', update);
        update();
    })();
</script>
@endpush