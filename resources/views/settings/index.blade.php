@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<style>
    .premium-card {
        background: var(--bg-glass);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        box-shadow: var(--card-shadow);
    }
    .btn-gradient {
        background: linear-gradient(135deg, #7c3aed, #ec4899);
        color: white;
        border-radius: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-gradient:hover { transform: translateY(-2px); opacity: 0.9; }

    .settings-nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        border-radius: 12px;
        color: var(--text-primary);
        text-decoration: none;
        transition: 0.3s;
    }
    .settings-nav-link:hover { background: var(--nav-hover-bg); }
    .nav-active { background: var(--nav-hover-bg); border-left: 4px solid #7c3aed; font-weight: 600; }
</style>

<div class="flex flex-col md:flex-row gap-8">
    <aside class="w-full md:w-1/4 space-y-2">
        <h2 class="text-2xl font-bold mb-6 px-4">⚙️ Settings</h2>

        <a href="{{ route('settings.index') }}" class="settings-nav-link {{ request()->routeIs('settings.index') ? 'nav-active' : '' }}">
            <span>🏠</span> General
        </a>

        {{-- ARCHIVE LINK ADDED HERE --}}
        <a href="{{ route('archive.index') }}" class="settings-nav-link {{ request()->routeIs('archive*') ? 'nav-active' : '' }}">
            <span>📦</span> Archive
        </a>

        <a href="{{ route('settings.privacy') }}" class="settings-nav-link {{ request()->routeIs('settings.privacy') ? 'nav-active' : '' }}">
            <span>🔒</span> Privacy
        </a>

        <a href="{{ route('settings.password') }}" class="settings-nav-link {{ request()->routeIs('settings.password') ? 'nav-active' : '' }}">
            <span>🔑</span> Password
        </a>

        <a href="{{ route('settings.blocked') }}" class="settings-nav-link {{ request()->routeIs('settings.blocked') ? 'nav-active' : '' }}">
            <span>🚫</span> Blocked Users
        </a>
    </aside>

    <div class="flex-1 space-y-6">
        <div class="premium-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold">Account Privacy</h3>
                    <p class="text-sm text-muted">Only approved followers can see your content.</p>
                </div>
                <form action="{{ route('settings.updatePrivacy') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_private" value="1" class="sr-only peer" {{ $user->is_private ? 'checked' : '' }} onchange="this.form.submit()">
                        <div class="w-14 h-7 bg-gray-600 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-gradient-to-r peer-checked:from-purple-600 peer-checked:to-pink-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all"></div>
                    </label>
                </form>
            </div>
        </div>

        <div class="premium-card p-6">
            <h3 class="text-lg font-semibold mb-4">Appearance</h3>
            <form action="{{ route('settings.updateTheme') }}" method="POST" class="flex gap-4">
                @csrf
                @method('PATCH')
                <select name="theme" class="flex-1 bg-black/20 border border-white/10 rounded-xl px-4 py-2 outline-none">
                    <option value="dark" {{ $user->theme === 'dark' ? 'selected' : '' }}>🌙 Dark Mode</option>
                    <option value="light" {{ $user->theme === 'light' ? 'selected' : '' }}>☀️ Light Mode</option>
                </select>
                <button type="submit" class="btn-gradient px-6 py-2">Apply</button>
            </form>
        </div>
    </div>
</div>
@endsection
