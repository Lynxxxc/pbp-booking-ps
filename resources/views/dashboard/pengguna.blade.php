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
                <p class="mt-1 text-xs text-slate-500">Kumpulkan poin dari setiap penyewaan</p>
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

        {{-- ============ PEMBAYARAN BOOKING UNIT ============ --}}
        @php
            $paymentStatusLabel = [
                'unpaid'        => 'Belum Dibayar',
                'pending'       => 'Menunggu Verifikasi',
                'partial'       => 'Dibayar Sebagian',
                'paid'          => 'Lunas',
                'failed'        => 'Gagal',
                'refunded'      => 'Dikembalikan',
            ];
            $paymentStatusStyle = [
                'unpaid'        => '#ffd21f',
                'pending'       => '#54c8ff',
                'partial'       => '#ff7ac1',
                'paid'          => '#5ce8b5',
                'failed'        => '#ff4b2e',
                'refunded'      => '#e2e8f0',
            ];

            // Status bayar diambil dari koleksi payments (booking tidak punya
            // field payment_status/paid_amount): lunas hanya jika payment 'paid'.
            foreach (($bookings ?? []) as $b) {
                $payment = ($payments ?? collect())->get((string) $b->_id);
                $b->payment_status = ($payment && $payment->status === 'paid') ? 'paid' : 'unpaid';
                $b->paid_amount = ($payment && $payment->status === 'paid') ? (int) $payment->amount : 0;
            }

            // Controller boleh mengirim $pembayaranBookings khusus.
            // Kalau tidak ada, ambil booking yang belum lunas dari $bookings.
            $pembayaranBookings = collect($pembayaranBookings ?? ($bookings ?? []))
                ->filter(function ($b) {
                    $paymentStatus = $b->payment_status ?? 'unpaid';
                    $sudahDibayar  = (int) ($b->paid_amount ?? $b->amount_paid ?? 0);

                    return ($b->status ?? null) !== 'cancelled'
                        && !in_array($paymentStatus, ['paid', 'refunded'], true)
                        && $sudahDibayar < (int) ($b->total_price ?? 0);
                })
                ->values();

            $totalBelumDibayar = $pembayaranBookings->sum(function ($b) {
                return max(0, (int) ($b->total_price ?? 0) - (int) ($b->paid_amount ?? $b->amount_paid ?? 0));
            });
        @endphp

        <div class="mt-8 rounded-2xl sticker backdrop-blur" id="pembayaran-booking">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-pink-300/10 px-5 py-4">
                <div>
                    <h2 class="text-lg font-bold text-white">Pembayaran Booking Unit</h2>
                    <p class="mt-0.5 text-sm text-slate-400">Selesaikan pembayaran untuk booking yang belum lunas.</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-500">Total belum dibayar</p>
                    <p class="text-xl font-extrabold text-pink-300">Rp {{ number_format($totalBelumDibayar, 0, ',', '.') }}</p>
                </div>
            </div>

            @if (session('success'))
                <div class="mx-5 mt-4 rounded-xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mx-5 mt-4 rounded-xl border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <ul class="divide-y divide-pink-300/10">
                @forelse ($pembayaranBookings as $b)
                    @php
                        $unitB         = ($units ?? collect())->get((string) $b->ps_unit_id);
                        $paymentStatus = $b->payment_status ?? 'unpaid';
                        $sudahDibayar  = (int) ($b->paid_amount ?? $b->amount_paid ?? 0);
                        $sisaBayar     = max(0, (int) ($b->total_price ?? 0) - $sudahDibayar);
                    @endphp
                    <li class="px-5 py-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-slate-100">{{ $unitB->name ?? 'Unit' }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $b->start_time->translatedFormat('d M Y') }} &middot; {{ $b->start_time->format('H:i') }}–{{ $b->end_time->format('H:i') }}
                                </p>
                                <p class="mt-2 text-sm text-slate-400">
                                    Total <span class="font-semibold text-slate-200">Rp {{ number_format($b->total_price, 0, ',', '.') }}</span>
                                    @if ($sudahDibayar > 0)
                                        &middot; Sudah dibayar Rp {{ number_format($sudahDibayar, 0, ',', '.') }}
                                    @endif
                                    &middot; Sisa <span class="font-extrabold text-pink-300">Rp {{ number_format($sisaBayar, 0, ',', '.') }}</span>
                                </p>
                            </div>

                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-extrabold" style="background: {{ $paymentStatusStyle[$paymentStatus] ?? '#e2e8f0' }}; border: 2px solid #10131a; color: #10131a;">
                                {{ $paymentStatusLabel[$paymentStatus] ?? ucfirst($paymentStatus) }}
                            </span>
                        </div>

                        @if ($paymentStatus === 'pending')
                            <p class="mt-3 text-sm text-sky-300">Bukti pembayaran sedang diverifikasi pegawai. Kamu tidak perlu membayar lagi.</p>
                        @elseif (Route::has('booking.pembayaran.store'))
                            <form method="POST" action="{{ route('booking.pembayaran.store', $b) }}" enctype="multipart/form-data"
                                  class="payment-form mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                @csrf

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-slate-400">Metode pembayaran</span>
                                    <select name="payment_method" required
                                            class="w-full rounded-xl border border-slate-700 bg-[#10131a] px-3 py-2.5 text-sm text-slate-100">
                                        <option value="">Pilih metode</option>
                                        <option value="qris" @selected(old('payment_method') === 'qris')>QRIS</option>
                                        <option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer bank</option>
                                        <option value="e_wallet" @selected(old('payment_method') === 'e_wallet')>E-wallet</option>
                                        <option value="tunai" @selected(old('payment_method') === 'tunai')>Tunai di tempat</option>
                                    </select>
                                </label>

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-slate-400">Nominal dibayar</span>
                                    <input type="number" name="amount" required min="1" max="{{ $sisaBayar }}" step="1"
                                           value="{{ old('amount', $sisaBayar) }}"
                                           class="w-full rounded-xl border border-slate-700 bg-[#10131a] px-3 py-2.5 text-sm text-slate-100">
                                </label>

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-slate-400">Bukti pembayaran</span>
                                    <input type="file" name="payment_proof" accept="image/*"
                                           class="w-full rounded-xl border border-slate-700 bg-[#10131a] px-3 py-2 text-sm text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-pink-600 file:px-3 file:py-1 file:font-semibold file:text-white">
                                </label>

                                <div class="flex items-end">
                                    <button type="submit"
                                            class="w-full rounded-xl bg-pink-600 px-4 py-2.5 text-sm font-extrabold text-white transition hover:bg-pink-500">
                                        Bayar Sekarang
                                    </button>
                                </div>
                            </form>
                        @elseif (Route::has('booking.bayar'))
                            <a href="{{ route('booking.bayar', $b) }}"
                               class="mt-4 inline-block rounded-xl bg-pink-600 px-4 py-2.5 text-sm font-extrabold text-white transition hover:bg-pink-500">
                                Bayar Sekarang
                            </a>
                        @else
                            <p class="mt-3 text-sm text-amber-300">
                                Pembayaran belum bisa dilakukan dari dashboard. Hubungi pegawai untuk menyelesaikan pembayaran booking ini.
                            </p>
                        @endif
                    </li>
                @empty
                    <li class="px-5 py-10 text-center text-sm text-slate-500">
                        Tidak ada pembayaran booking yang tertunda. Semua booking kamu sudah lunas.
                    </li>
                @endforelse
            </ul>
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

        {{-- ============ RIWAYAT MAKANAN & BOOKING ============ --}}
        @php
            $riwayatBooking = collect($riwayatBooking ?? ($bookings ?? []));
            $riwayatMakanan = collect($riwayatMakanan ?? ($foodOrders ?? ($pesananMakanan ?? [])));

            $foodStatusLabel = [
                'pending'   => 'Menunggu',
                'confirmed' => 'Dikonfirmasi',
                'preparing' => 'Disiapkan',
                'delivered' => 'Diantar',
                'done'      => 'Selesai',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
            $foodStatusStyle = [
                'pending'   => '#ffd21f',
                'confirmed' => '#54c8ff',
                'preparing' => '#ff7ac1',
                'delivered' => '#54c8ff',
                'done'      => '#5ce8b5',
                'completed' => '#5ce8b5',
                'cancelled' => '#ff4b2e',
            ];
        @endphp

        <div class="mt-8 rounded-2xl sticker backdrop-blur" id="riwayat">
            <div class="border-b border-pink-300/10 px-5 py-4">
                <h2 class="text-lg font-bold text-white">Riwayat Makanan &amp; Booking</h2>
                <p class="mt-0.5 text-sm text-slate-400">Semua pesanan makanan/minuman dan booking unit yang pernah kamu buat.</p>

                <div class="mt-4 flex gap-2" role="tablist" aria-label="Riwayat">
                    <button type="button" data-riwayat-tab="booking"
                            class="riwayat-tab rounded-xl bg-pink-600 px-4 py-2 text-sm font-extrabold text-white">
                        Booking ({{ $riwayatBooking->count() }})
                    </button>
                    <button type="button" data-riwayat-tab="makanan"
                            class="riwayat-tab rounded-xl border border-slate-700 px-4 py-2 text-sm font-extrabold text-slate-300">
                        Makanan &amp; Minuman ({{ $riwayatMakanan->count() }})
                    </button>
                </div>
            </div>

            {{-- Riwayat booking --}}
            <ul class="divide-y divide-pink-300/10" data-riwayat-panel="booking">
                @forelse ($riwayatBooking as $b)
                    @php
                        $unitB         = ($units ?? collect())->get((string) $b->ps_unit_id);
                        $paymentStatus = $b->payment_status ?? null;
                    @endphp
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5">
                        <div>
                            <p class="font-semibold text-slate-100">{{ $unitB->name ?? 'Unit' }}</p>
                            <p class="text-xs text-slate-500">
                                {{ $b->start_time->translatedFormat('d M Y') }} &middot; {{ $b->start_time->format('H:i') }}–{{ $b->end_time->format('H:i') }}
                                &middot; Rp {{ number_format($b->total_price, 0, ',', '.') }}
                                @if ($paymentStatus)
                                    &middot; {{ $paymentStatusLabel[$paymentStatus] ?? ucfirst($paymentStatus) }}
                                @endif
                            </p>
                        </div>
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-extrabold" style="background: {{ $statusStyle[$b->status] ?? '#e2e8f0' }}; border: 2px solid #10131a; color: #10131a;">
                            {{ $statusLabel[$b->status] ?? ucfirst($b->status) }}
                        </span>
                    </li>
                @empty
                    <li class="px-5 py-10 text-center text-sm text-slate-500">
                        Belum ada riwayat booking. <a href="{{ route('home') }}#paket" class="font-semibold text-pink-300 hover:underline">Pesan unit sekarang →</a>
                    </li>
                @endforelse
            </ul>

            {{-- Riwayat makanan & minuman --}}
            <ul class="hidden divide-y divide-pink-300/10" data-riwayat-panel="makanan">
                @forelse ($riwayatMakanan as $m)
                    @php
                        $namaMakanan = $m->menu_name ?? $m->nama ?? $m->name ?? 'Pesanan makanan/minuman';
                        $jumlah      = (int) ($m->quantity ?? $m->qty ?? $m->jumlah ?? 1);
                        $totalMakanan = (int) ($m->total_price ?? $m->total ?? ((int) ($m->price ?? $m->harga ?? 0) * $jumlah));
                        $statusMakanan = $m->status ?? 'done';
                    @endphp
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5">
                        <div>
                            <p class="font-semibold text-slate-100">{{ $namaMakanan }} <span class="text-sm font-medium text-slate-500">× {{ $jumlah }}</span></p>
                            <p class="text-xs text-slate-500">
                                @if (!empty($m->created_at))
                                    {{ $m->created_at->translatedFormat('d M Y') }} &middot; {{ $m->created_at->format('H:i') }} &middot;
                                @endif
                                Rp {{ number_format($totalMakanan, 0, ',', '.') }}
                            </p>
                        </div>
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-extrabold" style="background: {{ $foodStatusStyle[$statusMakanan] ?? '#e2e8f0' }}; border: 2px solid #10131a; color: #10131a;">
                            {{ $foodStatusLabel[$statusMakanan] ?? ucfirst($statusMakanan) }}
                        </span>
                    </li>
                @empty
                    <li class="px-5 py-10 text-center text-sm text-slate-500">
                        Belum ada riwayat pesanan makanan atau minuman.
                    </li>
                @endforelse
            </ul>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Tab riwayat booking / makanan
    document.querySelectorAll('[data-riwayat-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            var target = tab.getAttribute('data-riwayat-tab');

            document.querySelectorAll('[data-riwayat-panel]').forEach(function (panel) {
                panel.classList.toggle('hidden', panel.getAttribute('data-riwayat-panel') !== target);
            });

            document.querySelectorAll('[data-riwayat-tab]').forEach(function (item) {
                var active = item === tab;
                item.classList.toggle('bg-pink-600', active);
                item.classList.toggle('text-white', active);
                item.classList.toggle('border', !active);
                item.classList.toggle('border-slate-700', !active);
                item.classList.toggle('text-slate-300', !active);
            });
        });
    });

    // AFRIAN_AUTO_REFRESH: halaman dimuat ulang otomatis tiap 30 detik (hanya saat tab terlihat).
    // Jangan reload saat pengguna sedang mengisi form pembayaran, supaya isian tidak hilang.
    var paymentFormDirty = false;
    document.querySelectorAll('.payment-form').forEach(function (form) {
        form.addEventListener('input', function () { paymentFormDirty = true; });
        form.addEventListener('change', function () { paymentFormDirty = true; });
        form.addEventListener('submit', function () { paymentFormDirty = false; });
    });

    setInterval(function () {
        var sedangMengisiForm = paymentFormDirty
            || (document.activeElement && document.activeElement.closest('.payment-form'));

        if (!document.hidden && !sedangMengisiForm) { location.reload(); }
    }, 30000);
</script>
@endpush
