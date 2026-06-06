@extends('layouts.admin')

@section('title', 'Commissions')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/commission.css') }}">
@endpush

@section('content')

{{-- ── PAGE HEADER ─────────────────────────────────────────── --}}
<div class="page-header">
    <div class="page-title">
        Commissions
        <span>Review and manage client commission requests.</span>
    </div>
    <div class="flex items-center gap-8">
        <button class="btn btn-outline" id="openPricingBtn">
            <i data-lucide="tag"></i> Pricing
        </button>
        <button class="btn btn-primary" id="openAddCommissionBtn">
            <i data-lucide="plus"></i> New Request
        </button>
    </div>
</div>

{{-- ── QUICK STATS ──────────────────────────────────────────── --}}
<div class="quick-stats">
    @foreach([
        ['clock',    'amber',  2, 'Pending',     'pending'],
        ['loader',   'blue',   5, 'In Progress', 'in-progress'],
        ['eye',      'purple', 3, 'In Review',   'in-review'],
        ['check',    'green',  8, 'Completed',   'completed'],
        ['x-circle', 'red',    1, 'Declined',    'declined'],
    ] as [$icon, $color, $count, $label, $val])
    <div class="qstat" data-filter-trigger="{{ $val }}">
        <i data-lucide="{{ $icon }}" style="color:var(--{{ $color }});"></i>
        <strong>{{ $count }}</strong>
        <span>{{ $label }}</span>
    </div>
    @endforeach
</div>

{{-- ── TOOLBAR ─────────────────────────────────────────────── --}}
<div class="toolbar">
    <div class="search-wrap">
        <i data-lucide="search"></i>
        <input type="text" id="commissionSearch" class="search-input" placeholder="Search by client or description…">
    </div>
    <select class="filter-select" id="commissionFilter">
        <option value="all">All Status</option>
        <option value="pending">Pending</option>
        <option value="in-progress">In Progress</option>
        <option value="in-review">In Review</option>
        <option value="completed">Completed</option>
        <option value="declined">Declined</option>
    </select>
    <select class="filter-select" id="commissionSort">
        <option value="newest">Newest First</option>
        <option value="oldest">Oldest First</option>
        <option value="budget-high">Highest Budget</option>
        <option value="budget-low">Lowest Budget</option>
    </select>
</div>

{{-- ── COMMISSIONS TABLE ────────────────────────────────────── --}}
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Client</th>
                <th>Type</th>
                <th>Description</th>
                <th>Budget</th>
                <th>Deadline</th>
                <th>Status</th>
                <th style="width:120px;"></th>
            </tr>
        </thead>
        <tbody id="commissionsBody">

            @forelse($commissions ?? [] as $c)
            <tr class="commission-row"
                data-status="{{ Str::slug($c->status) }}"
                data-name="{{ strtolower($c->client_name) }}"
                data-desc="{{ strtolower($c->description) }}"
                data-budget="{{ $c->budget }}"
                data-date="{{ $c->created_at?->timestamp ?? 0 }}"
                data-id="{{ $c->id }}">
                <td>
                    <div class="client-cell">
                        <div class="client-avatar">{{ strtoupper(substr($c->client_name,0,2)) }}</div>
                        <div>
                            <div class="cell-primary">{{ $c->client_name }}</div>
                            <div class="cell-muted">{{ $c->client_email }}</div>
                        </div>
                    </div>
                </td>
                <td class="text-muted">{{ $c->type }}</td>
                <td class="desc-cell" title="{{ $c->description }}">{{ $c->description }}</td>
                <td><span class="cell-primary fw-600">₱{{ number_format($c->budget) }}</span></td>
                <td class="text-muted">{{ $c->deadline?->format('M d, Y') ?? '—' }}</td>
                <td>
                    <span class="badge {{ [
                        'pending'     => 'badge-amber',
                        'in-progress' => 'badge-blue',
                        'in-review'   => 'badge-purple',
                        'completed'   => 'badge-green',
                        'declined'    => 'badge-red',
                    ][Str::slug($c->status)] ?? 'badge-muted' }}"
                    data-commission-badge="{{ $c->id }}">
                        {{ $c->status }}
                    </span>
                </td>
                <td>
                    <div class="flex items-center gap-8">
                        <button class="btn btn-outline btn-sm view-commission-btn"
                            data-commission-id="{{ $c->id }}"
                            data-client="{{ $c->client_name }}"
                            data-email="{{ $c->client_email }}"
                            data-type="{{ $c->type }}"
                            data-description="{{ $c->description }}"
                            data-budget="₱{{ number_format($c->budget) }}"
                            data-deadline="{{ $c->deadline?->format('M d, Y') ?? '—' }}"
                            data-status="{{ Str::slug($c->status) }}">
                            View
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            {{-- ── PLACEHOLDER ROWS ── --}}
            @foreach([
                [1, 'Aria Santos',  'aria@example.com',   'Digital Illustration', 'Full character illustration with background, semi-realistic style.', 3500, 'May 15, 2025', 'pending',     1746000000],
                [2, 'Marco Reyes', 'marco@example.com',   'Cover Art',            'Cover art for webnovel series, fantasy genre with dragon motif.',      5000, 'Jun 1, 2025',  'in-progress', 1745000000],
                [3, 'Lea Cruz',    'lea@example.com',     'Chibi Style',          'Chibi commission x3 characters from my fanfic.',                       1800, 'Apr 30, 2025', 'in-review',   1744000000],
                [4, 'Jose Tan',    'jose@example.com',    'Portrait',             'Portrait of my OC in a Victorian setting.',                            2200, 'May 20, 2025', 'completed',   1743000000],
                [5, 'Nina Flores', 'nina@example.com',    'Cover Art',            'Book cover illustration for self-published novel.',                    4500, 'Jun 10, 2025', 'pending',     1742000000],
                [6, 'Rex Vidal',   'rex@example.com',     'Digital Illustration', 'Detailed scene with 4 characters and elaborate background.',           7200, 'Jul 1, 2025',  'declined',    1741000000],
            ] as [$id, $name, $email, $type, $desc, $budget, $deadline, $status, $ts])
            <tr class="commission-row"
                data-status="{{ $status }}"
                data-name="{{ strtolower($name) }}"
                data-desc="{{ strtolower($desc) }}"
                data-budget="{{ $budget }}"
                data-date="{{ $ts }}"
                data-id="{{ $id }}">
                <td>
                    <div class="client-cell">
                        <div class="client-avatar">{{ strtoupper(substr($name,0,2)) }}</div>
                        <div>
                            <div class="cell-primary">{{ $name }}</div>
                            <div class="cell-muted">{{ $email }}</div>
                        </div>
                    </div>
                </td>
                <td class="text-muted">{{ $type }}</td>
                <td class="desc-cell" title="{{ $desc }}">{{ $desc }}</td>
                <td><span class="cell-primary fw-600">₱{{ number_format($budget) }}</span></td>
                <td class="text-muted">{{ $deadline }}</td>
                <td>
                    <span class="badge {{ [
                        'pending'     => 'badge-amber',
                        'in-progress' => 'badge-blue',
                        'in-review'   => 'badge-purple',
                        'completed'   => 'badge-green',
                        'declined'    => 'badge-red',
                    ][$status] ?? 'badge-muted' }}"
                    data-commission-badge="{{ $id }}">
                        {{ ucwords(str_replace('-', ' ', $status)) }}
                    </span>
                </td>
                <td>
                    <div class="flex items-center gap-8">
                        <button class="btn btn-outline btn-sm view-commission-btn"
                            data-commission-id="{{ $id }}"
                            data-client="{{ $name }}"
                            data-email="{{ $email }}"
                            data-type="{{ $type }}"
                            data-description="{{ $desc }}"
                            data-budget="₱{{ number_format($budget) }}"
                            data-deadline="{{ $deadline }}"
                            data-status="{{ $status }}">
                            View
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
        <i data-lucide="inbox"></i>
        <p>No commissions match your filter.</p>
        <button class="btn btn-outline btn-sm" id="clearFilterBtn">Clear filter</button>
    </div>

    {{-- Pagination --}}
    <div class="pagination">
        <span class="page-count" id="pageCount">Showing all results</span>
        <button class="page-btn" disabled><i data-lucide="chevron-left"></i></button>
        <button class="page-btn active">1</button>
        <button class="page-btn"><i data-lucide="chevron-right"></i></button>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     COMMISSION DETAIL DRAWER
     ═══════════════════════════════════════════════════════════ --}}
<div class="drawer-backdrop" id="commissionDrawer" aria-hidden="true">
    <div class="drawer" role="dialog" aria-labelledby="drawerTitle" aria-modal="true">

        <div class="drawer-header">
            <div>
                <span class="drawer-title" id="drawerTitle">Commission Details</span>
                <div class="drawer-subtitle" id="drawerSubtitle">Loading…</div>
            </div>
            <button class="drawer-close-btn" id="closeDrawerBtn" aria-label="Close drawer">
                <i data-lucide="x"></i>
            </button>
        </div>

        <div class="drawer-body">

            {{-- ── STATUS PIPELINE ── --}}
            <div class="status-pipeline">
                <div class="pipeline-track">
                    <div class="pipeline-fill" id="pipelineFill"></div>
                </div>
                @foreach([
                    ['pending',     'clock',        'Pending'],
                    ['in-progress', 'loader',       'In Progress'],
                    ['in-review',   'eye',          'In Review'],
                    ['completed',   'check-circle', 'Completed'],
                ] as [$val, $icon, $label])
                <div class="pipeline-step" data-step="{{ $val }}">
                    <div class="pipeline-dot">
                        <i data-lucide="{{ $icon }}"></i>
                    </div>
                    <div class="pipeline-label">{{ $label }}</div>
                </div>
                @endforeach
            </div>

            {{-- ── STATUS BADGE PILL ── --}}
            <div class="status-pill-row">
                <span class="status-pill" id="drawerStatusPill">Pending</span>
            </div>

            {{-- ── CLIENT BLOCK ── --}}
            <div class="client-block">
                <div class="client-block-avatar" id="drawerAvatar">AS</div>
                <div>
                    <div class="client-block-name" id="drawerClient">—</div>
                    <div class="client-block-email" id="drawerEmail">—</div>
                </div>
            </div>

            {{-- ── DETAIL ROWS ── --}}
            <div class="detail-section">
                <div class="detail-row">
                    <div class="detail-row-label"><i data-lucide="palette"></i> Type</div>
                    <div class="detail-row-value" id="drawerType">—</div>
                </div>
                <div class="detail-row">
                    <div class="detail-row-label"><i data-lucide="file-text"></i> Description</div>
                    <div class="detail-row-value" id="drawerDescription">—</div>
                </div>
                <div class="detail-row">
                    <div class="detail-row-label"><i data-lucide="banknote"></i> Budget</div>
                    <div class="detail-row-value price-tag" id="drawerBudget">—</div>
                </div>
                <div class="detail-row">
                    <div class="detail-row-label"><i data-lucide="calendar"></i> Deadline</div>
                    <div class="detail-row-value" id="drawerDeadline">—</div>
                </div>
            </div>

            {{-- ── STATUS CHANGE SECTION ── --}}
            <div class="status-change-section">
                <div class="status-change-label">Update Status</div>
                <div class="status-actions" id="statusActions">
                    {{-- JS renders these based on current status --}}
                </div>
            </div>

            {{-- ── NOTES SECTION ── --}}
            <div class="notes-section">
                <div class="notes-label">Internal Notes</div>
                <textarea class="notes-textarea" id="drawerNotes" placeholder="Add notes about this commission…"></textarea>
                <button class="btn btn-outline btn-sm" id="saveNotesBtn" style="margin-top:8px;">
                    <i data-lucide="save"></i> Save Notes
                </button>
            </div>

        </div>

        <div class="drawer-footer">
            <button class="btn btn-ghost btn-sm" id="closeDrawerFooterBtn">
                <i data-lucide="arrow-left"></i> Back
            </button>
            <div class="footer-actions" id="footerActions">
                {{-- Primary actions rendered by JS --}}
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     PRICING MODAL
     ═══════════════════════════════════════════════════════════ --}}
<div class="modal-backdrop" id="pricingModal" aria-hidden="true">
    <div class="modal" style="max-width:600px;" role="dialog" aria-modal="true">
        <div class="modal-header">
            <div>
                <span class="modal-title">Commission Pricing</span>
                <div class="modal-subtitle">Configure your public rates</div>
            </div>
            <button class="modal-close-btn" data-close-modal="pricingModal" aria-label="Close"><i data-lucide="x"></i></button>
        </div>
        <div class="modal-body">
            <div class="pricing-grid">
                <div class="pricing-card">
                    <div class="pricing-tier-icon"><i data-lucide="pencil"></i></div>
                    <div class="pricing-label">Sketch</div>
                    <div class="pricing-price">₱800</div>
                    <div class="pricing-desc">B&W sketch, 1 character, no BG</div>
                    <ul class="pricing-perks">
                        <li><i data-lucide="check"></i> 1 revision</li>
                        <li><i data-lucide="check"></i> 3–5 days</li>
                        <li><i data-lucide="check"></i> PNG delivery</li>
                    </ul>
                </div>
                <div class="pricing-card featured">
                    <div class="pricing-badge">Most Popular</div>
                    <div class="pricing-tier-icon"><i data-lucide="sparkles"></i></div>
                    <div class="pricing-label">Colored</div>
                    <div class="pricing-price">₱2,500</div>
                    <div class="pricing-desc">Full color, 1 character + simple BG</div>
                    <ul class="pricing-perks">
                        <li><i data-lucide="check"></i> 2 revisions</li>
                        <li><i data-lucide="check"></i> 5–7 days</li>
                        <li><i data-lucide="check"></i> PNG + PSD</li>
                    </ul>
                </div>
                <div class="pricing-card">
                    <div class="pricing-tier-icon"><i data-lucide="image"></i></div>
                    <div class="pricing-label">Illustration</div>
                    <div class="pricing-price">₱5,000</div>
                    <div class="pricing-desc">Complex scene, detailed BG</div>
                    <ul class="pricing-perks">
                        <li><i data-lucide="check"></i> 3 revisions</li>
                        <li><i data-lucide="check"></i> 10–14 days</li>
                        <li><i data-lucide="check"></i> Full source files</li>
                    </ul>
                </div>
            </div>
            <p class="pricing-note">Prices are starting rates and may vary based on complexity. Each commission is discussed individually before billing.</p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" data-close-modal="pricingModal">Close</button>
            <button class="btn btn-primary"><i data-lucide="save"></i> Update Pricing</button>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     ADD COMMISSION MODAL
     ═══════════════════════════════════════════════════════════ --}}
<div class="modal-backdrop" id="addCommissionModal" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true">
        <div class="modal-header">
            <div>
                <span class="modal-title">New Commission Request</span>
                <div class="modal-subtitle">Add a client commission manually</div>
            </div>
            <button class="modal-close-btn" data-close-modal="addCommissionModal" aria-label="Close"><i data-lucide="x"></i></button>
        </div>
        <form action="{{ route('commissions.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Client Name <span class="text-pink">*</span></label>
                        <input type="text" name="client_name" class="form-input" placeholder="Full name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Client Email</label>
                        <input type="email" name="client_email" class="form-input" placeholder="email@example.com">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Commission Type</label>
                    <select name="type" class="form-select">
                        <option>Digital Illustration</option>
                        <option>Cover Art</option>
                        <option>Chibi Style</option>
                        <option>Portrait</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-textarea" placeholder="Describe what the client wants…" rows="4"></textarea>
                </div>
                <div class="form-grid-2">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Budget (₱)</label>
                        <input type="number" name="budget" class="form-input" placeholder="0" min="0">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-input">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-close-modal="addCommissionModal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i data-lucide="send"></i> Submit Request</button>
            </div>
        </form>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     CONFIRM MODAL
     ═══════════════════════════════════════════════════════════ --}}
<div class="modal-backdrop" id="confirmModal" aria-hidden="true">
    <div class="modal confirm-modal" role="dialog" aria-modal="true">
        <div class="confirm-icon" id="confirmIcon">
            <i data-lucide="alert-triangle"></i>
        </div>
        <div class="confirm-title" id="confirmTitle">Are you sure?</div>
        <div class="confirm-message" id="confirmMessage">This action cannot be undone.</div>
        <div class="confirm-actions">
            <button class="btn btn-outline" data-close-modal="confirmModal">Cancel</button>
            <button class="btn btn-danger" id="confirmOkBtn">Confirm</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/admin/commission.js') }}"></script>
@endpush