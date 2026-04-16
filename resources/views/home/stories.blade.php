@extends('layouts.app')

@section('title', 'Stories — Starlume Studio')

<link rel="stylesheet" href="{{ asset('css/stories.css') }}">

@section('content')

<!-- Page Hero -->
<div class="stories-hero">
    <div class="stories-hero-inner">
        <div class="page-label">
            <i data-lucide="sparkles"></i> Stories
        </div>
        <h1 style="font-family: var(--font-display); font-size: clamp(28px,5vw,44px); font-weight:700; color: var(--charcoal); margin-bottom: 12px;">
            Original Stories & Novels
        </h1>
        <p style="font-size:15px; color: var(--muted); margin-bottom: 24px;">
            Cozy reads chapter by chapter — download any as PDF.
        </p>

        <!-- Genre filters -->
        <div class="filter-row" id="genreFilters">
            <button class="chip active" data-genre="all">All</button>
            @foreach($genres ?? ['fantasy', 'sci-fi', 'cozy'] as $genre)
            <button class="chip" data-genre="{{ is_string($genre) ? $genre : $genre->name }}">
                {{ is_string($genre) ? $genre : $genre->name }}
            </button>
            @endforeach
        </div>
    </div>
</div>

<!-- Stories Grid -->
<section class="section" style="background: var(--cozy-bg);">
    <div class="container">
        <div class="stories-grid" id="storiesGrid">
            @forelse($stories ?? [] as $story)
            @php
                $genreTag = $story->tags->first()->name ?? 'default';
                $chapterCount = $story->chapters_count ?? $story->chapters->count();
            @endphp
            <div class="story-card" data-genre="{{ $genreTag }}">
                <div class="story-cover">
                    @if($story->cover_image)
                    <img src="{{ asset('storage/' . $story->cover_image) }}" alt="{{ $story->title }}">
                    @else
                    <div class="story-cover-placeholder">
                        <i data-lucide="book-open"></i>
                    </div>
                    @endif
                    <span class="story-genre genre-{{ str_replace(' ', '-', $genreTag) }}">{{ $genreTag }}</span>
                </div>
                <div class="story-body">
                    <div class="story-title">{{ $story->title }}</div>
                    <p class="story-desc">{{ $story->description }}</p>
                    <div class="story-meta">
                        <span><i data-lucide="book-open"></i> {{ $chapterCount }} chapter{{ $chapterCount !== 1 ? 's' : '' }}</span>
                        <span><i data-lucide="calendar"></i> {{ $story->created_at->format('M Y') }}</span>
                    </div>
                    <div class="story-actions">
                        <a href="{{ route('stories.show', $story->stories_id) }}" class="btn btn-primary">
                            <i data-lucide="book-open"></i> Read Now
                        </a>
                        <a href="{{ route('stories.download', $story->stories_id) }}" class="btn btn-secondary" title="Download PDF">
                            <i data-lucide="download"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            {{-- Placeholder stories --}}
            @foreach([
                ['title' => 'Echoes of the Lune Garden', 'genre' => 'fantasy', 'desc' => 'A soft fantasy about a girl who tends a moonlit garden where memories bloom as flowers.', 'chapters' => 2],
                ['title' => 'Iron Lullaby', 'genre' => 'sci-fi', 'desc' => 'In a city run by clockwork and coal, a young engineer discovers a prototype that can dream.', 'chapters' => 1],
                ['title' => 'The Ramen Girl of Akihabara', 'genre' => 'cozy', 'desc' => 'A heartwarming slice-of-life about a student who discovers community through a tiny noodle shop.', 'chapters' => 1],
            ] as $p)
            <div class="story-card" data-genre="{{ $p['genre'] }}">
                <div class="story-cover">
                    <div class="story-cover-placeholder"><i data-lucide="book-open"></i></div>
                    <span class="story-genre genre-{{ $p['genre'] }}">{{ $p['genre'] }}</span>
                </div>
                <div class="story-body">
                    <div class="story-title">{{ $p['title'] }}</div>
                    <p class="story-desc">{{ $p['desc'] }}</p>
                    <div class="story-meta">
                        <span><i data-lucide="book-open"></i> {{ $p['chapters'] }} chapter{{ $p['chapters'] > 1 ? 's' : '' }}</span>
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

        <div id="emptyState" class="empty-state" style="display:none;">
            <i data-lucide="search-x"></i>
            <h3>No stories found</h3>
            <p>Check back soon for more stories.</p>
        </div>
    </div>
</section>
@endsection

<script src="{{ asset('js/stories.js') }}"></script>
