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
<div class="category-pills" style="margin-bottom:18px;">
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
        <input type="text" class="search-input" placeholder="Search stories…" data-search="storiesTableBody">
    </div>
    <select class="filter-select" data-filter="storiesTableBody">
        <option value="all">All Status</option>
        <option value="published">Published</option>
        <option value="draft">Draft</option>
    </select>
    <div class="view-toggle">
        <button class="view-btn active" data-view="list" data-target="storyViewContainer">
            <i data-lucide="list"></i>
        </button>
        <button class="view-btn" data-view="grid" data-target="storyViewContainer">
            <i data-lucide="layout-grid"></i>
        </button>
    </div>
</div>

{{-- ── STORIES TABLE ────────────────────────────────────────── --}}
<div id="storyViewContainer">
<div class="table-wrap">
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
            <tr data-searchable data-status="{{ $story->status }}" data-genre="{{ $story->genre }}">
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
                    <label class="flex items-center gap-8" style="cursor:pointer;">
                        <input type="checkbox" data-publish-toggle {{ $story->status === 'published' ? 'checked' : '' }}
                            style="accent-color:var(--purple);">
                        <span class="badge {{ $story->status === 'published' ? 'badge-green' : 'badge-muted' }}" data-status-badge>
                            {{ ucfirst($story->status) }}
                        </span>
                    </label>
                </td>
                <td class="text-muted">{{ $story->updated_at->diffForHumans() }}</td>
                <td>
                    <div class="flex items-center gap-8">
                        <button class="btn btn-outline btn-sm" data-modal-open="addStoryModal">
                            <i data-lucide="pencil"></i>
                        </button>
                        <button class="btn btn-ghost btn-icon btn-sm text-red"
                            data-delete-story
                            data-confirm="Delete '{{ $story->title }}'? This cannot be undone.">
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
            ] as [$title, $genre, $chapters, $words, $views, $status, $updated])
            <tr data-searchable data-status="{{ $status }}" data-genre="{{ $genre }}">
                <td>
                    <div class="flex items-center gap-8">
                        <div class="story-cover-placeholder"><i data-lucide="book"></i></div>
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
                    <label class="flex items-center gap-8" style="cursor:pointer;">
                        <input type="checkbox" data-publish-toggle {{ $status === 'published' ? 'checked' : '' }}
                            style="accent-color:var(--purple);">
                        <span class="badge {{ $status === 'published' ? 'badge-green' : 'badge-muted' }}" data-status-badge>
                            {{ ucfirst($status) }}
                        </span>
                    </label>
                </td>
                <td class="text-muted">{{ $updated }}</td>
                <td>
                    <div class="flex items-center gap-8">
                        <button class="btn btn-outline btn-sm" data-modal-open="addStoryModal">
                            <i data-lucide="pencil"></i>
                        </button>
                        <button class="btn btn-ghost btn-icon btn-sm text-red"
                            data-delete-story data-confirm="Delete '{{ $title }}'?">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
            @endforelse

        </tbody>
    </table>

    <div class="pagination">
        <span class="page-count">Showing 1–{{ min(10, ($stories ?? collect([1,2,3,4]))->count()) }} of {{ ($stories ?? collect([1,2,3,4]))->count() }} stories</span>
        <button class="page-btn" disabled><i data-lucide="chevron-left"></i></button>
        <button class="page-btn active">1</button>
        <button class="page-btn"><i data-lucide="chevron-right"></i></button>
    </div>
</div>
</div>

{{-- ── ADD / EDIT STORY MODAL ───────────────────────────────── --}}
<div class="modal-backdrop" id="addStoryModal">
    <div class="modal" style="max-width:640px;">
        <div class="modal-header">
            <span class="modal-title">New Story</span>
            <button class="modal-close" data-modal-close="addStoryModal"><i data-lucide="x"></i></button>
        </div>
        <form action="{{ route('storyworks.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">

                <div class="flex items-center gap-8" style="margin-bottom:18px;">
                    {{-- Cover upload --}}
                    <div class="cover-upload-box" onclick="document.getElementById('coverInput').click()">
                        <i data-lucide="image-plus"></i>
                        <span>Cover Art</span>
                        <input type="file" id="coverInput" name="cover" accept="image/*" class="hidden">
                    </div>
                    <div style="flex:1;">
                        <div class="form-group">
                            <label class="form-label">Title <span class="text-pink">*</span></label>
                            <input type="text" name="title" class="form-input" placeholder="Story title" required>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">Genre</label>
                            <select name="genre" class="form-select">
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
                    <label class="form-label">Synopsis</label>
                    <textarea name="synopsis" class="form-textarea" style="min-height:80px;" placeholder="Brief description of the story…"></textarea>
                </div>

                <div class="form-group">
                    <div class="flex justify-between items-center" style="margin-bottom:7px;">
                        <label class="form-label" style="margin-bottom:0;">Chapter Body</label>
                        <div class="flex items-center gap-8" style="font-size:12px;color:var(--muted);">
                            <span><span id="wordCount">0</span> words</span>
                            <span>·</span>
                            <span>~<span id="readTime">0</span> min read</span>
                            <span id="autoSaveStatus" style="color:var(--green);"></span>
                        </div>
                    </div>
                    <textarea name="body" id="storyBody" class="form-textarea" style="min-height:180px;font-family:Georgia,serif;line-height:1.8;font-size:14.5px;" placeholder="Begin writing your chapter here…"></textarea>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Chapter Title</label>
                        <input type="text" name="chapter_title" class="form-input" placeholder="e.g. Chapter 1: Beginnings">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close="addStoryModal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> Save Story</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/admin/storyworks.js') }}"></script>
@endpush