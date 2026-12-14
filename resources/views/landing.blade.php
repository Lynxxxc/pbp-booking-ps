<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Save Point PlayStation - Rental PS4 &amp; PS5</title>
  <meta name="description" content="Save Point PlayStation — rental PS4 & PS5 per jam dengan booking online, pembayaran QRIS dan e-wallet, ruang reguler dan VIP room. Booking sekarang, datang, langsung main.">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://savepointplaystation.my.id/">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Save Point PlayStation">
  <meta property="og:title" content="Save Point PlayStation - Rental PS4 & PS5">
  <meta property="og:description" content="Rental PS4 & PS5 per jam, booking online, bayar QRIS. Ruang reguler dan VIP room, siap main tanpa ribet.">
  <meta property="og:url" content="https://savepointplaystation.my.id/">
  <meta property="og:image" content="https://savepointplaystation.my.id/images/rooms/gambar%20vip%20room.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') . '?v=2' }}">

  <script>
    // Terapkan tema tersimpan sebelum halaman digambar (biar tidak kedip).
    // Tema hanya memengaruhi halaman dalam; landing ini bergaya tetap (tiffin).
    try {
      var savedTheme = localStorage.getItem('afrian-jmk48-theme');
      if (savedTheme) document.documentElement.setAttribute('data-theme', savedTheme);
    } catch (e) {}
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Caveat:wght@700&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet" />

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    :root { --font-display: 'Bricolage Grotesque', 'Inter', ui-sans-serif, system-ui, sans-serif; }
    body { background-color: #0b2ea6; }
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
    @keyframes floaty2 {
      0%, 100% { transform: translateY(0) rotate(var(--r, 0deg)); }
      50% { transform: translateY(-9px) rotate(var(--r, 0deg)); }
    }
    .floaty { animation: floaty2 5s ease-in-out infinite; }
    @keyframes spinSlow { to { transform: rotate(360deg); } }
    .orbit-ring { animation: spinSlow 48s linear infinite; }
    .orbit-item { animation: spinSlow 48s linear infinite reverse; }
    .font-script { font-family: 'Caveat', cursive; }
    .font-receipt { font-family: 'JetBrains Mono', monospace; }

    /* Chatbot */
    @keyframes botBob {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-3px); }
    }
    #chatbotToggle:not(.is-open) #chatbotRobot { animation: botBob 2.4s ease-in-out infinite; }
    #chatbotMessages { scrollbar-width: thin; }

    /* ===== Tab bar bawah khusus HP: navigasi ikon ala aplikasi (sama seperti layout app) ===== */
    #mobile-tabbar { display: none; }
    #mobile-tabbar .tab-item { color: #10131a; min-height: 48px; }
    #mobile-tabbar .tab-active { background: #ffd21f; }
  
    /* ===== Navbar floating pill ===== */
    #site-header { display: flex; justify-content: center; }
    #nav-pill {
      width: 100%; max-width: 80rem; gap: .5rem; will-change: width;
      transition:
        width .55s cubic-bezier(.22,1,.36,1),
        max-width .55s cubic-bezier(.22,1,.36,1),
        padding .55s cubic-bezier(.22,1,.36,1),
        gap .55s cubic-bezier(.22,1,.36,1),
        background-color .55s ease,
        box-shadow .55s ease;
    }
    #nav-logo { transition: gap .55s cubic-bezier(.22,1,.36,1); }
    #nav-chip { transition: transform .55s cubic-bezier(.22,1,.36,1); }
    #nav-brand-wrap {
      overflow: hidden; max-width: 22rem; opacity: 1;
      transition: max-width .55s cubic-bezier(.22,1,.36,1), opacity .25s ease;
    }
    #nav-links-wrap {
      overflow: hidden; max-width: 70rem; opacity: 1;
      padding: .25rem .5rem .375rem .25rem;
      transition: max-width .55s cubic-bezier(.22,1,.36,1), opacity .25s ease, padding .55s cubic-bezier(.22,1,.36,1);
    }
    /* Pil putih penanda menu yang sedang aktif */
    #nav-links-wrap ul a.nav-link-active {
      background-color: #fff; color: #10131a; font-weight: 700;
    }
    #nav-links-wrap ul a.nav-link-active:hover { background-color: #fff; }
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
    #site-header.is-compact #nav-links-wrap {
      display: none;
    }
    /* ===== Navbar di HP: tetap satu baris. Tentang & Cara Sewa memang
       disembunyikan markup di layar kecil; kalau tetap sempit, daftar link
       bergeser ke samping (overflow-x-auto bawaan ul), BUKAN turun baris. ===== */
    @media (max-width: 639px) {
        #nav-brand-wrap { max-width: 10rem; opacity: 1; }
        #nav-brand-ps { display: none; }
        #nav-logo { gap: .375rem; }
        #nav-pill { flex-wrap: nowrap; justify-content: space-between; padding-top: .25rem; padding-bottom: .25rem; }
        #nav-links-wrap { flex: 1 1 auto; margin-left: auto; width: auto; max-width: none; padding: .125rem .25rem .25rem .125rem; }
        #nav-links-wrap ul a { padding-left: .5rem; padding-right: .5rem; font-size: .75rem; }
        #nav-cta { padding: .375rem .875rem; font-size: .75rem; }
        #site-header.is-compact #nav-pill { padding-top: .375rem; padding-bottom: .375rem; }
        /* Tab bar tampil; konten diberi ruang bawah; chatbot naik ke atas tab bar */
        #mobile-tabbar { display: block; }
        body { padding-bottom: 5.5rem; }
        #chatbotToggle { bottom: 6.5rem; }
        #chatbotPanel { bottom: 11.5rem; }
        #chatbotMessages { max-height: 38dvh; }
    }
</style>
</head>

<body class="min-h-screen font-sans text-white antialiased overflow-x-hidden">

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

  {{-- NAVBAR — floating pill. Scroll ke bawah: mengecil jadi logo. Klik pill: melebar lagi. --}}
  <header id="site-header" class="fixed inset-x-0 top-0 z-40 flex justify-center px-4 pt-4 sm:px-6">
    <div id="nav-pill" class="flex w-full max-w-7xl items-center justify-between gap-2 rounded-full border-2 border-white/25 bg-[#0b2ea6]/60 py-1.5 pl-2 pr-2 shadow-[0_10px_30px_rgba(0,0,0,0.25)] backdrop-blur-md">
      <a id="nav-logo" href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 pl-1">
        <span id="nav-chip" class="chip flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#ffd21f] text-lg font-black text-[#10131a]"><svg viewBox="0 0 64 64" style="width:26px;height:26px" aria-hidden="true"><path d="M20 22h24c6 0 10 4 12 12l1.5 7c.6 3-1.8 5.5-4.7 4.8-2-.5-3.6-1.8-4.9-3.6L45 38H19l-2.9 4.2c-1.3 1.8-2.9 3.1-4.9 3.6C8.3 46.5 5.9 44 6.5 41L8 34c2-8 6-12 12-12z" fill="#10131a"/><path d="M19 28v8M15 32h8" stroke="#ffd21f" stroke-width="3" stroke-linecap="round"/><circle cx="44" cy="29" r="2.4" fill="#ffd21f"/><circle cx="49" cy="34" r="2.4" fill="#ffd21f"/><circle cx="39" cy="34" r="2.4" fill="#ffd21f"/><circle cx="44" cy="39" r="2.4" fill="#ffd21f"/></svg></span>
        <span id="nav-brand-wrap">
          <span class="block whitespace-nowrap font-display text-sm font-extrabold uppercase leading-none tracking-tight text-white sm:text-xl">
            Save Point <span id="nav-brand-ps" class="text-[#ffd21f]">PlayStation</span>
          </span>
        </span>
      </a>

      <div id="nav-links-wrap" class="flex min-w-0 flex-1 items-center justify-end gap-2">
        <nav class="flex min-w-0 flex-1 items-center justify-end gap-2 sm:gap-3">
          <ul class="flex min-w-0 items-center gap-1 overflow-x-auto whitespace-nowrap text-sm font-semibold" style="scrollbar-width:none">
            <li><a href="{{ route('home') }}" data-nav="beranda" class="nav-link nav-link-active block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Beranda</a></li>
            <li class="hidden sm:block"><a href="#tentang" data-nav="tentang" class="nav-link block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Tentang</a></li>
            <li><a href="#paket" data-nav="paket" class="nav-link block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Paket</a></li>
            <li class="hidden sm:block"><a href="#cara-sewa" data-nav="cara-sewa" class="nav-link block rounded-full px-4 py-1.5 text-white transition hover:bg-white/15">Cara Sewa</a></li>
          </ul>
          @auth
            <a href="{{ route(auth()->user()->role === 'admin' ? 'dashboard.admin' : (auth()->user()->role === 'pegawai' ? 'dashboard.pegawai' : 'dashboard.pengguna')) }}" data-goto id="nav-cta" class="btn-hard shrink-0 rounded-full px-5 py-2.5 font-display text-sm font-extrabold uppercase tracking-wide text-white" style="background:#e0340f;color:#fff !important">Dashboard</a>
          @else
            <a href="{{ route('login') }}" data-goto id="nav-cta" class="btn-hard shrink-0 rounded-full px-5 py-2.5 font-display text-sm font-extrabold uppercase tracking-wide text-white" style="background:#e0340f;color:#fff !important">Login</a>
          @endauth
        </nav>
      </div>
    </div>
  </header>

  {{-- HERO — pola tiffin: papan stiker di atas alas bergrid, headline besar
       dengan kata berganti di dalam pil stiker. --}}
  <main id="beranda" class="mat-grid relative z-10 overflow-hidden pb-24 pt-32 sm:pt-40">
    {{-- Stiker-stiker penghias hero --}}
    <div aria-hidden="true" class="pointer-events-none absolute right-[6%] top-32 hidden lg:block">
      <div class="sticker floaty rounded-3xl p-4" style="--r:-8deg">
        <svg class="h-24 w-36" viewBox="0 0 240 170" fill="none">
          <path d="M45 38 C45 22 58 14 78 14 H162 C182 14 195 22 195 38 L206 108 C208 128 196 142 180 140 C166 138 158 126 150 112 H90 C82 126 74 138 60 140 C44 142 32 128 34 108 Z" fill="#ffffff" stroke="#10131a" stroke-width="6"/>
          <rect x="100" y="26" width="40" height="26" rx="6" fill="#dfe6ee" stroke="#10131a" stroke-width="4"/>
          <rect x="92" y="58" width="56" height="30" rx="10" fill="#10131a"/>
          <circle cx="104" cy="100" r="11" fill="#10131a"/><circle cx="136" cy="100" r="11" fill="#10131a"/>
          <path d="M60 52 h12 v8 h8 v12 h-8 v8 h-12 v-8 h-8 v-12 h8 Z" fill="#10131a"/>
          <circle cx="174" cy="52" r="5.5" fill="#5ce8b5" stroke="#10131a" stroke-width="2"/>
          <circle cx="186" cy="64" r="5.5" fill="#ff7ac1" stroke="#10131a" stroke-width="2"/>
          <circle cx="174" cy="76" r="5.5" fill="#54c8ff" stroke="#10131a" stroke-width="2"/>
          <circle cx="162" cy="64" r="5.5" fill="#ffd21f" stroke="#10131a" stroke-width="2"/>
        </svg>
      </div>
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute bottom-40 left-[4%] hidden lg:block">
      <div class="chip floaty flex h-16 w-16 items-center justify-center rounded-2xl bg-[#54c8ff]" style="--r:10deg">
        <svg class="h-9 w-9" viewBox="0 0 100 100" fill="none" stroke="#10131a" stroke-width="6" stroke-linejoin="round"><polygon points="50,12 88,84 12,84"/></svg>
      </div>
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute bottom-24 right-[10%] hidden rotate-6 lg:block">
      <div class="sticker floaty rounded-2xl p-4 font-receipt text-[11px] font-medium leading-relaxed text-[#10131a]" style="--r:6deg">
        <div class="font-bold tracking-widest">SAVE POINT PLAYSTATION</div>
        <div class="my-1.5 border-t-2 border-dashed border-[#10131a]/30"></div>
        <div>RENTAL PS4 &amp; PS5 — PER JAM</div>
        <div>BAYAR: TUNAI / QRIS / E-WALLET</div>
        <div class="my-1.5 border-t-2 border-dashed border-[#10131a]/30"></div>
        <div class="font-bold">BOOKING ONLINE ✓</div>
      </div>
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute left-[38%] top-28 hidden xl:block">
      <div class="chip floaty flex h-14 w-14 items-center justify-center rounded-full bg-[#ff7ac1]" style="--r:-12deg">
        <svg class="h-8 w-8" viewBox="0 0 100 100" fill="none" stroke="#10131a" stroke-width="6"><circle cx="50" cy="50" r="36"/></svg>
      </div>
    </div>
    {{-- Klaster konsol di sisi kanan hero: TV stiker + konsol mini + stik arkade --}}
    <div aria-hidden="true" class="pointer-events-none absolute right-[6%] top-[350px] hidden lg:block" style="z-index:0;right:6%">
      <div class="sticker floaty relative rounded-3xl p-3" style="--r:3deg">
        <svg class="w-60" viewBox="0 0 560 380" fill="none">
          <defs>
            <linearGradient id="gameGradHero" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#3a2a7a"/><stop offset="55%" stop-color="#7a2a6e"/><stop offset="100%" stop-color="#ff7a3d"/>
            </linearGradient>
          </defs>
          <rect x="10" y="10" width="540" height="300" rx="20" fill="#10131a"/>
          <rect x="26" y="26" width="508" height="268" rx="12" fill="url(#gameGradHero)"/>
          <circle cx="452" cy="82" r="26" fill="#ffd21f"/>
          <polygon points="26,294 180,150 310,294" fill="#241350" opacity="0.6"/>
          <polygon points="230,294 385,168 534,294" fill="#1b0e42" opacity="0.6"/>
          <polygon points="252,294 308,294 292,208 268,208" fill="#10131a" opacity="0.85"/>
          <rect x="250" y="240" width="60" height="24" rx="11" fill="#ff4b2e" stroke="#10131a" stroke-width="4"/>
          <circle cx="264" cy="266" r="6" fill="#10131a"/><circle cx="296" cy="266" r="6" fill="#10131a"/>
          <rect x="262" y="310" width="36" height="26" fill="#10131a"/>
          <rect x="210" y="336" width="140" height="12" rx="6" fill="#10131a"/>
        </svg>
        <div class="chip absolute -bottom-5 -left-7 flex w-12 rotate-[-8deg] items-center justify-center rounded-2xl bg-white p-1.5">
          <svg viewBox="0 0 150 300" class="w-full">
            <rect x="58" y="14" width="34" height="272" rx="10" fill="#10131a"/>
            <path d="M58 14 C34 30 28 90 30 200 C31 250 36 280 44 292 L58 286 Z" fill="#ffffff" stroke="#10131a" stroke-width="7"/>
            <path d="M92 14 C116 30 122 90 120 200 C119 250 114 280 106 292 L92 286 Z" fill="#ffffff" stroke="#10131a" stroke-width="7"/>
            <line x1="75" y1="34" x2="75" y2="256" stroke="#54c8ff" stroke-width="5" stroke-linecap="round"/>
          </svg>
        </div>
        <div class="chip absolute -right-5 -top-5 rotate-6 rounded-full bg-[#ffd21f] px-3.5 py-1.5 font-display text-xs font-extrabold uppercase tracking-wide text-[#10131a]">TV 4K</div>
      </div>
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute right-[31%] top-[300px] hidden lg:block">
      <div class="chip floaty flex h-16 w-16 items-center justify-center rounded-2xl bg-[#ff4b2e]" style="--r:8deg">
        <svg class="h-10 w-10" viewBox="0 0 100 100" fill="none">
          <circle cx="50" cy="22" r="12" fill="#ffffff" stroke="#10131a" stroke-width="5"/>
          <line x1="50" y1="34" x2="50" y2="58" stroke="#10131a" stroke-width="6" stroke-linecap="round"/>
          <path d="M18 82 L26 58 H74 L82 82 Z" fill="#ffffff" stroke="#10131a" stroke-width="5" stroke-linejoin="round"/>
          <circle cx="38" cy="70" r="4.5" fill="#ffd21f" stroke="#10131a" stroke-width="2.5"/>
          <circle cx="54" cy="70" r="4.5" fill="#54c8ff" stroke="#10131a" stroke-width="2.5"/>
          <circle cx="68" cy="70" r="4.5" fill="#5ce8b5" stroke="#10131a" stroke-width="2.5"/>
        </svg>
      </div>
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute right-[27%] top-[540px] hidden xl:block">
      <div class="chip floaty flex h-14 w-14 items-center justify-center rounded-2xl bg-[#ffd21f]" style="--r:-9deg">
        <svg class="h-8 w-8" viewBox="0 0 100 100" fill="none" stroke="#10131a" stroke-width="7" stroke-linecap="round"><path d="M26 26 L74 74 M74 26 L26 74"/></svg>
      </div>
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute right-[4%] top-[480px] hidden xl:block">
      <div class="chip floaty flex h-14 w-14 items-center justify-center rounded-2xl bg-[#5ce8b5]" style="--r:11deg">
        <svg class="h-8 w-8" viewBox="0 0 100 100" fill="none" stroke="#10131a" stroke-width="6"><rect x="16" y="16" width="68" height="68"/></svg>
      </div>
    </div>

    <div class="relative mx-auto max-w-7xl px-6" style="z-index:2">
      <div class="chip inline-flex -rotate-3 items-center gap-2 rounded-full bg-[#ffd21f] px-4 py-1.5 font-display text-xs font-extrabold uppercase tracking-widest text-[#10131a]">
        ★ Rental PS4 &amp; PS5 per jam
      </div>

      <h1 class="mt-7 font-display font-extrabold uppercase leading-[0.95] tracking-tight">
        <span class="block text-7xl sm:text-8xl lg:text-9xl">Main</span>
        <span class="mt-3 inline-block -rotate-2 rounded-[1.2rem] border-[3px] border-[#10131a] bg-[#5ce8b5] px-6 py-1 text-6xl text-[#10131a] shadow-[7px_7px_0_#10131a] sm:text-7xl lg:text-8xl"><span id="rotWord">PS5</span></span>
        <span class="mt-3 block text-7xl sm:text-8xl lg:text-9xl">Tanpa Ribet<span class="text-[#ffd21f]">.</span></span>
      </h1>

      @if ($units->count() && $units->min('price_per_hour'))
        <p class="mt-7 max-w-xl text-lg font-medium leading-relaxed text-white/85">
          {{ $units->count() }} unit PS4 &amp; PS5 siap main, mulai Rp{{ number_format($units->min('price_per_hour'), 0, ',', '.') }}/jam.
          Booking online, datang, langsung main — tanpa harus beli konsol.
        </p>
      @endif

      <div class="mt-9 flex flex-wrap items-center gap-4">
        <a href="#paket" class="btn-hard rounded-full bg-[#ffd21f] px-8 py-3.5 font-display text-lg font-extrabold text-[#10131a]">Booking Sekarang →</a>
        <a href="#cara-sewa" class="btn-hard rounded-full bg-white px-8 py-3.5 font-display text-lg font-extrabold text-[#10131a]">Cara Sewa</a>
      </div>

      <div class="mt-14 flex flex-wrap gap-4">
        <div class="sticker -rotate-1 rounded-2xl px-5 py-3.5 text-[#10131a]">
          <span class="font-display text-3xl font-extrabold">{{ $units->count() }}</span>
          <span class="ml-1.5 font-semibold text-[#10131a]/60">unit PS4 &amp; PS5</span>
        </div>
        <div class="sticker rotate-1 rounded-2xl px-5 py-3.5 text-[#10131a]">
          <span class="font-display text-3xl font-extrabold">{{ $units->min('price_per_hour') ? number_format($units->min('price_per_hour') / 1000, 0) : 0 }}rb</span>
          <span class="ml-1.5 font-semibold text-[#10131a]/60">mulai per jam</span>
        </div>
        <div class="sticker -rotate-1 rounded-2xl px-5 py-3.5 text-[#10131a]">
          <span class="font-display text-3xl font-extrabold">3</span>
          <span class="ml-1.5 font-semibold text-[#10131a]/60">cara bayar: tunai, QRIS, e-wallet</span>
        </div>
      </div>
    </div>
  </main>

  {{-- SUSUN SETUP — pola tiffin: scroll merakit setup main lapis demi lapis,
       ditutup momen zoom "Siap Main?" yang dikelilingi stiker mengorbit. --}}
  <section id="susun" class="relative z-10">
    <div id="asmStage" class="relative h-[320vh]">
      <div id="asmSticky" class="mat-grid sticky top-0 flex h-screen flex-col items-center justify-center overflow-hidden">
        <p class="absolute inset-x-0 top-24 text-center font-display text-xs font-extrabold uppercase tracking-[0.35em] text-white/90 sm:top-28">Terus scroll — setup-nya ke-rakit sendiri</p>

        <div id="asmScene" class="relative w-[min(680px,94vw)]">
          {{-- Strip LED di atas TV --}}
          <div id="layerLed" class="absolute -top-7 left-1/2 h-2.5 w-3/4 -translate-x-1/2 rounded-full bg-gradient-to-r from-[#ff7ac1] via-[#ffd21f] to-[#54c8ff] opacity-0 shadow-[0_0_24px_rgba(255,210,31,0.65)]"></div>

          {{-- Lapisan 1: TV --}}
          <div id="layerTv" class="relative z-10 mx-auto w-[86%] opacity-0">
            <svg viewBox="0 0 560 380" class="w-full drop-shadow-[0_18px_30px_rgba(0,0,0,0.35)]">
              <defs>
                <linearGradient id="gameGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#3a2a7a"/><stop offset="55%" stop-color="#7a2a6e"/><stop offset="100%" stop-color="#ff7a3d"/>
                </linearGradient>
              </defs>
              <rect x="10" y="10" width="540" height="300" rx="20" fill="#10131a"/>
              <rect x="26" y="26" width="508" height="268" rx="12" fill="url(#gameGrad)"/>
              <circle cx="452" cy="82" r="26" fill="#ffd21f"/>
              <polygon points="26,294 180,150 310,294" fill="#241350" opacity="0.6"/>
              <polygon points="230,294 385,168 534,294" fill="#1b0e42" opacity="0.6"/>
              <polygon points="252,294 308,294 292,208 268,208" fill="#10131a" opacity="0.85"/>
              <rect x="250" y="240" width="60" height="24" rx="11" fill="#ff4b2e" stroke="#10131a" stroke-width="4"/>
              <circle cx="264" cy="266" r="6" fill="#10131a"/><circle cx="296" cy="266" r="6" fill="#10131a"/>
              <rect x="262" y="310" width="36" height="26" fill="#10131a"/>
              <rect x="210" y="336" width="140" height="12" rx="6" fill="#10131a"/>
            </svg>
          </div>

          {{-- Lapisan 4: sofa (di belakang stik, di bawah TV) --}}
          <div id="layerSofa" class="relative z-0 mx-auto -mt-[13%] w-[96%] opacity-0">
            <svg viewBox="0 0 640 210" class="w-full">
              <rect x="40" y="26" width="560" height="112" rx="36" fill="#232c5e" stroke="#10131a" stroke-width="6"/>
              <rect x="72" y="46" width="228" height="74" rx="22" fill="#2d3870"/>
              <rect x="340" y="46" width="228" height="74" rx="22" fill="#2d3870"/>
              <rect x="56" y="112" width="528" height="54" rx="22" fill="#2d3870" stroke="#10131a" stroke-width="6"/>
              <rect x="14" y="82" width="58" height="100" rx="24" fill="#1b2350" stroke="#10131a" stroke-width="6"/>
              <rect x="568" y="82" width="58" height="100" rx="24" fill="#1b2350" stroke="#10131a" stroke-width="6"/>
              <rect x="70" y="180" width="26" height="16" fill="#10131a"/><rect x="544" y="180" width="26" height="16" fill="#10131a"/>
            </svg>
          </div>

          {{-- Lapisan 2: konsol PS5 --}}
          <div id="layerConsole" class="absolute bottom-[16%] right-[1%] z-20 w-[19%] opacity-0">
            <svg viewBox="0 0 150 300" class="w-full drop-shadow-[0_14px_22px_rgba(0,0,0,0.35)]">
              <rect x="58" y="14" width="34" height="272" rx="10" fill="#10131a"/>
              <path d="M58 14 C34 30 28 90 30 200 C31 250 36 280 44 292 L58 286 Z" fill="#ffffff" stroke="#10131a" stroke-width="6"/>
              <path d="M92 14 C116 30 122 90 120 200 C119 250 114 280 106 292 L92 286 Z" fill="#ffffff" stroke="#10131a" stroke-width="6"/>
              <line x1="75" y1="34" x2="75" y2="256" stroke="#54c8ff" stroke-width="4" stroke-linecap="round"/>
              <ellipse cx="75" cy="293" rx="46" ry="7" fill="#10131a"/>
            </svg>
          </div>

          {{-- Lapisan 3: stik DualSense --}}
          <div id="layerPad" class="absolute bottom-[6%] left-1/2 z-30 w-[46%] opacity-0" style="transform: translateX(-50%);">
            <svg viewBox="0 0 240 170" class="w-full drop-shadow-[0_16px_26px_rgba(0,0,0,0.4)]">
              <path d="M45 38 C45 22 58 14 78 14 H162 C182 14 195 22 195 38 L206 108 C208 128 196 142 180 140 C166 138 158 126 150 112 H90 C82 126 74 138 60 140 C44 142 32 128 34 108 Z" fill="#ffffff" stroke="#10131a" stroke-width="6"/>
              <rect x="100" y="26" width="40" height="26" rx="6" fill="#dfe6ee" stroke="#10131a" stroke-width="4"/>
              <rect x="92" y="58" width="56" height="30" rx="10" fill="#10131a"/>
              <circle cx="104" cy="100" r="11" fill="#10131a"/><circle cx="136" cy="100" r="11" fill="#10131a"/>
              <path d="M60 52 h12 v8 h8 v12 h-8 v8 h-12 v-8 h-8 v-12 h8 Z" fill="#10131a"/>
              <circle cx="174" cy="52" r="5.5" fill="#5ce8b5" stroke="#10131a" stroke-width="2"/>
              <circle cx="186" cy="64" r="5.5" fill="#ff7ac1" stroke="#10131a" stroke-width="2"/>
              <circle cx="174" cy="76" r="5.5" fill="#54c8ff" stroke="#10131a" stroke-width="2"/>
              <circle cx="162" cy="64" r="5.5" fill="#ffd21f" stroke="#10131a" stroke-width="2"/>
            </svg>
          </div>

          {{-- Bintang-bintang penutup rakitan --}}
          <div id="layerSpark" class="absolute -top-4 right-[6%] z-30 opacity-0">
            <svg class="h-10 w-10" viewBox="0 0 24 24"><path d="M12 0 L15 9 L24 12 L15 15 L12 24 L9 15 L0 12 L9 9 Z" fill="#ffd21f" stroke="#10131a" stroke-width="1.6"/></svg>
          </div>
          <div id="layerSpark2" class="absolute bottom-[38%] left-[2%] z-30 opacity-0">
            <svg class="h-7 w-7" viewBox="0 0 24 24"><path d="M12 0 L15 9 L24 12 L15 15 L12 24 L9 15 L0 12 L9 9 Z" fill="#ff7ac1" stroke="#10131a" stroke-width="1.6"/></svg>
          </div>
        </div>

        {{-- Momen penutup: "Siap Main?" + orbit stiker --}}
        <div id="asmFinale" class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center opacity-0">
          <div aria-hidden="true" class="orbit-ring absolute left-1/2 top-1/2 h-[min(560px,92vw)] w-[min(560px,92vw)] -translate-x-1/2 -translate-y-1/2">
            <div class="orbit-item chip absolute left-1/2 top-0 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-2xl bg-[#54c8ff]">
              <svg class="h-8 w-8" viewBox="0 0 100 100" fill="none" stroke="#10131a" stroke-width="6" stroke-linejoin="round"><polygon points="50,12 88,84 12,84"/></svg>
            </div>
            <div class="orbit-item chip absolute right-0 top-1/2 flex h-14 w-14 -translate-y-1/2 translate-x-1/2 items-center justify-center rounded-full bg-[#ff7ac1]">
              <svg class="h-8 w-8" viewBox="0 0 100 100" fill="none" stroke="#10131a" stroke-width="6"><circle cx="50" cy="50" r="34"/></svg>
            </div>
            <div class="orbit-item chip absolute bottom-0 left-1/2 flex h-14 w-14 -translate-x-1/2 translate-y-1/2 items-center justify-center rounded-2xl bg-[#ffd21f]">
              <svg class="h-8 w-8" viewBox="0 0 100 100" fill="none" stroke="#10131a" stroke-width="7" stroke-linecap="round"><path d="M26 26 L74 74 M74 26 L26 74"/></svg>
            </div>
            <div class="orbit-item chip absolute left-0 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-2xl bg-[#5ce8b5]">
              <svg class="h-8 w-8" viewBox="0 0 100 100" fill="none" stroke="#10131a" stroke-width="6"><rect x="16" y="16" width="68" height="68"/></svg>
            </div>
            <div class="orbit-item chip absolute right-[12%] top-[12%] flex h-14 w-14 items-center justify-center rounded-2xl bg-white p-1.5">
              <svg viewBox="0 0 240 170" class="w-full" fill="none">
                <path d="M45 38 C45 22 58 14 78 14 H162 C182 14 195 22 195 38 L206 108 C208 128 196 142 180 140 C166 138 158 126 150 112 H90 C82 126 74 138 60 140 C44 142 32 128 34 108 Z" fill="#ffffff" stroke="#10131a" stroke-width="9"/>
                <circle cx="104" cy="100" r="12" fill="#10131a"/><circle cx="136" cy="100" r="12" fill="#10131a"/>
              </svg>
            </div>
            <div class="orbit-item chip absolute bottom-[12%] left-[12%] flex h-14 w-14 items-center justify-center rounded-2xl bg-[#ffd21f]">
              <svg class="h-8 w-8" viewBox="0 0 48 48" fill="none" stroke="#10131a" stroke-width="3">
                <path d="M14 5 h20 v9 a10 10 0 0 1 -20 0 Z" fill="#ffd21f"/>
                <path d="M14 8 H7 a7 7 0 0 0 7 9 M34 8 h7 a7 7 0 0 1 -7 9"/>
                <rect x="21" y="26" width="6" height="7" fill="#10131a"/><rect x="14" y="35" width="20" height="5" rx="2" fill="#10131a"/>
              </svg>
            </div>
          </div>
          <h2 class="relative text-center font-display font-extrabold uppercase leading-[0.9] tracking-tight">
            <span class="block text-7xl sm:text-8xl lg:text-9xl">Siap</span>
            <span class="font-script block text-8xl normal-case text-[#ffd21f] sm:text-9xl lg:text-[10rem]">Main?</span>
          </h2>
          <a href="#paket" class="btn-hard pointer-events-auto relative mt-9 rounded-full bg-[#ff4b2e] px-9 py-4 font-display text-lg font-extrabold uppercase tracking-wide text-white">Booking Sekarang →</a>
        </div>

        <div id="asmHint" class="absolute inset-x-0 bottom-8 flex flex-col items-center gap-2 text-white/85 transition-opacity duration-300">
          <span class="text-[11px] font-bold uppercase tracking-[0.35em]">Scroll</span>
          <span class="block h-10 w-px animate-pulse bg-gradient-to-b from-[#ffd21f] to-transparent"></span>
        </div>
      </div>
    </div>
  </section>

  <script>
    // Kata berganti di pil headline (pola tiffin): PS5 -> PS4 -> VIP Room.
    (function () {
      var el = document.getElementById('rotWord');
      if (!el) return;
      var words = ['PS5', 'PS4', 'VIP Room'];
      var i = 0;
      setInterval(function () {
        i = (i + 1) % words.length;
        el.textContent = words[i];
        el.animate(
          [{ transform: 'translateY(10px) scale(0.92)', opacity: 0 }, { transform: 'translateY(0) scale(1)', opacity: 1 }],
          { duration: 300, easing: 'cubic-bezier(.2,.9,.3,1.4)' }
        );
      }, 2200);
    })();
  </script>

  <script>
    // Susun Setup: tiap lapisan melayang masuk mengikuti posisi scroll,
    // ditutup momen zoom "Siap Main?" dengan stiker mengorbit.
    (function () {
      var stage = document.getElementById('asmStage');
      if (!stage) return;
      var sticky = document.getElementById('asmSticky');
      var scene = document.getElementById('asmScene');
      var finale = document.getElementById('asmFinale');
      var hint = document.getElementById('asmHint');
      var L = {
        tv: document.getElementById('layerTv'),
        console: document.getElementById('layerConsole'),
        pad: document.getElementById('layerPad'),
        sofa: document.getElementById('layerSofa'),
        led: document.getElementById('layerLed'),
        spark: document.getElementById('layerSpark'),
        spark2: document.getElementById('layerSpark2')
      };
      var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (reduced) {
        // Tanpa animasi: semua lapisan langsung terakit, penutup tampil statis di bawahnya.
        stage.style.height = 'auto';
        sticky.classList.remove('sticky', 'h-screen', 'overflow-hidden');
        sticky.classList.add('relative', 'py-24');
        Object.keys(L).forEach(function (k) { if (L[k]) { L[k].style.opacity = '1'; L[k].style.transform = k === 'pad' ? 'translateX(-50%)' : 'none'; } });
        finale.classList.remove('absolute', 'opacity-0', 'pointer-events-none');
        finale.classList.add('relative', 'mt-16');
        finale.style.opacity = '1';
        if (hint) hint.style.display = 'none';
        return;
      }
      function clamp01(v) { return Math.max(0, Math.min(1, v)); }
      function win(p, a, b) { return clamp01((p - a) / (b - a)); }
      function easeOut(t) { return 1 - Math.pow(1 - t, 3); }
      function easeBack(t) { var c = 1.2; return 1 + (c + 1) * Math.pow(t - 1, 3) + c * Math.pow(t - 1, 2); }
      function setLayer(el, t, from, ease) {
        if (!el) return;
        var e = (ease || easeOut)(t);
        el.style.opacity = t.toFixed(3);
        el.style.transform =
          'translate(' + (from.x * (1 - e)).toFixed(2) + from.unit + ', ' + (from.y * (1 - e)).toFixed(2) + from.unit + ') ' +
          'rotate(' + (from.r * (1 - e)).toFixed(2) + 'deg) scale(' + (from.s + (1 - from.s) * e).toFixed(3) + ')';
      }
      var ticking = false;
      function render() {
        ticking = false;
        var rect = stage.getBoundingClientRect();
        var total = rect.height - window.innerHeight;
        var p = total > 0 ? clamp01(-rect.top / total) : 0;

        setLayer(L.tv, win(p, 0.02, 0.22), { x: 0, y: -46, unit: 'vh', r: -5, s: 1 });
        setLayer(L.console, win(p, 0.24, 0.44), { x: 42, y: 0, unit: 'vw', r: 6, s: 1 });
        // Stik: pertahankan centering translateX(-50%) dari markup
        var pt = win(p, 0.46, 0.64), pe = easeBack(pt);
        if (L.pad) {
          L.pad.style.opacity = pt.toFixed(3);
          L.pad.style.transform = 'translateX(-50%) translateY(' + (-54 * (1 - pe)).toFixed(2) + 'vh) rotate(' + (12 * (1 - pe)).toFixed(2) + 'deg) scale(' + (0.6 + 0.4 * pe).toFixed(3) + ')';
        }
        setLayer(L.sofa, win(p, 0.64, 0.80), { x: 0, y: 26, unit: 'vh', r: 0, s: 1 });
        var lt = win(p, 0.76, 0.88);
        if (L.led) L.led.style.opacity = lt.toFixed(3);
        setLayer(L.spark, lt, { x: 0, y: 0, unit: 'vh', r: 40, s: 0.3 });
        setLayer(L.spark2, lt, { x: 0, y: 0, unit: 'vh', r: -40, s: 0.3 });

        var ft = win(p, 0.86, 0.99), fe = easeOut(ft);
        scene.style.opacity = (1 - fe * 0.88).toFixed(3);
        scene.style.transform = 'scale(' + (1 - fe * 0.15).toFixed(3) + ')';
        finale.style.opacity = fe.toFixed(3);
        finale.style.transform = 'scale(' + (0.75 + 0.25 * fe).toFixed(3) + ')';
        finale.style.pointerEvents = ft > 0.6 ? 'auto' : 'none';
        if (hint) hint.style.opacity = p > 0.04 ? '0' : '1';
      }
      function onScroll() { if (!ticking) { ticking = true; window.requestAnimationFrame(render); } }
      window.addEventListener('scroll', onScroll, { passive: true });
      window.addEventListener('resize', onScroll);
      render();
    })();
  </script>

  {{-- KATALOG — kartu stiker putih di atas alas biru; data asli dari database. --}}
  <section id="paket" class="relative z-10 scroll-mt-28 mx-auto max-w-7xl px-6 py-24" style="padding-bottom:9rem">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <div>
        <h2 class="font-display text-4xl font-extrabold uppercase tracking-tight text-white sm:text-5xl">
          Pilih <span class="text-[#ffd21f]">Unit</span> Kamu
        </h2>
        <p class="mt-3 max-w-xl font-medium text-white/90">
          Daftar unit di bawah ini tampil langsung dari data rental kami. Pilih unit yang tersedia, lalu pesan.
        </p>
      </div>
      <div class="flex flex-wrap gap-2.5" id="unitFilters">
        <button type="button" data-filter="all" class="filter-pill btn-hard rounded-full bg-[#ffd21f] px-5 py-2 text-sm font-extrabold text-[#10131a]">Semua</button>
        <button type="button" data-filter="ps4" class="filter-pill btn-hard rounded-full bg-white px-5 py-2 text-sm font-extrabold text-[#10131a]">PS4</button>
        <button type="button" data-filter="ps5" class="filter-pill btn-hard rounded-full bg-white px-5 py-2 text-sm font-extrabold text-[#10131a]">PS5</button>
        <button type="button" data-filter="vip" class="filter-pill btn-hard rounded-full bg-white px-5 py-2 text-sm font-extrabold text-[#10131a]">VIP</button>
        <button type="button" data-filter="available" class="filter-pill btn-hard rounded-full bg-white px-5 py-2 text-sm font-extrabold text-[#10131a]">Tersedia</button>
      </div>
    </div>

    <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-4" id="unitGrid">
      @forelse ($units as $unit)
        @php
          $label = strtolower($unit->name . ' ' . $unit->type);
          $console = \Illuminate\Support\Str::contains($label, 'ps5') ? 'ps5' : (\Illuminate\Support\Str::contains($label, 'ps4') ? 'ps4' : 'other');
          $isVip = \Illuminate\Support\Str::contains($label, 'vip') ? '1' : '0';
        @endphp
        <div class="unit-card sticker flex flex-col rounded-3xl p-6 text-[#10131a] transition duration-300 hover:-translate-y-1.5 hover:-rotate-1"
             data-console="{{ $console }}" data-vip="{{ $isVip }}" data-status="{{ $unit->status }}">
          <div class="flex items-center justify-between gap-2">
            <span class="chip rounded-full bg-[#5ce8b5] px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-[#10131a]">{{ $unit->type }}</span>
            @if ($unit->status === 'available')
              <span class="chip rounded-full bg-[#2ee66b] px-3 py-1 text-xs font-extrabold text-[#10131a]">Tersedia</span>
            @else
              <span class="chip rounded-full bg-[#ff6b5e] px-3 py-1 text-xs font-extrabold text-[#10131a]">Sedang Dipakai</span>
            @endif
          </div>

          <h3 class="mt-4 font-display text-2xl font-extrabold uppercase tracking-tight">{{ $unit->name }}</h3>
          <p class="mt-2 flex-1 text-sm font-medium leading-relaxed text-[#10131a]/60">{{ $unit->description }}</p>

          <div class="mt-5 border-t-2 border-dashed border-[#10131a]/20 pt-5 font-display text-3xl font-extrabold">
            Rp{{ number_format($unit->price_per_hour, 0, ',', '.') }}<span class="text-sm font-bold normal-case text-[#10131a]/70">/jam</span>
          </div>

          @if ($unit->status === 'available')
            @guest
              <a href="{{ route('login') }}" data-goto
                 class="btn-hard mt-5 flex w-full items-center justify-center rounded-full bg-[#ffd21f] px-5 py-3 font-display font-extrabold text-[#10131a]">
                Pesan Unit Ini
              </a>
            @else
              @if (auth()->user()->role === 'pengguna')
                <a href="{{ route('booking.create', $unit) }}" data-goto
                   class="btn-hard mt-5 flex w-full items-center justify-center rounded-full bg-[#ffd21f] px-5 py-3 font-display font-extrabold text-[#10131a]">
                  Pesan Unit Ini
                </a>
              @else
                <a href="{{ route(auth()->user()->role === 'admin' ? 'dashboard.admin' : 'dashboard.pegawai') }}"
                   class="btn-hard mt-5 flex w-full items-center justify-center rounded-full bg-[#ffd21f] px-5 py-3 font-display font-extrabold text-[#10131a]">
                  Pesan Unit Ini
                </a>
              @endif
            @endguest
          @else
            <button type="button" disabled
                    class="mt-5 w-full cursor-not-allowed rounded-full border-[3px] border-[#10131a]/25 bg-[#10131a]/5 px-5 py-3 font-display font-extrabold text-[#10131a]/35">
              Tidak Tersedia
            </button>
          @endif
        </div>
      @empty
        <p class="col-span-full text-center font-medium text-white/90">Belum ada unit yang terdaftar saat ini.</p>
      @endforelse
    </div>
    <p id="filterEmpty" class="mt-10 hidden text-center font-medium text-white/90">Tidak ada unit yang cocok dengan filter ini.</p>
  </section>

  {{-- CARA SEWA — empat kartu stiker bernomor warna-warni. --}}
  <section id="cara-sewa" class="relative z-10 scroll-mt-28 mx-auto max-w-7xl px-6 py-20">
    <h2 class="font-display text-4xl font-extrabold uppercase tracking-tight text-white sm:text-5xl">
      Cara <span class="text-[#ffd21f]">Sewa</span>
    </h2>

    <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-4">
      <div class="sticker -rotate-1 rounded-3xl p-6 text-[#10131a]">
        <span class="chip flex h-12 w-12 items-center justify-center rounded-full bg-[#ffd21f] font-display text-xl font-extrabold">1</span>
        <h3 class="mt-5 font-display text-xl font-extrabold uppercase tracking-tight">Pilih Unit</h3>
        <p class="mt-2 text-sm font-medium leading-relaxed text-[#10131a]/60">Lihat katalog unit di atas, pilih PS4 atau PS5 yang statusnya tersedia.</p>
      </div>
      <div class="sticker rotate-1 rounded-3xl p-6 text-[#10131a]">
        <span class="chip flex h-12 w-12 items-center justify-center rounded-full bg-[#54c8ff] font-display text-xl font-extrabold">2</span>
        <h3 class="mt-5 font-display text-xl font-extrabold uppercase tracking-tight">Tentukan Jadwal</h3>
        <p class="mt-2 text-sm font-medium leading-relaxed text-[#10131a]/60">Tentukan tanggal, jam mulai, dan durasi sewa sesuai kebutuhanmu.</p>
      </div>
      <div class="sticker -rotate-1 rounded-3xl p-6 text-[#10131a]">
        <span class="chip flex h-12 w-12 items-center justify-center rounded-full bg-[#5ce8b5] font-display text-xl font-extrabold">3</span>
        <h3 class="mt-5 font-display text-xl font-extrabold uppercase tracking-tight">Lakukan Pembayaran</h3>
        <p class="mt-2 text-sm font-medium leading-relaxed text-[#10131a]/60">Bayar dengan tunai, QRIS, atau e-wallet sesuai total harga sewamu.</p>
      </div>
      <div class="sticker rotate-1 rounded-3xl p-6 text-[#10131a]">
        <span class="chip flex h-12 w-12 items-center justify-center rounded-full bg-[#ff7ac1] font-display text-xl font-extrabold">4</span>
        <h3 class="mt-5 font-display text-xl font-extrabold uppercase tracking-tight">Datang &amp; Main</h3>
        <p class="mt-2 text-sm font-medium leading-relaxed text-[#10131a]/60">Datang sesuai jadwal yang dipesan — unitmu sudah siap dimainkan.</p>
      </div>
    </div>
  </section>

  {{-- TENTANG — foto ruangan dalam bingkai stiker miring. --}}

  <section id="ulasan" class="relative z-10 scroll-mt-28 mx-auto max-w-7xl px-6 py-20">
    <div class="text-center">
      <p class="font-display text-sm font-extrabold uppercase tracking-[0.3em] text-[#ffd21f]">Kata Mereka</p>
      <h2 class="mt-2 font-display text-4xl font-extrabold uppercase text-white sm:text-5xl">Rating &amp; Ulasan</h2>
      <p class="mx-auto mt-3 max-w-xl text-white/90">Unit dengan rating tertinggi dari penyewa yang sudah selesai main.</p>
    </div>

    @if (($topUnits ?? collect())->isNotEmpty())
      <div class="mt-10 grid gap-6 md:grid-cols-3">
        @foreach ($topUnits as $i => $u)
          @php $r = $ratingPerUnit->get((string) $u->_id); @endphp
          <div class="sticker rounded-[1.6rem] p-6" style="background:#fff;color:#10131a">
            <div class="flex items-center justify-between">
              <span class="chip rounded-full px-3 py-1 text-xs font-extrabold" style="background:#ffd21f;color:#10131a">#{{ $i + 1 }} Terfavorit</span>
              <span class="text-lg font-extrabold" style="color:#f59e0b">★ {{ number_format($r->rata, 1, ',', '.') }}</span>
            </div>
            <h3 class="mt-4 font-display text-2xl font-extrabold">{{ $u->name }}</h3>
            <p class="mt-1 text-sm font-semibold" style="color:#475569">dari {{ $r->jumlah }} ulasan · Rp {{ number_format($u->price_per_hour, 0, ',', '.') }}/jam</p>
            <a href="{{ route('booking.create', $u) }}" class="btn-hard mt-5 inline-block rounded-full px-5 py-2.5 text-sm font-extrabold" style="background:#ff4b2e;color:#fff !important">Booking Sekarang</a>
          </div>
        @endforeach
      </div>
    @endif

    @if (($reviewTerbaru ?? collect())->isNotEmpty())
      <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach ($reviewTerbaru as $rev)
          <div class="sticker rounded-[1.6rem] p-6" style="background:#fff;color:#10131a">
            <p style="color:#f59e0b;font-size:18px;letter-spacing:2px">{{ str_repeat('★', $rev->rating) }}<span style="color:#cbd5e1">{{ str_repeat('★', 5 - $rev->rating) }}</span></p>
            <p class="mt-3 text-sm font-medium leading-relaxed">“{{ $rev->komentar ?: 'Pengalaman main yang menyenangkan!' }}”</p>
            <p class="mt-4 text-sm font-extrabold">{{ $rev->nama }}</p>
            <p class="text-xs font-semibold" style="color:#475569">{{ $rev->unit }}</p>
          </div>
        @endforeach
      </div>
    @else
      <div class="sticker mx-auto mt-10 max-w-xl rounded-[1.6rem] p-8 text-center" style="background:#fff;color:#10131a">
        <p class="font-display text-xl font-extrabold">Belum ada ulasan</p>
        <p class="mt-2 text-sm font-medium" style="color:#475569">Selesaikan sesi main pertamamu, lalu beri rating dari halaman Booking Saya.</p>
      </div>
    @endif
  </section>

  <section id="tentang" class="relative z-10 scroll-mt-28 mx-auto max-w-6xl px-6 py-20">
    <div class="grid items-center gap-12 sm:grid-cols-2 sm:gap-14">
      <div>
        <h2 class="font-display text-4xl font-extrabold uppercase tracking-tight text-white sm:text-5xl">
          Tentang <span class="text-[#ffd21f]">Kami</span>
        </h2>
        <p class="mt-5 text-lg font-medium leading-relaxed text-white/85">
          Save Point PlayStation adalah layanan rental PlayStation per jam. Kamu bisa memainkan PS4 dan PS5
          tanpa harus membeli konsolnya — cukup pilih unit yang tersedia, tentukan jadwal, dan datang untuk bermain.
          Koleksi game lengkap, kondisi unit prima, dan harga bersahabat per jamnya.
        </p>
        <a href="#paket" class="btn-hard mt-8 inline-block rounded-full bg-[#ffd21f] px-7 py-3 font-display font-extrabold text-[#10131a]">Lihat Unit →</a>
      </div>
      <div class="relative">
        <figure id="roomSlider" class="sticker relative rotate-2 rounded-[1.6rem] p-3">
          <div class="overflow-hidden rounded-[1.1rem]">
            <div id="roomTrack" class="flex" style="will-change: transform; transition: transform .9s cubic-bezier(.65,0,.35,1); backface-visibility: hidden;">
              <div class="w-full shrink-0">
                <img src="{{ asset('images/rooms/gambar rental ps.jpg') }}" alt="Ruang reguler Save Point PlayStation" class="block w-full object-cover" style="aspect-ratio:4/3" />
              </div>
              <div class="w-full shrink-0">
                <img src="{{ asset('images/rooms/gambar vip room.jpg') }}" alt="Ruang VIP Save Point PlayStation" class="block w-full object-cover" style="aspect-ratio:4/3" />
              </div>
              <div class="w-full shrink-0" aria-hidden="true">
                <img src="{{ asset('images/rooms/gambar rental ps.jpg') }}" alt="Ruang reguler Save Point PlayStation" class="block w-full object-cover" style="aspect-ratio:4/3" />
              </div>
            </div>
          </div>
          <div id="roomDots" class="mt-3 flex items-center justify-center gap-2">
            <button type="button" data-slide="0" aria-label="Ruang reguler" class="h-6 w-6 rounded-full border-2 border-[#10131a]" style="background:#ffd21f;"></button>
            <button type="button" data-slide="1" aria-label="Ruang VIP" class="h-6 w-6 rounded-full border-2 border-[#10131a]" style="background:rgba(16,19,26,.25);"></button>
          </div>
        </figure>
        <span id="roomChip" class="chip absolute -bottom-5 -left-4 -rotate-6 rounded-full bg-[#ffd21f] px-4 py-1.5 font-display text-sm font-extrabold uppercase tracking-wide text-[#10131a]" style="z-index:2; transition: opacity .35s ease;">★ Ruang Reguler</span>
      </div>
    </div>
  </section>



  {{-- FOOTER: jam operasional, kontak, navigasi --}}
  <style>
    .sp-footer-grid{display:grid;grid-template-columns:1fr;gap:2rem}
    @media(min-width:640px){.sp-footer-grid{grid-template-columns:1.2fr .8fr 1.4fr .8fr}}
    .sp-footer a{text-decoration:none}
    .sp-footer a:hover{text-decoration:underline}
  </style>
  <footer class="sp-footer relative z-10 mx-auto max-w-7xl px-6 pt-4" style="color:#fff;padding-bottom:8rem">
    <div class="sticker" style="background:#10131a;color:#fff;border:3px solid #10131a;border-radius:1.6rem;box-shadow:8px 8px 0 rgba(16,19,26,.9);padding:2.25rem">
      <div class="sp-footer-grid">
        <div>
          <p class="font-display" style="color:#ffd21f;font-size:1.5rem;line-height:1.15;font-weight:800;text-transform:uppercase;letter-spacing:.02em">Save Point<br>PlayStation</p>
          <p style="margin-top:.75rem;font-size:.875rem;font-weight:500;line-height:1.65;color:rgba(255,255,255,.8)">Rental PS4 &amp; PS5 per jam. Booking online, datang, langsung main.</p>
        </div>
        <div>
          <p class="font-display" style="color:#5ce8b5;font-size:.875rem;font-weight:800;text-transform:uppercase;letter-spacing:.12em">Jam Operasional</p>
          <p style="margin-top:.75rem;font-size:.875rem;font-weight:500;line-height:1.65;color:rgba(255,255,255,.85)">Setiap hari<br><span style="color:#ffd21f;font-weight:800">09.00–23.00 WIB</span></p>
        </div>
        <div>
          <p class="font-display" style="color:#5ce8b5;font-size:.875rem;font-weight:800;text-transform:uppercase;letter-spacing:.12em">Kontak &amp; Lokasi</p>
          <p style="margin-top:.75rem;font-size:.875rem;font-weight:500;line-height:1.65;color:rgba(255,255,255,.85)">Ada pertanyaan soal unit, harga, atau jadwal? Tanya lewat chatbot di pojok kanan bawah — dijawab langsung dari data unit kami. Untuk booking, login lalu pilih unit di katalog.</p>
        </div>
        <div>
          <p class="font-display" style="color:#5ce8b5;font-size:.875rem;font-weight:800;text-transform:uppercase;letter-spacing:.12em">Jelajahi</p>
          <p style="margin-top:.75rem;display:flex;flex-direction:column;gap:.6rem;font-size:.875rem;font-weight:700">
            <a href="#paket" style="color:#ffd21f">Katalog Unit</a>
            <a href="#cara-sewa" style="color:#ffd21f">Cara Sewa</a>
            <a href="{{ route('login') }}" data-goto style="color:#ffd21f">Login / Daftar</a>
          </p>
        </div>
      </div>
      <div style="margin-top:2rem;border-top:2px dashed rgba(255,255,255,.25);padding-top:1rem;font-size:.75rem;font-weight:500;color:rgba(255,255,255,.6)">
        © {{ now()->year }} Save Point PlayStation — savepointplaystation.my.id
      </div>
    </div>
  </footer>

  {{-- Tab bar bawah khusus HP: navigasi ikon + label ala aplikasi --}}
  <nav id="mobile-tabbar" class="fixed inset-x-0 bottom-0 z-40 px-3" style="padding-bottom: calc(.75rem + env(safe-area-inset-bottom));">
      <div class="mx-auto flex max-w-md items-stretch gap-1 rounded-full border-2 border-[#10131a] bg-white p-1.5 shadow-[5px_5px_0_rgba(16,19,26,0.9)]">
          <a href="#beranda"
             class="tab-item tab-active flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-1 py-1.5">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
              </svg>
              <span class="whitespace-nowrap text-[10px] font-bold leading-none">Beranda</span>
          </a>
          <a href="#tentang"
             class="tab-item flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-1 py-1.5">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
              </svg>
              <span class="whitespace-nowrap text-[10px] font-bold leading-none">Tentang</span>
          </a>
          <a href="#paket"
             class="tab-item flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-1 py-1.5">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607l-9.58-9.581A2.25 2.25 0 009.568 3z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
              </svg>
              <span class="whitespace-nowrap text-[10px] font-bold leading-none">Paket</span>
          </a>
          <a href="#cara-sewa"
             class="tab-item flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-1 py-1.5">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75h11.25M9 12h11.25M9 17.25h11.25" />
                  <circle cx="4.75" cy="6.75" r="1.15" fill="currentColor" stroke="none" />
                  <circle cx="4.75" cy="12" r="1.15" fill="currentColor" stroke="none" />
                  <circle cx="4.75" cy="17.25" r="1.15" fill="currentColor" stroke="none" />
              </svg>
              <span class="whitespace-nowrap text-[10px] font-bold leading-none">Cara Sewa</span>
          </a>
          @auth
              <a href="{{ route(auth()->user()->role === 'admin' ? 'dashboard.admin' : (auth()->user()->role === 'pegawai' ? 'dashboard.pegawai' : 'dashboard.pengguna')) }}" data-goto
                 class="tab-item flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-1 py-1.5">
                  <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                  </svg>
                  <span class="whitespace-nowrap text-[10px] font-bold leading-none">Dashboard</span>
              </a>
          @else
              <a href="{{ route('login') }}" data-goto
                 class="tab-item flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-1 py-1.5">
                  <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                  </svg>
                  <span class="whitespace-nowrap text-[10px] font-bold leading-none">Masuk</span>
              </a>
          @endauth
      </div>
  </nav>

  {{-- CHATBOT — tombol robot 2D gaya game di pojok kanan bawah + jendela chat. --}}
  <button type="button"
          id="chatbotToggle"
          aria-label="Buka chatbot"
          aria-expanded="false"
          aria-controls="chatbotPanel"
          class="btn-hard fixed bottom-5 right-5 z-[60] flex h-16 w-16 items-center justify-center rounded-full bg-[#ff4b2e]">
    <svg id="chatbotRobot" class="h-9 w-9" viewBox="0 0 32 32" shape-rendering="crispEdges" aria-hidden="true">
      <rect x="13" y="1" width="6" height="3" fill="#ffffff"/>
      <rect x="15" y="4" width="2" height="3" fill="#ffffff"/>
      <rect x="6" y="7" width="20" height="14" fill="#ffffff"/>
      <rect x="3" y="11" width="3" height="6" fill="#ffffff"/>
      <rect x="26" y="11" width="3" height="6" fill="#ffffff"/>
      <rect x="10" y="11" width="4" height="4" fill="#10131a"/>
      <rect x="18" y="11" width="4" height="4" fill="#10131a"/>
      <rect x="11" y="17" width="10" height="2" fill="#10131a"/>
      <rect x="9" y="22" width="14" height="6" fill="#ffffff"/>
      <rect x="10" y="28" width="4" height="3" fill="#ffffff"/>
      <rect x="18" y="28" width="4" height="3" fill="#ffffff"/>
    </svg>
    <svg id="chatbotClose" class="hidden h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
      <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
    </svg>
  </button>

  <div id="chatbotPanel"
       role="dialog"
       aria-label="Chatbot Save Point PlayStation"
       class="sticker fixed bottom-24 right-5 z-[60] hidden w-[calc(100vw-2.5rem)] max-w-sm flex-col overflow-hidden rounded-3xl text-[#10131a]">
    <div class="flex items-center gap-3 border-b-[3px] border-[#10131a] bg-[#ff4b2e] px-4 py-3">
      <span class="chip flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#ffd21f]">
        <svg class="h-6 w-6" viewBox="0 0 32 32" shape-rendering="crispEdges" aria-hidden="true">
          <rect x="13" y="1" width="6" height="3" fill="#ffffff"/>
          <rect x="15" y="4" width="2" height="3" fill="#ffffff"/>
          <rect x="6" y="7" width="20" height="14" fill="#ffffff"/>
          <rect x="3" y="11" width="3" height="6" fill="#ffffff"/>
          <rect x="26" y="11" width="3" height="6" fill="#ffffff"/>
          <rect x="10" y="11" width="4" height="4" fill="#10131a"/>
          <rect x="18" y="11" width="4" height="4" fill="#10131a"/>
          <rect x="11" y="17" width="10" height="2" fill="#10131a"/>
          <rect x="9" y="22" width="14" height="6" fill="#ffffff"/>
          <rect x="10" y="28" width="4" height="3" fill="#ffffff"/>
          <rect x="18" y="28" width="4" height="3" fill="#ffffff"/>
        </svg>
      </span>
      <div class="leading-tight text-white">
        <div class="font-display text-base font-extrabold uppercase tracking-wide">Bot Save Point</div>
        <div class="text-[11px] font-semibold text-white/85">Tanya soal sewa PS4 &amp; PS5</div>
      </div>
    </div>

    <div id="chatbotMessages" class="flex max-h-72 min-h-[12rem] flex-col gap-2.5 overflow-y-auto bg-white px-4 py-4 text-sm font-medium"></div>

    <div id="chatbotQuick" class="flex flex-wrap gap-2 bg-white px-4 pb-3"></div>

    <form id="chatbotForm" class="flex items-center gap-2 border-t-[3px] border-[#10131a] bg-white p-3" autocomplete="off">
      <input id="chatbotInput"
             type="text"
             maxlength="200"
             placeholder="Tulis pertanyaan..."
             class="min-w-0 flex-1 rounded-full border-[3px] border-[#10131a] bg-white px-4 py-2 text-sm font-medium text-[#10131a] placeholder-[#10131a]/40 focus:outline-none">
      <button type="submit"
              class="btn-hard rounded-full bg-[#ffd21f] px-4 py-2 font-display text-sm font-extrabold text-[#10131a]">
        Kirim
      </button>
    </form>
  </div>

  @php
    $minPrice = $units->min('price_per_hour');
    $botPrice = $minPrice
        ? 'Harga sewa mulai Rp' . number_format($minPrice, 0, ',', '.') . '/jam, tergantung unit. Harga tiap unit bisa kamu lihat di bagian "Pilih Unit" di atas.'
        : 'Harga tiap unit bisa kamu lihat di bagian "Pilih Unit" di atas.';
    $botAvailable = $units->where('status', 'available')->count();
    $botUnits = 'Saat ini ada ' . $units->count() . ' unit PS4 & PS5, dan ' . $botAvailable . ' di antaranya berstatus tersedia. Pakai filter PS4 / PS5 / VIP / Tersedia di katalog untuk memilih.';
  @endphp

  <script>
    // Chatbot AI (Gemini) lewat endpoint /chatbot. Kalau AI tidak aktif atau
    // tidak terjangkau, jawaban otomatis kembali ke kata kunci di array `topics`.
    (function () {
      var toggle = document.getElementById('chatbotToggle');
      var panel = document.getElementById('chatbotPanel');
      var robot = document.getElementById('chatbotRobot');
      var closeIcon = document.getElementById('chatbotClose');
      var messages = document.getElementById('chatbotMessages');
      var quick = document.getElementById('chatbotQuick');
      var form = document.getElementById('chatbotForm');
      var input = document.getElementById('chatbotInput');
      if (!toggle || !panel) return;

      var greeting = 'Halo! Aku bot Save Point PlayStation. Mau tanya apa hari ini?';
      var fallback = 'Maaf, aku belum paham pertanyaan itu. Coba pilih salah satu topik di bawah ya.';
      var topics = [
        { label: 'Cara sewa', keys: ['sewa', 'cara', 'booking', 'pesan'],
          answer: 'Pilih unit yang tersedia di katalog, tentukan tanggal, jam mulai, dan durasi, lalu lakukan pembayaran. Setelah itu datang sesuai jadwal dan unitmu siap dimainkan.' },
        { label: 'Harga', keys: ['harga', 'tarif', 'biaya', 'berapa', 'murah'],
          answer: @json($botPrice) },
        { label: 'Unit tersedia', keys: ['unit', 'tersedia', 'ps4', 'ps5', 'vip', 'konsol', 'console'],
          answer: @json($botUnits) },
        { label: 'Cara bayar', keys: ['bayar', 'pembayaran', 'qris', 'tunai', 'cash', 'wallet', 'dana', 'ovo', 'gopay'],
          answer: 'Pembayaran bisa dilakukan dengan tunai, QRIS, atau e-wallet.' },
        { label: 'Akun & login', keys: ['login', 'akun', 'daftar', 'masuk', 'tamu', 'guest', 'google'],
          answer: 'Untuk memesan unit kamu perlu login. Belum punya akun? Daftar dulu lewat halaman Login, atau masuk dengan akun Google.' }
      ];

      function addMessage(text, from) {
        var bubble = document.createElement('div');
        bubble.className = from === 'user'
          ? 'self-end max-w-[85%] rounded-2xl rounded-br-sm border-2 border-[#10131a] bg-[#ffd21f] px-3 py-2'
          : 'self-start max-w-[85%] rounded-2xl rounded-bl-sm border-2 border-[#10131a] bg-[#5ce8b5]/40 px-3 py-2';
        bubble.textContent = text;
        messages.appendChild(bubble);
        messages.scrollTop = messages.scrollHeight;
        return bubble;
      }

      function botSay(text) { setTimeout(function () { addMessage(text, 'bot'); }, 350); }

      function answerFor(text) {
        var q = text.toLowerCase();
        for (var i = 0; i < topics.length; i++) {
          for (var j = 0; j < topics[i].keys.length; j++) {
            if (q.indexOf(topics[i].keys[j]) !== -1) return topics[i].answer;
          }
        }
        return fallback;
      }

      // Riwayat percakapan dikirim ke backend supaya AI ingat konteks.
      var history = [];

      function askBot(text) {
        var past = history.slice(-6);
        history.push({ role: 'user', text: text });
        var typing = addMessage('Bot sedang mengetik...', 'bot');
        var tokenMeta = document.querySelector('meta[name="csrf-token"]');
        fetch('/chatbot', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': tokenMeta ? tokenMeta.getAttribute('content') : ''
          },
          body: JSON.stringify({ message: text, history: past })
        }).then(function (res) {
          if (!res.ok) throw new Error('ai_off');
          return res.json();
        }).then(function (data) {
          typing.remove();
          var reply = (data && data.reply) ? data.reply : answerFor(text);
          history.push({ role: 'bot', text: reply });
          addMessage(reply, 'bot');
        }).catch(function () {
          typing.remove();
          var reply = answerFor(text);
          history.push({ role: 'bot', text: reply });
          botSay(reply);
        });
      }

      topics.forEach(function (t) {
        var chipBtn = document.createElement('button');
        chipBtn.type = 'button';
        chipBtn.textContent = t.label;
        chipBtn.className = 'rounded-full border-2 border-[#10131a] bg-white px-3 py-1 text-xs font-extrabold text-[#10131a] transition hover:bg-[#ffd21f]';
        chipBtn.addEventListener('click', function () {
          addMessage(t.label, 'user');
          askBot(t.label);
        });
        quick.appendChild(chipBtn);
      });

      var greeted = false;
      function setOpen(state) {
        panel.classList.toggle('hidden', !state);
        panel.classList.toggle('flex', state);
        toggle.classList.toggle('is-open', state);
        robot.classList.toggle('hidden', state);
        closeIcon.classList.toggle('hidden', !state);
        toggle.setAttribute('aria-expanded', String(state));
        toggle.setAttribute('aria-label', state ? 'Tutup chatbot' : 'Buka chatbot');
        // Dibaca oleh auto-refresh agar chat tidak ter-reset saat sedang dipakai.
        window.__chatbotOpen = state;
        if (state && !greeted) { greeted = true; addMessage(greeting, 'bot'); }
        if (state) input.focus();
      }

      toggle.addEventListener('click', function () { setOpen(panel.classList.contains('hidden')); });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !panel.classList.contains('hidden')) setOpen(false);
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var text = input.value.trim();
        if (!text) return;
        addMessage(text, 'user');
        input.value = '';
        askBot(text);
      });
    })();
  </script>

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
      setTimeout(() => { hideLoader(); sessionStorage.setItem('spp-splash', '1'); }, Math.max(0, 1200 - (performance.now() - t0)));
    });
    window.addEventListener('pageshow', (e) => { if (e.persisted) hideLoader(); });

    document.querySelectorAll('[data-goto]').forEach((a) => {
      a.addEventListener('click', (e) => {
        e.preventDefault();
        showLoader('MEMUAT...');
        setTimeout(() => (window.location.href = a.href), splashSeen ? 0 : 600);
      });
    });
  </script>

  <script>
    // Filter katalog unit: Semua / PS4 / PS5 / VIP / Tersedia.
    // Murni sisi klien — data unit tetap dari server, filter hanya menyembunyikan kartu.
    (function () {
      const pills = document.querySelectorAll('#unitFilters .filter-pill');
      const cards = document.querySelectorAll('#unitGrid .unit-card');
      const emptyNote = document.getElementById('filterEmpty');
      if (!pills.length || !cards.length) return;
      pills.forEach((pill) => {
        pill.addEventListener('click', () => {
          pills.forEach((p) => {
            p.classList.remove('bg-[#ffd21f]');
            p.classList.add('bg-white');
          });
          pill.classList.add('bg-[#ffd21f]');
          pill.classList.remove('bg-white');
          const f = pill.getAttribute('data-filter');
          let shown = 0;
          cards.forEach((card) => {
            const match =
              f === 'all' ||
              (f === 'ps4' && card.dataset.console === 'ps4') ||
              (f === 'ps5' && card.dataset.console === 'ps5') ||
              (f === 'vip' && card.dataset.vip === '1') ||
              (f === 'available' && card.dataset.status === 'available');
            card.classList.toggle('hidden', !match);
            if (match) shown++;
          });
          if (emptyNote) emptyNote.classList.toggle('hidden', shown > 0);
        });
      });
    })();
  </script>

  <script>
    // AFRIAN_AUTO_REFRESH: ketersediaan unit dimuat ulang otomatis tiap 30 detik (hanya saat tab terlihat), posisi scroll dijaga
    // Reload ditunda selama jendela chatbot terbuka supaya percakapan tidak hilang.
    (function () {
      var KEY = 'afrianLandingScrollY';
      var y = sessionStorage.getItem(KEY);
      if (y !== null) {
        var restore = function () { window.scrollTo(0, parseInt(y, 10)); };
        restore();
        window.addEventListener('load', restore);
        sessionStorage.removeItem(KEY);
      }
      setInterval(function () {
        if (!document.hidden && !window.__chatbotOpen) {
          sessionStorage.setItem(KEY, String(window.scrollY));
          location.reload();
        }
      }, 30000);
    })();
  </script>
<script>
    // ===== Penanda menu aktif (pil putih) mengikuti klik & posisi scroll =====
    (function () {
      var links = Array.prototype.slice.call(document.querySelectorAll('#nav-links-wrap a.nav-link'));
      if (!links.length) return;
      var tabs = Array.prototype.slice.call(document.querySelectorAll('#mobile-tabbar a.tab-item'));
      var setActive = function (key) {
        links.forEach(function (a) { a.classList.toggle('nav-link-active', a.getAttribute('data-nav') === key); });
        tabs.forEach(function (a) { a.classList.toggle('tab-active', a.getAttribute('href') === '#' + key); });
      };
      tabs.forEach(function (a) {
        a.addEventListener('click', function () {
          var href = a.getAttribute('href') || '';
          if (href.charAt(0) === '#') setActive(href.slice(1));
        });
      });
      links.forEach(function (a) {
        a.addEventListener('click', function () { setActive(a.getAttribute('data-nav')); });
      });
      var sections = ['beranda', 'paket', 'cara-sewa', 'tentang']
        .map(function (id) { return document.getElementById(id); })
        .filter(Boolean);
      if ('IntersectionObserver' in window && sections.length) {
        var spy = new IntersectionObserver(function (entries) {
          entries.forEach(function (en) {
            if (en.isIntersecting) setActive(en.target.id);
          });
        }, { rootMargin: '-40% 0px -55% 0px' });
        sections.forEach(function (s) { spy.observe(s); });
      }
    })();
</script>
<script>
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

      // Histeresis: mengecil setelah turun ±40px, melebar setelah naik ±60px.
      // Gerakan kecil tidak membuat pill bolak-balik sehingga transisi lebih halus.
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

        if ((acc > 0) !== (d > 0)) acc = 0;  // arah berubah: mulai hitung ulang
        acc += d;

        if (acc > 40) setCompact(true);
        else if (acc < -60) setCompact(false);
      }

      window.addEventListener('scroll', function () {
        if (!ticking) {
          ticking = true;
          requestAnimationFrame(update);
        }
      }, { passive: true });

      update();
    })();
  </script>
  <script>
    // Slider ruangan (Tentang Kami): geser HANYA ke kanan. Reguler -> VIP -> (salinan reguler)
    // lalu kembali ke reguler tanpa animasi mundur. Titik di bawah gambar bisa diklik.
    (function () {
      var track = document.getElementById('roomTrack');
      var chip = document.getElementById('roomChip');
      var dots = document.querySelectorAll('#roomDots button');
      if (!track || !chip) return;

      var TRANS = track.style.transition;
      var labels = ['★ Ruang Reguler', '★ Ruang VIP', '★ Ruang Reguler'];
      var index = 0;

      function setDots(i) {
        dots.forEach(function (b, k) {
          b.style.background = (k === (i % 2)) ? '#ffd21f' : 'rgba(16,19,26,.25)';
        });
      }

      function moveTo(i) {
        index = i;
        track.style.transform = 'translate3d(-' + (i * 100) + '%, 0, 0)';
        chip.style.opacity = '0';
        setTimeout(function () {
          chip.textContent = labels[index];
          chip.style.opacity = '1';
        }, 350);
        setDots(i);
      }

      // Kembali ke slide pertama tanpa animasi (tampilannya sama dengan salinan).
      function reset() {
        track.style.transition = 'none';
        index = 0;
        track.style.transform = 'translate3d(0, 0, 0)';
        void track.offsetHeight;
        track.style.transition = TRANS;
        chip.textContent = labels[0];
        setDots(0);
      }

      function tick() {
        if (index === 2) { reset(); return; }
        moveTo(index + 1);
        if (index === 2) setTimeout(reset, 920);
      }

      dots.forEach(function (b) {
        b.addEventListener('click', function () {
          var target = Number(b.getAttribute('data-slide'));
          if (index === 2) reset();
          if (index === target) return;
          moveTo(target);
        });
      });

      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      setInterval(tick, 4000);
    })();
  </script>
</body>
</html>