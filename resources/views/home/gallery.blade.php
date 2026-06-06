@extends('layouts.app')

@section('title', 'Art Gallery — Starlume Studio')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
@endpush

@section('content')

<!-- ===== PAGE HERO ===== -->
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
                    autocomplete="off"
                    aria-label="Search artworks"
                >
                <button class="search-clear" id="searchClear" aria-label="Clear search">✕</button>
            </div>

            <!-- Tag filter chips with count badges -->
            <div class="filter-row" id="tagFilters" role="group" aria-label="Filter by tag">
                <button class="chip active" data-tag="all">
                    All <span class="chip-count" aria-hidden="true">—</span>
                </button>
                @foreach($tags ?? ['fantasy', 'cozy', 'night', 'nature', 'character'] as $tag)
                @php $tagName = is_string($tag) ? $tag : $tag->tag_name; @endphp
                <button class="chip" data-tag="{{ $tagName }}">
                    {{ $tagName }} <span class="chip-count" aria-hidden="true">—</span>
                </button>
                @endforeach
            </div>

        </div>
    </div>
</div>

<!-- ===== GALLERY SECTION ===== -->
<section class="section" style="background: var(--cream);">
    <div class="container">

        <!-- Results count -->
        <div class="gallery-meta reveal">
            <p class="gallery-count" id="galleryResultCount" aria-live="polite">
                Showing <strong>—</strong> artworks
            </p>
        </div>

        <!-- Grid -->
        <div class="gallery-grid reveal-stagger" id="galleryGrid" role="list">

            @forelse($artworks ?? [] as $art)
            <div class="art-card"
                 role="listitem"
                 data-id="{{ $art->art_id }}"
                 data-tags="{{ $art->tags->pluck('tag_name')->join(',') }}"
                 data-title="{{ strtolower($art->title) }}"
                 tabindex="0"
                 aria-label="{{ $art->title }}"
                 onclick="openLightbox(
                     '{{ $art->art_id }}',
                     '{{ addslashes($art->title) }}',
                     '{{ addslashes($art->description ?? '') }}',
                     '{{ $art->image_path ? asset($art->image_path) : '' }}',
                     '{{ $art->tags->pluck('tag_name')->join(', ') }}'
                 )"
                 onkeydown="if(event.key==='Enter'||event.key===' ')this.click()">

                <div class="art-card-image">
                    <div class="art-particles" aria-hidden="true"></div>

                    @if($art->image_path)
                        <img src="{{ asset($art->image_path) }}"
                             alt="{{ $art->title }}"
                             loading="lazy">
                    @else
                        <div class="art-card-placeholder">
                            <i data-lucide="image-off"></i>
                            <span>No image</span>
                        </div>
                    @endif

                    <div class="art-card-overlay" aria-hidden="true">
                        <button class="btn btn-primary btn-sm"
                                style="font-size:12px;"
                                tabindex="-1"
                                onclick="event.stopPropagation();
                                         openLightbox(
                                             '{{ $art->art_id }}',
                                             '{{ addslashes($art->title) }}',
                                             '{{ addslashes($art->description ?? '') }}',
                                             '{{ $art->image_path ? asset($art->image_path) : '' }}',
                                             '{{ $art->tags->pluck('tag_name')->join(', ') }}'
                                         )">
                            <i data-lucide="expand"></i> View
                        </button>
                    </div>
                </div>

                <div class="art-card-body">
                    <div class="art-card-title">{{ $art->title }}</div>
                    <div class="art-card-desc">{{ $art->description }}</div>
                    @if($art->tags->count())
                    <div class="art-card-tags" aria-label="Tags">
                        @foreach($art->tags as $tag)
                            <span class="art-tag">{{ $tag->tag_name }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            @empty
            {{-- Demo placeholders --}}
            @foreach([
                ['id' => 1, 'title' => 'Moonlit Garden',  'desc' => 'A magical garden under the moon',   'tags' => 'fantasy,night'],
                ['id' => 2, 'title' => 'Crystal Wings',   'desc' => 'Fairy with crystal wings',           'tags' => 'fantasy,character'],
                ['id' => 3, 'title' => 'Dawn Melody',     'desc' => 'Music flowing at dawn',              'tags' => 'cozy,nature'],
                ['id' => 4, 'title' => 'Starfall',        'desc' => 'Stars cascading over the hills',     'tags' => 'night,nature'],
                ['id' => 5, 'title' => 'Petal Storm',     'desc' => 'Cherry blossoms in the wind',        'tags' => 'nature,cozy'],
                ['id' => 6, 'title' => 'Echo',            'desc' => 'A lone wanderer at twilight',        'tags' => 'character,night'],
            ] as $p)
            <div class="art-card"
                 role="listitem"
                 data-id="{{ $p['id'] }}"
                 data-tags="{{ $p['tags'] }}"
                 data-title="{{ strtolower($p['title']) }}"
                 tabindex="0"
                 aria-label="{{ $p['title'] }}"
                 onclick="openLightbox('{{ $p['id'] }}', '{{ $p['title'] }}', '{{ $p['desc'] }}', '', '{{ $p['tags'] }}')"
                 onkeydown="if(event.key==='Enter'||event.key===' ')this.click()">

                <div class="art-card-image">
                    <div class="art-particles" aria-hidden="true"></div>

                    <div class="art-card-placeholder">
                        <i data-lucide="image-off"></i>
                        <span>Artwork</span>
                    </div>

                    <div class="art-card-overlay" aria-hidden="true">
                        <button class="btn btn-primary btn-sm" style="font-size:12px;" tabindex="-1">
                            <i data-lucide="expand"></i> View
                        </button>
                    </div>
                </div>

                <div class="art-card-body">
                    <div class="art-card-title">{{ $p['title'] }}</div>
                    <div class="art-card-desc">{{ $p['desc'] }}</div>
                    <div class="art-card-tags" aria-label="Tags">
                        @foreach(explode(',', $p['tags']) as $t)
                            <span class="art-tag">{{ trim($t) }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse

        </div>

        <!-- Empty state -->
        <div id="emptyState" class="empty-state" style="display:none;" role="status" aria-live="polite">
            <i data-lucide="search-x"></i>
            <h3>No artworks found</h3>
            <p>Try a different search term or select a different tag.</p>
        </div>

    </div>
</section>

<!-- ===== LIGHTBOX ===== -->
<div class="lightbox"
     id="lightbox"
     onclick="closeLightbox(event)"
     role="dialog"
     aria-modal="true"
     aria-label="Artwork viewer">

    <!-- Close -->
    <button class="lightbox-close" onclick="closeLightboxDirect()" aria-label="Close viewer">
        <i data-lucide="x"></i>
    </button>

    <!-- Prev -->
    <button class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="Previous artwork">
        <i data-lucide="chevron-left"></i>
    </button>

    <!-- Next -->
    <button class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="Next artwork">
        <i data-lucide="chevron-right"></i>
    </button>

    <!-- Counter -->
    <div class="lightbox-counter" id="lightboxCounter" aria-live="polite">1 / 1</div>

    <!-- Content -->
    <div class="lightbox-content" onclick="event.stopPropagation()">
        <div class="lightbox-image" id="lightboxImage">
            <div class="lightbox-placeholder">
                <i data-lucide="image-off"></i>
            </div>
        </div>
        <div class="lightbox-info">
            <h2 class="lightbox-title" id="lightboxTitle">—</h2>
            <p class="lightbox-desc"  id="lightboxDesc">—</p>
            <div class="art-card-tags" id="lightboxTags" style="margin-top: 4px;"></div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/gallery.js') }}"></script>
<script>
// Poll for latest published artworks and update the grid without reload
(function(){
    const grid = document.getElementById('galleryGrid');
    if (!grid) return;

    function exists(id){ return !!grid.querySelector(`[data-id="${id}"]`); }

    function renderArt(a){
        const div = document.createElement('div');
        div.className = 'art-card';
        div.setAttribute('role','listitem');
        div.setAttribute('data-id', a.art_id);
        div.setAttribute('data-tags', (a.tags||[]).join(','));
        div.setAttribute('data-title', (a.title||'').toLowerCase());
        div.tabIndex = 0;
        div.innerHTML = `
            <div class="art-card-image">
                <div class="art-particles" aria-hidden="true"></div>
                ${a.image_url ? `<img src="${a.image_url}" alt="${escapeHtml(a.title)}" loading="lazy">` : `<div class="art-card-placeholder"><i data-lucide="image-off"></i><span>No image</span></div>`}
                <div class="art-card-overlay" aria-hidden="true">
                    <button class="btn btn-primary btn-sm" style="font-size:12px;" tabindex="-1">View</button>
                </div>
            </div>
            <div class="art-card-body">
                <div class="art-card-title">${escapeHtml(a.title)}</div>
                <div class="art-card-desc">${escapeHtml(a.description||'')}</div>
                ${ (a.tags && a.tags.length) ? `<div class="art-card-tags" aria-label="Tags">${a.tags.map(t => `<span class="art-tag">${escapeHtml(t)}</span>`).join('')}</div>` : '' }
            </div>
        `;
        // Wire up lightbox open and keyboard activation for injected cards
        div.addEventListener('click', () => {
            if (typeof openLightbox === 'function') {
                openLightbox(a.art_id, a.title || '', a.description || '', a.image_url || '', (a.tags||[]).join(', '));
            }
        });
        div.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                div.click();
            }
        });
        return div;
    }

    function escapeHtml(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

    async function poll(){
        try {
            const res = await fetch('{{ route('gallery.latest') }}', { headers: { 'X-Requested-With':'XMLHttpRequest' } });
            if (!res.ok) return;
            const items = await res.json();
            // Prepend any new items (skip existing)
            items.reverse().forEach(a => {
                if (!exists(a.art_id)) {
                    const node = renderArt(a);
                    grid.insertBefore(node, grid.firstChild);
                    // Render any lucide icons inside the new node
                    try { if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons(); } catch(e){}
                }
            });
        } catch (e) {
            // silent
        }
    }

    // initial poll and then every 12 seconds
    poll();
    setInterval(poll, 12000);
})();
</script>
@endpush