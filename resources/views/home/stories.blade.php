@extends('layouts.app')

@section('title', 'Stories — Starlume Studio')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/stories.css') }}">
@endpush

@section('content')

<!-- ===== PAGE HERO ===== -->
<div class="stories-hero">
    <div class="stories-hero-inner">

        <div class="page-label" style="animation: fadeSlideIn 0.5s ease both;">
            <i data-lucide="sparkles"></i> Stories
        </div>

        <h1>Original Stories & Novels</h1>
        <p>Cozy reads chapter by chapter — download any as PDF.</p>

        <!-- Search -->
        <div class="story-search-wrap" style="margin-bottom: 18px; animation: fadeSlideIn 0.6s 0.15s ease both;">
            <i data-lucide="search"></i>
            <input
                type="text"
                class="story-search-input"
                id="storySearch"
                placeholder="Search stories..."
                autocomplete="off"
                aria-label="Search stories"
            >
            <button class="story-search-clear" id="storySearchClear" aria-label="Clear search">✕</button>
        </div>

        <!-- Genre filter chips -->
        <div class="filter-row" id="genreFilters" role="group" aria-label="Filter by genre">
            <button class="chip active" data-genre="all">All</button>
            @foreach($genres ?? ['fantasy', 'sci-fi', 'cozy'] as $genre)
            @php $genreName = is_string($genre) ? $genre : $genre->name; @endphp
            <button class="chip" data-genre="{{ $genreName }}">
                {{ ucfirst($genreName) }}
            </button>
            @endforeach
        </div>

    </div>
</div>

<!-- ===== STORIES SECTION ===== -->
<section class="section" style="background: var(--cozy-bg);">
    <div class="container">

        <!-- Results meta -->
        <div class="stories-meta reveal">
            <p class="stories-count" id="storiesResultCount" aria-live="polite">
                Showing <strong>—</strong> stories
            </p>
        </div>

        <!-- Stories grid -->
        <div class="stories-grid reveal-stagger" id="storiesGrid" role="list">

            @forelse($stories ?? [] as $story)
            @php
                $genreTag     = $story->tags->first()->name ?? 'default';
                $chapterCount = $story->chapters_count ?? $story->chapters->count();
            @endphp

            <div class="story-card"
                 role="listitem"
                 data-genre="{{ $genreTag }}"
                 data-title="{{ strtolower($story->title) }}"
                 data-desc="{{ strtolower(Str::limit($story->description ?? '', 120)) }}"
                 tabindex="0"
                 aria-label="{{ $story->title }}, {{ $genreTag }}, {{ $chapterCount }} chapter{{ $chapterCount !== 1 ? 's' : '' }}"
                 onclick="window.location='{{ route('stories.show', $story->stories_id) }}'"
                 onkeydown="if(event.key==='Enter'||event.key===' ') window.location='{{ route('stories.show', $story->stories_id) }}'">

                <div class="story-cover">
                    <!-- Burst particles -->
                    <div class="story-particles" aria-hidden="true"></div>

                    @if($story->cover_image)
                        <img src="{{ asset('storage/' . $story->cover_image) }}"
                             alt="{{ $story->title }} cover"
                             loading="lazy">
                    @else
                        <div class="story-cover-placeholder">
                            <i data-lucide="book-open"></i>
                        </div>
                    @endif

                    <!-- Genre badge -->
                    <span class="story-genre genre-{{ Str::slug($genreTag) }}" aria-label="Genre: {{ $genreTag }}">
                        {{ $genreTag }}
                    </span>

                    <!-- Animated gradient overlay -->
                    <div class="story-cover-overlay" aria-hidden="true"></div>
                </div>

                <div class="story-body">
                    <div class="story-title">{{ $story->title }}</div>
                    <p class="story-desc">{{ $story->description }}</p>

                    <div class="story-meta" aria-label="Story details">
                        <span>
                            <i data-lucide="book-open" aria-hidden="true"></i>
                            {{ $chapterCount }} chapter{{ $chapterCount !== 1 ? 's' : '' }}
                        </span>
                        <span>
                            <i data-lucide="calendar" aria-hidden="true"></i>
                            {{ $story->created_at->format('M Y') }}
                        </span>
                    </div>

                    <div class="story-actions" onclick="event.stopPropagation()">
                        <a href="{{ route('stories.show', $story->stories_id) }}"
                           class="btn btn-primary"
                           aria-label="Read {{ $story->title }}">
                            <i data-lucide="book-open"></i> Read Now
                        </a>
                        <a href="{{ route('stories.download', $story->stories_id) }}"
                           class="btn btn-secondary"
                           title="Download PDF"
                           aria-label="Download {{ $story->title }} as PDF">
                            <i data-lucide="download"></i>
                        </a>
                    </div>
                </div>
            </div>

            @empty
            {{-- Demo placeholder cards --}}
            @foreach([
                [
                    'title'    => 'Echoes of the Lune Garden',
                    'genre'    => 'fantasy',
                    'desc'     => 'A soft fantasy about a girl who tends a moonlit garden where memories bloom as flowers.',
                    'chapters' => 2,
                ],
                [
                    'title'    => 'Iron Lullaby',
                    'genre'    => 'sci-fi',
                    'desc'     => 'In a city run by clockwork and coal, a young engineer discovers a prototype that can dream.',
                    'chapters' => 1,
                ],
                [
                    'title'    => 'The Ramen Girl of Akihabara',
                    'genre'    => 'cozy',
                    'desc'     => 'A heartwarming slice-of-life about a student who discovers community through a tiny noodle shop.',
                    'chapters' => 1,
                ],
            ] as $p)

            <div class="story-card"
                 role="listitem"
                 data-genre="{{ $p['genre'] }}"
                 data-title="{{ strtolower($p['title']) }}"
                 data-desc="{{ strtolower($p['desc']) }}"
                 tabindex="0"
                 aria-label="{{ $p['title'] }}, {{ $p['genre'] }}">

                <div class="story-cover">
                    <div class="story-particles" aria-hidden="true"></div>

                    <div class="story-cover-placeholder">
                        <i data-lucide="book-open"></i>
                    </div>

                    <span class="story-genre genre-{{ $p['genre'] }}" aria-label="Genre: {{ $p['genre'] }}">
                        {{ $p['genre'] }}
                    </span>

                    <div class="story-cover-overlay" aria-hidden="true"></div>
                </div>

                <div class="story-body">
                    <div class="story-title">{{ $p['title'] }}</div>
                    <p class="story-desc">{{ $p['desc'] }}</p>

                    <div class="story-meta">
                        <span>
                            <i data-lucide="book-open" aria-hidden="true"></i>
                            {{ $p['chapters'] }} chapter{{ $p['chapters'] > 1 ? 's' : '' }}
                        </span>
                    </div>

                    <div class="story-actions">
                        <a href="#" class="btn btn-primary">
                            <i data-lucide="book-open"></i> Read Now
                        </a>
                        <a href="#" class="btn btn-secondary" title="Download PDF">
                            <i data-lucide="download"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse

        </div>

        <!-- Empty state -->
        <div id="emptyState" class="empty-state" style="display:none;" role="status" aria-live="polite">
            <i data-lucide="book-x"></i>
            <h3>No stories found</h3>
            <p>Try a different search term or genre filter.</p>
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('js/stories.js') }}"></script>
@endpush