@extends('layouts.app')

@section('title', 'Commissions — Starlume Studio')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/commissions.css') }}">
@endpush

@section('content')

<!-- ===== PAGE HERO ===== -->
<div class="page-hero">
    <div class="page-hero-inner">
        <div class="page-label">
            <i data-lucide="sparkles"></i> Commissions
        </div>
        <h1>Request Custom Artwork</h1>
        <p>Have something in mind? Fill out the form and I'll bring your vision to life.</p>
    </div>
</div>

<!-- ===== MAIN SECTION ===== -->
<section class="section" style="background: var(--cream);">
    <div class="container">

        <!-- Perk Cards -->
        <div class="commission-perks reveal-stagger">
            <div class="perk-card perk-pink">
                <div class="perk-icon">⭐</div>
                <div class="perk-title">Quality First</div>
                <div class="perk-desc">Every commission receives full attention and care.</div>
            </div>
            <div class="perk-card perk-blue">
                <div class="perk-icon">🕐</div>
                <div class="perk-title">7–14 Day Turnaround</div>
                <div class="perk-desc">Sketch approval before final delivery.</div>
            </div>
            <div class="perk-card perk-green">
                <div class="perk-icon">🖼️</div>
                <div class="perk-title">High-Res Delivery</div>
                <div class="perk-desc">Print-quality PNG at no extra cost.</div>
            </div>
            <div class="perk-card perk-yellow">
                <div class="perk-icon">💬</div>
                <div class="perk-title">Open Communication</div>
                <div class="perk-desc">Revisions and feedback welcome throughout.</div>
            </div>
        </div>

        <!-- Form + FAQ -->
        <div class="commission-layout">

            <!-- ── FORM ── -->
            <div class="form-card reveal">
                <h2>Submit a Request</h2>

                {{-- Session banners --}}
                @if(session('success'))
                <div class="banner banner-success show" role="status" aria-live="polite">
                    <i data-lucide="check-circle-2"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if(session('error'))
                <div class="banner banner-error show" role="alert">
                    <i data-lucide="alert-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                <form action="{{ route('commissions.store') }}"
                      method="POST"
                      id="commissionForm"
                      novalidate
                      aria-label="Commission request form">
                    @csrf

                    {{-- Name + Email row --}}
                    <div class="form-row">

                        <div class="form-group">
                            <label class="form-label" for="name">
                                Your Name <span class="required" aria-hidden="true">*</span>
                            </label>
                            <div class="input-wrap">
                                <i data-lucide="user" class="input-icon" aria-hidden="true"></i>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="form-control {{ $errors->has('name') ? 'invalid' : '' }}"
                                    placeholder="Yuki Tanaka"
                                    value="{{ old('name') }}"
                                    autocomplete="name"
                                    required
                                    aria-required="true"
                                    aria-describedby="name-error"
                                >
                            </div>
                            <div class="field-error {{ $errors->has('name') ? 'show' : '' }}"
                                 id="name-error" role="alert">
                                {{ $errors->first('name') }}
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">
                                Email <span class="required" aria-hidden="true">*</span>
                            </label>
                            <div class="input-wrap">
                                <i data-lucide="mail" class="input-icon" aria-hidden="true"></i>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control {{ $errors->has('email') ? 'invalid' : '' }}"
                                    placeholder="hello@example.com"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    required
                                    aria-required="true"
                                    aria-describedby="email-error"
                                >
                            </div>
                            <div class="field-error {{ $errors->has('email') ? 'show' : '' }}"
                                 id="email-error" role="alert">
                                {{ $errors->first('email') }}
                            </div>
                        </div>

                    </div>

                    {{-- Commission Type --}}
                    <div class="form-group">
                        <label class="form-label" for="commission_type">
                            Commission Type <span class="required" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="commission_type"
                            name="commission_type"
                            class="form-control {{ $errors->has('commission_type') ? 'invalid' : '' }}"
                            required
                            aria-required="true"
                            aria-describedby="commission-type-error"
                        >
                            <option value="" disabled {{ old('commission_type') ? '' : 'selected' }}>
                                Select a type…
                            </option>
                            @foreach([
                                'character_design'  => 'Character Design',
                                'scene_illustration' => 'Scene / Illustration',
                                'portrait'          => 'Portrait / Bust',
                                'chibi'             => 'Chibi / Cute Style',
                                'background'        => 'Background / Environment',
                                'other'             => 'Other',
                            ] as $val => $label)
                            <option value="{{ $val }}"
                                {{ old('commission_type') === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                        <div class="field-error {{ $errors->has('commission_type') ? 'show' : '' }}"
                             id="commission-type-error" role="alert">
                            {{ $errors->first('commission_type') }}
                        </div>
                    </div>

                    {{-- Request Details --}}
                    <div class="form-group">
                        <label class="form-label" for="request_details">
                            Request Details <span class="required" aria-hidden="true">*</span>
                        </label>
                        <textarea
                            id="request_details"
                            name="request_details"
                            class="form-control form-control-textarea {{ $errors->has('request_details') ? 'invalid' : '' }}"
                            placeholder="Describe your character, scene, mood, colors, pose, art style, references…"
                            required
                            aria-required="true"
                            aria-describedby="request-details-error request-details-counter"
                            maxlength="2000"
                        >{{ old('request_details') }}</textarea>
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-top:5px;">
                            <div class="field-error {{ $errors->has('request_details') ? 'show' : '' }}"
                                 id="request-details-error" role="alert" style="margin-top:0;">
                                {{ $errors->first('request_details') }}
                            </div>
                            <div class="char-counter" id="requestDetailsCounter" aria-live="polite">
                                0 / 2000
                            </div>
                        </div>
                    </div>

                    {{-- Reference Links --}}
                    <div class="form-group">
                        <label class="form-label" for="reference_links">
                            Reference Links
                            <span class="optional">(optional)</span>
                        </label>
                        <div class="input-wrap">
                            <i data-lucide="link" class="input-icon" aria-hidden="true"></i>
                            <input
                                type="text"
                                id="reference_links"
                                name="reference_links"
                                class="form-control"
                                placeholder="Pinterest, Imgur, ArtStation links…"
                                value="{{ old('reference_links') }}"
                                autocomplete="off"
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="submitBtn" aria-label="Send commission request">
                        <i data-lucide="send"></i>
                        Send Request
                    </button>
                </form>
            </div>

            <!-- ── FAQ ── -->
            <div class="reveal">
                <div class="faq-card">
                    <h3>Frequently Asked</h3>
                    <div class="faq-list" role="list">
                        @foreach([
                            [
                                'q' => 'How long does a commission take?',
                                'a' => 'Most commissions are completed within 7–14 days depending on complexity. Simple portraits may be done sooner, while detailed scenes may take up to 3 weeks. You\'ll receive a sketch for approval before final rendering.',
                            ],
                            [
                                'q' => 'What file formats will I receive?',
                                'a' => 'You\'ll receive a high-resolution PNG file (300 DPI) as the final delivery. PSD source files can be requested for an additional fee.',
                            ],
                            [
                                'q' => 'Can I use the artwork commercially?',
                                'a' => 'Personal use is included in all commissions. Commercial licensing (merch, publications, etc.) requires a separate agreement — please mention it in your request.',
                            ],
                            [
                                'q' => 'Do you accept character design commissions?',
                                'a' => 'Yes! Character sheets with multiple poses and expressions are available. Please specify in your request how many poses or expressions you need.',
                            ],
                            [
                                'q' => 'How do I pay?',
                                'a' => 'Payment details and an invoice will be sent after your request is reviewed and accepted. A 50% deposit is required to begin work.',
                            ],
                        ] as $i => $faq)
                        <div class="faq-item" role="listitem">
                            <div class="faq-question"
                                 aria-expanded="false"
                                 aria-controls="faq-answer-{{ $i }}">
                                <span>{{ $faq['q'] }}</span>
                                <span class="faq-icon" aria-hidden="true">+</span>
                            </div>
                            <div class="faq-answer" id="faq-answer-{{ $i }}">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('js/commissions.js') }}"></script>
@endpush