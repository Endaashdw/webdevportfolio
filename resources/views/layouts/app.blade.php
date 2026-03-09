<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->name ?? 'Portfolio' }} — Game Developer</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        /* ═══════════════════════════════════════════════
           ROOT VARIABLES
           ═══════════════════════════════════════════════ */
        :root {
            --bg:         #06060a;
            --bg2:        #09090f;
            --glass:      rgba(120, 80, 200, 0.06);
            --glass-hov:  rgba(140, 100, 220, 0.11);
            --border:     rgba(130, 80, 210, 0.18);
            --border-hov: rgba(160, 110, 240, 0.38);
            --accent:     #9d6ef5;
            --accent-dim: #6b44b8;
            --text:       #ede8ff;
            --sub:        #7a6e9a;
            --dim:        #3d3558;
            --font:       'Outfit', sans-serif;
            --mono:       'JetBrains Mono', monospace;
        }

        /* ═══════════════════════════════════════════════
           GLOBAL STYLES
           ═══════════════════════════════════════════════ */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font);
            font-size: 16px;
            line-height: 1.65;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* ═══════════════════════════════════════════════
           BACKGROUND SCENE & BLOBS
           ═══════════════════════════════════════════════ */
        .bg-scene {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(110px);
            animation: floatBlob 16s ease-in-out infinite alternate;
        }

        .blob-1 {
            width: 550px;
            height: 550px;
            background: #2a0a5e;
            opacity: 0.55;
            top: -180px;
            right: -130px;
            animation-duration: 18s;
        }

        .blob-2 {
            width: 400px;
            height: 400px;
            background: #1a0840;
            opacity: 0.45;
            bottom: -80px;
            left: -80px;
            animation-duration: 14s;
            animation-delay: -6s;
        }

        .blob-3 {
            width: 320px;
            height: 320px;
            background: #3d1280;
            opacity: 0.30;
            top: 38%;
            left: 38%;
            animation-duration: 20s;
            animation-delay: -10s;
        }

        @keyframes floatBlob {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(24px, 32px) scale(1.07); }
        }

        /* ═══════════════════════════════════════════════
           PAGE TRANSITIONS
           ═══════════════════════════════════════════════ */
        .page {
            display: none;
            position: relative;
            z-index: 1;
        }

        .page.active {
            display: block;
            animation: fadeIn 0.38s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ═══════════════════════════════════════════════
           NAVIGATION
           ═══════════════════════════════════════════════ */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(6, 6, 10, 0.85);
            backdrop-filter: blur(22px) saturate(1.3);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            max-width: 1140px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .nav-logo {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text);
            letter-spacing: -0.02em;
            text-decoration: none;
        }

        .nav-logo .dot {
            color: var(--accent);
        }

        .nav-links {
            display: flex;
            gap: 0.2rem;
        }

        .nav-links a {
            background: transparent;
            border: none;
            color: var(--sub);
            font-family: var(--font);
            font-size: 0.88rem;
            font-weight: 500;
            padding: 0.48rem 1.1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            letter-spacing: -0.01em;
            text-decoration: none;
            display: inline-block;
        }

        .nav-links a:hover {
            color: var(--text);
            background: var(--glass);
        }

        .nav-links a.active {
            color: var(--accent);
            background: rgba(157, 110, 245, 0.1);
            box-shadow: inset 0 0 0 1px rgba(157, 110, 245, 0.25);
        }

        /* ═══════════════════════════════════════════════
           LAYOUT UTILITIES
           ═══════════════════════════════════════════════ */
        .wrap {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section {
            padding: 5.5rem 0;
        }

        /* ═══════════════════════════════════════════════
           GLASS MORPHISM
           ═══════════════════════════════════════════════ */
        .glass {
            background: var(--glass);
            backdrop-filter: blur(18px) saturate(1.2);
            border: 1px solid var(--border);
            border-radius: 16px;
            transition: background 0.25s, border-color 0.25s, box-shadow 0.25s;
        }

        .glass:hover {
            background: var(--glass-hov);
            border-color: var(--border-hov);
            box-shadow: 0 8px 36px rgba(80, 20, 180, 0.18);
        }

        /* ═══════════════════════════════════════════════
           TYPOGRAPHY & COMPONENTS
           ═══════════════════════════════════════════════ */
        .eyebrow {
            font-size: 0.76rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 0.6rem;
        }

        .section-title {
            font-size: clamp(1.9rem, 3.5vw, 2.6rem);
            font-weight: 800;
            letter-spacing: -0.035em;
            margin-bottom: 3rem;
            line-height: 1.08;
            color: var(--text);
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: rgba(120, 80, 200, 0.08);
            border: 1px solid rgba(130, 80, 210, 0.2);
            border-radius: 100px;
            padding: 0.32rem 0.9rem;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--sub);
        }

        .pill .pip {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* ═══════════════════════════════════════════════
           FOOTER
           ═══════════════════════════════════════════════ */
        footer {
            border-top: 1px solid var(--border);
            padding: 2rem 0;
            position: relative;
            z-index: 1;
        }

        .footer-inner {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .f-logo {
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: -0.02em;
        }

        .f-logo .dot {
            color: var(--accent);
        }

        .f-copy {
            font-size: 0.78rem;
            color: var(--dim);
        }

        /* ═══════════════════════════════════════════════
           RESPONSIVE
           ═══════════════════════════════════════════════ */
        @media (max-width: 768px) {
            .nav-links a {
                font-size: 0.78rem;
                padding: 0.42rem 0.65rem;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="bg-scene">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
</div>

<nav>
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="nav-logo">
            ouroboros<span class="dot">.</span>dev
        </a>
        <div class="nav-links">
            <a href="{{ route('home') }}"       class="{{ request()->routeIs('home')       ? 'active' : '' }}">Home</a>
            <a href="{{ route('skills') }}"     class="{{ request()->routeIs('skills')     ? 'active' : '' }}">Skills</a>
            <a href="{{ route('projects') }}"   class="{{ request()->routeIs('projects')   ? 'active' : '' }}">Projects</a>
            <a href="{{ route('experience') }}" class="{{ request()->routeIs('experience') ? 'active' : '' }}">Experience</a>
            <a href="{{ route('contact') }}"    class="{{ request()->routeIs('contact')    ? 'active' : '' }}">Contact</a>
        </div>
    </div>
</nav>

@yield('content')

<footer>
    <div class="footer-inner">
        <div class="f-logo">ouroboros<span class="dot">.</span>dev</div>
        <div class="f-copy">Built with Laravel · Bootstrap · Eloquent · All data from DB</div>
        <div class="f-copy">© {{ date('Y') }} {{ $profile->name ?? '' }}</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
