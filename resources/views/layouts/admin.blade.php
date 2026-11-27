<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#101014">
    <title>@yield('title', 'Admin Panel - GhostBook')</title>

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Vite Assets (Tailwind + Alpine.js) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --gb-bg-primary: #121115;
            --gb-bg-secondary: #201d22;
            --gb-bg-input: #17151a;
            --gb-accent: #c65d55;
            --gb-accent-hover: #a64742;
            --gb-text: #f7f1e8;
            --gb-text-muted: #b6adb0;
        }

        html, body {
            background:
                radial-gradient(ellipse at 12% 0%, rgba(119, 48, 57, 0.2), transparent 34rem),
                var(--gb-bg-primary);
            color: var(--gb-text);
            font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
            max-width: 100vw;
            -webkit-tap-highlight-color: transparent;
        }

        .app-shell {
            max-width: 540px;
            margin: 0 auto;
            min-height: 100vh;
            background:
                linear-gradient(180deg, rgba(255,255,255,0.018), transparent 220px),
                var(--gb-bg-primary);
            padding-top: env(safe-area-inset-top, 0px);
            padding-bottom: calc(88px + env(safe-area-inset-bottom, 0px));
            position: relative;
        }

        .gb-header {
            background-color: rgba(24, 21, 26, 0.92);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(235, 221, 207, 0.1);
            position: sticky;
            top: 0;
            z-index: 40;
            padding-top: max(12px, env(safe-area-inset-top));
        }

        .gb-card {
            background: linear-gradient(145deg, rgba(38, 33, 39, 0.97), rgba(27, 25, 30, 0.98));
            border: 1px solid rgba(235, 221, 207, 0.1);
            border-radius: 20px;
            box-shadow: 0 16px 38px rgba(0, 0, 0, 0.22);
        }

        .btn-crimson {
            background: linear-gradient(135deg, #ce6a5d, #a64742);
            color: #fffaf3;
            border: 1px solid rgba(255, 230, 211, 0.16);
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(137, 54, 51, 0.25);
            transition: all 0.2s ease;
        }

        .btn-crimson:hover, .btn-crimson:focus {
            background: linear-gradient(135deg, #d77a69, #ad5048);
            color: #fffaf3;
        }

        /* Pure White Input Text & Dark Field Styling */
        label, .form-label {
            color: #FFFFFF;
        }

        .gb-input,
        .app-shell input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        .app-shell textarea,
        .app-shell select {
            background-color: var(--gb-bg-input) !important;
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
            color: #FFFFFF !important;
            -webkit-text-fill-color: #FFFFFF !important;
            caret-color: #FFFFFF !important;
            border-radius: 12px !important;
            padding: 12px 14px !important;
        }

        .gb-input::placeholder,
        .app-shell input::placeholder,
        .app-shell textarea::placeholder {
            color: #8E8E9A !important;
            -webkit-text-fill-color: #8E8E9A !important;
            opacity: 1;
        }

        .gb-input:focus,
        .app-shell input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        .app-shell textarea:focus,
        .app-shell select:focus {
            background-color: var(--gb-bg-input) !important;
            color: #FFFFFF !important;
            -webkit-text-fill-color: #FFFFFF !important;
            border-color: var(--gb-accent) !important;
            box-shadow: 0 0 0 3px rgba(198, 93, 85, 0.25) !important;
        }

        .app-shell input:-webkit-autofill,
        .app-shell input:-webkit-autofill:hover,
        .app-shell input:-webkit-autofill:focus,
        .app-shell textarea:-webkit-autofill,
        .app-shell select:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px var(--gb-bg-input) inset !important;
            -webkit-text-fill-color: #FFFFFF !important;
            caret-color: #FFFFFF !important;
        }

        /* Admin Quick Sub-Nav Pills */
        .admin-nav-pills {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
            padding-bottom: 4px;
        }

        .admin-nav-pills::-webkit-scrollbar {
            display: none;
        }

        .admin-pill {
            white-space: nowrap;
            padding: 8px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            background-color: var(--gb-bg-secondary);
            color: var(--gb-text-muted);
            border: 1px solid rgba(255, 255, 255, 0.06);
            transition: all 0.2s ease;
        }

        .admin-pill.active, .admin-pill:hover {
            background: linear-gradient(135deg, #ce6a5d, #a64742);
            color: #FFFFFF;
            border-color: var(--gb-accent);
            box-shadow: 0 5px 16px rgba(137, 54, 51, 0.22);
        }

        /* Fixed Bottom Navigation */
        .gb-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 540px;
            background-color: rgba(26, 24, 29, 0.94);
            backdrop-filter: blur(14px);
            border-top: 1px solid rgba(235, 221, 207, 0.1);
            box-shadow: 0 -12px 34px rgba(0, 0, 0, 0.3);
            padding-bottom: max(10px, env(safe-area-inset-bottom));
            padding-top: 8px;
            z-index: 50;
        }

        .nav-tab {
            color: var(--gb-text-muted);
            text-decoration: none;
            font-size: 11px;
            font-weight: 500;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            transition: color 0.2s ease;
            min-height: 44px;
            justify-content: center;
        }

        .nav-tab.active {
            color: #e4b59e;
        }

        .nav-tab i {
            font-size: 20px;
        }

        @media (min-width: 768px) {
            .app-shell,
            .gb-bottom-nav {
                max-width: 760px;
            }

            main.px-3 {
                padding-left: 2rem !important;
                padding-right: 2rem !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="app-shell">
    <!-- Top Admin Header -->
    <header class="gb-header px-3 pb-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <div class="d-flex align-items-center justify-content-center rounded-3"
                     style="width: 38px; height: 38px; background: linear-gradient(135deg, #C65D55, #71332f);">
                    <i class="bi bi-shield-shaded text-white fs-5"></i>
                </div>
                <div>
                    <span class="fw-bold fs-6 text-white">Ghost<span style="color:#C65D55;">Book</span></span>
                    <div style="font-size: 11px; color: #A1A1AA;">Admin Control</div>
                </div>
            </a>

            <!-- Admin Session Actions -->
            <div class="d-flex align-items-center gap-2">
                <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                    @csrf
                    <button type="submit"
                            class="btn btn-sm btn-crimson px-2.5 py-1.5 rounded-3"
                            style="font-size: 12px;">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Admin Navigation Links -->
        <div class="admin-nav-pills">
            <a href="{{ route('admin.dashboard') }}"
               class="admin-pill {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-1"></i>Dashboard
            </a>
         <a href="{{ route('admin.stories.index') }}"
               class="admin-pill {{ request()->routeIs('admin.stories.*') ? 'active' : '' }}">
                <i class="bi bi-journal-richtext me-1"></i>Stories
            </a>
            <a href="{{ route('admin.ads.index') }}"
               class="admin-pill {{ request()->routeIs('admin.ads.*') ? 'active' : '' }}">
                <i class="bi bi-badge-ad me-1"></i>Ads
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="admin-pill {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people me-1"></i>Users
            </a>
            <a href="{{ route('admin.monetization.index') }}"
               class="admin-pill {{ request()->routeIs('admin.monetization.*') ? 'active' : '' }}">
                <i class="bi bi-currency-dollar me-1"></i>Monetization
            </a>
            <a href="{{ route('admin.payments.index') }}"
               class="admin-pill {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <i class="bi bi-wallet2 me-1"></i>Payments
            </a>
            <a href="{{ route('home') }}" class="admin-pill">
                <i class="bi bi-phone me-1"></i>App View
            </a>
        </div>
    </header>

    <!-- Flash Alerts -->
    <div class="px-3 pt-2">
        @if(session('success'))
            <div class="alert alert-dark border-0 d-flex align-items-center justify-content-between py-2 px-3 rounded-3 mb-2"
                 style="background-color: #1f2922; color: #86efac; font-size: 13px;">
                <span><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</span>
                <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-dark border-0 d-flex align-items-center justify-content-between py-2 px-3 rounded-3 mb-2"
                 style="background-color: #2c161a; color: #fca5a5; font-size: 13px;">
                <span><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}</span>
                <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Admin Content -->
    <main class="px-3 pt-2">
        @yield('content')
    </main>

    <!-- Admin-only Mobile Navigation -->
    <nav class="gb-bottom-nav admin-bottom-nav" aria-label="Admin navigation">
        <div class="row g-0 text-center">
            <div class="col-3">
                <a href="{{ route('admin.dashboard') }}" class="nav-tab {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('admin.dashboard') ? 'bi-speedometer2' : 'bi-speedometer' }}"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="col-3">
                <a href="{{ route('admin.stories.index') }}" class="nav-tab {{ request()->routeIs('admin.stories.*') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('admin.stories.*') ? 'bi-journal-richtext' : 'bi-journal' }}"></i>
                    <span>Stories</span>
                </a>
            </div>
            <div class="col-3">
                <a href="{{ route('admin.ads.index') }}" class="nav-tab {{ request()->routeIs('admin.ads.*') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('admin.ads.*') ? 'bi-badge-ad-fill' : 'bi-badge-ad' }}"></i>
                    <span>Ads</span>
                </a>
            </div>
            <div class="col-3">
                <a href="{{ route('admin.users.index') }}" class="nav-tab {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('admin.users.*') ? 'bi-people-fill' : 'bi-people' }}"></i>
                    <span>Users</span>
                </a>
            </div>
        </div>
    </nav>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>