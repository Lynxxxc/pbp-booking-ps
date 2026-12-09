@extends('layouts.app')

@section('title', 'Daftar Akun - Save Point PlayStation')

@section('content')
<section class="mx-auto max-w-md px-4 pb-12 pt-6 sm:py-12">
    <a href="{{ Route::has('landing') ? route('landing') : url('/') }}"
       data-goto
       class="mb-6 inline-flex items-center gap-2 text-sm text-white/75 transition hover:text-pink-300">
        <span>←</span> Kembali ke Beranda
    </a>

    <div class="rounded-3xl sticker p-8 shadow-2xl shadow-black/60 backdrop-blur-xl">
        <div class="text-center">
            <div class="font-display text-4xl font-bold uppercase tracking-wide text-pink-300">
                SAVE POINT
            </div>
            <div class="mt-0.5 text-[11px] font-semibold uppercase tracking-[0.45em] text-pink-100/85">
                PLAYSTATION
            </div>
            <p class="mt-4 text-sm text-white/75">
                Buat akun baru untuk mulai menyewa PS4 &amp; PS5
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
              action="{{ Route::has('register') ? route('register') : url('/register') }}"
              class="mt-6 space-y-4"
              data-loading="MENDAFTARKAN AKUN...">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-white">Nama Lengkap</label>
                <input id="name"
                       name="name"
                       type="text"
                       value="{{ old('name') }}"
                       required
                       autofocus
                       autocomplete="name"
                       placeholder="Masukkan nama lengkap"
                       class="mt-2 w-full rounded-xl border border-[#10131a]/30 bg-white px-4 py-3 text-sm font-medium text-[#10131a] placeholder-[#10131a]/35 transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-white">Email</label>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       required
                       autocomplete="email"
                       placeholder="Contoh: email@gmail.com"
                       class="mt-2 w-full rounded-xl border border-[#10131a]/30 bg-white px-4 py-3 text-sm font-medium text-[#10131a] placeholder-[#10131a]/35 transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-white">Nomor HP / WhatsApp <span class="font-normal text-white/45">(opsional)</span></label>
                <input id="phone"
                       name="phone"
                       type="tel"
                       value="{{ old('phone') }}"
                       autocomplete="tel"
                       placeholder="Contoh: 0812xxxxxxx"
                       class="mt-2 w-full rounded-xl border border-[#10131a]/30 bg-white px-4 py-3 text-sm font-medium text-[#10131a] placeholder-[#10131a]/35 transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
                <p class="mt-1 text-xs text-white/45">Dipakai untuk pemberitahuan status booking kamu.</p>
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-white">Password</label>
                <div class="relative mt-2">
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl border border-[#10131a]/30 bg-white py-3 pl-4 pr-16 text-sm font-medium text-[#10131a] placeholder-[#10131a]/35 transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
                    <button type="button"
                            id="toggle-password"
                            class="absolute inset-y-0 right-4 text-xs font-semibold text-pink-300 transition hover:text-pink-200">
                        Lihat
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-white">Konfirmasi Password</label>
                <div class="relative mt-2">
                    <input id="password_confirmation"
                           name="password_confirmation"
                           type="password"
                           required
                           autocomplete="new-password"
                           placeholder="Ulangi password"
                           class="w-full rounded-xl border border-[#10131a]/30 bg-white py-3 pl-4 pr-16 text-sm font-medium text-[#10131a] placeholder-[#10131a]/35 transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
                    <button type="button"
                            id="toggle-password-confirm"
                            class="absolute inset-y-0 right-4 text-xs font-semibold text-pink-300 transition hover:text-pink-200">
                        Lihat
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="mt-2 flex w-full items-center justify-center gap-2.5 rounded-xl bg-pink-600 px-5 py-3.5 text-base font-bold text-white transition hover:-translate-y-0.5 hover:bg-pink-500 active:scale-[0.99]">
                Daftar Sekarang
            </button>

            {{-- Daftar / login dengan Google (tepat di bawah tombol Daftar) --}}
            <a href="{{ Route::has('auth.google') ? route('auth.google') : url('/auth/google') }}"
               class="flex w-full items-center justify-center gap-3 rounded-xl border border-[#10131a]/30 bg-white px-5 py-3.5 text-base font-bold text-[#10131a] transition hover:-translate-y-0.5 hover:bg-gray-100 active:scale-[0.99]">
                <svg class="h-5 w-5" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                Masuk dengan Google
            </a>
        </form>

        <p class="mt-6 text-center text-xs text-white/60">
            Sudah punya akun?
            <a href="{{ Route::has('login') ? route('login') : url('/login') }}"
               data-goto
               class="font-semibold text-pink-300 hover:underline">
                Masuk di sini
            </a>
        </p>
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

        document.querySelectorAll('[data-goto]').forEach((link) => {
            link.addEventListener('click', (e) => {
                if (typeof showLoader !== 'function') return;
                e.preventDefault();
                showLoader('MEMUAT...');
                setTimeout(() => {
                    window.location.href = link.href;
                }, 400);
            });
        });
    })();
</script>
@endpush