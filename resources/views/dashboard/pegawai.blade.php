@extends('layouts.app')

@section('title', 'Dashboard Pegawai')

@section('content')
    @php
        $stats          = $stats          ?? ['berlangsung' => 0, 'selesaiHariIni' => 0, 'pending' => 0, 'tersedia' => 0];
        $menunggu       = $menunggu       ?? collect();
        $berlangsungList = $berlangsungList ?? collect();
        $units          = $units          ?? collect();
        $pesananMenu    = $pesananMenu    ?? collect();
    @endphp

    <section class="mx-auto max-w-6xl px-4 py-10">

        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-pink-300">Save Point PlayStation</p>
                <h1 class="mt-1 text-3xl font-extrabold text-white">Dashboard Pegawai</h1>
                <p class="mt-1 text-sm text-slate-400">
                    Halo, {{ auth()->user()->name ?? 'Pegawai' }} &middot; {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>

            <a href="{{ route('pegawai.absensi') }}"
               class="rounded-xl bg-pink-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-pink-500">
                Absen Pegawai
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


        @if (($refundDiminta ?? 0) > 0)
            <a href="{{ route('pegawai.booking') }}" class="btn-hard mt-6 flex items-center justify-between gap-3 rounded-2xl px-5 py-4" style="background:#ffb020;color:#10131a !important">
                <span class="text-sm font-extrabold">🔔 Ada {{ $refundDiminta }} permintaan refund menunggu keputusan</span>
                <span class="text-sm font-extrabold underline">Lihat di Kelola Booking →</span>
            </a>
        @endif

        {{-- RINGKASAN --}}
        <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-2xl sticker p-5 backdrop-blur">
                <p class="text-sm text-slate-400">Sedang Berlangsung</p>
                <p class="mt-2 text-4xl font-extrabold text-pink-300">{{ $stats['berlangsung'] }}</p>
            </div>
            <div class="rounded-2xl sticker p-5 backdrop-blur">
                <p class="text-sm text-slate-400">Selesai Hari Ini</p>
                <p class="mt-2 text-4xl font-extrabold text-sky-300">{{ $stats['selesaiHariIni'] }}</p>
            </div>
            <div class="rounded-2xl sticker p-5 backdrop-blur">
                <p class="text-sm text-slate-400">Belum Dikonfirmasi</p>
                <p class="mt-2 text-4xl font-extrabold text-amber-300">{{ $stats['pending'] }}</p>
            </div>
            <div class="rounded-2xl sticker p-5 backdrop-blur">
                <p class="text-sm text-slate-400">Unit Tersedia</p>
                <p class="mt-2 text-4xl font-extrabold text-emerald-300">{{ $stats['tersedia'] }}</p>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">

                {{-- MENUNGGU KONFIRMASI --}}
                <div class="rounded-2xl sticker backdrop-blur">
                    <div class="flex items-center justify-between border-b border-pink-300/10 px-5 py-4">
                        <h2 class="text-lg font-bold text-white">Menunggu Konfirmasi</h2>
                        <span class="rounded-full bg-pink-500/15 px-3 py-1 text-xs font-semibold text-pink-300">{{ $menunggu->count() }} booking</span>
                    </div>

                    <ul class="divide-y divide-pink-300/10">
                        @forelse ($menunggu as $order)
                            <li class="flex flex-wrap items-center justify-between gap-3 p-5">
                                <div>
                                    <p class="font-bold text-white">{{ $order->nama }}</p>
                                    <p class="mt-0.5 text-sm text-slate-400">{{ $order->unit }} &middot; {{ $order->paket }}</p>
                                </div>
                                <span class="rounded-full border border-amber-400/40 bg-amber-400/10 px-3 py-1 text-sm font-bold text-amber-300">
                                    🕒 {{ $order->mulai->translatedFormat('d M') }} &middot; {{ $order->mulai->format('H:i') }}
                                </span>
                            </li>
                        @empty
                            <li class="px-5 py-12 text-center text-slate-500">
                                <p class="mt-2">Tidak ada booking menunggu konfirmasi.</p>
                            </li>
                        @endforelse
                    </ul>

                    @if (Route::has('pegawai.booking'))
                        <div class="border-t border-pink-300/10 px-5 py-4">
                            <a href="{{ route('pegawai.booking') }}"
                               class="text-sm font-semibold text-pink-300 transition hover:text-pink-200">Buka Kelola Booking &rarr;</a>
                        </div>
                    @endif
                </div>

                {{-- SEDANG BERLANGSUNG --}}
                <div class="rounded-2xl sticker backdrop-blur">
                    <div class="flex items-center justify-between border-b border-pink-300/10 px-5 py-4">
                        <h2 class="text-lg font-bold text-white">Sedang Berlangsung</h2>
                        <span class="rounded-full bg-sky-500/15 px-3 py-1 text-xs font-semibold text-sky-300">{{ $berlangsungList->count() }} booking</span>
                    </div>

                    <ul class="divide-y divide-pink-300/10">
                        @forelse ($berlangsungList as $order)
                            <li class="flex flex-wrap items-center justify-between gap-3 p-5">
                                <div>
                                    <p class="font-bold text-white">{{ $order->nama }}</p>
                                    <p class="mt-0.5 text-sm text-slate-400">{{ $order->unit }} &middot; {{ $order->paket }}</p>
                                </div>
                                <span class="rounded-full border border-sky-400/40 bg-sky-400/10 px-3 py-1 text-sm font-bold text-sky-300">
                                    Selesai {{ $order->selesai->translatedFormat('d M') }} &middot; {{ $order->selesai->format('H:i') }}
                                </span>
                            </li>
                        @empty
                            <li class="px-5 py-10 text-center text-sm text-slate-500">Tidak ada booking yang sedang berlangsung.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- PESANAN MAKANAN & MINUMAN --}}
            <div class="h-fit rounded-2xl sticker backdrop-blur">
                <div class="flex items-center justify-between border-b border-pink-300/10 px-5 py-4">
                    <h2 class="text-lg font-bold text-white">Pesanan Makanan</h2>
                    <span class="rounded-full bg-pink-500/15 px-3 py-1 text-xs font-semibold text-pink-300">{{ $pesananMenu->count() }} masuk</span>
                </div>

                <ul class="divide-y divide-pink-300/10">
                    @forelse ($pesananMenu as $o)
                        <li class="px-5 py-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-bold text-white">{{ $o->menu }} <span class="text-pink-300">x{{ $o->qty }}</span></p>
                                    <p class="mt-0.5 text-sm text-slate-400">{{ $o->nama }} &middot; Rp{{ number_format($o->total, 0, ',', '.') }}</p>
                                    <p class="text-xs text-slate-500">{{ $o->waktu?->translatedFormat('d M, H:i') }}</p>
                                    <span class="mt-1 inline-flex rounded-full px-2.5 py-0.5 text-xs font-extrabold" style="background: {{ ($o->lunas ?? false) ? '#5ce8b5' : '#ffd21f' }}; border: 2px solid #10131a; color: #10131a;">
                                        {{ ($o->metode ?? 'tunai') === 'tunai' ? 'Tunai di Kasir' : strtoupper($o->metode) }} &middot; {{ ($o->lunas ?? false) ? 'Lunas' : 'Belum Bayar' }}
                                    </span>
                                </div>
                                <form method="POST" action="{{ route('pegawai.menu-order.done', $o->id) }}">
                                    @csrf
                                    <button type="submit"
                                            class="btn-hard rounded-lg bg-[#5ce8b5] px-3 py-1.5 text-xs font-extrabold text-[#10131a]">
                                        Selesai
                                    </button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="px-5 py-10 text-center text-sm text-slate-500">Belum ada pesanan makanan masuk.</li>
                    @endforelse
                </ul>
            </div>

            {{-- STATUS UNIT --}}
            <div class="h-fit rounded-2xl sticker backdrop-blur">
                <div class="border-b border-pink-300/10 px-5 py-4">
                    <h2 class="text-lg font-bold text-white">Status Unit</h2>
                </div>

                <ul class="divide-y divide-pink-300/10">
                    @forelse ($units as $unit)
                        @php $available = ($unit->status ?? 'available') === 'available'; @endphp
                        <li class="flex items-center justify-between gap-3 px-5 py-3">
                            <div class="flex items-center gap-3">
                                <span class="h-3 w-3 rounded-full ring-1 ring-white/20" style="background: {{ $unit->warna ?? '#ff2d87' }}"></span>
                                <span class="text-sm font-medium text-slate-200">{{ $unit->nama }}</span>
                            </div>
                            <span class="rounded-full border px-2.5 py-0.5 text-xs font-semibold
                                {{ $available ? 'border-emerald-400/40 bg-emerald-400/10 text-emerald-300' : 'border-pink-400/40 bg-pink-400/10 text-pink-300' }}">
                                {{ $available ? 'Tersedia' : 'Disewa' }}
                            </span>
                        </li>
                    @empty
                        <li class="px-5 py-10 text-center text-sm text-slate-500">Belum ada data unit.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
<script>
    // AFRIAN_AUTO_REFRESH: halaman dimuat ulang otomatis tiap 30 detik (hanya saat tab terlihat)
    setInterval(function () {
        if (!document.hidden) { location.reload(); }
    }, 30000);
</script>
@endpush