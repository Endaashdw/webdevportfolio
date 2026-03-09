@extends('layouts.app')

@push('styles')
    <style>
        /* ═══════════════════════════════════════════════
           TIMELINE
           ═══════════════════════════════════════════════ */
        .tl {
            padding-left: 1.5rem;
            border-left: 1px solid var(--border);
        }

        .tl-item {
            position: relative;
            padding-bottom: 2.5rem;
        }

        .tl-item:last-child {
            padding-bottom: 0;
        }

        .tl-dot {
            position: absolute;
            left: -1.9rem;
            top: 0.35rem;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 10px rgba(157, 110, 245, 0.55);
        }

        .tl-meta {
            display: flex;
            align-items: baseline;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 0.28rem;
        }

        .tl-role {
            font-size: 1.02rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .tl-company {
            font-size: 0.86rem;
            color: var(--accent);
            font-weight: 500;
        }

        .tl-date {
            font-family: var(--mono);
            font-size: 0.7rem;
            color: var(--dim);
            background: var(--glass);
            border: 1px solid var(--border);
            padding: 0.16rem 0.62rem;
            border-radius: 100px;
            margin-left: auto;
        }

        .tl-desc {
            font-size: 0.87rem;
            color: var(--sub);
        }

        /* ═══════════════════════════════════════════════
           EDUCATION CARDS
           ═══════════════════════════════════════════════ */
        .edu-card {
            padding: 1.3rem 1.5rem;
            margin-bottom: 0.7rem;
        }

        .edu-deg {
            font-size: 0.97rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .edu-school {
            font-size: 0.86rem;
            color: var(--accent);
            margin: 0.18rem 0;
        }

        .edu-yr {
            font-family: var(--mono);
            font-size: 0.72rem;
            color: var(--dim);
        }
    </style>
@endpush

@section('content')
    <div class="wrap section">
        <div class="eyebrow">My Journey</div>
        <div class="section-title">Experience & Education</div>

        <div class="row g-5">
            <!-- Work History -->
            <div class="col-lg-7">
                <div class="eyebrow mb-4" style="color: var(--sub); letter-spacing: 0.1em">Work History</div>

                <div class="tl">
                    @foreach($experiences as $exp)
                        <div class="tl-item">
                            <div class="tl-dot"></div>
                            <div class="tl-meta">
                                <div>
                                    <div class="tl-role">{{ $exp->role }}</div>
                                    <div class="tl-company">{{ $exp->organization }}</div>
                                </div>
                                <div class="tl-date">{{ $exp->year_start }} – {{ $exp->year_end }}</div>
                            </div>
                            <p class="tl-desc">{{ $exp->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Education -->
            <div class="col-lg-5">
                <div class="eyebrow mb-4" style="color: var(--sub); letter-spacing: 0.1em">Education</div>

                @foreach($educations as $edu)
                    <div class="glass edu-card">
                        <div class="edu-deg">{{ $edu->degree }}</div>
                        <div class="edu-school">{{ $edu->school }}</div>
                        <div class="edu-yr">{{ $edu->year_range }} · {{ $edu->note }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection