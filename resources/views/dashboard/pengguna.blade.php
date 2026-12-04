@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10">

        {{-- ============ HEADER ============ --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-pink-300">Save Point PlayStation</p>
                <h1 class="mt-1 text-3xl font-extrabold text-white">Dashboard Saya</h1>
                <p class="mt-1 text-sm text-slate-400">
                    Halo, {{ $user->name }}. Kamu masuk sebagai pengguna.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('menu') }}"
                   class="btn-hard rounded-xl bg-white px-4 py-2 text-sm font-extrabold text-[#10131a]">
                    Menu Makanan &amp; Minuman
                </a>

                <a href="{{ route('home') }}#paket"
                   class="rounded-xl bg-pink-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-pink-500">
                    Pesan Unit Sekarang
                </a>
            </div>
        </div>

        {{-- ============ MENU MAKANAN & MINUMAN ============ --}}
        @php
            // Harga contoh — sesuaikan. Sebaiknya sama dengan menu di landing page.
            $menus = [
                ['kategori' => 'Makanan', 'ikon' => 'mie',   'nama' => 'Mie Instan',      'desc' => 'Mie instan kuah hangat, teman pas buat main berjam-jam.', 'harga' => 8000],
                ['kategori' => 'Minuman', 'ikon' => 'teh',   'nama' => 'Es Teh',          'desc' => 'Es teh manis dingin, segar untuk istirahat di sela game.', 'harga' => 4000],
                ['kategori' => 'Minuman', 'ikon' => 'botol', 'nama' => 'Air Putih Botol', 'desc' => 'Air mineral dalam kemasan botol, dingin atau suhu ruang.', 'harga' => 3000],
            ];
            $menuBadge = [
                'Makanan' => 'border-amber-400/40 bg-amber-400/10 text-amber-300',
                'Minuman' => 'border-sky-400/40 bg-sky-400/10 text-sky-300',
            ];
        @endphp
        <div class="mt-8">
            <h2 class="text-lg font-bold text-white">Menu Makanan &amp; Minuman</h2>
            <p class="mt-1 text-sm text-slate-400">Lapar atau haus saat main? Pesan langsung ke pegawai di tempat.</p>

            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($menus as $menu)
                    <div class="flex flex-col rounded-2xl sticker p-6 backdrop-blur">
                        <div class="flex items-start gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-pink-300/30 text-pink-300">
                                <svg class="h-9 w-9" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round">
                                    @if ($menu['ikon'] === 'mie')
                                        <path d="M12 52 H88 C88 76 72 88 50 88 C28 88 12 76 12 52 Z"/>
                                        <path d="M26 52 C26 40 36 40 36 30 M44 52 C44 40 54 40 54 28 M62 52 C62 40 72 40 72 32"/>
                                        <path d="M70 12 L58 46"/>
                                    @elseif ($menu['ikon'] === 'teh')
                                        <path d="M26 22 H74 L68 88 H32 Z"/>
                                        <path d="M29 44 H71"/>
                                        <rect x="38" y="50" width="12" height="12" rx="2"/>
                                        <rect x="52" y="62" width="12" height="12" rx="2"/>
                                        <path d="M58 22 L68 6"/>
                                    @else
                                        <rect x="40" y="8" width="20" height="10" rx="3"/>
                                        <path d="M42 18 H58 V28 C58 34 70 38 70 48 V86 C70 90 66 92 62 92 H38 C34 92 30 90 30 86 V48 C30 38 42 34 42 28 Z"/>
                                        <path d="M30 56 H70"/>
                                    @endif
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $menuBadge[$menu['kategori']] ?? 'border-slate-600 text-slate-300' }}">
                                    {{ $menu['kategori'] }}
                                </span>
                                <h3 class="mt-1.5 font-semibold text-slate-100">{{ $menu['nama'] }}</h3>
                            </div>
                        </div>

                        <p class="mt-3 flex-1 text-xs text-slate-500">{{ $menu['desc'] }}</p>

                        <p class="mt-4 text-2xl font-extrabold text-pink-300">
                            Rp{{ number_format($menu['harga'], 0, ',', '.') }}<span class="text-xs font-medium text-slate-500">/porsi</span>
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ============ KARTU ============ --}}
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl sticker p-6 backdrop-blur">
                <p class="text-sm text-slate-400">Poin Loyalty</p>
                <p class="mt-2 text-4xl font-extrabold text-pink-300">{{ number_format($user->poin ?? 0) }}</p>
                <p class="mt-1 text-xs text-slate-500">Kumpulkan poin dari setiap penyewaan</p>
            </div>

            <div class="rounded-2xl sticker p-6 backdrop-blur">
                <p class="text-sm text-slate-400">Akun</p>
                <p class="mt-2 truncate font-semibold text-slate-100">{{ $user->email }}</p>
                <p class="mt-1 text-xs text-slate-500">Email terdaftar</p>
            </div>

            <div class="rounded-2xl sticker p-6 backdrop-blur">
                <p class="text-sm text-slate-400">Booking Saya</p>
                <p class="mt-2 text-4xl font-extrabold text-pink-300">{{ number_format($jumlahBooking ?? 0) }}</p>
                <p class="mt-1 text-xs text-slate-500">Total booking yang pernah kamu buat</p>
                <a href="{{ route('booking.saya') }}" class="mt-3 inline-block text-sm font-semibold text-pink-300 hover:underline">Lihat riwayat booking →</a>
            </div>
        </div>

        {{-- ============ BOOKING TERBARU ============ --}}
        @php
            $statusStyle = [
                'pending'   => '#ffd21f',
                'confirmed' => '#54c8ff',
                'active'    => '#ff7ac1',
                'done'      => '#5ce8b5',
                'cancelled' => '#ff4b2e',
            ];
            $statusLabel = [
                'pending'   => 'Menunggu Konfirmasi',
                'confirmed' => 'Dikonfirmasi',
                'active'    => 'Sedang Main',
                'done'      => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
        @endphp
        <div class="mt-8 rounded-2xl sticker backdrop-blur">
            <div class="flex items-center justify-between border-b border-pink-300/10 px-5 py-4">
                <h2 class="text-lg font-bold text-white">Booking Terbaru</h2>
                <a href="{{ route('booking.saya') }}" class="text-sm font-semibold text-pink-300 hover:underline">Lihat semua →</a>
            </div>
            <ul class="divide-y divide-pink-300/10">
                @forelse ($bookings ?? [] as $b)
                    @php $unitB = ($units ?? collect())->get((string) $b->ps_unit_id); @endphp
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5">
                        <div>
                            <p class="font-semibold text-slate-100">{{ $unitB->name ?? 'Unit' }}</p>
                            <p class="text-xs text-slate-500">
                                {{ $b->start_time->translatedFormat('d M Y') }} &middot; {{ $b->start_time->format('H:i') }}–{{ $b->end_time->format('H:i') }}
                                &middot; Rp {{ number_format($b->total_price, 0, ',', '.') }}
                            </p>
                        </div>
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-extrabold" style="background: {{ $statusStyle[$b->status] ?? '#e2e8f0' }}; border: 2px solid #10131a; color: #10131a;">
                            {{ $statusLabel[$b->status] ?? ucfirst($b->status) }}
                        </span>
                    </li>
                @empty
                    <li class="px-5 py-10 text-center text-sm text-slate-500">
                        Belum ada booking. <a href="{{ route('home') }}#paket" class="font-semibold text-pink-300 hover:underline">Pesan unit sekarang →</a>
                    </li>
                @endforelse
            </ul>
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