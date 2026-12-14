@extends('layouts.app')

@section('title', 'Daftar Pembayaran')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-pink-300">Save Point PlayStation</p>
            <h1 class="mt-1 text-3xl font-extrabold text-white">Daftar Pembayaran</h1>
            <p class="mt-1 text-sm text-slate-400">Semua pembayaran booking dan pesanan menu, dari yang terbaru.</p>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;margin-top:2rem">
            <div class="rounded-2xl sticker p-5">
                <p class="text-sm text-slate-500">Total Lunas Bulan Ini</p>
                <p class="mt-1 text-3xl font-extrabold" style="color:#16a34a">Rp {{ number_format($ringkasan['total_lunas_bulan_ini'], 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">Booking + menu yang sudah dibayar</p>
            </div>
            <div class="rounded-2xl sticker p-5">
                <p class="text-sm text-slate-500">Transaksi Lunas</p>
                <p class="mt-1 text-3xl font-extrabold" style="color:#0b2ea6">{{ $ringkasan['transaksi_lunas'] }}</p>
                <p class="mt-1 text-xs text-slate-500">Semua waktu</p>
            </div>
            <div class="rounded-2xl sticker p-5">
                <p class="text-sm text-slate-500">Belum Bayar</p>
                <p class="mt-1 text-3xl font-extrabold" style="color:#d97706">{{ $ringkasan['belum_bayar'] }}</p>
                <p class="mt-1 text-xs text-slate-500">Menunggu pembayaran</p>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap items-center gap-2">
            @php
                $filterJenis = [
                    ['key' => null, 'label' => 'Semua', 'count' => $ringkasan['total'], 'warna' => '#ffffff'],
                    ['key' => 'booking', 'label' => 'Booking', 'count' => $ringkasan['booking'], 'warna' => '#ffd21f'],
                    ['key' => 'menu', 'label' => 'Menu', 'count' => $ringkasan['menu'], 'warna' => '#54c8ff'],
                ];
                $filterStatus = [
                    ['key' => null, 'label' => 'Semua Status'],
                    ['key' => 'lunas', 'label' => 'Lunas'],
                    ['key' => 'belum', 'label' => 'Belum Bayar'],
                    ['key' => 'refund', 'label' => 'Refund'],
                ];
            @endphp

            @foreach ($filterJenis as $tombol)
                @php $aktif = $jenis === $tombol['key']; @endphp
                <a href="{{ route('admin.pembayaran.index', array_filter(['jenis' => $tombol['key'], 'status' => $status])) }}"
                   class="btn-hard rounded-xl px-4 py-2 text-sm font-extrabold text-[#10131a]"
                   style="background: {{ $aktif ? $tombol['warna'] : '#ffffff' }};"
                   @if ($aktif) aria-current="page" @endif>
                    {{ $tombol['label'] }}
                    <span class="ml-1 rounded-md border-2 border-[#10131a] bg-white px-1.5 text-xs">{{ $tombol['count'] }}</span>
                </a>
            @endforeach

            <span style="width:1rem"></span>

            @foreach ($filterStatus as $tombol)
                @php $aktif = $status === $tombol['key']; @endphp
                <a href="{{ route('admin.pembayaran.index', array_filter(['jenis' => $jenis, 'status' => $tombol['key']])) }}"
                   class="btn-hard rounded-xl px-4 py-2 text-sm font-extrabold text-[#10131a]"
                   style="background: {{ $aktif ? '#7ef0b2' : '#ffffff' }};"
                   @if ($aktif) aria-current="page" @endif>
                    {{ $tombol['label'] }}
                </a>
            @endforeach
        </div>

        <div class="mt-6 rounded-2xl sticker" style="overflow:hidden">
            <div style="overflow-x:auto">
                <table class="w-full text-left text-sm" style="min-width:760px">
                    <thead class="text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Tanggal</th>
                            <th class="px-5 py-3 font-semibold">Penyewa / Pembeli</th>
                            <th class="px-5 py-3 font-semibold">Keterangan</th>
                            <th class="px-5 py-3 font-semibold">Metode</th>
                            <th class="px-5 py-3 font-semibold" style="text-align:right">Nominal</th>
                            <th class="px-5 py-3 font-semibold" style="text-align:right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-300/10">
                        @forelse ($baris as $b)
                            <tr class="transition hover:bg-pink-300/5">
                                <td class="px-5 py-3.5 text-slate-300" style="white-space:nowrap">
                                    {{ $b->tanggal?->translatedFormat('d M Y') }}
                                    <span class="block text-xs text-slate-500">{{ $b->tanggal?->format('H:i') }} WIB</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-100">{{ $b->nama }}</p>
                                    <p class="text-xs text-slate-500">{{ $b->jenis === 'booking' ? 'Booking PS' : 'Pesanan Menu' }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $b->keterangan }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $b->metode }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-100" style="text-align:right;white-space:nowrap">Rp {{ number_format($b->nominal, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5" style="text-align:right">
                                    @if ($b->status === 'lunas')
                                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold" style="border-color:#16a34a;background:#dcfce7;color:#15803d">Lunas</span>
                                    @elseif ($b->status === 'refund')
                                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold" style="border-color:#dc2626;background:#fee2e2;color:#b91c1c">Refund</span>
                                    @else
                                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold" style="border-color:#d97706;background:#fef3c7;color:#b45309">Belum Bayar</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                    <p class="text-3xl">🧾</p>
                                    <p class="mt-2">Belum ada pembayaran pada filter ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
