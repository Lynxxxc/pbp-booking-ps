@extends('layouts.app')

@section('title', 'Verifikasi Email - Save Point PlayStation')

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
            <p class="mt-4 text-base font-bold text-white">Verifikasi Email</p>
            <p class="mt-2 text-sm text-white/75">
                Kami sudah mengirim kode OTP 6 digit ke
                <span class="font-semibold text-white">{{ $email }}</span>.
                Masukkan kodenya di bawah ini — kode berlaku 10 menit.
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
              action="{{ route('otp.verify') }}"
              class="mt-6"
              data-loading="MEMVERIFIKASI...">
            @csrf

            <input type="hidden" name="otp" id="otp-value">

            <div class="flex justify-between gap-2" id="otp-boxes">
                @for ($i = 0; $i < 6; $i++)
                    <input type="text"
                           inputmode="numeric"
                           autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                           maxlength="1"
                           class="otp-box h-14 w-full rounded-xl border border-[#10131a]/30 bg-white text-center text-2xl font-bold text-[#10131a] transition focus:border-[#0b2ea6] focus:outline-none focus:ring-2 focus:ring-[#0b2ea6]/25">
                @endfor
            </div>

            <button type="submit"
                    class="mt-6 w-full rounded-xl bg-pink-500 px-5 py-3.5 text-base font-bold text-white transition hover:-translate-y-0.5 hover:bg-pink-400 active:scale-[0.99]">
                Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('otp.resend') }}" class="mt-4 text-center">
            @csrf
            <p class="text-sm text-white/75">
                Belum menerima kode?
                <button type="submit" class="font-semibold text-pink-300 underline transition hover:text-pink-200">
                    Kirim ulang kode
                </button>
            </p>
        </form>
    </div>
</section>

<script>
    (function () {
        var boxes = Array.prototype.slice.call(document.querySelectorAll('.otp-box'));
        var hidden = document.getElementById('otp-value');
        var form = hidden.form;

        function sync() {
            hidden.value = boxes.map(function (b) { return b.value; }).join('');
        }

        boxes.forEach(function (box, idx) {
            box.addEventListener('input', function () {
                box.value = box.value.replace(/\D/g, '').slice(-1);
                sync();
                if (box.value && idx < boxes.length - 1) {
                    boxes[idx + 1].focus();
                }
            });

            box.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && !box.value && idx > 0) {
                    boxes[idx - 1].focus();
                }
            });

            box.addEventListener('paste', function (e) {
                e.preventDefault();
                var text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                text.split('').forEach(function (ch, i) {
                    if (boxes[i]) boxes[i].value = ch;
                });
                sync();
                var next = Math.min(text.length, boxes.length - 1);
                boxes[next].focus();
            });
        });

        form.addEventListener('submit', sync);

        if (boxes.length) boxes[0].focus();
    })();
</script>
@endsection
