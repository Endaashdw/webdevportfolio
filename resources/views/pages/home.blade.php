@extends('layouts.app')

@push('styles')
    <style>
        /* ═══════════════════════════════════════════════
           HERO SECTION
           ═══════════════════════════════════════════════ */
        #home {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .hero {
            padding: 5rem 0;
        }

        .hero h1 {
            font-size: clamp(3rem, 7vw, 5.4rem);
            font-weight: 800;
            letter-spacing: -0.045em;
            line-height: 0.93;
            margin-bottom: 1.5rem;
            color: var(--text);
        }

        .hero h1 .hi {
            display: block;
            font-size: 0.36em;
            font-weight: 400;
            color: var(--sub);
            letter-spacing: -0.01em;
            margin-bottom: 0.35em;
        }

        .hero h1 .name {
            display: block;
            color: var(--text);
        }

        .hero h1 .role {
            display: block;
            color: var(--accent);
        }

        .hero-desc {
            font-size: 1.05rem;
            color: var(--sub);
            max-width: 470px;
            margin-bottom: 2.5rem;
            font-weight: 400;
        }

        .hero-desc strong {
            color: var(--text);
            font-weight: 600;
        }

        /* ═══════════════════════════════════════════════
           BUTTONS
           ═══════════════════════════════════════════════ */
        .cta-row {
            display: flex;
            gap: 0.85rem;
            flex-wrap: wrap;
            margin-bottom: 3.5rem;
        }

        .btn-solid {
            background: var(--accent);
            color: #0a0614;
            border: none;
            padding: 0.8rem 1.9rem;
            border-radius: 10px;
            font-family: var(--font);
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.22s;
            text-decoration: none;
            display: inline-block;
            letter-spacing: -0.01em;
        }

        .btn-solid:hover {
            background: #b485ff;
            color: #0a0614;
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(120, 60, 210, 0.4);
        }

        .btn-outline {
            background: var(--glass);
            color: var(--text);
            border: 1px solid var(--border);
            padding: 0.8rem 1.9rem;
            border-radius: 10px;
            font-family: var(--font);
            font-size: 0.92rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.22s;
            text-decoration: none;
            display: inline-block;
            backdrop-filter: blur(12px);
            letter-spacing: -0.01em;
        }

        .btn-outline:hover {
            border-color: var(--border-hov);
            background: var(--glass-hov);
            color: var(--text);
            transform: translateY(-2px);
        }

        /* ═══════════════════════════════════════════════
           STATS
           ═══════════════════════════════════════════════ */
        .stat-row {
            display: flex;
            gap: 2.5rem;
            flex-wrap: wrap;
        }

        .stat-item .num {
            font-size: 2.1rem;
            font-weight: 800;
            letter-spacing: -0.04em;
            color: var(--text);
        }

        .stat-item .lbl {
            font-size: 0.78rem;
            color: var(--dim);
            font-weight: 500;
        }

        /* ═══════════════════════════════════════════════
           PROFILE CARD
           ═══════════════════════════════════════════════ */
        .profile-card {
            background: rgba(80, 30, 160, 0.08);
            backdrop-filter: blur(24px);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2.25rem;
            position: relative;
            overflow: hidden;
        }

        .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(157, 110, 245, 0.25), transparent);
        }

        .av-emoji {
            font-size: 4.5rem;
            display: block;
            margin-bottom: 1.1rem;
        }

        .av-name {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.025em;
            margin-bottom: 0.2rem;
        }

        .av-role {
            font-size: 0.85rem;
            color: var(--accent);
            font-weight: 500;
            margin-bottom: 1.5rem;
        }

        .av-chips {
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
        }

        .av-chip {
            background: rgba(100, 50, 180, 0.08);
            border: 1px solid rgba(130, 80, 210, 0.14);
            border-radius: 10px;
            padding: 0.65rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .av-chip .ico {
            font-size: 1rem;
            flex-shrink: 0;
        }

        .av-chip .kv {
            display: flex;
            flex-direction: column;
            gap: 0.03rem;
        }

        .av-chip .k {
            font-size: 0.68rem;
            color: var(--dim);
            font-family: var(--mono);
        }

        .av-chip .v {
            font-size: 0.88rem;
            color: var(--text);
            font-weight: 500;
        }
    </style>
@endpush

@section('content')
    <div id="home" class="page active">
        <div class="wrap">
            <div class="hero">
                <div class="row align-items-center g-5">
                    <!-- Hero Content -->
                    <div class="col-lg-7">
                        <!-- Engine Pills -->
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach($engines as $engine)
                                <span class="pill">
                                    <span class="pip" style="background: {{ $engine->pip_color }}"></span>
                                    {{ $engine->name }}
                                </span>
                            @endforeach
                            <span class="pill" style="border-color: rgba(157, 110, 245, 0.3); color: var(--accent)">
                                {{ $profile->availability_tag }}
                            </span>
                        </div>

                        <!-- Hero Title -->
                        <h1>
                            <span class="hi">Hello, I'm</span>
                            <span class="name">{{ $profile->name }}</span>
                            <span class="role">{{ $profile->title }}</span>
                        </h1>

                        <!-- Bio -->
                        <p class="hero-desc">{!! $profile->bio !!}</p>

                        <!-- CTA Buttons -->
                        <div class="cta-row">
                            <a href="{{ route('projects') }}" class="btn-solid">View Projects</a>
                            <a href="{{ route('contact') }}" class="btn-outline">Get in Touch</a>
                        </div>

                        <!-- Stats -->
                        <div class="stat-row">
                            @foreach($stats as $stat)
                                <div class="stat-item">
                                    <div class="num">{{ $stat->value }}</div>
                                    <div class="lbl">{{ $stat->label }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Profile Card -->
                    <div class="col-lg-5">
                        <div class="profile-card">
                            <span class="av-emoji">{{ $profile->avatar_emoji }}</span>
                            <div class="av-name">{{ $profile->name }}</div>
                            <div class="av-role">{{ $profile->title }}</div>

                            <div class="av-chips">
                                @foreach($profileChips as $chip)
                                    <div class="av-chip">
                                        <span class="ico">{{ $chip->icon }}</span>
                                        <div class="kv">
                                            <span class="k">{{ $chip->key }}</span>
                                            <span class="v">{{ $chip->value }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
