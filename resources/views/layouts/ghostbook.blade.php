<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#101014">
    <title>@yield('title', 'GhostBook')</title>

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
                radial-gradient(circle at top, rgba(119, 48, 57, 0.2), transparent 30rem),
                var(--gb-bg-primary);
            color: var(--gb-text);
            font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
            max-width: 100vw;
            -webkit-tap-highlight-color: transparent;
        }

        ::selection {
            background: rgba(198, 93, 85, 0.55);
            color: #FFFFFF;
        }

        /* Mobile App Container & Safe Area Spacing */
        .app-shell {
            max-width: 540px;
            margin: 0 auto;
            min-height: 100vh;
            background:
                linear-gradient(180deg, rgba(255,255,255,0.018), transparent 220px),
                var(--gb-bg-primary);
            box-shadow: 0 0 70px rgba(0, 0, 0, 0.34);
            padding-top: env(safe-area-inset-top, 0px);
            padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px));
            position: relative;
        }

        .gb-header {
            background-color: rgba(24, 21, 26, 0.9);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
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
            transition: transform 0.24s ease, border-color 0.24s ease, box-shadow 0.24s ease;
        }

        a.gb-card:hover,
        a .gb-card:hover {
            border-color: rgba(217, 183, 121, 0.32);
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.3);
        }

        .gb-card:active {
            transform: scale(0.992);
        }

        .btn-crimson {
            background: linear-gradient(135deg, #ce6a5d, #a64742);
            color: #fffaf3;
            border: 1px solid rgba(255, 230, 211, 0.16);
            border-radius: 12px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(137, 54, 51, 0.25);
            transition: all 0.2s ease;
        }

        .btn-crimson:hover, .btn-crimson:focus {
            background: linear-gradient(135deg, #d77a69, #ad5048);
            color: #fffaf3;
            transform: translateY(-1px);
        }

        /* Form Labels & Inputs - Force Pure White Text */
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

        /* Fixed Bottom Navigation */
        .gb-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 540px;
            background: rgba(26, 24, 29, 0.94);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-top: 1px solid rgba(235, 221, 207, 0.1);
            box-shadow: 0 -12px 34px rgba(0, 0, 0, 0.3);
            padding-bottom: max(8px, env(safe-area-inset-bottom));
            padding-top: 7px;
            z-index: 50;
        }

        .nav-tab {
            color: #8F8F9B;
            text-decoration: none;
            font-size: 10px;
            font-weight: 600;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            transition: color 0.2s ease, transform 0.2s ease;
            min-height: 48px;
            justify-content: center;
            position: relative;
        }

        .nav-tab.active {
            color: #e4b59e;
        }

        .nav-tab.active::before {
            content: '';
            position: absolute;
            top: -7px;
            width: 32px;
            height: 2px;
            border-radius: 999px;
            background: #d9b779;
            box-shadow: 0 0 12px rgba(217, 183, 121, 0.5);
        }

        .nav-tab:active {
            transform: scale(0.92);
        }

        .nav-tab i {
            font-size: 19px;
        }

        [x-cloak] {
            display: none !important;
        }

        img, video {
            max-width: 100%;
        }

        .gb-media {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
        }

        .sponsor-media {
            display: block;
            width: 100%;
            height: 76px;
            max-height: 76px;
            aspect-ratio: auto;
            object-fit: cover;
            background: #17151a;
        }

        @media (max-width: 420px) {
            .app-shell {
                min-width: 320px;
            }

            .gb-header {
                padding-inline: 12px !important;
            }

            main.px-3 {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }

            .gb-header .brand-name {
                display: none;
            }

            .gb-header .header-action-login {
                padding-inline: 10px !important;
            }

            .gb-card {
                border-radius: 16px;
            }

            .gb-reader-toolbar {
                align-items: center;
                gap: 6px;
                overflow-x: auto;
                padding-bottom: 2px;
                scrollbar-width: none;
            }

            .gb-reader-toolbar::-webkit-scrollbar {
                display: none;
            }

            .gb-reader-toolbar .btn {
                min-height: 38px;
                white-space: nowrap;
            }

            .story-toolbar-label {
                display: none;
            }

            .gb-cover {
                width: 56px;
                height: 56px;
                flex-basis: 56px;
            }

            .gb-media {
                aspect-ratio: 4 / 3;
            }

            .nav-tab {
                font-size: 9px;
            }

            .nav-tab i {
                font-size: 18px;
            }

            .sponsor-media {
                height: 64px;
                max-height: 64px;
            }
        }

        @media (max-width: 350px) {
            .gb-header {
                gap: 6px;
            }

            .gb-header .privacy-action {
                display: none;
            }

            .gb-reader-toolbar {
                justify-content: flex-start !important;
            }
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
    <!-- Top App Header -->
    <header class="gb-header px-3 pb-3 d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <div class="d-flex align-items-center justify-content-center rounded-3"
                 style="width: 38px; height: 38px; background: linear-gradient(135deg, #C65D55, #71332f);">
                <i class="bi bi-book-half text-white fs-5"></i>
            </div>
            <div>
                <span class="fw-bold fs-5 text-white tracking-tight brand-name">Ghost<span style="color:#C65D55;">Book</span></span>
            </div>
        </a>

        <div class="d-flex align-items-center gap-2">
            <!-- Privacy Policy Icon -->
            <a href="{{ route('privacy') }}" title="Privacy Policy"
               class="btn btn-sm rounded-circle privacy-action d-flex align-items-center justify-content-center"
               style="width: 38px; height: 38px; background-color: #1B1B22; color: #A1A1AA;">
                <i class="bi bi-shield-lock"></i>
            </a>

            @guest
                <a href="{{ route('login') }}" class="btn btn-sm px-3 py-2 rounded-3 text-white header-action-login"
                   style="background-color: #1B1B22; font-size: 13px;">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-crimson px-3 py-2"
                   style="font-size: 13px;">Join</a>
            @else
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-crimson px-2.5 py-1.5" style="font-size: 12px;">
                        <i class="bi bi-speedometer2 me-1"></i>Admin
                    </a>
                @endif
                <a href="{{ route('account.index') }}" class="text-decoration-none">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar"
                             class="rounded-circle object-fit-cover border border-danger" style="width: 38px; height: 38px;">
                    @else
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                             style="width: 38px; height: 38px; background-color: #C65D55; font-size: 14px;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                </a>
            @endguest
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

    <!-- Main Screen Content -->
    <main class="px-3 pt-2">
        @yield('content')
    </main>

    <!-- Fixed Mobile Bottom Navigation -->
    <nav class="gb-bottom-nav">
        <div class="row g-0 text-center">
            <div class="col-3">
                <a href="{{ route('home') }}" class="nav-tab {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('home') ? 'bi-house-door-fill' : 'bi-house-door' }}"></i>
                    <span>Home</span>
                </a>
            </div>
            <div class="col-3">
                <a href="{{ route('favourites.index') }}" class="nav-tab {{ request()->routeIs('favourites.*') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('favourites.*') ? 'bi-bookmark-heart-fill' : 'bi-bookmark-heart' }}"></i>
                    <span>Favourite</span>
                </a>
            </div>
            <div class="col-3">
                <a href="{{ route('settings.index') }}" class="nav-tab {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('settings.*') ? 'bi-gear-fill' : 'bi-gear' }}"></i>
                    <span>Settings</span>
                </a>
            </div>
            <div class="col-3">
                <a href="{{ route('account.index') }}" class="nav-tab {{ request()->routeIs('account.*') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('account.*') ? 'bi-person-fill' : 'bi-person' }}"></i>
                    <span>Account</span>
                </a>
            </div>
        </div>
    </nav>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>