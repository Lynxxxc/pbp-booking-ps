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
                    Lapar atau haus saat main? Pesan langsung ke pegawai di tempat.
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

                <a href="{{ route('dashboard.pengguna') }}"
                   class="btn-hard rounded-xl bg-white px-4 py-2 text-sm font-extrabold text-[#10131a]">
                    &larr; Kembali ke Dashboard
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-2xl sticker p-4 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mt-6 rounded-2xl sticker p-4 text-sm font-semibold text-red-600">{{ $errors->first() }}</div>
        @endif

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
                        <form method="POST" action="{{ route('menu.order', $m) }}" class="mt-3 flex items-center gap-2">
                            @csrf
                            <input type="number" name="qty" value="1" min="1" max="{{ $m->stock }}"
                                   class="w-20 rounded-lg border-2 border-[#10131a] bg-white px-2 py-1.5 text-center text-sm font-bold text-[#10131a]"
                                   aria-label="Jumlah">
                            <button type="submit"
                                    class="btn-hard flex-1 rounded-lg bg-[#ffd21f] px-3 py-1.5 text-sm font-extrabold text-[#10131a]">
                                Beli
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-400">Menu belum tersedia.</p>
            @endforelse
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
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-extrabold" style="background: {{ $o->status === 'done' ? '#5ce8b5' : '#ffd21f' }}; border: 2px solid #10131a; color: #10131a;">
                                    {{ $o->status === 'done' ? 'Selesai' : 'Sedang Disiapkan' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </section>
@endsection