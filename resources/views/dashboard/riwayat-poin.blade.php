@extends('layouts.app')

@section('title', 'Poin Loyalty')

@section('content')
<section class="mx-auto max-w-3xl px-4 py-10">
    <a href="{{ route('dashboard.pengguna') }}" data-goto
       class="mb-6 inline-flex items-center gap-2 text-sm text-white/75 transition hover:text-pink-300">
        <span>←</span> Kembali ke Dashboard
    </a>

    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-pink-300">Save Point PlayStation</p>
    <h1 class="mt-1 text-3xl font-extrabold text-white">Poin Loyalty</h1>
    <p class="mt-1 text-sm text-slate-400">Poin yang kamu dapat dan pakai dari setiap penyewaan.</p>

    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl sticker p-6">
            <p class="text-sm text-slate-500">Poin saat ini</p>
            <p class="mt-2 text-4xl font-extrabold" style="color:#0b2ea6">{{ number_format($user->poin ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl sticker p-6">
            <p class="text-sm text-slate-500">Total poin didapat</p>
            <p class="mt-2 text-4xl font-extrabold text-emerald-700">+{{ number_format($totalDidapat, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">dari {{ $riwayat->count() }} transaksi</p>
        </div>
    </div>

    <div class="mt-8 overflow-hidden rounded-2xl sticker">
        <ul class="divide-y divide-slate-200">
            @forelse ($riwayat as $r)
                <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                    <div>
                        <p class="text-sm font-bold text-slate-800">
                            {{ $r->start_time->translatedFormat('d M Y') }} &middot; {{ $r->start_time->format('H:i') }}
                        </p>
                        <p class="mt-0.5 text-xs text-slate-500">
                            @if ((int) ($r->poin_didapat ?? 0) > 0)
                                Penyewaan selesai
                            @endif
                            @if ((int) ($r->poin_didapat ?? 0) > 0 && (int) ($r->poin_dipakai ?? 0) > 0) &middot; @endif
                            @if ((int) ($r->poin_dipakai ?? 0) > 0)
                                Dipakai untuk diskon Rp {{ number_format(((int) $r->poin_dipakai) * \App\Models\Booking::RUPIAH_PER_POIN, 0, ',', '.') }}
                                @if ($r->status === 'cancelled') &middot; dikembalikan (booking dibatalkan) @endif
                            @endif
                        </p>
                    </div>
                    <div class="text-right">
                        @if ((int) ($r->poin_didapat ?? 0) > 0)
                            <p class="text-base font-extrabold text-emerald-700">+{{ number_format($r->poin_didapat, 0, ',', '.') }} poin</p>
                        @endif
                        @if ((int) ($r->poin_dipakai ?? 0) > 0 && $r->status !== 'cancelled')
                            <p class="text-base font-extrabold text-rose-600">-{{ number_format($r->poin_dipakai, 0, ',', '.') }} poin</p>
                        @endif
                    </div>
                </li>
            @empty
                <li class="px-5 py-10 text-center text-sm text-slate-500">Belum ada riwayat poin.</li>
            @endforelse
        </ul>
    </div>
</section>
@endsection