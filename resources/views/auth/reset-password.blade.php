@extends('layouts.app')

@section('title', 'Reset Password - Save Point PlayStation')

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
            <p class="mt-4 text-base font-bold text-white">Buat Password Baru</p>
            <p class="mt-2 text-sm text-white/75">
                Password minimal 8 karakter. Setelah disimpan, login lagi dengan password barumu.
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
              action="{{ route('password.update') }}"
              class="mt-6 space-y-4"
              data-loading="MENYIMPAN PASSWORD...">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-sm font-semibold text-white">Email</label>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email', $email) }}"
                       required
                       readonly
                       autocomplete="email"
                       class="mt-2 w-full rounded-xl border border-[#10131a]/30 bg-white/70 px-4 py-3 text-sm font-medium text-[#10131a]/70 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-white">Password Baru</label>
                <div class="relative mt-2">
                <input id="password"
                       name="password"
                       type="password"
                       required
                       autofocus
                       autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
                       class="w-full rounded-xl border border-[#10131a]/30 bg-white py-3 pl-4 pr-20 text-sm font-medium text-[#10131a] placeholder-[#10131a]/35 transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
                    <button type="button" id="toggle-password" style="position:absolute;top:0;bottom:0;right:1rem;z-index:2;color:#0b2ea6;font-size:12px;font-weight:700;background:none;border:none;cursor:pointer">Lihat</button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-white">Ulangi Password Baru</label>
                <div class="relative mt-2">
                <input id="password_confirmation"
                       name="password_confirmation"
                       type="password"
                       required
                       autocomplete="new-password"
                       placeholder="Ketik ulang password baru"
                       class="w-full rounded-xl border border-[#10131a]/30 bg-white py-3 pl-4 pr-20 text-sm font-medium text-[#10131a] placeholder-[#10131a]/35 transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
                    <button type="button" id="toggle-password-confirm" style="position:absolute;top:0;bottom:0;right:1rem;z-index:2;color:#0b2ea6;font-size:12px;font-weight:700;background:none;border:none;cursor:pointer">Lihat</button>
                </div>
            </div>

            <button type="submit"
                    class="mt-2 w-full rounded-xl bg-pink-500 px-5 py-3.5 text-base font-bold text-white transition hover:-translate-y-0.5 hover:bg-pink-400 active:scale-[0.99]">
                Simpan Password Baru
            </button>
        </form>
    </div>
</section>
@endsection
@push('scripts')
<script>
    (function () {
        const bindToggle = (inputId, buttonId) => {
            const input = document.getElementById(inputId);
            const btn = document.getElementById(buttonId);
            if (!input || !btn) return;
            btn.addEventListener('click', () => {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                btn.textContent = isHidden ? 'Sembunyi' : 'Lihat';
            });
        };
        bindToggle('password', 'toggle-password');
        bindToggle('password_confirmation', 'toggle-password-confirm');
    })();
</script>
@endpush
