@extends('layouts.app')

@push('styles')
    <style>
        /* ═══════════════════════════════════════════════
           CONTACT ITEMS
           ═══════════════════════════════════════════════ */
        .contact-item {
            display: flex;
            align-items: center;
            gap: 1.15rem;
            padding: 1.2rem 1.45rem;
            margin-bottom: 0.6rem;
            border-radius: 14px;
        }

        .contact-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            color: var(--accent);
            background: rgba(100, 50, 180, 0.1);
            border: 1px solid rgba(130, 80, 210, 0.22);
        }

        .contact-lbl {
            font-family: var(--mono);
            font-size: 0.67rem;
            color: var(--dim);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .contact-val {
            font-size: 0.93rem;
            font-weight: 600;
            color: var(--text);
        }
    </style>
@endpush

@section('content')
    <div class="wrap section">
        <div class="eyebrow">Reach out</div>
        <div class="section-title">Contact</div>

        <!-- Contact Channels -->
        <p style="color: var(--sub); margin-bottom: 2rem; font-size: 0.96rem;">
            {{ $contact->availability_note }}
        </p>

        @foreach($channels as $channel)
            <div class="glass contact-item">
                <div class="contact-icon">
                    <i class="{{ $channel->icon_class }}"></i>
                </div>
                <div>
                    <div class="contact-lbl">{{ $channel->label }}</div>
                    <div class="contact-val">{{ $channel->value }}</div>
                </div>
            </div>
        @endforeach
    </div>
@endsection