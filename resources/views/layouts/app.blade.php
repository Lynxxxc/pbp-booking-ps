<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Save Point PlayStation')</title>

    <script>
        // Terapkan tema tersimpan sebelum halaman digambar (biar tidak kedip).
        // Tema lama hanya tersisa sebagai atribut; gaya visual kini tetap (tiffin).
        try {
            var savedTheme = localStorage.getItem('afrian-jmk48-theme');
            if (savedTheme) document.documentElement.setAttribute('data-theme', savedTheme);
        } catch (e) {}
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Caveat:wght@700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root { --font-display: 'Bricolage Grotesque', 'Inter', ui-sans-serif, system-ui, sans-serif; }
        body {
            background-color: #0b2ea6;
            background-image:
                linear-gradient(rgba(255,255,255,0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.07) 1px, transparent 1px);
            background-size: 46px 46px;
        }
        .mat-grid {
            background-image:
                linear-gradient(rgba(255,255,255,0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.07) 1px, transparent 1px);
            background-size: 46px 46px;
        }
        .sticker {
            background: #ffffff;
            border: 3px solid #10131a;
            box-shadow: 7px 7px 0 #10131a;
        }
        .chip {
            border: 2.5px solid #10131a;
            box-shadow: 4px 4px 0 #10131a;
        }
        .btn-hard {
            border: 3px solid #10131a;
            box-shadow: 5px 5px 0 #10131a;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .btn-hard:hover { transform: translate(-1px, -1px); box-shadow: 6px 6px 0 #10131a; }
        .btn-hard:active { transform: translate(3px, 3px); box-shadow: 2px 2px 0 #10131a; }

        /* ===== Lapisan penyesuaian gaya tiffin untuk view-view lama =====
           Tombol utama pink menjadi stiker kuning; aksen pink di atas alas biru
           menjadi kuning; di dalam kartu stiker (putih), teks terang menjadi
           tinta gelap dan aksen pink menjadi biru. */
        .text-pink-300, .text-pink-400 { color: #ffd21f; }
        .bg-pink-600 {
            background-color: #ffd21f !important; color: #10131a !important;
            border: 3px solid #10131a !important; box-shadow: 4px 4px 0 #10131a !important;
        }
        .hover\:bg-pink-500:hover { background-color: #ffdf4d !important; }
        .bg-pink-500 {
            background-color: #ff4b2e !important; color: #ffffff !important;
            border: 3px solid #10131a !important; box-shadow: 4px 4px 0 #10131a !important;
        }
        .hover\:bg-pink-400:hover { background-color: #ff6a4d !important; }
        .bg-sky-500 {
            background-color: #54c8ff !important; color: #10131a !important;
            border: 3px solid #10131a !important; box-shadow: 4px 4px 0 #10131a !important;
        }
        .hover\:bg-sky-400:hover { background-color: #7cd6ff !important; }
        .bg-emerald-500 {
            background-color: #5ce8b5 !important; color: #10131a !important;
            border: 3px solid #10131a !important; box-shadow: 4px 4px 0 #10131a !important;
        }
        .hover\:bg-emerald-400:hover { background-color: #84efc6 !important; }
        .sticker .text-white, .sticker .text-white\/90 { color: #10131a !important; }
        .sticker .text-white\/80, .sticker .text-white\/75, .sticker .text-white\/70,
        .sticker .text-white\/60, .sticker .text-white\/50, .sticker .text-white\/45,
        .sticker .text-white\/40, .sticker .text-slate-400, .sticker .text-slate-500 { color: rgba(16,19,26,0.62) !important; }
        .sticker .text-pink-200, .sticker .text-pink-300, .sticker .text-pink-400 { color: #0b2ea6 !important; }
        .sticker .border-white\/10, .sticker .border-white\/15, .sticker .border-white\/20 { border-color: rgba(16,19,26,0.16) !important; }
        .sticker .bg-white\/5, .sticker .bg-white\/10 { background-color: rgba(16,19,26,0.05) !important; }
        .sticker .bg-pink-500\/15, .sticker .bg-pink-500\/10 { background-color: rgba(11,46,166,0.10) !important; }
        .sticker .text-emerald-300, .sticker .text-emerald-400 { color: #0a7a3d !important; }
        .sticker .text-rose-300, .sticker .text-rose-400, .sticker .text-red-300 { color: #b3261e !important; }
        .sticker .text-amber-200, .sticker .text-amber-300, .sticker .text-amber-400 { color: #8a5a00 !important; }
        .sticker .text-sky-300, .sticker .text-sky-400 { color: #0b5e86 !important; }
        .sticker .text-slate-100, .sticker .text-slate-200 { color: #10131a !important; }
        .sticker .text-slate-300 { color: rgba(16,19,26,0.75) !important; }
        .sticker .text-pink-100\/85 { color: #0b2ea6 !important; }
        .sticker .text-white\/55 { color: rgba(16,19,26,0.62) !important; }
        .sticker .border-slate-600, .sticker .border-slate-500 { border-color: rgba(16,19,26,0.35) !important; }
        .sticker input, .sticker select, .sticker textarea { color: #10131a; }
    </style>
</head>
<body class="flex min-h-screen flex-col overflow-x-hidden font-sans text-white antialiased">

    <div id="loader" class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-[#0b2ea6] transition-opacity duration-500">
        <div class="relative h-24 w-24">
            <div class="absolute inset-0 rounded-full border-4 border-white/20"></div>
            <div class="absolute inset-0 animate-spin rounded-full border-4 border-transparent border-t-[#ffd21f] border-r-[#ff4b2e]"></div>
            <div class="absolute inset-0 flex items-center justify-center text-3xl animate-floaty">🎮</div>
        </div>
        <p id="loader-text" class="mt-6 font-display text-xl font-bold tracking-[0.3em] text-white">MEMUAT...</p>
        <div class="mt-4 flex gap-2">
            <span class="h-3 w-3 rounded-full bg-[#ffd21f] animate-bounceDot [animation-delay:-0.32s]"></span>
            <span class="h-3 w-3 rounded-full bg-[#ffd21f] animate-bounceDot [animation-delay:-0.16s]"></span>
            <span class="h-3 w-3 rounded-full bg-[#ffd21f] animate-bounceDot"></span>
        </div>
    </div>

    {{-- Popup konfirmasi kustom — kartu stiker putih --}}
    <div id="confirm-modal" class="fixed inset-0 z-[110] hidden bg-black/60 opacity-0 transition-opacity duration-200">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="sticker w-full max-w-sm rounded-3xl p-6 text-[#10131a]">
                <p class="font-display text-lg font-extrabold uppercase tracking-wide">Konfirmasi</p>
                <p id="confirm-text" class="mt-3 text-sm font-medium leading-relaxed text-[#10131a]/70"></p>
                <div class="mt-6 flex gap-3">
                    <button id="confirm-no" type="button" class="btn-hard flex-1 rounded-full bg-white px-4 py-2.5 text-sm font-extrabold text-[#10131a]">Batal</button>
                    <button id="confirm-yes" type="button" class="btn-hard flex-1 rounded-full bg-[#ff4b2e] px-4 py-2.5 text-sm font-extrabold text-white">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Dekorasi latar: simbol PlayStation raksasa samar di tepi-tepi halaman --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <svg class="absolute -right-16 top-24 h-72 w-72 opacity-[0.07]" viewBox="0 0 100 100" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linejoin="round"><polygon points="50,8 92,86 8,86"/></svg>
        <svg class="absolute -left-20 bottom-24 h-80 w-80 opacity-[0.06]" viewBox="0 0 100 100" fill="none" stroke="#ffffff" stroke-width="2.5"><circle cx="50" cy="50" r="40"/></svg>
        <svg class="absolute -right-10 bottom-40 hidden h-52 w-52 opacity-[0.05] lg:block" viewBox="0 0 100 100" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round"><path d="M22 22 L78 78 M78 22 L22 78"/></svg>
        <svg class="absolute left-[38%] top-1/2 hidden h-40 w-40 opacity-[0.04] xl:block" viewBox="0 0 100 100" fill="none" stroke="#ffffff" stroke-width="2.5"><rect x="12" y="12" width="76" height="76"/></svg>
    </div>

    {{-- NAVBAR — pola tiffin: logo berbintang + pil menu transparan + tombol merah. --}}
    <header class="fixed inset-x-0 top-0 z-40 px-4 pt-4 sm:px-6">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3">
            <a href="{{ route('home') }}" data-goto class="flex items-center gap-2.5">
                <span class="chip flex h-10 w-10 items-center justify-center rounded-full bg-[#ffd21f] text-lg font-black text-[#10131a]">✦</span>
                <span class="font-display text-lg font-extrabold uppercase leading-none tracking-tight text-white sm:text-xl">
                    Save Point <span class="text-[#ffd21f]">PlayStation</span>
                </span>
            </a>
            <nav class="flex items-center gap-2 sm:gap-3">
                <ul class="flex items-center gap-1 overflow-x-auto whitespace-nowrap rounded-full border border-white/25 bg-white/10 p-1.5 text-sm font-semibold backdrop-blur" style="scrollbar-width:none">
                    <li><a href="{{ route('home') }}" data-goto class="block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Beranda</a></li>
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <li><a href="{{ route('dashboard.admin') }}" class="block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Dashboard</a></li>
                            <li><a href="{{ route('pegawai.booking') }}" class="block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Kelola Booking</a></li>
                        @elseif (auth()->user()->role === 'pegawai')
                            <li><a href="{{ route('dashboard.pegawai') }}" class="block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Dashboard</a></li>
                            <li><a href="{{ route('pegawai.booking') }}" class="block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Kelola Booking</a></li>
                        @else
                            <li><a href="{{ route('dashboard.pengguna') }}" class="block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Dashboard</a></li>
                            <li><a href="{{ route('booking.saya') }}" class="block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Booking Saya</a></li>
                        @endif
                    @else
                        <li><a href="{{ route('login') }}" data-goto class="block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Masuk</a></li>
                    @endauth
                </ul>
                @auth
                    <form method="POST" action="{{ route('logout') }}" data-loading="SAMPAI JUMPA..." class="inline">
                        @csrf
                        <button type="submit" class="btn-hard rounded-full bg-[#ff4b2e] px-5 py-2.5 font-display text-sm font-extrabold uppercase tracking-wide text-white">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('register') }}" data-goto class="btn-hard hidden rounded-full bg-[#ff4b2e] px-5 py-2.5 font-display text-sm font-extrabold uppercase tracking-wide text-white sm:block">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="relative z-10 flex-1 pt-28 sm:pt-32">
        @yield('content')
    </main>

    <footer class="relative z-10 border-t-2 border-white/15 py-6 text-center text-sm font-medium text-white/55">
        © 2026 Save Point PlayStation — Rental PS4 &amp; PS5 per jam.
    </footer>

    <script>

        const loader = document.getElementById('loader');
        const loaderText = document.getElementById('loader-text');
        // Splash loader hanya tampil di kunjungan pertama per sesi; kunjungan
        // berikutnya (termasuk auto-refresh) langsung tampil tanpa loader.
        const splashSeen = sessionStorage.getItem('spp-splash') === '1';
        if (splashSeen) loader.classList.add('hidden');
        const hideLoader = () => {
            loader.classList.add('opacity-0', 'pointer-events-none');
            setTimeout(() => loader.classList.add('hidden'), 500);
        };
        const showLoader = (t = 'MEMUAT...') => {
            if (splashSeen) return;
            loaderText.textContent = t;
            loader.classList.remove('hidden');
            requestAnimationFrame(() => loader.classList.remove('opacity-0', 'pointer-events-none'));
        };
        window.showLoader = showLoader;
        const t0 = performance.now();
        window.addEventListener('load', () => {
            if (splashSeen) return;
            setTimeout(() => { hideLoader(); sessionStorage.setItem('spp-splash', '1'); }, Math.max(0, 700 - (performance.now() - t0)));
        });
        window.addEventListener('pageshow', (e) => { if (e.persisted) hideLoader(); });

        document.querySelectorAll('[data-goto]').forEach((a) => {
            a.addEventListener('click', (e) => {
                e.preventDefault();
                showLoader('MEMUAT...');
                setTimeout(() => (window.location.href = a.href), splashSeen ? 0 : 600);
            });
        });
        // Submit form: status proses tampil di tombolnya saja, bukan overlay layar penuh.
        document.querySelectorAll('form[data-loading]').forEach((f) => {
            f.addEventListener('submit', () => {
                if (f.hasAttribute('data-confirm') && f.dataset.confirmed !== '1') return;
                const btn = f.querySelector('button[type="submit"], input[type="submit"]');
                if (!btn || btn.disabled) return;
                btn.disabled = true;
                btn.innerHTML = '<span class="mr-2 inline-block h-3.5 w-3.5 animate-spin rounded-full border-2 border-white/40 border-t-white align-[-2px]"></span>' + (f.getAttribute('data-loading') || 'MEMUAT...');
            });
        });

        // Popup konfirmasi kustom untuk form ber-atribut data-confirm.
        const confirmModal = document.getElementById('confirm-modal');
        const confirmText = document.getElementById('confirm-text');
        let confirmTarget = null;
        const openConfirm = (msg) => {
            confirmText.textContent = msg;
            confirmModal.classList.remove('hidden');
            requestAnimationFrame(() => confirmModal.classList.remove('opacity-0'));
        };
        const closeConfirm = () => {
            confirmModal.classList.add('opacity-0');
            setTimeout(() => confirmModal.classList.add('hidden'), 200);
            confirmTarget = null;
        };
        document.querySelectorAll('form[data-confirm]').forEach((f) => {
            f.addEventListener('submit', (e) => {
                if (f.dataset.confirmed === '1') return;
                e.preventDefault();
                confirmTarget = f;
                openConfirm(f.getAttribute('data-confirm'));
            });
        });
        document.getElementById('confirm-yes').addEventListener('click', () => {
            if (!confirmTarget) return;
            const f = confirmTarget;
            f.dataset.confirmed = '1';
            closeConfirm();
            f.requestSubmit();
        });
        document.getElementById('confirm-no').addEventListener('click', closeConfirm);
        confirmModal.addEventListener('click', (e) => { if (e.target === confirmModal) closeConfirm(); });
    </script>
    @stack('scripts')
</body>
</html>
