@php
    $theme = auth()->check() && isset(auth()->user()->theme) ? auth()->user()->theme : 'dark';
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="{{ $theme }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SocioGram' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">

    <style>
        /* --------------------------------------------
           TOKENS (enhanced)
        -------------------------------------------- */
        :root {
            --sidebar-w: 280px;
            --sidebar-w-collapsed: 88px;
            --radius-xl: 28px;
            --radius-lg: 20px;
            --radius-md: 14px;
            --radius-sm: 10px;
            --transition: all 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            --grad-primary: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
            --grad-mid: linear-gradient(135deg, #c13fd4, #f7772c);
            --glow-primary: 0 8px 20px rgba(193,63,212,0.3);
        }

        [data-theme="dark"] {
            --bg: #03030c;
            --bg-elevated: #0c0c18;
            --surface: rgba(18, 18, 30, 0.75);
            --surface-strong: rgba(24, 24, 40, 0.92);
            --border: rgba(255,255,255,0.08);
            --border-light: rgba(255,255,255,0.12);
            --text: #f0f0fe;
            --text-secondary: #a0a0c0;
            --text-tertiary: #5a5a78;
            --shadow: 0 20px 35px -12px rgba(0,0,0,0.6);
            --shadow-sm: 0 4px 12px rgba(0,0,0,0.4);
            --input-bg: rgba(255,255,255,0.05);
            --hover-bg: rgba(255,255,255,0.06);
            --active-bg: rgba(193,63,212,0.15);
        }

        [data-theme="light"] {
            --bg: #fafafc;
            --bg-elevated: #ffffff;
            --surface: rgba(255,255,255,0.75);
            --surface-strong: rgba(255,255,255,0.95);
            --border: rgba(0,0,0,0.06);
            --border-light: rgba(0,0,0,0.1);
            --text: #0b0b14;
            --text-secondary: #5a5a6e;
            --text-tertiary: #8a8aa0;
            --shadow: 0 12px 30px -8px rgba(0,0,0,0.1);
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
            --input-bg: rgba(0,0,0,0.03);
            --hover-bg: rgba(0,0,0,0.04);
            --active-bg: rgba(193,63,212,0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', 'Plus Jakarta Sans', system-ui, sans-serif;
            font-size: 15px;
            line-height: 1.45;
            transition: background 0.2s ease;
            overflow-x: hidden;
        }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(193,63,212,0.3); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(193,63,212,0.6); }

        /* Guest layout – Instagram style */
        .guest-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: var(--bg);
        }
        .guest-container {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        .guest-card {
            background: var(--surface-strong);
            backdrop-filter: blur(24px);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-xl);
            padding: 40px 32px;
            box-shadow: var(--shadow);
            transition: transform 0.2s;
        }
        .guest-logo {
            text-align: center;
            font-size: 44px;
            font-weight: 800;
            letter-spacing: -1px;
            background: var(--grad-primary);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .guest-logo span {
            font-size: 48px;
            background: none;
            -webkit-text-fill-color: initial;
        }
        .guest-card form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .guest-card input {
            width: 100%;
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 12px 18px;
            font-size: 14px;
            color: var(--text);
            transition: var(--transition);
            outline: none;
        }
        .guest-card input:focus {
            border-color: #c13fd4;
            box-shadow: 0 0 0 3px rgba(193,63,212,0.2);
        }
        .guest-btn {
            background: var(--grad-primary);
            color: white;
            border: none;
            border-radius: 40px;
            padding: 12px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 8px;
        }
        .guest-btn:hover {
            transform: translateY(-1px);
            box-shadow: var(--glow-primary);
        }
        .guest-footer {
            text-align: center;
            margin-top: 28px;
            font-size: 14px;
            color: var(--text-secondary);
        }
        .guest-footer a {
            color: #c13fd4;
            text-decoration: none;
            font-weight: 600;
        }
        .guest-footer a:hover {
            text-decoration: underline;
        }
        .guest-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            color: var(--text-tertiary);
            font-size: 12px;
        }
        .guest-divider hr {
            flex: 1;
            border: none;
            height: 1px;
            background: var(--border);
        }
        /* Hide main app chrome on guest pages */
        .sg-sidebar, .sg-header, .sg-topbar, .sg-bottom-nav {
            display: none;
        }
        .sg-main {
            margin-left: 0;
            padding-top: 0;
        }
        .sg-content {
            padding: 0;
            max-width: none;
        }
        /* keep alerts inside guest card */
        .sg-alert {
            margin-bottom: 20px;
        }

        /* page transition */
        .sg-main {
            animation: pageFadeIn 0.4s ease-out;
        }
        @keyframes pageFadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ---------- SIDEBAR (desktop) ---------- */
        .sg-sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--surface);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding: 24px 16px 24px;
            z-index: 90;
            transition: var(--transition);
        }

        @media (max-width: 1024px) and (min-width: 769px) {
            .sg-sidebar { width: var(--sidebar-w-collapsed); padding: 24px 12px; }
            .sg-brand-name, .sg-nav-label, .sg-create-btn span:last-child, .sg-user-info { display: none; }
            .sg-brand { justify-content: center; }
            .sg-nav-item { justify-content: center; padding: 12px; }
            .sg-create-btn { justify-content: center; padding: 12px; width: auto; }
            .sg-user-card { justify-content: center; padding: 10px; }
            .sg-search-wrap { display: none; }
            .sg-nav-item.active::after { display: none; }
        }

        .sg-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px 28px;
            text-decoration: none;
        }
        .sg-brand-icon {
            width: 40px; height: 40px;
            background: var(--grad-primary);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            box-shadow: var(--glow-primary);
            transition: transform 0.2s;
        }
        .sg-brand:hover .sg-brand-icon { transform: rotate(-6deg) scale(1.05); }
        .sg-brand-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: var(--grad-primary);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sg-search-wrap { position: relative; margin-bottom: 24px; }
        .sg-search-input {
            width: 100%;
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 10px 16px 10px 40px;
            font-size: 14px;
            color: var(--text);
            transition: var(--transition);
        }
        .sg-search-input:focus { border-color: #c13fd4; box-shadow: 0 0 0 3px rgba(193,63,212,0.2); outline: none; }
        .sg-search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-size: 15px; opacity: 0.6; }
        .sg-search-results {
            position: absolute;
            top: calc(100% + 8px);
            left: 0; right: 0;
            background: var(--surface-strong);
            backdrop-filter: blur(24px);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            max-height: 360px;
            overflow-y: auto;
            z-index: 200;
            display: none;
        }
        .sg-search-results.open { display: block; animation: dropIn 0.2s ease; }

        /* ---------- NEW CLEAN INSTAGRAM STYLE TOP HEADER ---------- */
        .sg-header {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: 82px;
            background: var(--surface-strong);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 85;
        }

        .sg-header-left {
            display: flex;
            align-items: center;
        }

        .sg-header-logo {
            font-size: 34px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -1px;
            background: linear-gradient(135deg, #8b5cf6, #ec4899, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sg-header-center {
            flex: 1;
            display: flex;
            justify-content: center;
            padding: 0 40px;
        }

        .sg-header-search {
            width: 100%;
            max-width: 520px;
            height: 56px;
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 18px;
            position: relative;
            transition: 0.25s ease;
        }

        .sg-header-search:hover {
            border-color: var(--border-light);
        }

        .sg-header-search:focus-within {
            border-color: #a855f7;
            box-shadow: 0 0 0 4px rgba(168,85,247,.12);
        }

        .sg-search-svg {
            color: var(--text-tertiary);
            flex-shrink: 0;
        }

        .sg-header-search input {
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 16px;
            color: var(--text);
        }

        .sg-header-search input::placeholder {
            color: var(--text-secondary);
        }

        .sg-header-search-results {
            position: absolute;
            top: calc(100% + 12px);
            left: 0;
            right: 0;
            background: var(--surface-strong);
            backdrop-filter: blur(24px);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            max-height: 380px;
            overflow-y: auto;
            z-index: 210;
            display: none;
        }

        .sg-header-search-results.open {
            display: block;
        }

        .sg-header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .sg-header-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--input-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 22px;
            color: var(--text-secondary);
            position: relative;
            transition: .2s ease;
        }

        .sg-header-icon:hover {
            transform: translateY(-1px);
            background: var(--hover-bg);
            color: var(--text);
        }

        .sg-header-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            min-width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #ef4444;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            padding: 0 5px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.4);
        }

        .sg-header-profile-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
        }

        .sg-header-menu-btn {
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 50%;
            background: var(--input-bg);
            font-size: 24px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            transition: .2s ease;
        }

        .sg-header-menu-btn:hover {
            background: var(--hover-bg);
            color: var(--text);
        }

        .sg-header-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #a855f7;
            cursor: pointer; /* visual feedback only */
        }

        .sg-header-dropdown {
            position: absolute;
            top: calc(100% + 16px);
            right: 0;
            width: 240px;
            background: var(--surface-strong);
            backdrop-filter: blur(24px);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 8px 0;
            z-index: 220;
            display: none;
            animation: dropIn 0.18s ease;
        }

        .sg-header-dropdown.open {
            display: block;
        }

        /* MAIN CONTENT OFFSET (only for authenticated) */
        @auth
        .sg-main {
            margin-left: var(--sidebar-w);
            padding-top: 90px;  /* increased slightly to match new header height */
            transition: margin 0.25s, padding-top 0.2s;
        }
        @else
        .sg-main {
            margin-left: 0;
            padding-top: 0;
        }
        @endauth

        /* NAVIGATION & CARDS (existing) */
        .sg-nav { flex: 1; display: flex; flex-direction: column; gap: 4px; }
        .sg-nav-item, .sg-create-btn {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            border-radius: var(--radius-md);
            font-weight: 500;
            font-size: 15px;
            transition: var(--transition);
            text-decoration: none;
            color: var(--text-secondary);
            cursor: pointer;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
            font-family: inherit;
        }
        .sg-nav-item:hover, .sg-create-btn:hover { background: var(--hover-bg); color: var(--text); transform: translateX(4px); }
        .sg-nav-item.active {
            background: var(--active-bg);
            color: var(--text);
            font-weight: 600;
            position: relative;
        }
        .sg-nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 20%; bottom: 20%;
            width: 3px;
            background: var(--grad-primary);
            border-radius: 0 4px 4px 0;
        }
        .sg-nav-icon { font-size: 22px; width: 28px; text-align: center; transition: transform 0.2s; }
        .sg-nav-item:hover .sg-nav-icon { transform: scale(1.08); }
        .sg-nav-badge {
            background: #fd1d1d;
            color: white;
            font-size: 11px;
            font-weight: 700;
            min-width: 20px;
            height: 20px;
            border-radius: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 6px;
            margin-left: auto;
        }
        .sg-create-btn {
            background: var(--grad-primary);
            color: white !important;
            box-shadow: var(--glow-primary);
            margin-top: 12px;
        }
        .sg-create-btn:hover { transform: translateY(-2px) scale(1.01); box-shadow: 0 12px 28px rgba(193,63,212,0.4); }
        .sg-user-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: var(--radius-md);
            background: var(--input-bg);
            border: 1px solid var(--border);
            margin-top: 16px;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }
        .sg-user-card:hover { background: var(--hover-bg); border-color: var(--border-light); }
        .sg-user-av {
            width: 44px; height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid transparent;
            background: var(--grad-primary) border-box;
        }
        .sg-user-info { flex: 1; overflow: hidden; }
        .sg-user-name { font-weight: 700; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sg-user-handle { font-size: 12px; color: var(--text-tertiary); }
        .sg-dropdown {
            position: absolute;
            bottom: calc(100% + 10px);
            left: 0;
            right: 0;
            background: var(--surface-strong);
            backdrop-filter: blur(24px);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 8px 0;
            z-index: 110;
            display: none;
            animation: dropIn 0.18s ease;
        }
        .sg-dropdown.open { display: block; }
        .sg-dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 18px;
            color: var(--text);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            cursor: pointer;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
        }
        .sg-dropdown-item:hover { background: var(--hover-bg); padding-left: 24px; }
        .sg-dropdown-divider { height: 1px; background: var(--border); margin: 8px 0; }
        .theme-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        /* content cards */
        .sg-content {
            max-width: 960px;
            margin: 0 auto;
            padding: 0 28px 60px;
        }
        .sg-card {
            background: var(--surface);
            backdrop-filter: blur(18px);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-sm);
            transition: all 0.25s;
            overflow: hidden;
        }
        .sg-card:hover {
            border-color: var(--border-light);
            box-shadow: var(--shadow);
            transform: translateY(-2px);
        }

        /* alerts */
        .sg-alert {
            padding: 14px 18px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            backdrop-filter: blur(12px);
            animation: slideDown 0.25s ease;
        }
        .sg-alert.success { background: rgba(34,197,94,0.12); border-left: 4px solid #22c55e; color: #4ade80; }
        .sg-alert.error { background: rgba(239,68,68,0.12); border-left: 4px solid #ef4444; color: #f87171; }

        /* mobile only elements */
        .sg-topbar, .sg-bottom-nav { display: none; }

        /* responsive: hide header + adjust main on mobile */
        @media (max-width: 768px) {
            .sg-sidebar { display: none; }
            .sg-header { display: none; }
            .sg-topbar, .sg-bottom-nav { display: flex; }
            @auth
            .sg-main { margin-left: 0; padding-top: 70px; }
            @else
            .sg-main { margin-left: 0; padding-top: 0; }
            @endauth
            .sg-content { padding: 16px; }
            .sg-topbar {
                position: fixed; top: 0; left: 0; right: 0;
                height: 62px;
                background: var(--surface-strong);
                backdrop-filter: blur(28px);
                border-bottom: 1px solid var(--border);
                align-items: center;
                justify-content: space-between;
                padding: 0 16px;
                z-index: 95;
            }
            .sg-bottom-nav {
                position: fixed; bottom: 0; left: 0; right: 0;
                height: 68px;
                background: var(--surface-strong);
                backdrop-filter: blur(28px);
                border-top: 1px solid var(--border);
                align-items: center;
                justify-content: space-around;
                padding: 8px 12px;
                z-index: 95;
            }
            .sg-bottom-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 4px;
                text-decoration: none;
                color: var(--text-tertiary);
                font-size: 10px;
            }
            .sg-bottom-item.active { color: var(--text); }
            .sg-bottom-icon { font-size: 24px; }
            .sg-bottom-create {
                width: 52px; height: 52px;
                background: var(--grad-primary);
                border-radius: 28px;
                display: flex; align-items: center; justify-content: center;
                font-size: 26px;
                box-shadow: var(--glow-primary);
                transform: translateY(-8px);
            }
        }

        @keyframes dropIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    @stack('styles')
</head>
<body>

@guest
    {{-- Instagram‑style guest layout --}}
    <div class="guest-wrapper">
        <div class="guest-container">
            @if(session('success'))
                <div class="sg-alert success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="sg-alert error">⚠️ {{ session('error') }}</div>
            @endif
            <div class="guest-card">
                <div class="guest-logo">
                    <span>∞</span> SocioGram
                </div>
                @yield('content')
                <div class="guest-footer">
                    @if(Route::is('login'))
                        Don't have an account? <a href="{{ route('register') }}">Sign up</a>
                    @elseif(Route::is('register'))
                        Already have an account? <a href="{{ route('login') }}">Log in</a>
                    @else
                        <a href="{{ route('login') }}">Log in</a> &nbsp;|&nbsp;
                        <a href="{{ route('register') }}">Sign up</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@else
    {{-- DESKTOP SIDEBAR --}}
    <aside class="sg-sidebar" id="sgSidebar">
        <a href="{{ route('feed') }}" class="sg-brand">
            <div class="sg-brand-icon">∞</div>
            <span class="sg-brand-name">SocioGram</span>
        </a>

        <nav class="sg-nav">
            <a href="{{ route('feed') }}" class="sg-nav-item {{ request()->routeIs('feed') ? 'active' : '' }}">
                <span class="sg-nav-icon">{{ request()->routeIs('feed') ? '🏠' : '🏡' }}</span>
                <span class="sg-nav-label">Home</span>
            </a>
            <a href="{{ route('explore') }}" class="sg-nav-item {{ request()->routeIs('explore') ? 'active' : '' }}">
                <span class="sg-nav-icon">🔭</span>
                <span class="sg-nav-label">Explore</span>
            </a>
            <a href="{{ route('chat.index') }}" class="sg-nav-item {{ request()->routeIs('chat.*') ? 'active' : '' }}">
                <span class="sg-nav-icon">💬</span>
                <span class="sg-nav-label">Messages</span>
            </a>
            <a href="{{ route('notifications') }}" class="sg-nav-item {{ request()->routeIs('notifications') ? 'active' : '' }}">
                <span class="sg-nav-icon">🔔</span>
                <span class="sg-nav-label">Notifications</span>
                @if(auth()->user()->unreadNotifications()->count() > 0)
                    <span class="sg-nav-badge">{{ auth()->user()->unreadNotifications()->count() }}</span>
                @endif
            </a>
            <a href="{{ route('profile.show', auth()->user()->username) }}" class="sg-nav-item {{ request()->routeIs('profile.show') && request()->route('username') === auth()->user()->username ? 'active' : '' }}">
                <span class="sg-nav-icon">👤</span>
                <span class="sg-nav-label">Profile</span>
            </a>
            <a href="{{ route('settings.index') }}" class="sg-nav-item {{ request()->routeIs('settings*') ? 'active' : '' }}">
                <span class="sg-nav-icon">⚙️</span>
                <span class="sg-nav-label">Settings</span>
            </a>
            <div class="sg-nav-divider" style="height:1px; background:var(--border); margin:8px 0;"></div>
            <a href="{{ route('Post.create') }}" class="sg-create-btn">
                <span class="sg-nav-icon">✦</span>
                <span>Create Post</span>
            </a>
        </nav>

        <div style="position:relative">
            <div class="sg-user-card" id="userCardBtn">
                <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='.urlencode(auth()->user()->username) }}" class="sg-user-av">
                <div class="sg-user-info">
                    <div class="sg-user-name">{{ auth()->user()->name ?? auth()->user()->username }}</div>
                    <div class="sg-user-handle">{{ '@'.auth()->user()->username }}</div>
                </div>
                <span style="color:var(--text-tertiary);">⋯</span>
            </div>
            <div class="sg-dropdown" id="userDropdown">
                <a href="{{ route('profile.show', auth()->user()->username) }}" class="sg-dropdown-item">👤 Profile</a>
                <a href="{{ route('settings.index') }}" class="sg-dropdown-item">⚙️ Settings</a>
                <button class="sg-dropdown-item" id="themeToggleBtn">
                    <span class="theme-toggle">
                        <span>🎨 Theme</span>
                        <span id="themeIcon">🌙</span>
                    </span>
                </button>
                <div class="sg-dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sg-dropdown-item" style="color:#f87171;">🚪 Logout</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- =========================================
         CLEAN INSTAGRAM STYLE TOP HEADER
    ========================================= --}}
    <header class="sg-header">

        {{-- LEFT --}}
        <div class="sg-header-left">
            <a href="{{ route('feed') }}" class="sg-header-logo">
                SocioGram
            </a>
        </div>

        {{-- CENTER SEARCH --}}
        <div class="sg-header-center">
            <div class="sg-header-search" id="headerSearchWrapper">
                <svg
                    class="sg-search-svg"
                    xmlns="http://www.w3.org/2000/svg"
                    width="18"
                    height="18"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    id="headerSearch"
                    placeholder="Search users, posts..."
                >
                <div
                    class="sg-header-search-results"
                    id="headerSearchResults"
                ></div>
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="sg-header-right">

            {{-- Notification --}}
            <a href="{{ route('notifications') }}" class="sg-header-icon">
                🔔
                @if(auth()->user()->unreadNotifications()->count() > 0)
                    <span class="sg-header-badge">
                        {{ auth()->user()->unreadNotifications()->count() }}
                    </span>
                @endif
            </a>

            {{-- MENU + PROFILE --}}
            <div class="sg-header-profile-wrap">

                <button
                    id="headerUserBtn"
                    class="sg-header-menu-btn"
                >
                    ☰
                </button>

                <img
                    src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='.urlencode(auth()->user()->username) }}"
                    class="sg-header-avatar"
                >

                {{-- DROPDOWN --}}
                <div id="headerDropdown" class="sg-header-dropdown">
                    <a
                        href="{{ route('profile.show', auth()->user()->username) }}"
                        class="sg-dropdown-item"
                    >
                        👤 Profile
                    </a>
                    <a
                        href="{{ route('settings.index') }}"
                        class="sg-dropdown-item"
                    >
                        ⚙️ Settings
                    </a>
                    <a
                        href="{{ route('chat.index') }}"
                        class="sg-dropdown-item"
                    >
                        💬 Messages
                    </a>
                    <button
                        class="sg-dropdown-item"
                        id="themeToggleBtnHeader"
                    >
                        <span class="theme-toggle">
                            <span>🎨 Theme</span>
                            <span id="themeIconHeader">🌙</span>
                        </span>
                    </button>
                    <div class="sg-dropdown-divider"></div>
                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >
                        @csrf
                        <button
                            type="submit"
                            class="sg-dropdown-item"
                            style="color:#f87171;"
                        >
                            🚪 Logout
                        </button>
                    </form>
                </div>

            </div>

        </div>

    </header>

    {{-- MOBILE TOPBAR (visible only on mobile) --}}
    <header class="sg-topbar">
        <a href="{{ route('feed') }}" class="sg-brand-name" style="font-size: 22px;">SocioGram</a>
        <div style="display: flex; gap: 8px;">
            <button class="sg-icon-btn" id="mobSearchBtn" style="background: var(--input-bg); border-radius: 40px; width: 40px; height: 40px;">🔍</button>
            <a href="{{ route('notifications') }}" class="sg-icon-btn" style="background: var(--input-bg); border-radius: 40px; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">🔔</a>
        </div>
    </header>

    {{-- MOBILE BOTTOM NAV --}}
    <nav class="sg-bottom-nav">
        <a href="{{ route('feed') }}" class="sg-bottom-item {{ request()->routeIs('feed') ? 'active' : '' }}">
            <span class="sg-bottom-icon">{{ request()->routeIs('feed') ? '🏠' : '🏡' }}</span>
            <span>Home</span>
        </a>
        <a href="{{ route('explore') }}" class="sg-bottom-item {{ request()->routeIs('explore') ? 'active' : '' }}">
            <span class="sg-bottom-icon">🔭</span>
            <span>Explore</span>
        </a>
        <a href="{{ route('Post.create') }}" class="sg-bottom-create">✦</a>
        <a href="{{ route('notifications') }}" class="sg-bottom-item {{ request()->routeIs('notifications') ? 'active' : '' }}">
            <span class="sg-bottom-icon">🔔</span>
            <span>Alerts</span>
        </a>
        <a href="{{ route('profile.show', auth()->user()->username) }}" class="sg-bottom-item {{ request()->routeIs('profile.show') && request()->route('username') === auth()->user()->username ? 'active' : '' }}">
            <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='.urlencode(auth()->user()->username) }}" style="width: 28px; height: 28px; border-radius: 50%; border: 1.5px solid var(--border);">
        </a>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="sg-main">
        <div class="sg-content">
            @if(session('success'))
                <div class="sg-alert success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="sg-alert error">⚠️ {{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </main>

    {{-- MOBILE SEARCH OVERLAY --}}
    <div class="sg-mob-search" id="mobSearchOverlay" style="display: none; position: fixed; inset: 0; background: var(--surface-strong); backdrop-filter: blur(40px); z-index: 200; padding: 80px 20px 20px;">
        <button id="mobSearchClose" style="position: absolute; top: 20px; right: 20px; background: var(--input-bg); border: none; border-radius: 40px; width: 44px; height: 44px; font-size: 20px;">✕</button>
        <div style="background: var(--input-bg); border-radius: 50px; padding: 12px 20px; display: flex; gap: 12px;">
            <span>🔍</span>
            <input type="text" id="mobSearchInput" placeholder="Search users, posts…" style="flex:1; background: none; border: none; color: var(--text); outline: none; font-size: 16px;">
        </div>
        <div id="mobSearchResults" style="margin-top: 24px; max-height: 60vh; overflow-y: auto;"></div>
    </div>
@endguest

<script>
    (function(){
        // DOM elements
        const $ = id => document.getElementById(id);
        const sidebarSearch = $('sidebarSearch');
        const sidebarResults = $('sidebarResults');
        const headerSearch = $('headerSearch');
        const headerResults = $('headerSearchResults');
        const mobSearchBtn = $('mobSearchBtn');
        const mobOverlay = $('mobSearchOverlay');
        const mobClose = $('mobSearchClose');
        const mobInput = $('mobSearchInput');
        const mobResults = $('mobSearchResults');
        const userCard = $('userCardBtn');
        const userDrop = $('userDropdown');
        const themeBtn = $('themeToggleBtn');
        const headerUserBtn = $('headerUserBtn');       // now the ☰ button
        const headerDropdown = $('headerDropdown');
        const themeBtnHeader = $('themeToggleBtnHeader');
        let searchTimeout;

        // Theme logic (shared)
        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('userTheme', theme);
            const iconSidebar = document.getElementById('themeIcon');
            const iconHeader = document.getElementById('themeIconHeader');
            if(iconSidebar) iconSidebar.innerText = theme === 'dark' ? '🌙' : '☀️';
            if(iconHeader) iconHeader.innerText = theme === 'dark' ? '🌙' : '☀️';
            fetch('{{ route("settings.updateTheme") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                body: JSON.stringify({ theme: theme })
            }).catch(e => console.warn);
        }

        // Attach theme listeners (both sidebar and header)
        if(themeBtn) {
            themeBtn.addEventListener('click', (e) => {
                e.preventDefault();
                const current = document.documentElement.getAttribute('data-theme');
                const newTheme = current === 'dark' ? 'light' : 'dark';
                setTheme(newTheme);
            });
        }
        if(themeBtnHeader) {
            themeBtnHeader.addEventListener('click', (e) => {
                e.preventDefault();
                const current = document.documentElement.getAttribute('data-theme');
                const newTheme = current === 'dark' ? 'light' : 'dark';
                setTheme(newTheme);
            });
        }

        // Core search function (reusable)
        async function performSearch(query, resultContainer, isMobile = false) {
            if(query.length < 2) {
                resultContainer.innerHTML = '';
                resultContainer.classList.remove('open');
                return;
            }
            try {
                const res = await fetch(`/search?q=${encodeURIComponent(query)}`);
                const data = await res.json();
                let html = '';
                (data.users || []).forEach(u => {
                    html += `<a href="/${u.username}" class="sg-search-row" style="display:flex; gap:12px; padding:12px; border-bottom:1px solid var(--border); text-decoration:none; color:var(--text);">
                                <img src="${u.avatar || 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='+encodeURIComponent(u.username)}" style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
                                <div><strong>${u.username}</strong><div style="font-size:12px; color:var(--text-tertiary)">${u.name || ''}</div></div>
                            </a>`;
                });
                if(!html) html = `<div style="padding:24px; text-align:center; color:var(--text-tertiary)">No results for “${query}”</div>`;
                resultContainer.innerHTML = html;
                resultContainer.classList.add('open');
            } catch(e) { resultContainer.innerHTML = '<div style="padding:24px;color:#f87171;">Error loading results</div>'; resultContainer.classList.add('open'); }
        }

        // --- Sidebar search ---
        if(sidebarSearch) {
            sidebarSearch.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                const val = e.target.value.trim();
                if(val.length < 2) { sidebarResults.classList.remove('open'); return; }
                searchTimeout = setTimeout(() => performSearch(val, sidebarResults, false), 300);
            });
            document.addEventListener('click', (e) => {
                if(!sidebarSearch.contains(e.target) && !sidebarResults.contains(e.target)) sidebarResults.classList.remove('open');
            });
        }

        // --- Header search (desktop) ---
        if(headerSearch) {
            headerSearch.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                const val = e.target.value.trim();
                if(val.length < 2) { headerResults.classList.remove('open'); return; }
                searchTimeout = setTimeout(() => performSearch(val, headerResults, false), 300);
            });
            document.addEventListener('click', (e) => {
                const wrapper = document.getElementById('headerSearchWrapper');
                if(wrapper && !wrapper.contains(e.target)) headerResults.classList.remove('open');
            });
        }

        // --- Mobile search ---
        if(mobSearchBtn) {
            mobSearchBtn.addEventListener('click', () => mobOverlay.style.display = 'block');
            mobClose.addEventListener('click', () => mobOverlay.style.display = 'none');
            mobInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                const val = e.target.value.trim();
                searchTimeout = setTimeout(() => performSearch(val, mobResults, true), 350);
            });
        }

        // --- Sidebar user dropdown ---
        if(userCard && userDrop) {
            userCard.addEventListener('click', (e) => { e.stopPropagation(); userDrop.classList.toggle('open'); });
            document.addEventListener('click', (e) => { if(!userCard.contains(e.target) && !userDrop.contains(e.target)) userDrop.classList.remove('open'); });
        }

        // --- Header menu dropdown ---
        if(headerUserBtn && headerDropdown) {
            headerUserBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                headerDropdown.classList.toggle('open');
            });
            document.addEventListener('click', (e) => {
                if(!headerUserBtn.contains(e.target) && !headerDropdown.contains(e.target)) {
                    headerDropdown.classList.remove('open');
                }
            });
        }

        // Auto-dismiss alerts
        setTimeout(() => {
            document.querySelectorAll('.sg-alert').forEach(el => {
                el.style.transition = 'opacity 0.4s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 400);
            });
        }, 4500);

        // Keyboard shortcuts: "/" focus search
        document.addEventListener('keydown', (e) => {
            if(e.key === '/' && !['INPUT','TEXTAREA'].includes(document.activeElement.tagName)) {
                e.preventDefault();
                if(window.innerWidth <= 768) {
                    if(mobSearchBtn) mobSearchBtn.click();
                } else {
                    if(headerSearch) headerSearch.focus();
                    else if(sidebarSearch) sidebarSearch.focus();
                }
            }
            if(e.key === 'Escape') {
                if(mobOverlay) mobOverlay.style.display = 'none';
                if(sidebarResults) sidebarResults.classList.remove('open');
                if(headerResults) headerResults.classList.remove('open');
                if(headerDropdown) headerDropdown.classList.remove('open');
                if(userDrop) userDrop.classList.remove('open');
            }
        });
    })();
</script>
@stack('scripts')
</body>
</html>
