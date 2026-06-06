@extends('layouts.admin')

@section('title', 'Storyworks')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/storyworks.css') }}">
@endpush

@section('content')

{{-- ── PAGE HEADER ─────────────────────────────────────────── --}}
<div class="page-header">
    <div class="page-title">
        Storyworks
        <span>Write, publish, and manage your creative stories.</span>
    </div>
    <button class="btn btn-primary" data-modal-open="addStoryModal">
        <i data-lucide="pen-line"></i> New Story
    </button>
</div>

{{-- ── GENRE FILTER PILLS ───────────────────────────────────── --}}
<div class="category-pills">
    @foreach(['all' => 'All Genres', 'fantasy' => 'Fantasy', 'romance' => 'Romance', 'thriller' => 'Thriller', 'slice' => 'Slice of Life', 'sci-fi' => 'Sci-Fi'] as $key => $label)
        <button class="cat-pill {{ $key === 'all' ? 'active' : '' }}" data-genre-filter="{{ $key }}">
            {{ $label }}
        </button>
    @endforeach
</div>

{{-- ── TOOLBAR ─────────────────────────────────────────────── --}}
<div class="toolbar">
    <div class="search-wrap">
        <i data-lucide="search"></i>
        <input type="text" id="storySearch" class="search-input" placeholder="Search stories…">
        <button class="search-clear" id="storySearchClear" aria-label="Clear search" style="display:none;">
            <i data-lucide="x"></i>
        </button>
    </div>
    <select class="filter-select" id="statusFilter">
        <option value="all">All Status</option>
        <option value="published">Published</option>
        <option value="draft">Draft</option>
    </select>
    <div class="view-toggle">
        <button class="view-btn active" data-view="list" aria-label="List view">
            <i data-lucide="list"></i>
        </button>
        <button class="view-btn" data-view="grid" aria-label="Grid view">
            <i data-lucide="layout-grid"></i>
        </button>
    </div>
</div>

{{-- ── STORIES TABLE (List View) ────────────────────────────── --}}
<div id="storyViewContainer">

    {{-- LIST VIEW --}}
    <div id="listView" class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Story</th>
                    <th>Genre</th>
                    <th>Chapters</th>
                    <th>Words</th>
                    <th>Views</th>
                    <th>Status</th>
                    <th>Updated</th>
                    <th style="width:120px;"></th>
                </tr>
            </thead>
            <tbody id="storiesTableBody">

                @forelse($stories ?? [] as $story)
                <tr class="story-row"
                    data-status="{{ $story->status }}"
                    data-genre="{{ $story->genre }}"
                    data-title="{{ strtolower($story->title) }}"
                    data-desc="{{ strtolower(Str::limit($story->synopsis, 80)) }}">
                    <td>
                        <div class="flex items-center gap-8">
                            <div class="story-cover-placeholder"><i data-lucide="book"></i></div>
                            <div>
                                <div class="cell-primary">{{ $story->title }}</div>
                                <div class="cell-muted">{{ Str::limit($story->synopsis, 50) }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge genre-{{ $story->genre }}">{{ ucfirst($story->genre) }}</span></td>
                    <td class="text-muted">{{ $story->chapters_count ?? 0 }}</td>
                    <td><span class="word-chip"><i data-lucide="type"></i> {{ number_format($story->word_count ?? 0) }}</span></td>
                    <td class="text-muted">{{ number_format($story->views ?? 0) }}</td>
                    <td>
                        <label class="toggle-label" style="cursor:pointer;">
                            <input type="checkbox" class="publish-toggle" {{ $story->status === 'published' ? 'checked' : '' }}>
                            <span class="badge {{ $story->status === 'published' ? 'badge-green' : 'badge-muted' }}" data-status-badge>
                                {{ ucfirst($story->status) }}
                            </span>
                        </label>
                    </td>
                    <td class="text-muted">{{ $story->updated_at->diffForHumans() }}</td>
                    <td>
                        <div class="flex items-center gap-8">
                            <button class="btn btn-outline btn-sm edit-story-btn"
                                data-modal-open="addStoryModal"
                                data-story-title="{{ $story->title }}"
                                data-story-genre="{{ $story->genre }}"
                                data-story-synopsis="{{ $story->synopsis }}"
                                data-story-status="{{ $story->status }}">
                                <i data-lucide="pencil"></i>
                            </button>
                            <button class="btn btn-ghost btn-icon btn-sm text-red delete-story-btn"
                                data-confirm="Delete '{{ $story->title }}'? This cannot be undone."
                                data-story-title="{{ $story->title }}">
                                <i data-lucide="trash-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                {{-- Placeholder rows --}}
                @foreach([
                    ['Echoes of Rain',         'romance',  12, 48200, 1293, 'published', '2 days ago'],
                    ['The Last Starkeeper',    'fantasy',   5, 20100,  874, 'published', '5 days ago'],
                    ['Zero-G Heartbeat',       'sci-fi',    3,  9800,  217, 'draft',     '1 week ago'],
                    ['When the Lilies Bloom',  'slice',     8, 31500,  652, 'published', '3 weeks ago'],
                    ['Crimson Verdict',        'thriller',  2,  7200,  133, 'draft',     '2 weeks ago'],
                ] as [$title, $genre, $chapters, $words, $views, $status, $updated])
                <tr class="story-row"
                    data-status="{{ $status }}"
                    data-genre="{{ $genre }}"
                    data-title="{{ strtolower($title) }}"
                    data-desc="{{ strtolower(str_replace('-', ' ', $genre)) }}">
                    <td>
                        <div class="flex items-center gap-8">
                            <div class="story-cover-placeholder genre-cover-{{ $genre }}">
                                <i data-lucide="book"></i>
                            </div>
                            <div>
                                <div class="cell-primary">{{ $title }}</div>
                                <div class="cell-muted" style="text-transform:capitalize;">{{ str_replace('-', ' ', $genre) }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge genre-{{ $genre }}" style="text-transform:capitalize;">{{ str_replace('-', ' ', $genre) }}</span></td>
                    <td class="text-muted">{{ $chapters }}</td>
                    <td><span class="word-chip"><i data-lucide="type"></i> {{ number_format($words) }}</span></td>
                    <td class="text-muted">{{ number_format($views) }}</td>
                    <td>
                        <label class="toggle-label" style="cursor:pointer;">
                            <input type="checkbox" class="publish-toggle" {{ $status === 'published' ? 'checked' : '' }}>
                            <span class="badge {{ $status === 'published' ? 'badge-green' : 'badge-muted' }}" data-status-badge>
                                {{ ucfirst($status) }}
                            </span>
                        </label>
                    </td>
                    <td class="text-muted">{{ $updated }}</td>
                    <td>
                        <div class="flex items-center gap-8">
                            <button class="btn btn-outline btn-sm edit-story-btn"
                                data-modal-open="addStoryModal"
                                data-story-title="{{ $title }}"
                                data-story-genre="{{ $genre }}"
                                data-story-synopsis=""
                                data-story-status="{{ $status }}">
                                <i data-lucide="pencil"></i>
                            </button>
                            <button class="btn btn-ghost btn-icon btn-sm text-red delete-story-btn"
                                data-confirm="Delete '{{ $title }}'? This cannot be undone."
                                data-story-title="{{ $title }}">
                                <i data-lucide="trash-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
                @endforelse

            </tbody>
        </table>

        {{-- Empty state --}}
        <div class="empty-state" id="emptyState" style="display:none;">
            <i data-lucide="book-open"></i>
            <p>No stories match your search.</p>
            <button class="btn btn-outline btn-sm" id="clearFiltersBtn">Clear Filters</button>
        </div>

        <div class="pagination">
            <span class="page-count" id="pageCount"></span>
            <button class="page-btn" disabled><i data-lucide="chevron-left"></i></button>
            <button class="page-btn active">1</button>
            <button class="page-btn"><i data-lucide="chevron-right"></i></button>
        </div>
    </div>

    {{-- GRID VIEW --}}
    <div id="gridView" class="story-grid" style="display:none;">
        @forelse($stories ?? [] as $story)
            {{-- Real stories grid cards --}}
            <div class="story-card"
                data-status="{{ $story->status }}"
                data-genre="{{ $story->genre }}"
                data-title="{{ strtolower($story->title) }}"
                data-desc="{{ strtolower(Str::limit($story->synopsis, 80)) }}">
                <div class="story-card-genre genre-{{ $story->genre }}">{{ ucfirst($story->genre) }}</div>
                <div class="story-card-title">{{ $story->title }}</div>
                <div class="story-card-excerpt">{{ Str::limit($story->synopsis, 90) }}</div>
                <div class="story-card-footer">
                    <div class="story-stat"><i data-lucide="layers"></i> {{ $story->chapters_count ?? 0 }} ch</div>
                    <div class="story-stat"><i data-lucide="eye"></i> {{ number_format($story->views ?? 0) }}</div>
                    <span class="badge {{ $story->status === 'published' ? 'badge-green' : 'badge-muted' }}">{{ ucfirst($story->status) }}</span>
                </div>
            </div>
        @empty
        @foreach([
            ['Echoes of Rain',         'romance',  12, 1293, 'published', 'A slow-burn romance set across monsoon seasons and lost letters.'],
            ['The Last Starkeeper',    'fantasy',   5,  874, 'published', 'A girl discovers she is the last guardian of a dying constellation.'],
            ['Zero-G Heartbeat',       'sci-fi',    3,  217, 'draft',     'Love and ethics aboard a generation ship hurtling past Neptune.'],
            ['When the Lilies Bloom',  'slice',     8,  652, 'published', 'Quiet stories of a family bakery and the seasons that shape them.'],
            ['Crimson Verdict',        'thriller',  2,  133, 'draft',     'A defense attorney uncovers a conspiracy that threatens her life.'],
        ] as [$title, $genre, $chapters, $views, $status, $excerpt])
            <div class="story-card"
                data-status="{{ $status }}"
                data-genre="{{ $genre }}"
                data-title="{{ strtolower($title) }}"
                data-desc="{{ strtolower($excerpt) }}">
                <div class="story-card-genre genre-{{ $genre }}" style="text-transform:capitalize;">{{ str_replace('-', ' ', $genre) }}</div>
                <div class="story-card-title">{{ $title }}</div>
                <div class="story-card-excerpt">{{ $excerpt }}</div>
                <div class="story-card-footer">
                    <div class="story-stat"><i data-lucide="layers"></i> {{ $chapters }} ch</div>
                    <div class="story-stat"><i data-lucide="eye"></i> {{ number_format($views) }}</div>
                    <span class="badge {{ $status === 'published' ? 'badge-green' : 'badge-muted' }}">{{ ucfirst($status) }}</span>
                </div>
                <div class="story-card-actions">
                    <button class="btn btn-outline btn-sm edit-story-btn"
                        data-modal-open="addStoryModal"
                        data-story-title="{{ $title }}"
                        data-story-genre="{{ $genre }}"
                        data-story-synopsis="{{ $excerpt }}"
                        data-story-status="{{ $status }}">
                        <i data-lucide="pencil"></i> Edit
                    </button>
                    <button class="btn btn-ghost btn-sm text-red delete-story-btn"
                        data-confirm="Delete '{{ $title }}'? This cannot be undone."
                        data-story-title="{{ $title }}">
                        <i data-lucide="trash-2"></i>
                    </button>
                </div>
            </div>
        @endforeach
        @endforelse
    </div>

</div>{{-- #storyViewContainer --}}

{{-- ── DELETE CONFIRM MODAL ─────────────────────────────────── --}}
<div class="modal-backdrop" id="deleteConfirmModal" aria-hidden="true">
    <div class="modal modal-sm" role="dialog" aria-labelledby="deleteModalTitle" aria-modal="true">
        <div class="modal-header">
            <span class="modal-title" id="deleteModalTitle">Delete Story</span>
            <button class="modal-close" data-modal-close="deleteConfirmModal" aria-label="Close"><i data-lucide="x"></i></button>
        </div>
        <div class="modal-body">
            <div class="delete-icon-wrap">
                <i data-lucide="trash-2"></i>
            </div>
            <p class="delete-message" id="deleteMessage">Are you sure you want to delete this story? This cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" data-modal-close="deleteConfirmModal">Cancel</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                <i data-lucide="trash-2"></i> Delete
            </button>
        </div>
    </div>
</div>

{{-- ── ADD / EDIT STORY MODAL ───────────────────────────────── --}}
<div class="modal-backdrop" id="addStoryModal" aria-hidden="true">
    <div class="modal" style="max-width:660px;" role="dialog" aria-labelledby="storyModalTitle" aria-modal="true">
        <div class="modal-header">
            <span class="modal-title" id="storyModalTitle">New Story</span>
            <button class="modal-close" data-modal-close="addStoryModal" aria-label="Close">
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="{{ route('storyworks.store') }}" method="POST" enctype="multipart/form-data" id="storyForm" novalidate>
            @csrf
            <input type="hidden" name="_method" id="storyMethod" value="POST">
            <div class="modal-body">

                <div class="cover-row">
                    {{-- Cover upload --}}
                    <div class="cover-upload-box" id="coverUploadBox" tabindex="0" role="button" aria-label="Upload cover art">
                        <img id="coverPreview" src="" alt="Cover preview" style="display:none; width:100%; height:100%; object-fit:cover; border-radius:10px;">
                        <div id="coverPlaceholder">
                            <i data-lucide="image-plus"></i>
                            <span>Cover Art</span>
                        </div>
                        <input type="file" id="coverInput" name="cover" accept="image/*" class="hidden" aria-hidden="true">
                    </div>
                    <div class="cover-fields">
                        <div class="form-group">
                            <label class="form-label" for="storyTitle">Title <span class="text-pink">*</span></label>
                            <input type="text" id="storyTitle" name="title" class="form-input" placeholder="Story title" required>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label" for="storyGenre">Genre</label>
                            <select id="storyGenre" name="genre" class="form-select">
                                <option value="fantasy">Fantasy</option>
                                <option value="romance">Romance</option>
                                <option value="thriller">Thriller</option>
                                <option value="slice">Slice of Life</option>
                                <option value="sci-fi">Sci-Fi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="storySynopsis">Synopsis</label>
                    <textarea id="storySynopsis" name="synopsis" class="form-textarea" style="min-height:72px;" placeholder="Brief description of the story…"></textarea>
                </div>

                <div class="form-group">
                    <div class="body-label-row">
                        <label class="form-label" for="storyBody" style="margin-bottom:0;">Chapter Body</label>
                        <div class="body-meta">
                            <span><span id="wordCount">0</span> words</span>
                            <span aria-hidden="true">·</span>
                            <span>~<span id="readTime">0</span> min read</span>
                            <span id="autoSaveStatus" class="autosave-label" aria-live="polite"></span>
                        </div>
                    </div>
                    <textarea
                        id="storyBody"
                        name="body"
                        class="form-textarea story-body-area"
                        placeholder="Begin writing your chapter here…"
                    ></textarea>
                </div>

                <div class="form-row-2">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" for="chapterTitle">Chapter Title</label>
                        <input type="text" id="chapterTitle" name="chapter_title" class="form-input" placeholder="e.g. Chapter 1: Beginnings">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" for="storyStatus">Status</label>
                        <select id="storyStatus" name="status" class="form-select">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close="addStoryModal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save"></i> <span id="saveLabel">Save Story</span>
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/admin/storyworks.js') }}"></script>
@endpush