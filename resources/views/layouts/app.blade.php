<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'LokaNugas — Pelacak Vibe & Kebisingan Spot Nugas')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <script src="{{ asset('js/charts.js') }}" defer></script>
</head>
<body>
  <header class="mobile-bar">
    <button type="button" class="btn" id="mobile-menu-open" aria-label="Buka menu navigasi">
      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2.5 4.5h11M2.5 8h11M2.5 11.5h11" stroke-linecap="round"/></svg>
      <span>Menu</span>
    </button>
    <a href="{{ route('home') }}" class="brand-name">LokaNugas</a>
    <a href="{{ route('spots.create') }}" class="btn primary">+ Spot</a>
  </header>

  <div class="app">
    <aside class="sidebar" id="app-sidebar" aria-label="Navigasi utama">
      <div style="display:flex;align-items:center;justify-content:space-between;">
        <a href="{{ route('home') }}" class="brand">
          <svg class="brand-mark" viewBox="0 0 28 28" fill="none" aria-hidden="true">
            <rect width="28" height="28" rx="7" fill="#fdf2f7" stroke="#f8dbe8"/>
            <path d="M7 16v-4M10.5 19V9M14 21V7M17.5 18v-8M21 15.5v-3" stroke="#b8336a" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <div>
            <div class="brand-name">LokaNugas</div>
            <div class="brand-scope">Radar Akustik · Bandung</div>
          </div>
        </a>
        <button type="button" class="btn" id="mobile-menu-close" style="display:none;" aria-label="Tutup menu">Tutup</button>
      </div>

      <div class="group-label">Eksplorasi</div>

      <a href="{{ route('home') }}" class="nav-item" @if(request()->routeIs('home')) aria-current="page" @endif>
        <span class="nav-item-main">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"><rect x="2" y="2" width="5" height="5" rx="1"/><rect x="9" y="2" width="5" height="5" rx="1"/><rect x="2" y="9" width="5" height="5" rx="1"/><rect x="9" y="9" width="5" height="5" rx="1"/></svg>
          <span>Ringkasan</span>
        </span>
      </a>

      <a href="{{ route('spots.index') }}" class="nav-item" @if(request()->routeIs('spots.index') || request()->routeIs('spots.show')) aria-current="page" @endif>
        <span class="nav-item-main">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"><path d="M8 14s4.5-4.1 4.5-7.8a4.5 4.5 0 1 0-9 0C3.5 9.9 8 14 8 14Z"/><circle cx="8" cy="6.2" r="1.4"/></svg>
          <span>Direktori Spot</span>
        </span>
      </a>

      <a href="{{ route('checkins.index') }}" class="nav-item" @if(request()->routeIs('checkins.index')) aria-current="page" @endif>
        <span class="nav-item-main">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"><path d="M2 8h2.5l2-4.5L9 12.5l2-4.5h3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <span>Laporan Live</span>
        </span>
      </a>

      <div class="group-label">Kontribusi</div>

      <a href="{{ route('spots.create') }}" class="nav-item" @if(request()->routeIs('spots.create')) aria-current="page" @endif>
        <span class="nav-item-main">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"><path d="M8 3v10M3 8h10" stroke-linecap="round"/></svg>
          <span>Tambah Spot Baru</span>
        </span>
      </a>

      <div class="bottom">
        <div class="scale-card">
          <div class="scale-title">Patokan Kebisingan</div>
          <div class="scale-list">
            <div class="scale-row">
              <span><i class="scale-dot" style="background:#247b50;"></i>Hening</span>
              <span class="num">&lt;46 dB</span>
            </div>
            <div class="scale-row">
              <span><i class="scale-dot" style="background:#247b50;"></i>Tenang</span>
              <span class="num">46–56 dB</span>
            </div>
            <div class="scale-row">
              <span><i class="scale-dot" style="background:#92400e;"></i>Sedang</span>
              <span class="num">57–65 dB</span>
            </div>
            <div class="scale-row">
              <span><i class="scale-dot" style="background:#c4242a;"></i>Ramai</span>
              <span class="num">&gt;65 dB</span>
            </div>
          </div>
        </div>
      </div>
    </aside>

    <main class="canvas">
      @if (session('status'))
        <div class="notice" role="status">
          <span>{{ session('status') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="notice error" role="alert">
          <span>Periksa kembali isian formulir: {{ $errors->first() }}</span>
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <script>
    (() => {
      const sidebar = document.getElementById('app-sidebar');
      const openBtn = document.getElementById('mobile-menu-open');
      const closeBtn = document.getElementById('mobile-menu-close');
      const syncCloseBtn = () => {
        if (closeBtn) closeBtn.style.display = window.innerWidth <= 860 ? 'inline-flex' : 'none';
      };
      syncCloseBtn();
      window.addEventListener('resize', syncCloseBtn);
      openBtn?.addEventListener('click', () => sidebar?.classList.add('open'));
      closeBtn?.addEventListener('click', () => sidebar?.classList.remove('open'));
    })();
  </script>
  @stack('scripts')
</body>
</html>
