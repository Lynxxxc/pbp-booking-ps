@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-10">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-pink-300">Save Point PlayStation</p>
            <h1 class="mt-1 text-3xl font-extrabold text-white">Edit Menu</h1>
            <p class="mt-1 text-sm text-slate-400">Ubah gambar, nama, harga, dan deskripsi menu.</p>
        </div>

        @if ($errors->any())
            <div class="mt-6 rounded-2xl sticker p-4 text-sm font-semibold text-red-600">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.menu.update', $menu) }}" enctype="multipart/form-data"
              class="mt-8 rounded-2xl sticker p-6">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4">
                @if (!empty($menu->gambar))
                    <img src="{{ asset($menu->gambar) }}" alt="{{ $menu->name }}" class="h-20 w-20 rounded-xl border-2 border-[#10131a] object-cover">
                @else
                    <div class="flex h-20 w-20 items-center justify-center rounded-xl border-2 border-[#10131a] bg-[#ffd21f]/30 text-4xl">
                        {{ $menu->category === 'food' ? '🍜' : '🥤' }}
                    </div>
                @endif
                <div class="flex-1">
                    <label for="gambar" class="text-sm font-bold text-slate-800">Gambar Menu</label>
                    <input id="gambar" name="gambar" type="file" accept="image/*"
                           class="mt-1 block w-full rounded-lg border-2 border-[#10131a] bg-white px-3 py-2 text-sm text-slate-700">
                    <p class="mt-1 text-xs text-slate-500">Kosongkan bila tidak ingin mengganti gambar. JPG/PNG/WebP, maks 2 MB.</p>
                </div>
            </div>

            <div class="mt-5">
                <label for="name" class="text-sm font-bold text-slate-800">Nama Menu</label>
                <input id="name" name="name" type="text" value="{{ old('name', $menu->name) }}" required
                       class="mt-1 block w-full rounded-lg border-2 border-[#10131a] bg-white px-3 py-2 text-sm text-slate-800">
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="category" class="text-sm font-bold text-slate-800">Kategori</label>
                    <select id="category" name="category"
                            class="mt-1 block w-full rounded-lg border-2 border-[#10131a] bg-white px-3 py-2 text-sm text-slate-800">
                        <option value="food" @selected(old('category', $menu->category) === 'food')>Makanan</option>
                        <option value="drink" @selected(old('category', $menu->category) === 'drink')>Minuman</option>
                    </select>
                </div>
                <div>
                    <label for="price" class="text-sm font-bold text-slate-800">Harga (Rp)</label>
                    <input id="price" name="price" type="number" min="0" step="500" value="{{ old('price', $menu->price) }}" required
                           class="mt-1 block w-full rounded-lg border-2 border-[#10131a] bg-white px-3 py-2 text-sm text-slate-800">
                </div>
            </div>

            <div class="mt-5">
                <label for="description" class="text-sm font-bold text-slate-800">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                          class="mt-1 block w-full rounded-lg border-2 border-[#10131a] bg-white px-3 py-2 text-sm text-slate-800">{{ old('description', $menu->description) }}</textarea>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="btn-hard rounded-xl bg-[#ffd21f] px-5 py-2.5 text-sm font-extrabold text-[#10131a]">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.menu.index') }}" class="text-sm font-semibold text-slate-500 hover:underline">Batal</a>
            </div>
        </form>
    </section>
@endsection
