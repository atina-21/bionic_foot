<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <title>@yield('title', 'Bionic Fott')</title>

  {{-- <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}"> --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    /* =============================== */
    /* GLOBAL THEME */
    body.fb-body {
      background: #263951;
      color: #ffffff;
      font-family: 'Inter', sans-serif;
      margin: 0;
    }

    a {
      text-decoration: none;
    }

    .fb-container {
      max-width: 1250px;
      margin: auto;
      padding: 40px 20px;
    }

    /* =============================== */
    /* HEADER BAR */
    .fb-header {
      background: white;
      padding: 12px 0;
      border-bottom: 1px solid #e2e2e2;
      position: sticky;
      top: 0;
      z-index: 50;
    }

    .fb-header-inner {
      max-width: 1250px;
      margin: auto;
      padding: 0 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    /* BRAND LEFT */
    .brand {
      font-size: 1.7rem;
      font-weight: 800;
      color: #263951;
      margin-right: 30px;
      white-space: nowrap;
    }

    /* NAV CENTER */
    .nav-center {
      display: flex;
      gap: 22px;
      align-items: center;
      justify-content: center;
      flex: 1;
    }

    .nav-link {
      color: #222;
      font-size: 1rem;
      font-weight: 600;
      padding-bottom: 3px;
      border-bottom: 2px solid transparent;
      transition: 0.2s;
    }

    .nav-link:hover {
      color: #2596be;
      border-bottom: 2px solid #2596be;
    }

    /* RIGHT AREA */
    .header-logos {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-right: 12px;
    }

    .header-logo {
      height: 38px;
      width: auto;
      object-fit: contain;
      filter: drop-shadow(0 0 1px #0003);
    }

    /* LOGIN BUTTON */
    .btn-login {
      background: #263951;
      color: white;
      padding: 8px 16px;
      border-radius: 6px;
      font-size: 0.9rem;
      font-weight: 600;
      white-space: nowrap;
      transition: 0.2s;
    }

    .btn-login:hover {
      background: #1b2942;
    }

    /* USER MENU */
    .user-menu {
      display: flex;
      align-items: center;
      gap: 15px;
      font-size: 0.95rem;
      color: #222;
      white-space: nowrap;
    }

    .logout {
      color: #d94141;
      font-weight: 600;
    }
    
    /* =============================== */
    /* HERO SECTION */
    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 60px;
      padding: 60px 0;
    }

    .hero-left {
      flex: 1.2;
    }

    .hero-title {
      font-size: 2.8rem;
      font-weight: 900;
      color: #ffffff;
      margin-bottom: 14px;
      /* line-height: 1.2; */
    }

    .hero-overview {
      font-size: 1.2rem;
      color: #e6eef9;
      margin-bottom: 25px;
      line-height: 1.7;
    }

    .btn-primary {
      background: #ffffff;
      color: #1f6feb;
      padding: 12px 26px;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 700;
      display: inline-block;
    }

    .hero-right {
      flex: 1;
    }

    .hero-video {
      width: 100%;
      border-radius: 12px;
      box-shadow: 0px 8px 18px rgba(0,0,0,0.35);
      border: 4px solid rgba(255,255,255,0.3);
    }

    /* =============================== */
    /* CONTENT SECTIONS */
    .content-section {
        background: #f8fafe;      /* warna mendekati putih */
        padding: 60px 40px;
        border-radius: 16px;
        margin-top: 40px;
    }

    .content-section h2 {
      font-size: 1.9rem;
      font-weight: 800;
      color: #263951;
      margin-bottom: 12px;
    }

    .content-section p,
    .content-section li {
      font-size: 1.15rem;
      color: #263951;
      line-height: 1.7;
    }

    /* =============================== */
    /* FEATURE BOXES */
    .feature-section {
      margin-top: 50px;
      text-align: center;
    }

    .feature-title {
      font-size: 2rem;
      font-weight: 800;
      color: #ffffff;
      margin-bottom: 10px;
    }

    .feature-subtitle {
      color: #dbe7ff;
      margin-bottom: 40px;
      font-size: 1.1rem;
    }

    .feature-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 25px;
    }

    .feature-card {
      background: #f8fafe;
      padding: 30px 22px;
      border-radius: 16px;
      color: #263951;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .feature-card h3 {
      font-size: 1.3rem;
      font-weight: 800;
      margin-bottom: 10px;
    }

    /* =============================== */
    /* OVERVIEW SECTION */
    .overview-section {
      background: #f8fafe;       /* putih lembut */
      padding: 70px 40px;
      border-radius: 18px;
      margin-top: 60px;
      box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    }

    .overview-inner {
      max-width: 900px;
      margin: auto;
    }

    .overview-title {
      font-size: 2rem;
      font-weight: 800;
      text-align: center;
      color: #263951;
      margin-bottom: 18px;
    }

    .overview-text {
      font-size: 1.15rem;
      line-height: 1.7;
      color: #263951;
      margin-bottom: 18px;
    }

    .overview-list {
      margin: 0 0 25px 18px;
      padding: 0;
      color: #263951;
    }

    .overview-list li {
      font-size: 1.1rem;
      margin-bottom: 6px;
    }

    /* =============================== */
    /* STATISTIC BOXES */
    .stats-section {
      margin-top: 60px;
      display: flex;
      justify-content: space-between;
      text-align: center;
      padding: 30px 0;
    }

    .stat-item {
      flex: 1;
    }

    .stat-value {
      font-size: 2rem;
      font-weight: 900;
      color: #ffffff;
    }

    .stat-label {
      color: #dbe7ff;
      font-size: 1rem;
    }

    /* =============================== */
    /* CTA BLOCK */
    .cta-section {
      margin-top: 70px;
      padding: 60px 30px;
      background: #1c2b44;
      border-radius: 16px;
      text-align: center;
    }

    .cta-title {
      font-size: 2rem;
      font-weight: 900;
      margin-bottom: 10px;
    }

    .cta-desc {
      font-size: 1.1rem;
      margin-bottom: 25px;
      color: #dbe7ff;
    }

    /* =============================== */
    /* FOOTER */
    .fb-footer {
      background: #111722;
      color: #bbbbbb;
      padding: 40px 0;
      margin-top: 60px;
    }

    .footer-inner {
      max-width: 1250px;
      margin: auto;
      padding: 0 20px;

      display: flex;
      justify-content: space-between;
      font-size: 0.95rem;
    }

    /* =============================== */
    /* RESPONSIVE (MOBILE FIRST) */
    @media (max-width: 850px) {
      .hero {
        flex-direction: column;
        text-align: center;
      }

      .hero-title {
        font-size: 2.2rem;
      }

      .hero-overview {
        font-size: 1.1rem;
      }

      .footer-inner {
        flex-direction: column;
        gap: 12px;
        text-align: center;
      }

      .fb-header-inner {
        flex-direction: column;
        gap: 10px;
      }

      .overview-section {
        padding: 50px 25px;
      }

      .overview-title {
        font-size: 1.7rem;
      }

      .overview-text {
        font-size: 1.05rem;
      }
    }
  </style>
</head>

<body class="fb-body">

  {{-- HEADER --}}
    <header class="fb-header">
        <div class="fb-header-inner">

        {{-- LEFT: BRAND --}}
        <a href="{{ url('/') }}" class="brand">Bionic Foot</a>

        {{-- CENTER NAV --}}
        <nav class="nav-center">
            {{-- <a href="{{ url('/') }}" class="nav-link">Monitoring</a> --}}
            {{-- <a href="{{ route('monitoring.index') }}" class="nav-link">Monitoring</a> --}}
        </nav>

        {{-- RIGHT: LOGOS + LOGIN --}}
        <div class="right" style="display:flex;align-items:center;gap:18px;">

            <div class="header-logos">
            <img src="{{ asset('images/ub_logo.png') }}" class="header-logo">
            <img src="{{ asset('images/upn_logo.png') }}" class="header-logo">
            </div>

            @guest
            <a href="{{ route('login') }}" class="btn-login">Login</a>
            @else
            <div class="user-menu">
                <span>{{ Auth::user()->name }}</span>

                <a href="{{ route('logout') }}"
                onclick="event.preventDefault();document.getElementById('logout-form').submit();"
                class="logout">Logout</a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
                </form>
            </div>
            @endguest

        </div>
        </div>
    </header>

  {{-- CONTENT --}}
  <main class="fb-container">
    @yield('content')
  </main>

  {{-- FOOTER --}}
  <footer class="fb-footer">
    <div class="footer-inner">
      {{-- <span>© {{ date('Y') }} FunBionic</span> --}}
      <span>© 2025 Radesma Technologies. All rights reserved.</span>
    </div>
  </footer>

  <script>
    window.APP = {
      csrfToken: '{{ csrf_token() }}',
      userRole: '{{ Auth::check() ? Auth::user()->role : null }}'
    };
  </script>

  {{-- <script src="{{ asset('assets/js/app.js') }}"></script> --}}
  @stack('scripts')

</body>
</html>
