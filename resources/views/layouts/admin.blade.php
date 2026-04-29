<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Starlume</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Fonts: Playfair Display (display) + DM Sans (body) --}}
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Playfair+Display:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    {{-- Core admin CSS --}}
    <link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">

    {{-- Layout-specific enhancements --}}
    <style>
        /* ── SIDEBAR SECTION LABELS ────────────────────── */
        .menu-section-label {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--muted);
            padding: 16px 14px 5px;
            white-space: nowrap;
            overflow: hidden;
            transition: opacity .25s, height .25s var(--ease), padding .25s var(--ease);
        }

        .sidebar.collapsed .menu-section-label {
            opacity: 0;
            height: 0;
            padding-top: 0;
            padding-bottom: 0;
        }

        /* ── SIDEBAR NAV BADGE ─────────────────────────── */
        .nav-badge {
            margin-left: auto;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 9px;
            background: var(--pink);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: opacity .2s, transform .2s var(--ease-bounce);
        }

        .menu-item.active .nav-badge {
            background: rgba(255,255,255,.28);
        }

        .sidebar.collapsed .nav-badge {
            opacity: 0;
            transform: scale(0);
            pointer-events: none;
        }

        /* ── SIDEBAR USER CARD ─────────────────────────── */
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background: var(--bg);
            margin-bottom: 6px;
            overflow: hidden;
            white-space: nowrap;
            transition: all .2s var(--ease);
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--grad);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(232,64,138,.28);
        }

        .user-info { overflow: hidden; transition: opacity .25s, width .3s var(--ease); }

        .user-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }

        .user-role {
            font-size: 11px;
            color: var(--muted);
        }

        .sidebar.collapsed .user-info { opacity: 0; width: 0; pointer-events: none; }

        /* ── SIDEBAR SEPARATOR ──────────────────────────── */
        .sidebar-sep {
            height: 1px;
            background: var(--border);
            margin: 8px 4px;
        }

        /* ── ACTIVE LEFT ACCENT BAR ─────────────────────── */
        .menu-item.active::before {
            content: '';
            position: absolute;
            left: -16px;
            top: 7px;
            bottom: 7px;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: rgba(255,255,255,.55);
        }

        /* ── TOPBAR IMPROVEMENTS ────────────────────────── */
        .topbar {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 28px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border-soft);
        }

        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            color: var(--muted);
            margin-left: 2px;
        }

        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
            transition: color .15s;
            display: flex;
            align-items: center;
        }

        .breadcrumb a:hover { color: var(--pink); }

        .breadcrumb i.sep {
            width: 13px;
            height: 13px;
            opacity: .35;
        }

        .breadcrumb-current {
            color: var(--text);
            font-weight: 500;
        }

        /* Search */
        .topbar-search {
            position: relative;
            width: 210px;
            transition: width .25s var(--ease);
        }

        .topbar-search:focus-within { width: 290px; }

        .topbar-search > i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 14px;
            height: 14px;
            color: var(--muted);
            pointer-events: none;
        }

        .topbar-search input {
            width: 100%;
            padding: 8px 40px 8px 30px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background: var(--card);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            outline: none;
            transition: all .2s var(--ease);
            box-shadow: var(--shadow-sm);
        }

        .topbar-search input:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 3px rgba(155,114,245,.12);
        }

        .topbar-search input::placeholder { color: var(--muted); font-size: 12.5px; }

        .search-kbd {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 9.5px;
            font-weight: 600;
            color: var(--muted);
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 1px 5px;
            pointer-events: none;
            transition: opacity .2s;
        }

        .topbar-search:focus-within .search-kbd { opacity: 0; }

        /* Notification button with live dot */
        .notif-btn { position: relative; }

        .notif-dot {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--pink);
            border: 1.5px solid var(--card);
            animation: pulse-pink 2.2s ease-in-out infinite;
        }

        @keyframes pulse-pink {
            0%, 100% { box-shadow: 0 0 0 0 rgba(232,64,138,.4); }
            50%       { box-shadow: 0 0 0 4px rgba(232,64,138,0); }
        }

        .topbar-divider {
            width: 1px;
            height: 18px;
            background: var(--border);
            flex-shrink: 0;
        }

        /* Flash messages */
        .flash-msg {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            color: var(--green);
            font-weight: 500;
            padding: 6px 12px;
            border-radius: var(--radius-sm);
            background: var(--green-light);
            border: 1px solid rgba(15,179,125,.2);
            animation: flash-in .3s var(--ease) both;
            white-space: nowrap;
        }

        .flash-msg i { width: 13px; height: 13px; flex-shrink: 0; }

        .flash-msg.is-error {
            color: var(--red);
            background: var(--red-light);
            border-color: rgba(239,68,68,.2);
        }

        @keyframes flash-in {
            from { opacity: 0; transform: translateY(-4px) scale(.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ── PAGE ENTRY ANIMATION ───────────────────────── */
        @keyframes page-in {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .main-content > *:not(.topbar) {
            animation: page-in .3s var(--ease) both;
        }

        .main-content > *:nth-child(2) { animation-delay: .03s; }
        .main-content > *:nth-child(3) { animation-delay: .07s; }
        .main-content > *:nth-child(4) { animation-delay: .11s; }
        .main-content > *:nth-child(5) { animation-delay: .15s; }

        /* ── RESPONSIVE ─────────────────────────────────── */
        @media (max-width: 900px) {
            .topbar-search,
            .breadcrumb,
            .topbar-divider { display: none; }
        }

        @media (max-width: 768px) {
            .topbar { padding-bottom: 12px; margin-bottom: 18px; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- Mobile sidebar overlay --}}
<div id="sidebarOverlay" class="sidebar-overlay"></div>

<div class="admin-layout">

    {{-- ══════════════════════════════════════════════════════ --}}
    {{--  SIDEBAR                                              --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <aside class="sidebar" id="sidebar">

        <div>
            {{-- ── Logo ──────────────────────────────────── --}}
            <div class="sidebar-header" style="margin-bottom:14px;">
                <div class="logo-badge">
                    <i data-lucide="sparkles"></i>
                </div>
                <span class="logo-text" style="letter-spacing:-.3px;">Starlume</span>
            </div>

            {{-- ── User card ───────────────────────────────── --}}
            <div class="sidebar-user">
                <div class="user-avatar">
                    {{ strtoupper(substr(session('admin_name', 'A'), 0, 1)) }}
                </div>
                <div class="user-info">
                    <div class="user-name">{{ session('admin_name', 'Artist') }}</div>
                    <div class="user-role">Portfolio Admin</div>
                </div>
            </div>

            {{-- ── MAIN ──────────────────────────────────── --}}
            <p class="menu-section-label">Main</p>
            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}"
                   class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   data-label="Dashboard">
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </a>
            </nav>

            {{-- ── PORTFOLIO ─────────────────────────────── --}}
            <p class="menu-section-label">Portfolio</p>
            <nav class="sidebar-menu">
                <a href="{{ route('artworks.index') }}"
                   class="menu-item {{ request()->routeIs('artworks.*') ? 'active' : '' }}"
                   data-label="Artworks">
                    <i data-lucide="palette"></i>
                    <span>Artworks</span>
                </a>

                <a href="{{ route('storyworks.index') }}"
                   class="menu-item {{ request()->routeIs('storyworks.*') ? 'active' : '' }}"
                   data-label="Stories">
                    <i data-lucide="book-open"></i>
                    <span>Stories</span>
                </a>
            </nav>

            {{-- ── CLIENTS ───────────────────────────────── --}}
            <p class="menu-section-label">Clients</p>
            <nav class="sidebar-menu">
                <a href="{{ route('commissions.index') }}"
                   class="menu-item {{ request()->routeIs('commissions.*') ? 'active' : '' }}"
                   data-label="Commissions">
                    <i data-lucide="message-square"></i>
                    <span>Commissions</span>
                    <span class="nav-badge">2</span>
                </a>
            </nav>
        </div>

        {{-- ── SIDEBAR FOOTER ──────────────────────────── --}}
        <div class="sidebar-footer">

            <button id="themeToggle"
                class="menu-item"
                style="background:none;border:none;width:100%;text-align:left;cursor:pointer;"
                data-label="Toggle Theme"
                aria-label="Toggle dark mode">
                <i data-lucide="moon" id="themeIcon"></i>
                <span>Toggle Theme</span>
            </button>

            <div class="sidebar-sep"></div>

            <a href="{{ route('home') }}" target="_blank"
               class="menu-item" data-label="View Site">
                <i data-lucide="external-link"></i>
                <span>View Site</span>
            </a>

            <a href="{{ route('logout') }}"
               class="menu-item" data-label="Logout"
               onclick="return confirm('Log out of Starlume Admin?')">
                <i data-lucide="log-out"></i>
                <span>Logout</span>
            </a>

        </div>

    </aside>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{--  MAIN CONTENT                                         --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <main class="main-content">

        {{-- ── TOPBAR ──────────────────────────────────── --}}
        <header class="topbar">

            {{-- Mobile hamburger --}}
            <button id="menuToggle" class="menu-btn topbar-btn" aria-label="Open sidebar menu">
                <i data-lucide="menu"></i>
            </button>

            {{-- Desktop sidebar collapse --}}
            <button id="collapseBtn" class="collapse-btn topbar-btn" aria-label="Collapse sidebar">
                <i data-lucide="panel-left"></i>
            </button>

            {{-- Breadcrumb --}}
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" aria-label="Home">
                    <i data-lucide="home" style="width:13px;height:13px;"></i>
                </a>
                <i data-lucide="chevron-right" class="sep"></i>
                <span class="breadcrumb-current">@yield('title', 'Dashboard')</span>
            </nav>

            <div style="flex:1;min-width:0;"></div>

            {{-- ⌘K Global search --}}
            <div class="topbar-search">
                <i data-lucide="search"></i>
                <input type="text" id="globalSearch" placeholder="Quick search…" autocomplete="off" aria-label="Global search">
                <span class="search-kbd">⌘K</span>
            </div>

            <div class="topbar-divider"></div>

            {{-- Notifications --}}
            <button class="topbar-btn notif-btn" aria-label="View notifications" title="Notifications (2 unread)">
                <i data-lucide="bell"></i>
                <span class="notif-dot" aria-hidden="true"></span>
            </button>

            {{-- Theme toggle (topbar shortcut) --}}
            <button class="topbar-btn" id="themeToggleTop" aria-label="Toggle theme" title="Toggle light/dark mode">
                <i data-lucide="moon" id="themeIconTop"></i>
            </button>

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="flash-msg" role="status">
                    <i data-lucide="check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="flash-msg is-error" role="alert">
                    <i data-lucide="alert-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

        </header>

        {{-- ── PAGE CONTENT ────────────────────────────── --}}
        @yield('content')

    </main>

</div>

{{-- ── TOAST ───────────────────────────────────────────────── --}}
<div id="toast" class="toast" data-name="{{ session('admin_name', 'Admin') }}" role="status" aria-live="polite">
    <i data-lucide="check-circle" class="toast-icon"></i>
    <span class="toast-text">Welcome back</span>
</div>

{{-- ── SCRIPTS ──────────────────────────────────────────────── --}}
<script src="{{ asset('js/admin/admin.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    lucide.createIcons();

    /* ── UNIFIED THEME SYSTEM ──────────────────────────────── */
    function applyTheme(dark) {
        document.body.classList.toggle('dark', dark);
        localStorage.setItem('theme', dark ? 'dark' : 'light');

        const icon = dark ? 'sun' : 'moon';
        ['themeIcon', 'themeIconTop'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.setAttribute('data-lucide', icon);
        });

        lucide.createIcons();
    }

    /* Restore saved preference (admin.js also does this but we keep both in sync) */
    if (localStorage.getItem('theme') === 'dark') {
        applyTheme(true);
    }

    document.getElementById('themeToggle')?.addEventListener('click', () =>
        applyTheme(!document.body.classList.contains('dark'))
    );

    document.getElementById('themeToggleTop')?.addEventListener('click', () =>
        applyTheme(!document.body.classList.contains('dark'))
    );

    /* ── ⌘K / CTRL+K → FOCUS SEARCH ───────────────────────── */
    document.addEventListener('keydown', e => {
        if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
            e.preventDefault();
            const search = document.getElementById('globalSearch');
            search?.focus();
            search?.select();
        }
        /* ESC → blur search */
        if (e.key === 'Escape') {
            document.getElementById('globalSearch')?.blur();
        }
    });

    /* ── AUTO-DISMISS FLASH MESSAGES ───────────────────────── */
    document.querySelectorAll('.flash-msg').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity .4s ease, transform .4s ease';
            el.style.opacity    = '0';
            el.style.transform  = 'translateY(-4px) scale(.97)';
            setTimeout(() => el.remove(), 420);
        }, 4500);
    });
});
</script>

@stack('scripts')

</body>
</html>