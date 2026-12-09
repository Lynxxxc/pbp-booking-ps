@extends('layouts.app')

@section('title', 'Kelola Menu')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-pink-300">Save Point PlayStation</p>
                <h1 class="mt-1 text-3xl font-extrabold text-white">Kelola Menu</h1>
                <p class="mt-1 text-sm text-slate-400">Semua isi koleksi <span class="font-mono">minuman_makanan</span> di database ({{ $jumlah['semua'] }} data).</p>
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
                    <a href="{{ route('admin.menu.index', $tombol['key'] ? ['kategori' => $tombol['key']] : []) }}"
                       class="btn-hard rounded-xl px-4 py-2 text-sm font-extrabold text-[#10131a]"
                       style="background: {{ $aktif ? $tombol['warna'] : '#ffffff' }};"
                       @if ($aktif) aria-current="page" @endif>
                        {{ $tombol['label'] }}
                        <span class="ml-1 rounded-md border-2 border-[#10131a] bg-white px-1.5 text-xs">{{ $tombol['count'] }}</span>
                    </a>
                @endforeach

                <a href="{{ route('dashboard.admin') }}"
                   class="btn-hard rounded-xl bg-white px-4 py-2 text-sm font-extrabold text-[#10131a]">
                    &larr; Dashboard Admin
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-2xl sticker p-4 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($menus as $m)
                <div class="flex flex-col rounded-2xl sticker p-6">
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
                            <h3 class="mt-1.5 font-bold text-slate-900">{{ $m->name }}</h3>
                        </div>
                    </div>

                    <p class="mt-3 flex-1 text-xs text-slate-500">{{ $m->description }}</p>

                    <p class="mt-2 text-xs text-slate-400">
                        Stok: {{ $m->stock ?? '-' }} &middot; {{ ($m->is_available ?? true) ? 'Tersedia' : 'Tidak tersedia' }}
                    </p>

                    <div class="mt-3 flex items-center justify-between">
                        <p class="text-xl font-extrabold text-slate-900">
                            Rp{{ number_format($m->price, 0, ',', '.') }}<span class="text-xs font-medium text-slate-500">/porsi</span>
                        </p>
                        <a href="{{ route('admin.menu.edit', $m) }}"
                           class="btn-hard rounded-lg bg-[#ffd21f] px-3 py-1.5 text-xs font-extrabold text-[#10131a]">
                            Edit
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-400">Belum ada data menu di database.</p>
            @endforelse
        </div>
    </section>
@endsection