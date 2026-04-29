@extends('layouts.admin')

@section('title', 'Artworks')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/artworks.css') }}">
@endpush

@section('content')

{{-- ── PAGE HEADER ─────────────────────────────────────────── --}}
<div class="page-header">
    <div class="page-title">
        Artworks
        <span>Manage and organize your portfolio pieces.</span>
    </div>
    <button class="btn btn-primary" data-modal-open="addArtworkModal">
        <i data-lucide="plus"></i> Add Artwork
    </button>
</div>

{{-- ── CATEGORY PILLS ──────────────────────────────────────── --}}
<div class="category-pills" style="margin-bottom:18px;">
    @foreach(['all' => 'All', 'digital' => 'Digital', 'traditional' => 'Traditional', 'fanart' => 'Fan Art', 'oc' => 'OC'] as $key => $label)
        <button class="cat-pill {{ $key === 'all' ? 'active' : '' }}" data-category="{{ $key }}">
            {{ $label }}
        </button>
    @endforeach
</div>

{{-- ── TOOLBAR ─────────────────────────────────────────────── --}}
<div class="toolbar">
    <div class="search-wrap">
        <i data-lucide="search"></i>
        <input type="text" class="search-input" placeholder="Search artworks…" data-search="artworksTableBody">
    </div>

    <select class="filter-select" data-filter="artworksTableBody">
        <option value="all">All Status</option>
        <option value="published">Published</option>
        <option value="draft">Draft</option>
    </select>

    <div class="view-toggle">
        <button class="view-btn active" data-view="list" data-target="artworkViewContainer">
            <i data-lucide="list"></i>
        </button>
        <button class="view-btn" data-view="grid" data-target="artworkViewContainer">
            <i data-lucide="grid-2x2"></i>
        </button>
    </div>
</div>

{{-- ── BULK ACTION BAR ──────────────────────────────────────── --}}
<div class="bulk-bar hidden" id="bulkBar">
    <span class="bulk-count"><span data-bulk-count>0</span> selected</span>
    <div class="bulk-divider"></div>
    <button class="btn btn-outline btn-sm"><i data-lucide="eye"></i> Publish</button>
    <button class="btn btn-outline btn-sm"><i data-lucide="eye-off"></i> Draft</button>
    <button class="btn btn-danger btn-sm"><i data-lucide="trash-2"></i> Delete</button>
    <button class="btn btn-ghost btn-sm" style="margin-left:auto;" onclick="document.getElementById('artworksTable').querySelector('[data-select-all]').checked=false;this.closest('.bulk-bar').classList.add('hidden');">
        Cancel
    </button>
</div>

{{-- ── ARTWORK TABLE / GRID ─────────────────────────────────── --}}
<div id="artworkViewContainer">

    {{-- LIST VIEW (default) --}}
    <div class="table-wrap">
        <table id="artworksTable">
            <thead>
                <tr>
                    <th style="width:40px;">
                        <input type="checkbox" data-select-all style="accent-color:var(--purple);">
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
                <tr data-searchable data-status="{{ $artwork->status }}" data-category="{{ $artwork->category }}">
                    <td><input type="checkbox" data-select-row style="accent-color:var(--purple);"></td>
                    <td>
                        <div class="flex items-center gap-8">
                            @if($artwork->thumbnail)
                                <img src="{{ asset('storage/' . $artwork->thumbnail) }}" alt="{{ $artwork->title }}" class="artwork-row-thumb">
                            @else
                                <div class="artwork-row-placeholder"><i data-lucide="image"></i></div>
                            @endif
                            <div>
                                <div class="cell-primary">{{ $artwork->title }}</div>
                                <div class="cell-muted">{{ Str::limit($artwork->description, 40) }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ ucfirst($artwork->category) }}</td>
                    <td>
                        @foreach(explode(',', $artwork->tags ?? '') as $tag)
                            @if(trim($tag))
                                <span class="badge badge-purple" style="margin:1px;">{{ trim($tag) }}</span>
                            @endif
                        @endforeach
                    </td>
                    <td>
                        <span class="badge {{ $artwork->status === 'published' ? 'badge-green' : 'badge-muted' }}" data-status-badge="{{ $artwork->id }}">
                            {{ ucfirst($artwork->status) }}
                        </span>
                    </td>
                    <td class="text-muted">{{ number_format($artwork->views ?? 0) }}</td>
                    <td class="text-muted">{{ $artwork->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="flex items-center gap-8">
                            <button class="btn btn-ghost btn-icon btn-sm" title="Edit" data-modal-open="addArtworkModal">
                                <i data-lucide="pencil"></i>
                            </button>
                            <button class="btn btn-ghost btn-icon btn-sm text-red" title="Delete"
                                data-delete-row
                                data-confirm="Delete '{{ $artwork->title }}'? This cannot be undone.">
                                <i data-lucide="trash-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                {{-- Placeholder rows --}}
                @foreach([
                    ['Twilight Bloom', 'digital',    'nature, fantasy', 'published', 248],
                    ['Echoes of Rain', 'traditional','watercolor, mood','draft',       12],
                    ['Celestine OC',   'oc',         'character, oc',   'published', 573],
                ] as [$title, $cat, $tags, $status, $views])
                <tr data-searchable data-status="{{ $status }}" data-category="{{ $cat }}">
                    <td><input type="checkbox" data-select-row style="accent-color:var(--purple);"></td>
                    <td>
                        <div class="flex items-center gap-8">
                            <div class="artwork-row-placeholder"><i data-lucide="image"></i></div>
                            <div>
                                <div class="cell-primary">{{ $title }}</div>
                                <div class="cell-muted">{{ ucfirst($cat) }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ ucfirst($cat) }}</td>
                    <td>
                        @foreach(explode(',', $tags) as $tag)
                            <span class="badge badge-purple" style="margin:1px;">{{ trim($tag) }}</span>
                        @endforeach
                    </td>
                    <td>
                        <span class="badge {{ $status === 'published' ? 'badge-green' : 'badge-muted' }}">
                            {{ ucfirst($status) }}
                        </span>
                    </td>
                    <td class="text-muted">{{ number_format($views) }}</td>
                    <td class="text-muted">Apr 20, 2025</td>
                    <td>
                        <div class="flex items-center gap-8">
                            <button class="btn btn-ghost btn-icon btn-sm" data-modal-open="addArtworkModal">
                                <i data-lucide="pencil"></i>
                            </button>
                            <button class="btn btn-ghost btn-icon btn-sm text-red" data-delete-row
                                data-confirm="Delete '{{ $title }}'?">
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
            <span class="page-count">Showing 1–10 of {{ ($artworks ?? collect([1,2,3]))->count() }} artworks</span>
            <button class="page-btn" disabled><i data-lucide="chevron-left"></i></button>
            <button class="page-btn active">1</button>
            <button class="page-btn">2</button>
            <button class="page-btn"><i data-lucide="chevron-right"></i></button>
        </div>
    </div>

</div>

{{-- ── ADD / EDIT ARTWORK MODAL ─────────────────────────────── --}}
<div class="modal-backdrop" id="addArtworkModal">
    <div class="modal" style="max-width:620px;">

        <div class="modal-header">
            <span class="modal-title">Add New Artwork</span>
            <button class="modal-close" data-modal-close="addArtworkModal">
                <i data-lucide="x"></i>
            </button>
        </div>

        <form action="{{ route('artworks.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">

                {{-- Image Upload --}}
                <div class="form-group">
                    <label class="form-label">Artwork Image</label>
                    <div class="dropzone" id="dropzone">
                        <div class="dropzone-icon"><i data-lucide="upload-cloud"></i></div>
                        <p class="dropzone-text">
                            <strong>Click to upload</strong> or drag & drop<br>
                            <span style="font-size:12px;">PNG, JPG, WebP up to 10 MB</span>
                        </p>
                        <input type="file" id="fileInput" name="image" accept="image/*" class="hidden" multiple>
                    </div>
                    <div id="previewGrid" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;"></div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Title <span class="text-pink">*</span></label>
                        <input type="text" name="title" class="form-input" placeholder="e.g. Twilight Bloom" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="digital">Digital</option>
                            <option value="traditional">Traditional</option>
                            <option value="fanart">Fan Art</option>
                            <option value="oc">OC</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-textarea" placeholder="Describe this piece…"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Tags</label>
                    <div class="tag-wrap" id="tagWrap">
                        <input type="text" id="tagInput" class="tag-input-field" placeholder="Type and press Enter…">
                    </div>
                    <input type="hidden" name="tags" id="tagsHidden">
                    <p class="form-hint">Press Enter or comma to add a tag.</p>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Medium / Tools</label>
                        <input type="text" name="medium" class="form-input" placeholder="e.g. Procreate, Watercolor">
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close="addArtworkModal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> Save Artwork</button>
            </div>
        </form>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/admin/artworks.js') }}"></script>
@endpush