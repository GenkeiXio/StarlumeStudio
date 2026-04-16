@extends('layouts.app')

@section('title', 'Starlume Studio — Home')

<link rel="stylesheet" href="{{ asset('css/home.css') }}">

@section('content')

<!-- Hero -->
<section class="hero">
    <div class="hero-dots">
        <span class="hero-dot-1"></span>
        <span class="hero-dot-2"></span>
        <span class="hero-dot-3"></span>
        <span class="hero-dot-4"></span>
        <span class="hero-dot-5"></span>
    </div>
    <div class="hero-content">
        <div class="hero-sparkle animate-fadeup">
            <i data-lucide="sparkles"></i>
        </div>
        <h1 class="animate-fadeup-d1">Starlume Studio</h1>
        <p class="hero-sub animate-fadeup-d2">
            A cozy corner of art, stories, and imagination
            <span class="emoji">✨</span>
        </p>
        <div class="hero-actions animate-fadeup-d3">
            <a href="{{ route('gallery') }}" class="btn btn-primary">
                <i data-lucide="palette"></i>
                View Gallery
            </a>
            <a href="{{ route('stories') }}" class="btn btn-secondary">
                <i data-lucide="book-open"></i>
                Read Stories
            </a>
        </div>
    </div>
</section>

<!-- Feature Cards -->
<section class="section home-cards reveal">
    <div class="container">
        <div class="text-center mb-8">
            <h2 class="section-title">What's inside ✨</h2>
            <p class="section-sub">Explore the cozy world of Starlume Studio</p>
        </div>
        <div class="grid-3">
            <div class="feature-card feature-card-1">
                <div class="feature-icon feature-icon-pink">
                    <i data-lucide="palette"></i>
                </div>
                <div>
                    <div class="feature-title">Art Gallery</div>
                    <p class="feature-desc">Explore a collection of anime-style artworks and illustrations, each with its own story and soul.</p>
                </div>
                <a href="{{ route('gallery') }}" class="feature-link">
                    Explore <i data-lucide="arrow-right"></i>
                </a>
            </div>
            <div class="feature-card feature-card-2">
                <div class="feature-icon feature-icon-lavender">
                    <i data-lucide="book-open"></i>
                </div>
                <div>
                    <div class="feature-title">Stories</div>
                    <p class="feature-desc">Read original stories and novels, chapter by chapter. Download any story as a PDF to keep.</p>
                </div>
                <a href="{{ route('stories') }}" class="feature-link">
                    Explore <i data-lucide="arrow-right"></i>
                </a>
            </div>
            <div class="feature-card feature-card-3">
                <div class="feature-icon feature-icon-mint">
                    <i data-lucide="message-square"></i>
                </div>
                <div>
                    <div class="feature-title">Commissions</div>
                    <p class="feature-desc">Request custom artwork tailored to your vision. Fill out a request and bring your ideas to life.</p>
                </div>
                <a href="{{ route('commissions') }}" class="feature-link">
                    Explore <i data-lucide="arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Recent Artworks -->
<section class="section recent-strip reveal">
    <div class="container">
        <div class="strip-header">
            <h2>Recent Artworks 🎨</h2>
            <a href="{{ route('gallery') }}" class="btn btn-secondary btn-sm">
                View all <i data-lucide="arrow-right"></i>
            </a>
        </div>

        <div class="gallery-grid">
            @forelse($recentArtworks ?? [] as $art)
            <div class="art-card"
                 onclick="openLightbox({{ $art->art_id }}, '{{ $art->title }}', '{{ $art->description }}', '{{ $art->image_path ? asset('storage/'.$art->image_path) : '' }}', '')">

                <div class="art-card-image">
                    @if($art->image_path)
                        <img src="{{ asset('storage/' . $art->image_path) }}" alt="{{ $art->title }}">
                    @else
                        <div class="art-card-placeholder">
                            <i data-lucide="image-off"></i>
                            <span>Artwork</span>
                        </div>
                    @endif

                    <div class="art-card-overlay">
                        <button class="btn btn-primary btn-sm">
                            <i data-lucide="expand"></i> View
                        </button>
                    </div>
                </div>

                <div class="art-card-body">
                    <div class="art-card-title">{{ $art->title }}</div>
                    <div class="art-card-desc">{{ $art->description }}</div>
                </div>
            </div>

            @empty
            @foreach(['Moonlit Garden','Crystal Wings','Dawn Melody'] as $placeholder)
            <div class="art-card">
                <div class="art-card-image">
                    <div class="art-card-placeholder">
                        <i data-lucide="image-off"></i>
                        <span>{{ $placeholder }}</span>
                    </div>

                    <div class="art-card-overlay">
                        <button class="btn btn-primary btn-sm">
                            <i data-lucide="expand"></i> View
                        </button>
                    </div>
                </div>

                <div class="art-card-body">
                    <div class="art-card-title">{{ $placeholder }}</div>
                    <div class="art-card-desc">Artwork preview</div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

<!-- Recent Stories (Upgraded) -->
<section class="section recent-stories reveal">
    <div class="container">

        <div class="strip-header">
            <h2>Latest Stories 📖</h2>
            <a href="{{ route('stories') }}" class="btn btn-secondary btn-sm">
                View all <i data-lucide="arrow-right"></i>
            </a>
        </div>

        <div class="stories-grid">
            @forelse($recentStories ?? [] as $story)
            @php
                $genreTag = $story->tags->first()->name ?? 'default';
                $chapterCount = $story->chapters_count ?? 0;
            @endphp

            <div class="story-card"
                 onclick="window.location='{{ route('stories.show', $story->stories_id) }}'">

                <div class="story-cover">
                    @if($story->cover_image)
                        <img src="{{ asset('storage/' . $story->cover_image) }}" alt="{{ $story->title }}">
                    @else
                        <div class="story-cover-placeholder">
                            <i data-lucide="book-open"></i>
                        </div>
                    @endif

                    <span class="story-genre genre-{{ str_replace(' ', '-', $genreTag) }}">
                        {{ $genreTag }}
                    </span>

                    <!-- overlay -->
                    <div class="story-overlay">
                        <span>Read Story →</span>
                    </div>
                </div>

                <div class="story-body">
                    <div class="story-title">{{ $story->title }}</div>

                    <div class="story-meta">
                        <span><i data-lucide="book-open"></i> {{ $chapterCount }} chapters</span>
                    </div>
                </div>

            </div>

            @empty
            @foreach([
                ['title' => 'Echoes of the Lune Garden', 'genre' => 'fantasy'],
                ['title' => 'Iron Lullaby', 'genre' => 'sci-fi'],
                ['title' => 'The Ramen Girl of Akihabara', 'genre' => 'cozy'],
            ] as $p)

            <div class="story-card">

                <div class="story-cover">
                    <div class="story-cover-placeholder">
                        <i data-lucide="book-open"></i>
                    </div>

                    <span class="story-genre genre-{{ $p['genre'] }}">
                        {{ $p['genre'] }}
                    </span>

                    <div class="story-overlay">
                        <span>Read Story →</span>
                    </div>
                </div>

                <div class="story-body">
                    <div class="story-title">{{ $p['title'] }}</div>
                    <div class="story-meta">Preview</div>
                </div>

            </div>
            @endforeach
            @endforelse
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script>
    lucide.createIcons();

    // Scroll animation observer
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.reveal').forEach(el => {
        observer.observe(el);
    });

    window.addEventListener('scroll', () => {
        const hero = document.querySelector('.hero');
        let offset = window.scrollY;
        hero.style.backgroundPositionY = offset * 0.4 + 'px';
    });

        document.querySelectorAll('.art-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const rotateX = -(y - centerY) / 12;
            const rotateY = (x - centerX) / 12;

            card.style.transform = `
                rotateX(${rotateX}deg)
                rotateY(${rotateY}deg)
                scale(1.04)
            `;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'rotateX(0) rotateY(0) scale(1)';
        });
    });
    document.querySelectorAll('.art-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const sparkle = document.createElement('span');
            sparkle.classList.add('sparkle');

            sparkle.style.left = e.offsetX + 'px';
            sparkle.style.top = e.offsetY + 'px';

            card.appendChild(sparkle);

            setTimeout(() => sparkle.remove(), 800);
        });
    });
    document.querySelectorAll('.story-card').forEach(card => {
        card.addEventListener('mousemove', e => {
            const sparkle = document.createElement('span');
            sparkle.classList.add('sparkle');

            sparkle.style.left = e.offsetX + 'px';
            sparkle.style.top = e.offsetY + 'px';

            card.appendChild(sparkle);

            setTimeout(() => sparkle.remove(), 800);
        });
    });

    document.querySelectorAll('.story-card').forEach(card => {
        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();

            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const rotateX = -(y - centerY) / 18; // softer than gallery
            const rotateY = (x - centerX) / 18;

            card.style.transform = `
                rotateX(${rotateX}deg)
                rotateY(${rotateY}deg)
                scale(1.03)
            `;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'rotateX(0) rotateY(0) scale(1)';
        });

    });
    document.querySelectorAll('.story-card').forEach(card => {
        const light = document.createElement('span');
        light.classList.add('story-light');
        card.appendChild(light);

        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();

            light.style.left = (e.clientX - rect.left - 60) + 'px';
            light.style.top = (e.clientY - rect.top - 60) + 'px';

            light.style.opacity = '1';
        });

        card.addEventListener('mouseleave', () => {
            light.style.opacity = '0';
        });

    });
    document.querySelectorAll('.story-card').forEach(card => {
        const img = card.querySelector('img');

        if (!img) return;

        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();

            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;

            img.style.transform = `scale(1.1) translate(${x * 10}px, ${y * 10}px)`;
        });

        card.addEventListener('mouseleave', () => {
            img.style.transform = 'scale(1)';
        });
    });
</script>
@endpush
