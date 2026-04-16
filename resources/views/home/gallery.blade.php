@extends('layouts.app')

@section('title', 'Art Gallery — Starlume Studio')

<link rel="stylesheet" href="{{ asset('css/gallery.css') }}">

@section('content')

<!-- Page Hero -->
<div class="page-hero">
    <div class="page-hero-inner">
        <div class="page-label">
            <i data-lucide="sparkles"></i> Art Gallery
        </div>
        <h1>Artworks & Illustrations</h1>
        <p>Anime-style artworks — click any piece to view full screen.</p>

        <div style="margin-top: 28px;">
            <!-- Search -->
            <div class="search-wrap">
                <i data-lucide="search"></i>
                <input
                    type="text"
                    class="search-input"
                    id="gallerySearch"
                    placeholder="Search artworks..."
                    value="{{ request('q') }}"
                >
            </div>

            <!-- Tag filters -->
            <div class="filter-row" id="tagFilters">
                <button class="chip active" data-tag="all">All</button>
                @foreach($tags ?? ['fantasy', 'cozy', 'night', 'nature', 'character'] as $tag)
                <button class="chip" data-tag="{{ is_string($tag) ? $tag : $tag->name }}">
                    {{ is_string($tag) ? $tag : $tag->name }}
                </button>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Gallery Grid -->
<section class="section" style="background: var(--cream);">
    <div class="container">
        <div class="gallery-grid" id="galleryGrid">
            @forelse($artworks ?? [] as $art)
            <div class="art-card"
                 data-tags="{{ $art->tags->pluck('name')->join(',') }}"
                 data-title="{{ strtolower($art->title) }}"
                 onclick="openLightbox({{ $art->art_id }}, '{{ $art->title }}', '{{ $art->description }}', '{{ $art->image_path ? asset('storage/'.$art->image_path) : '' }}', '{{ $art->tags->pluck('name')->join(', ') }}')">
                <div class="art-card-image">
                    @if($art->image_path)
                    <img src="{{ asset('storage/' . $art->image_path) }}" alt="{{ $art->title }}" loading="lazy">
                    @else
                    <div class="art-card-placeholder">
                        <i data-lucide="image-off"></i>
                        <span>No image</span>
                    </div>
                    @endif
                    <div class="art-card-overlay">
                        <button class="btn btn-primary btn-sm" style="font-size:12px;" onclick="event.stopPropagation(); openLightbox({{ $art->art_id }}, '{{ $art->title }}', '{{ $art->description }}', '{{ $art->image_path ? asset('storage/'.$art->image_path) : '' }}', '{{ $art->tags->pluck('name')->join(', ') }}')">
                            <i data-lucide="expand"></i> View
                        </button>
                    </div>
                </div>
                <div class="art-card-body">
                    <div class="art-card-title">{{ $art->title }}</div>
                    <div class="art-card-desc">{{ $art->description }}</div>
                    @if($art->tags->count())
                    <div class="art-card-tags">
                        @foreach($art->tags as $tag)
                        <span class="art-tag">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @empty
            {{-- Placeholder artworks for demo --}}
            @foreach([
                ['Moonlit Garden', 'A magical garden under the moon', 'fantasy,night'],
                ['Crystal Wings', 'Fairy with crystal wings', 'fantasy,character'],
                ['Dawn Melody', 'Music flowing at dawn', 'cozy,nature'],
                ['Starfall', 'Stars cascading over the hills', 'night,nature'],
                ['Petal Storm', 'Cherry blossoms in the wind', 'nature,cozy'],
                ['Echo', 'A lone wanderer at twilight', 'character,night'],
            ] as $p)
            <div class="art-card" data-tags="{{ $p[2] }}" data-title="{{ strtolower($p[0]) }}">
                <div class="art-card-image">
                    <div class="art-card-placeholder">
                        <i data-lucide="image-off"></i>
                        <span>Artwork</span>
                    </div>
                    <div class="art-card-overlay">
                        <button class="btn btn-primary btn-sm" style="font-size:12px;">
                            <i data-lucide="expand"></i> View
                        </button>
                    </div>
                </div>
                <div class="art-card-body">
                    <div class="art-card-title">{{ $p[0] }}</div>
                    <div class="art-card-desc">{{ $p[1] }}</div>
                    <div class="art-card-tags">
                        @foreach(explode(',', $p[2]) as $t)
                        <span class="art-tag">{{ trim($t) }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>

        <!-- Empty state shown by JS when no results -->
        <div id="emptyState" class="empty-state" style="display:none;">
            <i data-lucide="search-x"></i>
            <h3>No artworks found</h3>
            <p>Try a different search or filter.</p>
        </div>
    </div>
</section>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" onclick="closeLightbox(event)">
    <button class="lightbox-close" onclick="closeLightboxDirect()">
        <i data-lucide="x"></i>
    </button>
    <div class="lightbox-content" onclick="event.stopPropagation()">
        <div class="lightbox-image" id="lightboxImage">
            <div class="lightbox-placeholder">
                <i data-lucide="image-off"></i>
            </div>
        </div>
        <div class="lightbox-info">
            <h2 class="lightbox-title" id="lightboxTitle">—</h2>
            <p class="lightbox-desc" id="lightboxDesc">—</p>
            <div class="art-card-tags mb-6" id="lightboxTags"></div>
        </div>
    </div>
</div>

@endsection

<script src="{{ asset('js/gallery.js') }}"></script>
