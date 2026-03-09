@extends('layouts.app')

@push('styles')
    <style>
        /* ═══════════════════════════════════════════════
           SKILL CARDS
           ═══════════════════════════════════════════════ */
        .skill-card {
            padding: 1.6rem;
            height: 100%;
        }

        .skill-card-head {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--sub);
            margin-bottom: 1.25rem;
            padding-bottom: 0.85rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 0.55rem;
        }

        /* ═══════════════════════════════════════════════
           SKILL ITEMS & PROGRESS BARS
           ═══════════════════════════════════════════════ */
        .sk-item {
            margin-bottom: 1rem;
        }

        .sk-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 0.38rem;
        }

        .sk-name {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text);
        }

        .sk-pct {
            font-family: var(--mono);
            font-size: 0.72rem;
            color: var(--accent);
        }

        .sk-track {
            height: 2px;
            background: rgba(130, 80, 210, 0.12);
            border-radius: 1px;
            overflow: visible;
        }

        .sk-fill {
            height: 100%;
            border-radius: 1px;
            background: var(--accent);
            animation: growBar 0.9s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
            position: relative;
        }

        .sk-fill::after {
            content: '';
            position: absolute;
            right: 0;
            top: -3px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 8px rgba(157, 110, 245, 0.7);
        }

        @keyframes growBar {
            from { width: 0; }
        }

        .sk-fill.dim {
            background: var(--accent-dim);
        }

        .sk-fill.dim::after {
            background: var(--accent-dim);
            box-shadow: 0 0 8px rgba(107, 68, 184, 0.6);
        }

        /* ═══════════════════════════════════════════════
           SKILL TAGS
           ═══════════════════════════════════════════════ */
        .tag-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 0.38rem;
        }

        .sk-tag {
            font-size: 0.74rem;
            font-weight: 500;
            padding: 0.28rem 0.72rem;
            border-radius: 6px;
            background: rgba(100, 50, 180, 0.07);
            border: 1px solid rgba(130, 80, 210, 0.16);
            color: var(--sub);
            transition: all 0.2s;
        }

        .sk-tag:hover {
            border-color: rgba(157, 110, 245, 0.35);
            color: var(--accent);
        }
    </style>
@endpush

@section('content')
    <div class="wrap section">
        <div class="eyebrow">What I know</div>
        <div class="section-title">Technical Skills</div>

        <!-- Skill Categories -->
        <div class="row g-3 mb-3">
            @foreach($skillGroups as $group)
                <div class="col-lg-4">
                    <div class="glass skill-card h-100">
                        <div class="skill-card-head">
                            <span>{{ $group->icon }}</span>
                            {{ $group->category }}
                        </div>

                        @foreach($group->skills as $skill)
                            <div class="sk-item">
                                <div class="sk-row">
                                    <span class="sk-name">{{ $skill->name }}</span>
                                    <span class="sk-pct">{{ $skill->percentage }}%</span>
                                </div>
                                <div class="sk-track">
                                    <div class="sk-fill {{ $skill->is_dim ? 'dim' : '' }}" style="width: {{ $skill->percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Skill Tags/Groups -->
        <div class="row g-3">
            @foreach($tagGroups as $tagGroup)
                <div class="col-md-6">
                    <div class="glass skill-card">
                        <div class="skill-card-head">
                            <span>⚡</span>
                            {{ $tagGroup->title }}
                        </div>
                        <div class="tag-wrap">
                            @foreach($tagGroup->tags as $tag)
                                <span class="sk-tag">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection