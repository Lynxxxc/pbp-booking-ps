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

        {{-- ============ KARTU ============ --}}
        <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl sticker p-6 backdrop-blur">
                <p class="text-sm text-slate-400">Poin Loyalty</p>
                <p class="mt-2 text-4xl font-extrabold text-pink-300">{{ number_format($user->poin ?? 0) }}</p>
                <p class="mt-1 text-xs text-slate-500">Kumpulkan poin sebanyak mungkin untuk mendapatkan potongan harga yang menarik.</p>
                <a href="{{ route('poin.saya') }}" class="mt-3 inline-block text-sm font-semibold text-pink-300 hover:underline">Lihat poin loyalty →</a>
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