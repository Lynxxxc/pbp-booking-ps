<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Save Point PlayStation')</title>
    <meta name="description" content="Save Point PlayStation — rental PS4 & PS5 per jam dengan booking online dan pembayaran QRIS.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') . '?v=2' }}">

    <script>
        // Terapkan tema tersimpan sebelum halaman digambar (biar tidak kedip).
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

        /* ===== Lapisan penyesuaian gaya tiffin untuk view-view lama ===== */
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

        /* ===== Navbar floating pill ===== */
        #site-header { display: flex; justify-content: center; }
        #nav-pill {
            width: 100%; max-width: 80rem; gap: .5rem; will-change: width;
            transition:
                width .45s cubic-bezier(.2,.8,.2,1),
                max-width .45s cubic-bezier(.2,.8,.2,1),
                padding .45s cubic-bezier(.2,.8,.2,1),
                gap .45s cubic-bezier(.2,.8,.2,1),
                background-color .55s ease,
                box-shadow .55s ease;
        }
        #nav-logo { transition: gap .45s cubic-bezier(.2,.8,.2,1); }
        #nav-chip { transition: transform .45s cubic-bezier(.2,.8,.2,1); }
        #nav-brand-wrap {
            overflow: hidden; max-width: 17rem; opacity: 1;
            transition: max-width .45s cubic-bezier(.2,.8,.2,1), opacity .2s ease;
        }
        #nav-links-wrap {
            margin-left: auto;
            overflow: hidden; max-width: 36rem; max-height: 4rem; opacity: 1;
            padding: .25rem .5rem .375rem .25rem;
            transition: max-width .45s cubic-bezier(.2,.8,.2,1), max-height .45s cubic-bezier(.2,.8,.2,1),
                        opacity .2s ease, padding .45s cubic-bezier(.2,.8,.2,1);
        }
        #nav-action-wrap {
            overflow: hidden; max-width: 9rem; max-height: 4rem; opacity: 1;
            padding: .125rem .5rem .375rem .125rem;
            transition: max-width .45s cubic-bezier(.2,.8,.2,1), max-height .45s cubic-bezier(.2,.8,.2,1), opacity .2s ease;
        }
        /* Mode kecil: pill menjadi lingkaran berisi logo */
        #site-header.is-compact #nav-pill {
            width: 3.5rem; max-width: 3.5rem; gap: 0;
            padding: .375rem; justify-content: center; cursor: pointer;
            background-color: rgba(11, 46, 166, 0.9);
            box-shadow: 0 6px 22px rgba(0, 0, 0, 0.3);
        }
        #site-header.is-compact #nav-logo { gap: 0; padding-left: 0; }
        #site-header.is-compact #nav-chip { transform: scale(.9); }
        #site-header.is-compact #nav-brand-wrap { max-width: 0; opacity: 0; }
        #site-header.is-compact #nav-pill { row-gap: 0; }
        #site-header.is-compact #nav-links-wrap {
            max-width: 0; max-height: 0; opacity: 0; padding: 0; margin: 0; pointer-events: none;
        }
        #site-header.is-compact #nav-action-wrap {
            max-width: 0; max-height: 0; opacity: 0; padding: 0; margin: 0; pointer-events: none;
        }
        /* ===== Tab bar bawah khusus HP: navigasi ikon ala aplikasi ===== */
        #mobile-tabbar { display: none; }
        #mobile-tabbar .tab-item { color: #10131a; }
        #mobile-tabbar .tab-active { background: #ffd21f; }

        /* ===== Navbar di HP: brand tampil "Save Point" saja (PlayStation
           sembunyi), tombol diperbesar dari .6rem ke .75rem, chip ukuran
           penuh. Daftar link pindah ke tab bar bawah (ikon + label ala
           aplikasi) karena brand + 3 link + tombol Keluar tidak muat satu
           baris di lebar HP — link selalu terpotong. ===== */
        @media (max-width: 639px) {
            #nav-brand-wrap { max-width: 10rem; opacity: 1; }
            #nav-brand-ps { display: none; }
            #nav-brand-wrap > span { font-size: .875rem; }
            #nav-pill { flex-wrap: nowrap; justify-content: space-between; gap: .25rem; padding: .25rem; }
            #nav-logo { gap: .375rem; padding-left: .25rem; flex-shrink: 0; }
            #nav-links-wrap { display: none; }
            #mobile-tabbar { display: block; }
            main { padding-bottom: 6.25rem; }
            #nav-action-wrap { flex-shrink: 0; max-width: 7rem; padding: .125rem .25rem .25rem .125rem; }
            #nav-action-wrap .btn-hard { padding: .375rem .875rem; font-size: .75rem; }
            #site-header.is-compact #nav-pill { width: 3.5rem; max-width: 3.5rem; padding: .375rem; }
            #site-header.is-compact #nav-chip { width: 2.5rem; height: 2.5rem; font-size: 1.125rem; }
            #site-header.is-compact #nav-links-wrap { flex: 0 0 auto; }
        }
            input::-ms-reveal, input::-ms-clear { display: none; }
        .custom-select { position: relative; }
        .custom-select-btn { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: .5rem; text-align: left; cursor: pointer; }
        .custom-select-list { position: absolute; left: 0; right: 0; top: calc(100% + 6px); z-index: 60; background: #fff; border: 2px solid #10131a; border-radius: 14px; box-shadow: 4px 4px 0 #10131a; padding: 6px; max-height: 240px; overflow-y: auto; display: none; }
        .custom-select.open .custom-select-list { display: block; }
        .custom-select-item { display: block; width: 100%; text-align: left; padding: 8px 12px; border-radius: 9px; font-size: 14px; font-weight: 600; color: #10131a; background: none; border: none; cursor: pointer; }
        .custom-select-item:hover { background: rgba(11,46,166,.08); }
        .custom-select-item.selected { background: #ffd21f; }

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

    {{-- Dekorasi latar --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <svg class="absolute -right-16 top-24 h-72 w-72 opacity-[0.07]" viewBox="0 0 100 100" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linejoin="round"><polygon points="50,8 92,86 8,86"/></svg>
        <svg class="absolute -left-20 bottom-24 h-80 w-80 opacity-[0.06]" viewBox="0 0 100 100" fill="none" stroke="#ffffff" stroke-width="2.5"><circle cx="50" cy="50" r="40"/></svg>
        <svg class="absolute -right-10 bottom-40 hidden h-52 w-52 opacity-[0.05] lg:block" viewBox="0 0 100 100" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round"><path d="M22 22 L78 78 M78 22 L22 78"/></svg>
        <svg class="absolute left-[38%] top-1/2 hidden h-40 w-40 opacity-[0.04] xl:block" viewBox="0 0 100 100" fill="none" stroke="#ffffff" stroke-width="2.5"><rect x="12" y="12" width="76" height="76"/></svg>
    </div>

    {{-- NAVBAR — floating pill. --}}
    <header id="site-header" class="fixed inset-x-0 top-0 z-40 px-4 pt-4 sm:px-6">
        <div id="nav-pill" class="flex items-center justify-between gap-2 rounded-full border-2 border-white/25 bg-[#0b2ea6]/60 py-1.5 pl-2 pr-2 shadow-[0_10px_30px_rgba(0,0,0,0.25)] backdrop-blur-md">
            <a id="nav-logo" href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 pl-1">
                <span id="nav-chip" class="chip flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#ffd21f] text-lg font-black text-[#10131a]"><svg viewBox="0 0 64 64" style="width:26px;height:26px" aria-hidden="true"><path d="M20 22h24c6 0 10 4 12 12l1.5 7c.6 3-1.8 5.5-4.7 4.8-2-.5-3.6-1.8-4.9-3.6L45 38H19l-2.9 4.2c-1.3 1.8-2.9 3.1-4.9 3.6C8.3 46.5 5.9 44 6.5 41L8 34c2-8 6-12 12-12z" fill="#10131a"/><path d="M19 28v8M15 32h8" stroke="#ffd21f" stroke-width="3" stroke-linecap="round"/><circle cx="44" cy="29" r="2.4" fill="#ffd21f"/><circle cx="49" cy="34" r="2.4" fill="#ffd21f"/><circle cx="39" cy="34" r="2.4" fill="#ffd21f"/><circle cx="44" cy="39" r="2.4" fill="#ffd21f"/></svg></span>
                <span id="nav-brand-wrap">
                    <span class="block whitespace-nowrap font-display text-lg font-extrabold uppercase leading-none tracking-tight text-white sm:text-xl">
                        Save Point <span id="nav-brand-ps" class="text-[#ffd21f]">PlayStation</span>
                    </span>
                </span>
            </a>

            <div id="nav-links-wrap" class="flex min-w-0 items-center">
                <nav class="flex min-w-0 items-center">
                    <ul class="flex items-center gap-1 overflow-x-auto whitespace-nowrap text-sm font-semibold" style="scrollbar-width:none">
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
                </nav>
            </div>

            <div id="nav-action-wrap" class="flex shrink-0 items-center">
                @auth
                    <form method="POST" action="{{ route('logout') }}" data-loading="SAMPAI JUMPA..." class="inline">
                        @csrf
                        <button type="submit" class="btn-hard rounded-full bg-[#ff4b2e] px-5 py-2.5 font-display text-sm font-extrabold uppercase tracking-wide text-white">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('register') }}" data-goto class="btn-hard rounded-full bg-[#ff4b2e] px-5 py-2.5 font-display text-sm font-extrabold uppercase tracking-wide text-white">Daftar</a>
                @endauth
            </div>
        </div>

    </header>

    <main class="relative z-10 flex-1 pt-24 sm:pt-32">
        @yield('content')
    </main>

    {{-- Tab bar bawah khusus HP: navigasi ikon + label ala aplikasi --}}
    <nav id="mobile-tabbar" class="fixed inset-x-0 bottom-0 z-40 px-3" style="padding-bottom: calc(.75rem + env(safe-area-inset-bottom));">
        <div class="mx-auto flex max-w-md items-stretch gap-1 rounded-full border-2 border-[#10131a] bg-white p-1.5 shadow-[5px_5px_0_rgba(16,19,26,0.9)]">
            <a href="{{ route('home') }}" data-goto
               class="tab-item {{ request()->routeIs('home', 'landing') ? 'tab-active' : '' }} flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-2 py-1.5">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                </svg>
                <span class="text-[10px] font-bold leading-none">Beranda</span>
            </a>
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('dashboard.admin') }}"
                       class="tab-item {{ request()->routeIs('dashboard.*') ? 'tab-active' : '' }} flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-2 py-1.5">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        <span class="text-[10px] font-bold leading-none">Dashboard</span>
                    </a>
                    <a href="{{ route('pegawai.booking') }}"
                       class="tab-item {{ request()->routeIs('pegawai.booking') ? 'tab-active' : '' }} flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-2 py-1.5">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 4.5H7.5A1.5 1.5 0 006 6v13.5A1.5 1.5 0 007.5 21h9A1.5 1.5 0 0018 19.5V6a1.5 1.5 0 00-1.5-1.5H15m-6 0a3 3 0 016 0m-6 0a3 3 0 003 3 3 3 0 003-3m-9.75 6.75h7.5M9.75 15h4.5" />
                        </svg>
                        <span class="text-[10px] font-bold leading-none">Kelola</span>
                    </a>
                @elseif (auth()->user()->role === 'pegawai')
                    <a href="{{ route('dashboard.pegawai') }}"
                       class="tab-item {{ request()->routeIs('dashboard.*') ? 'tab-active' : '' }} flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-2 py-1.5">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        <span class="text-[10px] font-bold leading-none">Dashboard</span>
                    </a>
                    <a href="{{ route('pegawai.booking') }}"
                       class="tab-item {{ request()->routeIs('pegawai.booking') ? 'tab-active' : '' }} flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-2 py-1.5">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 4.5H7.5A1.5 1.5 0 006 6v13.5A1.5 1.5 0 007.5 21h9A1.5 1.5 0 0018 19.5V6a1.5 1.5 0 00-1.5-1.5H15m-6 0a3 3 0 016 0m-6 0a3 3 0 003 3 3 3 0 003-3m-9.75 6.75h7.5M9.75 15h4.5" />
                        </svg>
                        <span class="text-[10px] font-bold leading-none">Kelola</span>
                    </a>
                @else
                    <a href="{{ route('dashboard.pengguna') }}"
                       class="tab-item {{ request()->routeIs('dashboard.*') ? 'tab-active' : '' }} flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-2 py-1.5">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        <span class="text-[10px] font-bold leading-none">Dashboard</span>
                    </a>
                    <a href="{{ route('booking.saya') }}"
                       class="tab-item {{ request()->routeIs('booking.*') ? 'tab-active' : '' }} flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-2 py-1.5">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z" />
                        </svg>
                        <span class="text-[10px] font-bold leading-none">Booking</span>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" data-goto
                   class="tab-item {{ request()->routeIs('login', 'register') ? 'tab-active' : '' }} flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-2 py-1.5">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span class="text-[10px] font-bold leading-none">Masuk</span>
                </a>
            @endauth
        </div>
    </nav>


    <script>
        const loader = document.getElementById('loader');
        const loaderText = document.getElementById('loader-text');
        // Splash loader hanya tampil di kunjungan pertama per sesi.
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

        // Navigasi dengan loader (link ber-atribut data-goto).
        document.querySelectorAll('[data-goto]').forEach((a) => {
            a.addEventListener('click', (e) => {
                e.preventDefault();
                showLoader('MEMUAT...');
                setTimeout(() => (window.location.href = a.href), splashSeen ? 0 : 600);
            });
        });

        // ===== Navbar floating pill =====
        (function () {
            var siteHeader = document.getElementById('site-header');
            var navPill = document.getElementById('nav-pill');
            var navLogo = document.getElementById('nav-logo');
            if (!siteHeader) return;

            var isCompact = function () { return siteHeader.classList.contains('is-compact'); };
            var setCompact = function (on) {
                if (isCompact() !== on) siteHeader.classList.toggle('is-compact', on);
            };

            // Saat kecil, klik logo hanya melebarkan pill. Saat lebar, klik logo pindah ke beranda.
            navLogo.addEventListener('click', function (e) {
                e.preventDefault();
                if (isCompact()) { setCompact(false); return; }
                showLoader('MEMUAT...');
                setTimeout(function () { window.location.href = navLogo.href; }, splashSeen ? 0 : 600);
            });

            // Klik di mana pun pada pill yang kecil akan melebarkannya.
            navPill.addEventListener('click', function () {
                if (isCompact()) setCompact(false);
            });

            // Turun: mengecil seketika. Naik: melebar setelah ±30px.
            var getY = function () {
                return window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
            };
            var lastY = getY();
            var acc = 0;
            var ticking = false;

            function update() {
                ticking = false;
                var y = getY();
                var d = y - lastY;
                lastY = y;

                if (y <= 80) { acc = 0; setCompact(false); return; }
                if (d === 0) return;

                // Turun: langsung mengecil tanpa menunggu jarak tertentu.
                if (d > 0) {
                    acc = 0;
                    setCompact(true);
                    return;
                }

                // Naik: melebar setelah naik cukup jauh, agar gerakan kecil tidak bikin berkedip.
                acc += d;
                if (acc < -30) { setCompact(false); acc = 0; }
            }

            window.addEventListener('scroll', function () {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(update);
                }
            }, { passive: true });

            update();
        })();

        // Form submit: status proses tampil di tombolnya saja, bukan overlay layar penuh.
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

    <script>
    (function () {
        document.querySelectorAll('select').forEach(function (sel) {
            if (sel.dataset.customSelect) return;
            sel.dataset.customSelect = '1';
            var wrap = document.createElement('div');
            wrap.className = 'custom-select';
            sel.parentNode.insertBefore(wrap, sel);
            wrap.appendChild(sel);
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'custom-select-btn ' + sel.className;
            var label = document.createElement('span');
            var arrow = document.createElement('span');
            arrow.textContent = '▾';
            btn.appendChild(label); btn.appendChild(arrow);
            var list = document.createElement('div');
            list.className = 'custom-select-list';
            function sync() {
                var opt = sel.options[sel.selectedIndex];
                label.textContent = opt ? opt.textContent.trim() : '';
                list.querySelectorAll('.custom-select-item').forEach(function (it, i) {
                    it.classList.toggle('selected', i === sel.selectedIndex);
                });
            }
            Array.prototype.forEach.call(sel.options, function (opt, i) {
                var item = document.createElement('button');
                item.type = 'button';
                item.className = 'custom-select-item';
                item.textContent = opt.textContent.trim();
                item.addEventListener('click', function () {
                    sel.selectedIndex = i;
                    sel.dispatchEvent(new Event('change', { bubbles: true }));
                    wrap.classList.remove('open');
                    sync();
                });
                list.appendChild(item);
            });
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                document.querySelectorAll('.custom-select.open').forEach(function (w) { if (w !== wrap) w.classList.remove('open'); });
                wrap.classList.toggle('open');
            });
            document.addEventListener('click', function () { wrap.classList.remove('open'); });
            sel.style.display = 'none';
            wrap.appendChild(btn);
            wrap.appendChild(list);
            sel.addEventListener('change', sync);
            sync();
        });
    })();
    </script>
</body>
</html>