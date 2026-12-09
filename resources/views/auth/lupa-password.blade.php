@extends('layouts.app')

@section('title', 'Lupa Password - Save Point PlayStation')

@section('content')
<section class="mx-auto max-w-md px-4 pb-12 pt-6 sm:py-12">
    <a href="{{ route('login') }}"
       data-goto
       class="mb-6 inline-flex items-center gap-2 text-sm text-white/75 transition hover:text-pink-300">
        <span>←</span> Kembali ke Login
    </a>

    <div class="rounded-3xl sticker p-8 shadow-2xl shadow-black/60 backdrop-blur-xl">
        <div class="text-center">
            <div class="font-display text-4xl font-bold uppercase tracking-wide text-pink-300">
                SAVE POINT
            </div>
            <div class="mt-0.5 text-[11px] font-semibold uppercase tracking-[0.45em] text-pink-100/85">
                PLAYSTATION
            </div>
            <p class="mt-4 text-base font-bold text-white">Lupa Password?</p>
            <p class="mt-2 text-sm text-white/75">
                Masukkan email akunmu. Kami kirimkan link untuk membuat password baru —
                link berlaku 60 menit.
            </p>
        </div>

        @if (session('status'))
            <div class="mt-5 rounded-xl border border-pink-400/40 bg-pink-500/10 px-4 py-3 text-sm text-pink-200">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('password.email') }}"
              class="mt-6 space-y-4"
              data-loading="MENGIRIM LINK...">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-white">Email</label>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="email"
                       placeholder="Contoh: email@gmail.com"
                       class="mt-2 w-full rounded-xl border border-[#10131a]/30 bg-white px-4 py-3 text-sm font-medium text-[#10131a] placeholder-[#10131a]/35 transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
            </div>

            <button type="submit"
                    class="mt-2 w-full rounded-xl bg-pink-500 px-5 py-3.5 text-base font-bold text-white transition hover:-translate-y-0.5 hover:bg-pink-400 active:scale-[0.99]">
                Kirim Link Reset
            </button>
        </form>
    </div>
</section>
@endsection
