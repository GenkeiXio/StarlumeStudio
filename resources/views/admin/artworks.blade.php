@extends('layouts.admin')

@section('title', 'Artworks')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/artworks.css') }}">
@endpush

@section('content')

{{-- ── FLASH TOAST (rendered server-side; JS picks it up) ────────── --}}
@if(session('success'))
<div id="flashToast" data-type="success" data-message="{{ session('success') }}" hidden></div>
@elseif(session('error'))
<div id="flashToast" data-type="error" data-message="{{ session('error') }}" hidden></div>
@endif

{{-- ── VALIDATION ERRORS ──────────────────────────────────────────── --}}
@if($errors->any())
<div id="flashToast" data-type="error"
     data-message="{{ $errors->first() }}" hidden></div>
@endif

{{-- ── PAGE HEADER ─────────────────────────────────────────────── --}}
<div class="page-header">
    <div class="page-title">
        Artworks
        <span>Manage and organize your portfolio pieces.</span>
    </div>
    <button class="btn btn-primary" id="openAddModal" type="button">
        <i data-lucide="plus"></i> Add Artwork
    </button>
</div>

{{-- ── CATEGORY PILLS ──────────────────────────────────────────── --}}
<div class="category-pills">
    @foreach(['all' => 'All', 'digital' => 'Digital', 'traditional' => 'Traditional', 'fanart' => 'Fan Art', 'oc' => 'OC'] as $key => $label)
    <button class="cat-pill {{ $key === 'all' ? 'active' : '' }}"
            data-category="{{ $key }}"
            type="button">
        {{ $label }}
    </button>
    @endforeach
</div>

{{-- ── TOOLBAR ─────────────────────────────────────────────────── --}}
<div class="toolbar">
    <div class="search-wrap">
        <i data-lucide="search"></i>
        <input type="text"
               class="search-input"
               placeholder="Search artworks…"
               data-search="artworksTableBody"
               autocomplete="off"
               aria-label="Search artworks">
    </div>

    <select class="filter-select" data-filter="artworksTableBody" aria-label="Filter by status">
        <option value="all">All Status</option>
        <option value="published">Published</option>
        <option value="draft">Draft</option>
    </select>

    <div class="view-toggle" role="group" aria-label="View mode">
        <button class="view-btn active" data-view="list" data-target="artworkViewContainer"
                type="button" aria-label="List view" title="List view">
            <i data-lucide="list"></i>
        </button>
        <button class="view-btn" data-view="grid" data-target="artworkViewContainer"
                type="button" aria-label="Grid view" title="Grid view">
            <i data-lucide="grid-2x2"></i>
        </button>
    </div>
</div>

{{-- ── BULK ACTION BAR ─────────────────────────────────────────── --}}
<div class="bulk-bar hidden" id="bulkBar" aria-live="polite">
    <span class="bulk-count">
        <span data-bulk-count>0</span> selected
    </span>
    <div class="bulk-divider" aria-hidden="true"></div>
    <button class="btn btn-outline btn-sm" type="button" id="bulkPublish">
        <i data-lucide="eye"></i> Publish
    </button>
    <button class="btn btn-outline btn-sm" type="button" id="bulkDraft">
        <i data-lucide="eye-off"></i> Draft
    </button>
    <button class="btn btn-danger btn-sm" type="button" id="bulkDelete">
        <i data-lucide="trash-2"></i> Delete
    </button>
    <button class="btn btn-ghost btn-sm" type="button" style="margin-left:auto;"
            onclick="
                document.querySelectorAll('[data-select-row],[data-select-all]')
                    .forEach(cb => cb.checked = false);
                document.getElementById('bulkBar').classList.add('hidden');
                document.querySelector('[data-bulk-count]').textContent = '0';
            ">
        Cancel
    </button>
</div>

{{-- ── ARTWORK TABLE / GRID CONTAINER ─────────────────────────── --}}
<div id="artworkViewContainer">

    {{-- LIST VIEW --}}
    <div class="table-wrap">
        <table id="artworksTable" aria-label="Artworks list">
            <thead>
                <tr>
                    <th style="width:40px;">
                        <input type="checkbox"
                               data-select-all
                               style="accent-color:var(--purple);"
                               aria-label="Select all">
                    </th>
                    <th>Artwork</th>
                    <th>Category</th>
                    <th>Tags</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Date</th>
                    <th style="width:100px;"></th>
                </tr>
            </thead>
            <tbody id="artworksTableBody">

                @forelse($artworks ?? [] as $artwork)
                <tr data-searchable
                    data-status="{{ $artwork->status }}"
                    data-category="{{ $artwork->category }}"
                    data-row-id="{{ $artwork->art_id }}">
                    <td>
                        <input type="checkbox" data-select-row
                               style="accent-color:var(--purple);"
                               aria-label="Select {{ $artwork->title }}">
                    </td>
                    <td>
                        <div class="flex items-center gap-8">
                            @if($artwork->image_path)
                                <img src="{{ asset($artwork->image_path) }}"
                                     alt="{{ $artwork->title }}"
                                     class="artwork-row-thumb">
                            @else
                                <div class="artwork-row-placeholder">
                                    <i data-lucide="image"></i>
                                </div>
                            @endif
                            <div>
                                <div class="cell-primary">{{ $artwork->title }}</div>
                                <div class="cell-muted">{{ Str::limit($artwork->description, 40) }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-muted">{{ ucfirst($artwork->category ?? '—') }}</td>
                    <td>
                        {{-- Tags come from the hasMany relationship, not a string --}}
                        @foreach($artwork->tags as $tag)
                            <span class="badge badge-purple" style="margin:1px 2px;">{{ $tag->tag_name }}</span>
                        @endforeach
                    </td>
                    <td>
                        <span class="badge {{ $artwork->status === 'published' ? 'badge-green' : 'badge-muted' }}">
                            <span class="badge-dot"></span>
                            {{ ucfirst($artwork->status ?? 'draft') }}
                        </span>
                    </td>
                    <td class="text-muted">{{ number_format($artwork->views ?? 0) }}</td>
                    <td class="text-muted">{{ $artwork->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="flex items-center gap-8">
                            {{-- Edit button carries ALL field data so JS can populate the modal --}}
                            <button class="btn btn-ghost btn-icon btn-sm artwork-edit-btn"
                                    type="button"
                                    title="Edit"
                                    data-artwork-id="{{ $artwork->art_id }}"
                                    data-edit-title="{{ $artwork->title }}"
                                    data-edit-description="{{ $artwork->description }}"
                                    data-edit-category="{{ $artwork->category }}"
                                    data-edit-status="{{ $artwork->status }}"
                                    data-edit-medium="{{ $artwork->medium }}"
                                    data-edit-tags="{{ $artwork->tags->pluck('tag_name')->implode(',') }}"
                                    data-edit-image="{{ $artwork->image_path ? asset($artwork->image_path) : '' }}"
                                    aria-label="Edit {{ $artwork->title }}">
                                <i data-lucide="pencil"></i>
                            </button>
                            <button class="btn btn-ghost btn-icon btn-sm text-red"
                                    type="button"
                                    title="Delete"
                                    data-delete-row
                                    data-artwork-id="{{ $artwork->art_id }}"
                                    data-confirm="Delete '{{ $artwork->title }}'? This cannot be undone."
                                    aria-label="Delete {{ $artwork->title }}">
                                <i data-lucide="trash-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                @empty
                {{-- Demo placeholder rows (shown only when DB is empty) --}}
                @foreach([
                    ['id'=>1, 'title'=>'Twilight Bloom',  'cat'=>'digital',     'tags'=>['nature','fantasy'],        'status'=>'published','views'=>248],
                    ['id'=>2, 'title'=>'Echoes of Rain',  'cat'=>'traditional', 'tags'=>['watercolor','mood'],       'status'=>'draft',    'views'=>12],
                    ['id'=>3, 'title'=>'Celestine OC',    'cat'=>'oc',          'tags'=>['character','oc'],          'status'=>'published','views'=>573],
                    ['id'=>4, 'title'=>'Starlight Fae',   'cat'=>'digital',     'tags'=>['fantasy','glow'],          'status'=>'published','views'=>391],
                    ['id'=>5, 'title'=>'Autumn Whisper',  'cat'=>'fanart',      'tags'=>['nature','season'],         'status'=>'draft',    'views'=>7],
                ] as $p)
                <tr data-searchable
                    data-status="{{ $p['status'] }}"
                    data-category="{{ $p['cat'] }}"
                    data-row-id="demo-{{ $p['id'] }}">
                    <td>
                        <input type="checkbox" data-select-row
                               style="accent-color:var(--purple);"
                               aria-label="Select {{ $p['title'] }}">
                    </td>
                    <td>
                        <div class="flex items-center gap-8">
                            <div class="artwork-row-placeholder">
                                <i data-lucide="image"></i>
                            </div>
                            <div>
                                <div class="cell-primary">{{ $p['title'] }}</div>
                                <div class="cell-muted">{{ ucfirst($p['cat']) }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-muted">{{ ucfirst($p['cat']) }}</td>
                    <td>
                        @foreach($p['tags'] as $tag)
                        <span class="badge badge-purple" style="margin:1px 2px;">{{ $tag }}</span>
                        @endforeach
                    </td>
                    <td>
                        <span class="badge {{ $p['status'] === 'published' ? 'badge-green' : 'badge-muted' }}">
                            <span class="badge-dot"></span>
                            {{ ucfirst($p['status']) }}
                        </span>
                    </td>
                    <td class="text-muted">{{ number_format($p['views']) }}</td>
                    <td class="text-muted">Apr 20, 2025</td>
                    <td>
                        <div class="flex items-center gap-8">
                            <button class="btn btn-ghost btn-icon btn-sm artwork-edit-btn"
                                    type="button"
                                    title="Edit"
                                    data-artwork-id="demo-{{ $p['id'] }}"
                                    data-edit-title="{{ $p['title'] }}"
                                    data-edit-description=""
                                    data-edit-category="{{ $p['cat'] }}"
                                    data-edit-status="{{ $p['status'] }}"
                                    data-edit-medium=""
                                    data-edit-tags="{{ implode(',', $p['tags']) }}"
                                    data-edit-image=""
                                    aria-label="Edit {{ $p['title'] }}">
                                <i data-lucide="pencil"></i>
                            </button>
                            <button class="btn btn-ghost btn-icon btn-sm text-red"
                                    type="button"
                                    title="Delete"
                                    data-delete-row
                                    data-artwork-id="demo-{{ $p['id'] }}"
                                    data-confirm="Delete '{{ $p['title'] }}'? This cannot be undone."
                                    aria-label="Delete {{ $p['title'] }}">
                                <i data-lucide="trash-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
                @endforelse

            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="pagination">
            <span class="page-count">
                Showing 1–{{ ($artworks ?? collect([1,2,3,4,5]))->count() }}
                of {{ ($artworks ?? collect([1,2,3,4,5]))->count() }} artworks
            </span>
            <button class="page-btn" disabled aria-label="Previous page">
                <i data-lucide="chevron-left"></i>
            </button>
            <button class="page-btn active" aria-current="page">1</button>
            <button class="page-btn" aria-label="Next page">
                <i data-lucide="chevron-right"></i>
            </button>
        </div>
    </div>

    {{-- GRID VIEW --}}
    <div class="artwork-grid-view">
        @forelse($artworks ?? [] as $artwork)
        <div class="artwork-grid-card" data-category="{{ $artwork->category }}" data-id="{{ $artwork->art_id }}">
            <span class="artwork-status-dot {{ $artwork->status }}" title="{{ ucfirst($artwork->status) }}"></span>
            @if($artwork->image_path)
                <img src="{{ asset($artwork->image_path) }}"
                     alt="{{ $artwork->title }}"
                     class="artwork-grid-thumb">
            @else
                <div class="artwork-grid-thumb-placeholder">
                    <i data-lucide="image-off"></i>
                </div>
            @endif
            <div class="artwork-grid-body">
                <div class="artwork-grid-title">{{ $artwork->title }}</div>
                <div class="artwork-grid-sub">{{ ucfirst($artwork->category ?? '') }}</div>
            </div>
            <div class="artwork-grid-actions">
                <button class="btn btn-outline btn-sm artwork-edit-btn"
                        type="button"
                        data-artwork-id="{{ $artwork->art_id }}"
                        data-edit-title="{{ $artwork->title }}"
                        data-edit-description="{{ $artwork->description }}"
                        data-edit-category="{{ $artwork->category }}"
                        data-edit-status="{{ $artwork->status }}"
                        data-edit-medium="{{ $artwork->medium }}"
                        data-edit-tags="{{ $artwork->tags->pluck('tag_name')->implode(',') }}"
                        data-edit-image="{{ $artwork->image_path ? asset($artwork->image_path) : '' }}"
                        style="flex:1;">
                    <i data-lucide="pencil"></i> Edit
                </button>
                <button class="btn btn-ghost btn-icon btn-sm text-red"
                        type="button"
                        data-delete-row
                        data-artwork-id="{{ $artwork->art_id }}"
                        data-confirm="Delete '{{ $artwork->title }}'? This cannot be undone.">
                    <i data-lucide="trash-2"></i>
                </button>
            </div>
        </div>
        @empty
        @foreach([
            ['id'=>1,'title'=>'Twilight Bloom','cat'=>'digital',    'status'=>'published'],
            ['id'=>2,'title'=>'Echoes of Rain','cat'=>'traditional','status'=>'draft'],
            ['id'=>3,'title'=>'Celestine OC',  'cat'=>'oc',         'status'=>'published'],
            ['id'=>4,'title'=>'Starlight Fae', 'cat'=>'digital',    'status'=>'published'],
            ['id'=>5,'title'=>'Autumn Whisper','cat'=>'fanart',     'status'=>'draft'],
        ] as $p)
        <div class="artwork-grid-card" data-category="{{ $p['cat'] }}" data-id="demo-{{ $p['id'] }}">
            <span class="artwork-status-dot {{ $p['status'] }}" title="{{ ucfirst($p['status']) }}"></span>
            <div class="artwork-grid-thumb-placeholder">
                <i data-lucide="image-off"></i>
            </div>
            <div class="artwork-grid-body">
                <div class="artwork-grid-title">{{ $p['title'] }}</div>
                <div class="artwork-grid-sub">{{ ucfirst($p['cat']) }}</div>
            </div>
            <div class="artwork-grid-actions">
                <button class="btn btn-outline btn-sm artwork-edit-btn"
                        type="button"
                        data-artwork-id="demo-{{ $p['id'] }}"
                        data-edit-title="{{ $p['title'] }}"
                        data-edit-description=""
                        data-edit-category="{{ $p['cat'] }}"
                        data-edit-status="{{ $p['status'] }}"
                        data-edit-medium=""
                        data-edit-tags=""
                        data-edit-image=""
                        style="flex:1;">
                    <i data-lucide="pencil"></i> Edit
                </button>
                <button class="btn btn-ghost btn-icon btn-sm text-red"
                        type="button"
                        data-delete-row
                        data-artwork-id="demo-{{ $p['id'] }}"
                        data-confirm="Delete '{{ $p['title'] }}'? This cannot be undone.">
                    <i data-lucide="trash-2"></i>
                </button>
            </div>
        </div>
        @endforeach
        @endforelse
    </div>

</div>{{-- /artworkViewContainer --}}


{{-- ═══════════════════════════════════════════════════════════════ --}}
{{--  ADD / EDIT ARTWORK MODAL                                       --}}
{{-- ═══════════════════════════════════════════════════════════════ --}}
<div class="modal-backdrop"
     id="addArtworkModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modalTitle">
    <div class="modal" style="max-width:640px;">

        <div class="modal-header">
            <span class="modal-title" id="modalTitle">Add New Artwork</span>
            <button class="modal-close"
                    id="modalCloseBtn"
                    type="button"
                    aria-label="Close modal">
                <i data-lucide="x"></i>
            </button>
        </div>

        {{--
            • action  → artworks.store   (POST)   for new artworks
            • JS changes action + _method to PUT   for edits
        --}}
        <form action="{{ route('artworks.store') }}"
              method="POST"
              enctype="multipart/form-data"
              id="artworkForm">
            @csrf
            {{-- JS will set value="PUT" when editing, leave empty when adding --}}
            <input type="hidden" name="_method" id="formMethod" value="">

            <div class="modal-body">

                {{-- Image upload --}}
                <div class="form-group">
                    <label class="form-label">Artwork Image</label>

                    {{-- Current image preview (shown when editing an artwork that has an image) --}}
                    <div id="currentImageWrap" style="display:none; margin-bottom:10px;">
                        <p class="form-hint" style="margin-bottom:6px;">Current image (upload a new one to replace):</p>
                        <div class="preview-item">
                            <img id="currentImagePreview" src="" alt="Current artwork image">
                        </div>
                    </div>

                    <div class="dropzone" id="dropzone" role="button" tabindex="0"
                         aria-label="Upload artwork image">
                        <div class="dropzone-icon"><i data-lucide="upload-cloud"></i></div>
                        <p class="dropzone-text">
                            <strong>Click to upload</strong> or drag &amp; drop<br>
                            <span style="font-size:12px;opacity:.75;">PNG, JPG, WebP — up to 10 MB</span>
                        </p>
                        <input type="file"
                               id="fileInput"
                               name="image"
                               accept="image/*"
                               style="position:absolute;inset:0;opacity:0;cursor:pointer;"
                               aria-hidden="true">
                    </div>
                    <div id="previewGrid" class="preview-grid"></div>
                </div>

                {{-- Title + Category --}}
                <div class="form-2col">
                    <div class="form-group">
                        <label class="form-label" for="artworkTitle">
                            Title <span class="text-pink">*</span>
                        </label>
                        <input type="text"
                               id="artworkTitle"
                               name="title"
                               class="form-input"
                               placeholder="e.g. Twilight Bloom"
                               required
                               autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="artworkCategory">Category</label>
                        <select id="artworkCategory" name="category" class="form-select">
                            <option value="digital">Digital</option>
                            <option value="traditional">Traditional</option>
                            <option value="fanart">Fan Art</option>
                            <option value="oc">OC</option>
                        </select>
                    </div>
                </div>

                {{-- Description --}}
                <div class="form-group">
                    <label class="form-label" for="artworkDesc">Description</label>
                    <textarea id="artworkDesc"
                              name="description"
                              class="form-textarea"
                              placeholder="Describe this piece, the mood, medium, inspiration…"
                              rows="3"></textarea>
                </div>

                {{-- Tag input --}}
                <div class="form-group">
                    <label class="form-label">Tags</label>
                    <div class="tag-wrap" id="tagWrap" role="group" aria-label="Tags">
                        <input type="text"
                               id="tagInput"
                               class="tag-input-field"
                               placeholder="Type and press Enter…"
                               autocomplete="off"
                               aria-label="Add tag">
                    </div>
                    <input type="hidden" name="tags" id="tagsHidden">
                    <p class="form-hint">
                        Press <kbd>Enter</kbd> or <kbd>,</kbd> to add a tag.
                        <kbd>Backspace</kbd> to remove the last.
                    </p>
                </div>

                {{-- Status + Medium --}}
                <div class="form-2col">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" for="artworkStatus">Status</label>
                        <select id="artworkStatus" name="status" class="form-select">
                            <option value="draft">Draft</option>
                            <option value="published" selected>Published</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" for="artworkMedium">Medium / Tools</label>
                        <input type="text"
                               id="artworkMedium"
                               name="medium"
                               class="form-input"
                               placeholder="e.g. Procreate, Watercolor">
                    </div>
                </div>

            </div>{{-- /modal-body --}}

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" id="modalCancelBtn">
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary" id="formSubmitBtn">
                    <i data-lucide="save"></i>
                    <span id="submitBtnLabel">Save Artwork</span>
                </button>
            </div>
        </form>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/admin/artworks.js') }}"></script>
@endpush