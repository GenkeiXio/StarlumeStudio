@extends('layouts.app')

@section('title', 'Commissions — Starlume Studio')

<link rel="stylesheet" href="{{ asset('css/commissions.css') }}">

@section('content')

<!-- Page Hero -->
<div class="page-hero">
    <div class="page-hero-inner">
        <div class="page-label">
            <i data-lucide="sparkles"></i> Commissions
        </div>
        <h1>Request Custom Artwork</h1>
        <p>Have something in mind? Fill out the form and I'll bring your vision to life.</p>
    </div>
</div>

<section class="section" style="background: var(--cream);">
    <div class="container">

        <!-- Perk Cards -->
        <div class="commission-perks">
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

            <!-- Form -->
            <div class="form-card">
                <h2>Submit a Request</h2>

                <!-- Success / Error banners -->
                @if(session('success'))
                <div class="success-banner show">
                    <i data-lucide="check-circle-2"></i>
                    {{ session('success') }}
                </div>
                @endif
                @if(session('error'))
                <div class="error-banner show">
                    <i data-lucide="alert-circle"></i>
                    {{ session('error') }}
                </div>
                @endif

                <form action="{{ route('commissions.store') }}" method="POST" id="commissionForm" novalidate>
                    @csrf

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">Your Name <span class="required">*</span></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control @error('name') invalid @enderror"
                                placeholder="Yuki Tanaka"
                                value="{{ old('name') }}"
                                required
                            >
                            @error('name')
                            <div class="field-error show">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email <span class="required">*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') invalid @enderror"
                                placeholder="hello@example.com"
                                value="{{ old('email') }}"
                                required
                            >
                            @error('email')
                            <div class="field-error show">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="commission_type">Commission Type <span class="required">*</span></label>
                        <select
                            id="commission_type"
                            name="commission_type"
                            class="form-control @error('commission_type') invalid @enderror"
                            required
                        >
                            <option value="" disabled {{ old('commission_type') ? '' : 'selected' }}>Select a type...</option>
                            <option value="character_design" {{ old('commission_type') === 'character_design' ? 'selected' : '' }}>Character Design</option>
                            <option value="scene_illustration" {{ old('commission_type') === 'scene_illustration' ? 'selected' : '' }}>Scene / Illustration</option>
                            <option value="portrait" {{ old('commission_type') === 'portrait' ? 'selected' : '' }}>Portrait / Bust</option>
                            <option value="chibi" {{ old('commission_type') === 'chibi' ? 'selected' : '' }}>Chibi / Cute Style</option>
                            <option value="background" {{ old('commission_type') === 'background' ? 'selected' : '' }}>Background / Environment</option>
                            <option value="other" {{ old('commission_type') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('commission_type')
                        <div class="field-error show">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="request_details">Request Details <span class="required">*</span></label>
                        <textarea
                            id="request_details"
                            name="request_details"
                            class="form-control form-control-textarea @error('request_details') invalid @enderror"
                            placeholder="Describe your character, scene, mood, colors, pose, references..."
                            required
                        >{{ old('request_details') }}</textarea>
                        @error('request_details')
                        <div class="field-error show">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="reference_links">Reference Links <span style="color:var(--muted); font-weight:400;">(optional)</span></label>
                        <input
                            type="text"
                            id="reference_links"
                            name="reference_links"
                            class="form-control"
                            placeholder="Pinterest, imgur links..."
                            value="{{ old('reference_links') }}"
                        >
                    </div>

                    <button type="submit" class="btn-submit">
                        <i data-lucide="send"></i>
                        Send Request
                    </button>
                </form>
            </div>

            <!-- FAQ -->
            <div>
                <div class="faq-card">
                    <h3>Frequently Asked</h3>
                    <div class="faq-list">
                        @foreach([
                            ['q' => 'How long does a commission take?', 'a' => 'Most commissions are completed within 7–14 days depending on complexity. Simple portraits may be done sooner, while detailed scenes may take up to 3 weeks. You\'ll receive a sketch for approval before final rendering.'],
                            ['q' => 'What file formats will I receive?', 'a' => 'You\'ll receive a high-resolution PNG file (300 DPI) as the final delivery. PSD source files can be requested for an additional fee.'],
                            ['q' => 'Can I use the artwork commercially?', 'a' => 'Personal use is included in all commissions. Commercial licensing (merch, publications, etc.) requires a separate agreement — please mention it in your request.'],
                            ['q' => 'Do you accept character design commissions?', 'a' => 'Yes! Character sheets with multiple poses and expressions are available. Please specify in your request how many poses or expressions you need.'],
                            ['q' => 'How do I pay?', 'a' => 'Payment details and invoice will be sent after your request is reviewed and accepted. A 50% deposit is required to begin work.'],
                        ] as $faq)
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <span>{{ $faq['q'] }}</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">{{ $faq['a'] }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection

<script src="{{ asset('js/commissions.js') }}"></script>