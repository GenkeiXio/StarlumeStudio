<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Starlume Studio') — A cozy corner of art & stories</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&family=Caveat:wght@500;600&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    <style>
        /* ===== CSS VARIABLES ===== */
        :root {
            --pink-100: #fce7f3;
            --pink-200: #fbcfe8;
            --pink-300: #f9a8d4;
            --pink-400: #f472b6;
            --pink-500: #ec4899;
            --pink-600: #db2777;
            --pink-700: #be185d;

            --lavender-100: #ede9fe;
            --lavender-200: #ddd6fe;
            --lavender-300: #c4b5fd;
            --lavender-400: #a78bfa;

            --mint-100: #d1fae5;
            --mint-200: #a7f3d0;

            --cream: #faf9f7;
            --warm-white: #fffef9;
            --charcoal: #2d2438;
            --muted: #8b7fa3;
            --border: #ede8f5;

            --gradient-hero: linear-gradient(135deg, #fce4ec 0%, #ede7f6 40%, #e3f2fd 100%);
            --gradient-soft: linear-gradient(160deg, #fdf2f8 0%, #f5f3ff 50%, #eff6ff 100%);

            --shadow-sm: 0 2px 8px rgba(100, 80, 140, 0.08);
            --shadow-md: 0 6px 24px rgba(100, 80, 140, 0.12);
            --shadow-lg: 0 16px 48px rgba(100, 80, 140, 0.16);

            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --radius-xl: 32px;

            --nav-height: 64px;

            --font-display: 'Playfair Display', Georgia, serif;
            --font-body: 'DM Sans', sans-serif;
            --font-accent: 'Caveat', cursive;
        }

        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; -webkit-font-smoothing: antialiased; }
        body {
            font-family: var(--font-body);
            background: var(--cream);
            color: var(--charcoal);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-size: 15px;
            line-height: 1.6;
        }
        main { flex: 1; }
        img { max-width: 100%; display: block; }
        a { text-decoration: none; color: inherit; }
        button { cursor: pointer; font-family: var(--font-body); border: none; background: none; }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--lavender-100); }
        ::-webkit-scrollbar-thumb { background: var(--pink-300); border-radius: 99px; }

        /* ===== NAV ===== */
        .nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255,255,255,0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            height: var(--nav-height);
        }
        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 16px;
            color: var(--charcoal);
            white-space: nowrap;
        }
        .nav-brand-icon {
            color: var(--pink-500);
            flex-shrink: 0;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 99px;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .nav-link:hover {
            color: var(--charcoal);
            background: var(--lavender-100);
        }
        .nav-link.active {
            background: var(--pink-500);
            color: white;
        }
        .nav-link i { width: 15px; height: 15px; }

        /* Login / Auth button */
        .nav-auth {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 99px;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            transition: all 0.2s ease;
            white-space: nowrap;
            cursor: pointer;
        }
        .nav-auth:hover {
            color: var(--charcoal);
            background: var(--lavender-100);
        }

        /* Hamburger */
        .nav-hamburger {
            display: none;
            align-items: center;
            justify-content: center;
            width: 38px; height: 38px;
            border-radius: var(--radius-sm);
            background: var(--lavender-100);
            color: var(--charcoal);
            flex-shrink: 0;
        }
        .nav-hamburger i { width: 18px; height: 18px; }

        /* Mobile nav drawer */
        .nav-drawer {
            display: none;
            position: fixed;
            top: var(--nav-height);
            left: 0; right: 0;
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            padding: 16px 24px 24px;
            z-index: 99;
            flex-direction: column;
            gap: 4px;
        }
        .nav-drawer.open { display: flex; }
        .nav-drawer .nav-link {
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-size: 15px;
        }
        .nav-drawer .nav-auth { padding: 12px 16px; border-radius: var(--radius-sm); font-size: 15px; }

        /* ===== HERO BANNER ===== */
        .hero-banner {
            background: var(--gradient-hero);
            padding: 80px 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .hero-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 20% 50%, rgba(249,168,212,0.3) 0%, transparent 60%),
                        radial-gradient(ellipse at 80% 30%, rgba(196,181,253,0.3) 0%, transparent 60%),
                        radial-gradient(ellipse at 60% 80%, rgba(147,210,255,0.2) 0%, transparent 60%);
            pointer-events: none;
        }
        .hero-banner-inner { position: relative; z-index: 1; max-width: 640px; margin: 0 auto; }

        /* Page hero */
        .page-hero {
            background: var(--gradient-hero);
            padding: 56px 24px 48px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .page-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 30% 60%, rgba(249,168,212,0.25) 0%, transparent 55%),
                        radial-gradient(ellipse at 75% 25%, rgba(196,181,253,0.25) 0%, transparent 55%);
            pointer-events: none;
        }
        .page-hero-inner { position: relative; z-index: 1; max-width: 600px; margin: 0 auto; }
        .page-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--pink-600);
            margin-bottom: 14px;
        }
        .page-label i { width: 12px; height: 12px; }
        .page-hero h1 {
            font-family: var(--font-display);
            font-size: clamp(28px, 5vw, 44px);
            font-weight: 700;
            color: var(--charcoal);
            line-height: 1.2;
            margin-bottom: 12px;
        }
        .page-hero p {
            font-size: 15px;
            color: var(--muted);
        }

        /* ===== TYPOGRAPHY ===== */
        h1, h2, h3 { font-family: var(--font-display); line-height: 1.2; }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 99px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.22s ease;
            cursor: pointer;
            border: none;
            white-space: nowrap;
        }
        .btn i { width: 16px; height: 16px; }
        .btn-primary {
            background: var(--pink-500);
            color: white;
            box-shadow: 0 4px 14px rgba(236,72,153,0.35);
        }
        .btn-primary:hover {
            background: var(--pink-600);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(236,72,153,0.42);
        }
        .btn-secondary {
            background: white;
            color: var(--charcoal);
            border: 1.5px solid var(--border);
            box-shadow: var(--shadow-sm);
        }
        .btn-secondary:hover {
            background: var(--lavender-100);
            border-color: var(--lavender-300);
            transform: translateY(-1px);
        }
        .btn-sm { padding: 8px 18px; font-size: 13px; }
        .btn-sm i { width: 14px; height: 14px; }

        /* ===== CARDS ===== */
        .card {
            background: white;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            overflow: hidden;
            transition: all 0.25s ease;
            box-shadow: var(--shadow-sm);
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        /* ===== TAGS / CHIPS ===== */
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            background: var(--lavender-100);
            color: var(--lavender-400);
            border: 1.5px solid transparent;
            cursor: pointer;
            transition: all 0.18s ease;
            white-space: nowrap;
        }
        .chip:hover { background: var(--lavender-200); }
        .chip.active {
            background: var(--pink-500);
            color: white;
            border-color: var(--pink-500);
        }

        /* ===== FOOTER ===== */
        .footer {
            background: white;
            border-top: 1px solid var(--border);
            padding: 28px 24px;
        }
        .footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .footer-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
            color: var(--charcoal);
        }
        .footer-brand i { color: var(--pink-400); width: 16px; height: 16px; }
        .footer-copy {
            font-size: 13px;
            color: var(--muted);
        }

        /* ===== SECTION WRAPPER ===== */
        .section { padding: 64px 24px; }
        .section-sm { padding: 40px 24px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .container-sm { max-width: 900px; margin: 0 auto; }

        /* ===== GRID ===== */
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        /* ===== UTILITY ===== */
        .text-muted { color: var(--muted); }
        .text-pink { color: var(--pink-500); }
        .text-center { text-align: center; }
        .flex { display: flex; }
        .flex-col { flex-direction: column; }
        .items-center { align-items: center; }
        .justify-center { justify-content: center; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .gap-4 { gap: 16px; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 12px; }
        .mb-4 { margin-bottom: 16px; }
        .mb-6 { margin-bottom: 24px; }
        .mb-8 { margin-bottom: 32px; }
        .mt-4 { margin-top: 16px; }

        /* ===== SEARCH INPUT ===== */
        .search-wrap {
            position: relative;
            max-width: 400px;
            margin: 0 auto 20px;
        }
        .search-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px; height: 16px;
            color: var(--muted);
            pointer-events: none;
        }
        .search-input {
            width: 100%;
            padding: 11px 16px 11px 40px;
            border-radius: 99px;
            border: 1.5px solid var(--border);
            background: white;
            font-family: var(--font-body);
            font-size: 14px;
            color: var(--charcoal);
            outline: none;
            transition: border-color 0.18s;
            box-shadow: var(--shadow-sm);
        }
        .search-input::placeholder { color: var(--muted); }
        .search-input:focus { border-color: var(--pink-300); }

        /* ===== FILTER CHIPS ROW ===== */
        .filter-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: center;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            .grid-3 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .grid-3, .grid-2 { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .nav-hamburger { display: flex; }
            .hero-banner { padding: 60px 20px; }
            .section { padding: 48px 20px; }
            .footer-inner { flex-direction: column; align-items: flex-start; gap: 8px; }
        }

        /* ===== PAGE ANIMATIONS ===== */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes floatStar {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(10deg); }
        }
        .animate-fadeup { animation: fadeUp 0.6s ease both; }
        .animate-fadeup-d1 { animation: fadeUp 0.6s 0.1s ease both; }
        .animate-fadeup-d2 { animation: fadeUp 0.6s 0.2s ease both; }
        .animate-fadeup-d3 { animation: fadeUp 0.6s 0.3s ease both; }
        .float-star { animation: floatStar 3s ease-in-out infinite; display: inline-block; }
    </style>

    @stack('styles')
</head>
<body>

<!-- ===== NAV ===== -->
<nav class="nav">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="nav-brand">
            <i data-lucide="sparkles" class="nav-brand-icon" style="width:20px;height:20px;"></i>
            Starlume Studio
        </a>

        <!-- Desktop links -->
        <ul class="nav-links">
            <li>
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i data-lucide="home"></i> Home
                </a>
            </li>
            <li>
                <a href="{{ route('gallery') }}" class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}">
                    <i data-lucide="palette"></i> Gallery
                </a>
            </li>
            <li>
                <a href="{{ route('stories') }}" class="nav-link {{ request()->routeIs('stories') ? 'active' : '' }}">
                    <i data-lucide="book-open"></i> Stories
                </a>
            </li>
            <li>
                <a href="{{ route('commissions') }}" class="nav-link {{ request()->routeIs('commissions') ? 'active' : '' }}">
                    <i data-lucide="message-square"></i> Commissions
                </a>
            </li>
            
            @if(session()->has('admin_id'))
                <li style="position:relative;">
                    <div class="nav-auth" id="userMenuBtn">
                        <i data-lucide="user"></i>
                        {{ session('admin_name') }}
                    </div>

                    <!-- DROPDOWN -->
                    <div id="userDropdown" style=" display:none; position:absolute; right:0; top:40px; background:white; border:1px solid #eee; border-radius:12px; padding:10px; box-shadow:0 6px 20px rgba(0,0,0,0.1); min-width:160px; z-index:999;">
                        <a href="{{ route('admin.dashboard') }}" style="display:block;padding:8px 10px;">Dashboard</a>
                        <a href="{{ route('logout') }}" style="display:block;padding:8px 10px;">Logout</a>
                    </div>
                </li>
                @else
                <li>
                    <a href="{{ route('login') }}" class="nav-auth">
                        <i data-lucide="log-in"></i> Log In
                    </a>
                </li>
            @endif
        </ul>

        <!-- Mobile hamburger -->
        <button class="nav-hamburger" id="hamburgerBtn" aria-label="Toggle menu">
            <i data-lucide="menu"></i>
        </button>
    </div>

    <!-- Mobile drawer -->
    <div class="nav-drawer" id="navDrawer">
        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
            <i data-lucide="home"></i> Home
        </a>
        <a href="{{ route('gallery') }}" class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}">
            <i data-lucide="palette"></i> Gallery
        </a>
        <a href="{{ route('stories') }}" class="nav-link {{ request()->routeIs('stories') ? 'active' : '' }}">
            <i data-lucide="book-open"></i> Stories
        </a>
        <a href="{{ route('commissions') }}" class="nav-link {{ request()->routeIs('commissions') ? 'active' : '' }}">
            <i data-lucide="message-square"></i> Commissions
        </a>
        <a href="{{ route('login') }}" class="nav-auth">
            <i data-lucide="log-in"></i> Log In
        </a>
    </div>
</nav>

<!-- ===== MAIN ===== -->
<main>
    @yield('content')
</main>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <i data-lucide="sparkles"></i>
            Starlume Studio
        </div>
        <p class="footer-copy">© {{ date('Y') }} Starlume Studio. All rights reserved.</p>
    </div>
</footer>

<script>
    // Init Lucide icons
    lucide.createIcons();

    // Hamburger toggle
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const navDrawer = document.getElementById('navDrawer');
    if (hamburgerBtn && navDrawer) {
        hamburgerBtn.addEventListener('click', () => {
            navDrawer.classList.toggle('open');
            const isOpen = navDrawer.classList.contains('open');
            hamburgerBtn.innerHTML = isOpen
                ? '<i data-lucide="x"></i>'
                : '<i data-lucide="menu"></i>';
            lucide.createIcons();
        });
    }

    const btn = document.getElementById('userMenuBtn');
    const dropdown = document.getElementById('userDropdown');

    if (btn && dropdown) {
        btn.addEventListener('click', () => {
            dropdown.style.display =
                dropdown.style.display === 'block' ? 'none' : 'block';
        });

        document.addEventListener('click', function (e) {
            if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });
    }
</script>

@stack('scripts')
</body>
</html>
