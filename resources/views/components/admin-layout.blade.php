<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel' }} — Bekasi Green</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ═══ ADMIN SCOPED STYLES ═══ */
        .adm * { box-sizing: border-box !important; }
        .adm { font-family: 'Inter', sans-serif !important; margin: 0 !important; display: flex !important; height: 100vh !important; overflow: hidden !important; background: #f8fafc !important; color: #111827 !important; }

        /* Scrollbar */
        .adm .adm-main::-webkit-scrollbar { width: 6px; }
        .adm .adm-main::-webkit-scrollbar-track { background: transparent; }
        .adm .adm-main::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 999px; }

        /* ── SIDEBAR ── */
        .adm .adm-side { width: 280px !important; min-width: 280px !important; background: #f9fafb !important; border-right: 1px solid #e5e7eb !important; display: flex !important; flex-direction: column !important; height: 100vh !important; }

        .adm .adm-side-brand { padding: 28px 28px 24px !important; display: flex !important; align-items: center !important; gap: 14px !important; }
        .adm .adm-side-brand-icon { width: 44px !important; height: 44px !important; background: linear-gradient(135deg, #15803d, #166534) !important; border-radius: 12px !important; display: flex !important; align-items: center !important; justify-content: center !important; color: #fff !important; flex-shrink: 0 !important; }
        .adm .adm-side-brand-icon svg { width: 22px !important; height: 22px !important; }
        .adm .adm-side-brand h1 { font-size: 20px !important; font-weight: 800 !important; color: #14532d !important; line-height: 1.2 !important; margin: 0 !important; }
        .adm .adm-side-brand p { font-size: 13px !important; color: #6b7280 !important; margin: 2px 0 0 !important; }

        .adm .adm-side-cta { padding: 0 20px 20px !important; }
        .adm .adm-side-cta button { width: 100% !important; padding: 12px 16px !important; background: linear-gradient(135deg, #15803d, #166534) !important; color: #fff !important; border: none !important; border-radius: 12px !important; font-size: 14px !important; font-weight: 600 !important; cursor: pointer !important; display: flex !important; align-items: center !important; justify-content: center !important; gap: 8px !important; transition: all .2s !important; }
        .adm .adm-side-cta button:hover { background: linear-gradient(135deg, #166534, #14532d) !important; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(22,101,52,.3); }
        .adm .adm-side-cta button svg { width: 18px !important; height: 18px !important; }

        .adm .adm-side-nav { flex: 1 !important; padding: 0 16px !important; display: flex !important; flex-direction: column !important; gap: 4px !important; }
        .adm .adm-side-nav a { display: flex !important; align-items: center !important; gap: 14px !important; padding: 12px 16px !important; border-radius: 12px !important; font-size: 15px !important; font-weight: 500 !important; color: #374151 !important; text-decoration: none !important; transition: all .15s !important; }
        .adm .adm-side-nav a:hover { background: #f3f4f6 !important; color: #111827 !important; }
        .adm .adm-side-nav a.active { background: #15803d !important; color: #fff !important; font-weight: 600 !important; box-shadow: 0 2px 8px rgba(22,101,52,.25) !important; }
        .adm .adm-side-nav a.active svg { color: #fff !important; }
        .adm .adm-side-nav a svg { width: 22px !important; height: 22px !important; color: #9ca3af !important; flex-shrink: 0 !important; }

        .adm .adm-side-ft { padding: 16px !important; border-top: 1px solid #e5e7eb !important; margin-top: auto !important; display: flex !important; flex-direction: column !important; gap: 4px !important; }
        .adm .adm-side-ft a { display: flex !important; align-items: center !important; gap: 14px !important; padding: 12px 16px !important; border-radius: 12px !important; font-size: 15px !important; font-weight: 500 !important; color: #6b7280 !important; text-decoration: none !important; transition: all .15s !important; }
        .adm .adm-side-ft a:hover { background: #f3f4f6 !important; color: #374151 !important; }
        .adm .adm-side-ft a svg { width: 22px !important; height: 22px !important; color: #9ca3af !important; flex-shrink: 0 !important; }

        /* ── TOPBAR ── */
        .adm .adm-topbar { height: 72px !important; background: #fff !important; border-bottom: 1px solid #e5e7eb !important; display: flex !important; align-items: center !important; padding: 0 32px !important; gap: 24px !important; flex-shrink: 0 !important; }
        .adm .adm-topbar-search { flex: 1 !important; max-width: 480px !important; position: relative !important; }
        .adm .adm-topbar-search svg { position: absolute !important; left: 16px !important; top: 50% !important; transform: translateY(-50%) !important; width: 18px !important; height: 18px !important; color: #9ca3af !important; pointer-events: none !important; }
        .adm .adm-topbar-search input { width: 100% !important; padding: 10px 16px 10px 44px !important; border: 1px solid #e5e7eb !important; border-radius: 10px !important; font-size: 14px !important; background: #f9fafb !important; color: #374151 !important; outline: none !important; transition: all .2s !important; }
        .adm .adm-topbar-search input:focus { border-color: #15803d !important; background: #fff !important; box-shadow: 0 0 0 3px rgba(21,128,61,.1) !important; }
        .adm .adm-topbar-right { margin-left: auto !important; display: flex !important; align-items: center !important; gap: 8px !important; }
        .adm .adm-topbar-right button { width: 40px !important; height: 40px !important; border: none !important; background: transparent !important; border-radius: 10px !important; display: flex !important; align-items: center !important; justify-content: center !important; cursor: pointer !important; color: #6b7280 !important; transition: all .15s !important; }
        .adm .adm-topbar-right button:hover { background: #f3f4f6 !important; color: #374151 !important; }
        .adm .adm-topbar-right button svg { width: 22px !important; height: 22px !important; }
        .adm .adm-topbar-avatar { width: 40px !important; height: 40px !important; border-radius: 10px !important; overflow: hidden !important; margin-left: 8px !important; flex-shrink: 0 !important; }
        .adm .adm-topbar-avatar img { width: 100% !important; height: 100% !important; object-fit: cover !important; display: block !important; }

        /* ── MAIN CONTENT ── */
        .adm .adm-content { flex: 1 !important; display: flex !important; flex-direction: column !important; min-width: 0 !important; }
        .adm .adm-main { flex: 1 !important; overflow-y: auto !important; background: #f8fafc !important; padding: 32px 40px !important; }
        .adm .adm-main-inner { max-width: 1280px !important; }

        /* ── FOOTER ── */
        .adm .adm-footer { background: #fff !important; border-top: 1px solid #e5e7eb !important; padding: 16px 40px !important; display: flex !important; justify-content: space-between !important; align-items: center !important; font-size: 13px !important; color: #9ca3af !important; flex-shrink: 0 !important; }
        .adm .adm-footer a { color: #9ca3af !important; text-decoration: none !important; margin-left: 24px !important; transition: color .15s !important; }
        .adm .adm-footer a:hover { color: #374151 !important; }

        /* ═══ DARK MODE ═══ */
        .dark .adm { background: #0f172a !important; color: #e2e8f0 !important; }
        .dark .adm .adm-main::-webkit-scrollbar-thumb { background: #475569; }
        .dark .adm .adm-side { background: #1e293b !important; border-right-color: #334155 !important; }
        .dark .adm .adm-side-brand h1 { color: #4ade80 !important; }
        .dark .adm .adm-side-brand p { color: #94a3b8 !important; }
        .dark .adm .adm-side-nav a { color: #cbd5e1 !important; }
        .dark .adm .adm-side-nav a:hover { background: #334155 !important; color: #f1f5f9 !important; }
        .dark .adm .adm-side-nav a.active { background: #15803d !important; color: #fff !important; }
        .dark .adm .adm-side-nav a svg { color: #64748b !important; }
        .dark .adm .adm-side-nav a.active svg { color: #fff !important; }
        .dark .adm .adm-side-ft { border-top-color: #334155 !important; }
        .dark .adm .adm-side-ft a { color: #94a3b8 !important; }
        .dark .adm .adm-side-ft a:hover { background: #334155 !important; color: #e2e8f0 !important; }
        .dark .adm .adm-side-ft a svg { color: #64748b !important; }
        .dark .adm .adm-topbar { background: #1e293b !important; border-bottom-color: #334155 !important; }
        .dark .adm .adm-topbar-search input { background: #0f172a !important; border-color: #334155 !important; color: #e2e8f0 !important; }
        .dark .adm .adm-topbar-search input:focus { border-color: #22c55e !important; box-shadow: 0 0 0 3px rgba(34,197,94,.15) !important; }
        .dark .adm .adm-topbar-search svg { color: #64748b !important; }
        .dark .adm .adm-topbar-right button { color: #94a3b8 !important; }
        .dark .adm .adm-topbar-right button:hover { background: #334155 !important; color: #e2e8f0 !important; }
        .dark .adm .adm-main { background: #0f172a !important; }
        .dark .adm .adm-footer { background: #1e293b !important; border-top-color: #334155 !important; color: #64748b !important; }
        .dark .adm .adm-footer a { color: #64748b !important; }
        .dark .adm .adm-footer a:hover { color: #cbd5e1 !important; }

        /* Toggle button */
        .adm .adm-dark-toggle { width: 40px !important; height: 40px !important; border: none !important; background: transparent !important; border-radius: 10px !important; display: flex !important; align-items: center !important; justify-content: center !important; cursor: pointer !important; color: #6b7280 !important; transition: all .15s !important; }
        .adm .adm-dark-toggle:hover { background: #f3f4f6 !important; color: #374151 !important; }
        .dark .adm .adm-dark-toggle { color: #94a3b8 !important; }
        .dark .adm .adm-dark-toggle:hover { background: #334155 !important; color: #fbbf24 !important; }
        .adm .adm-dark-toggle svg { width: 22px !important; height: 22px !important; }
        .adm .adm-dark-toggle .icon-sun { display: none !important; }
        .adm .adm-dark-toggle .icon-moon { display: block !important; }
        .dark .adm .adm-dark-toggle .icon-sun { display: block !important; }
        .dark .adm .adm-dark-toggle .icon-moon { display: none !important; }

        /* Smooth transition */
        .adm-transitioning, .adm-transitioning *, .adm-transitioning *::before, .adm-transitioning *::after {
            transition: background-color .3s, color .2s, border-color .3s, box-shadow .3s !important;
        }
    </style>
    <script>
        (function() {
            var t = localStorage.getItem('bg-theme');
            if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body class="adm">

    <!-- SIDEBAR -->
    <aside class="adm-side">
        <div class="adm-side-brand">
            <div class="adm-side-brand-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
            </div>
            <div>
                <h1>Bekasi Green</h1>
                <p>Admin Panel</p>
            </div>
        </div>

        <div class="adm-side-cta">
            <button>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add New Listing
            </button>
        </div>

        <nav class="adm-side-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.properties') }}" class="{{ request()->routeIs('admin.properties') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Properties
            </a>
            <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Users
            </a>
            <a href="{{ route('admin.certifications') }}" class="{{ request()->routeIs('admin.certifications') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                Certifications
            </a>
            <a href="#">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Analytics
            </a>
        </nav>

        <div class="adm-side-ft">
            <a href="#">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Settings
            </a>
            <a href="{{ route('home') }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Back to Site
            </a>
            <form method="POST" action="{{ route('admin.logout') }}" style="margin:0 !important;">
                @csrf
                <button type="submit" style="width:100% !important; background:none !important; border:none !important; display:flex !important; align-items:center !important; gap:14px !important; padding:12px 16px !important; border-radius:12px !important; font-size:15px !important; font-weight:500 !important; color:#ef4444 !important; cursor:pointer !important; text-decoration:none !important; font-family:'Inter',sans-serif !important; transition:all .15s !important;">
                    <svg style="width:22px !important; height:22px !important; flex-shrink:0 !important;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="adm-content">
        <header class="adm-topbar">
            <div class="adm-topbar-search">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" placeholder="Search properties, users, certifications…">
            </div>
            <div class="adm-topbar-right">
                <button class="adm-dark-toggle" onclick="toggleAdmDark()" title="Toggle dark mode">
                    <svg class="icon-sun" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg class="icon-moon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
                <button title="Notifications">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </button>
                <button title="Help">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </button>
                <div class="adm-topbar-avatar">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=15803d&color=fff&bold=true&size=80" alt="Admin">
                </div>
            </div>
        </header>

        <main class="adm-main">
            <div class="adm-main-inner">
                {{ $slot }}
            </div>
        </main>

        <footer class="adm-footer">
            <span>&copy; 2026 Bekasi Green. All rights reserved.</span>
            <div>
                <a href="#">Privacy</a>
                <a href="#">Terms</a>
                <a href="#">Eco Standards</a>
            </div>
        </footer>
    </div>

<script>
function toggleAdmDark() {
    var h = document.documentElement;
    document.body.classList.add('adm-transitioning');
    h.classList.toggle('dark');
    localStorage.setItem('bg-theme', h.classList.contains('dark') ? 'dark' : 'light');
    setTimeout(function() { document.body.classList.remove('adm-transitioning'); }, 400);
}
</script>
</body>
</html>
