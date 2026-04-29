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
        <button class="btn btn-outline" data-modal-open="pricingModal">
            <i data-lucide="tag"></i> Pricing
        </button>
        <button class="btn btn-primary" data-modal-open="addCommissionModal">
            <i data-lucide="plus"></i> New Request
        </button>
    </div>
</div>

{{-- ── QUICK STATS ──────────────────────────────────────────── --}}
<div class="quick-stats">
    @foreach([
        ['clock',      'amber',  2, 'Pending'],
        ['loader',     'blue',   5, 'In Progress'],
        ['eye',        'purple', 3, 'In Review'],
        ['check',      'green',  8, 'Completed'],
        ['x-circle',   'red',    1, 'Declined'],
    ] as [$icon, $color, $count, $label])
    <div class="qstat" style="cursor:pointer;" onclick="document.querySelector('[data-filter=commissionsBody]').value='{{ strtolower(str_replace(' ', '-', $label)) }}';document.querySelector('[data-filter=commissionsBody]').dispatchEvent(new Event('change'))">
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
        <input type="text" class="search-input" placeholder="Search by client or description…" data-search="commissionsBody">
    </div>
    <select class="filter-select" data-filter="commissionsBody">
        <option value="all">All Status</option>
        <option value="pending">Pending</option>
        <option value="in-progress">In Progress</option>
        <option value="in-review">In Review</option>
        <option value="completed">Completed</option>
        <option value="declined">Declined</option>
    </select>
    <select class="filter-select">
        <option>Newest First</option>
        <option>Oldest First</option>
        <option>Highest Budget</option>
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
                <th style="width:110px;"></th>
            </tr>
        </thead>
        <tbody id="commissionsBody">

            @forelse($commissions ?? [] as $commission)
            <tr data-searchable data-status="{{ Str::slug($commission->status) }}">
                <td>
                    <div class="client-cell">
                        <div class="client-avatar">
                            {{ strtoupper(substr($commission->client_name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="cell-primary">{{ $commission->client_name }}</div>
                            <div class="cell-muted">{{ $commission->client_email }}</div>
                        </div>
                    </div>
                </td>
                <td class="text-muted">{{ $commission->type }}</td>
                <td style="max-width:220px;">
                    <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:220px;" title="{{ $commission->description }}">
                        {{ $commission->description }}
                    </div>
                </td>
                <td><span class="cell-primary fw-600">₱{{ number_format($commission->budget) }}</span></td>
                <td class="text-muted">{{ $commission->deadline?->format('M d, Y') ?? '—' }}</td>
                <td>
                    <span class="badge {{ [
                        'pending'     => 'badge-amber',
                        'in-progress' => 'badge-blue',
                        'in-review'   => 'badge-purple',
                        'completed'   => 'badge-green',
                        'declined'    => 'badge-red',
                    ][Str::slug($commission->status)] ?? 'badge-muted' }}" data-commission-badge="{{ $commission->id }}">
                        {{ $commission->status }}
                    </span>
                </td>
                <td>
                    <div class="flex items-center gap-8">
                        <button class="btn btn-outline btn-sm" data-drawer-open="commissionDrawer"
                            data-commission-id="{{ $commission->id }}">
                            View
                        </button>
                        <button class="btn btn-ghost btn-icon btn-sm text-red"
                            data-confirm="Decline this commission request?"
                            data-status-action="decline" data-id="{{ $commission->id }}">
                            <i data-lucide="x"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            {{-- Placeholder rows --}}
            @foreach([
                ['Aria Santos',  'aria@example.com',  'Full character illustration', 'Digital Illustration', 3500, 'May 15, 2025', 'pending'],
                ['Marco Reyes',  'marco@example.com', 'Cover art for webnovel',      'Cover Art',            5000, 'Jun 1, 2025',  'in-progress'],
                ['Lea Cruz',     'lea@example.com',   'Chibi commission x3 characters', 'Chibi Style',       1800, 'Apr 30, 2025', 'in-review'],
                ['Jose Tan',     'jose@example.com',  'Portrait of my OC',           'Portrait',             2200, 'May 20, 2025', 'completed'],
            ] as [$name, $email, $desc, $type, $budget, $deadline, $status])
            <tr data-searchable data-status="{{ $status }}">
                <td>
                    <div class="client-cell">
                        <div class="client-avatar">{{ strtoupper(substr($name, 0, 2)) }}</div>
                        <div>
                            <div class="cell-primary">{{ $name }}</div>
                            <div class="cell-muted">{{ $email }}</div>
                        </div>
                    </div>
                </td>
                <td class="text-muted">{{ $type }}</td>
                <td style="max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $desc }}">{{ $desc }}</td>
                <td><span class="cell-primary fw-600">₱{{ number_format($budget) }}</span></td>
                <td class="text-muted">{{ $deadline }}</td>
                <td>
                    <span class="badge {{ [
                        'pending'     => 'badge-amber',
                        'in-progress' => 'badge-blue',
                        'in-review'   => 'badge-purple',
                        'completed'   => 'badge-green',
                        'declined'    => 'badge-red',
                    ][$status] ?? 'badge-muted' }}">
                        {{ ucwords(str_replace('-', ' ', $status)) }}
                    </span>
                </td>
                <td>
                    <div class="flex items-center gap-8">
                        <button class="btn btn-outline btn-sm" data-drawer-open="commissionDrawer">View</button>
                        <button class="btn btn-ghost btn-icon btn-sm text-red"
                            data-confirm="Decline this commission?"
                            data-status-action="decline">
                            <i data-lucide="x"></i>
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
        <span class="page-count">Showing 1–10 of {{ ($commissions ?? collect([1,2,3,4]))->count() }}</span>
        <button class="page-btn" disabled><i data-lucide="chevron-left"></i></button>
        <button class="page-btn active">1</button>
        <button class="page-btn"><i data-lucide="chevron-right"></i></button>
    </div>
</div>

{{-- ── COMMISSION DETAIL DRAWER ─────────────────────────────── --}}
<div class="drawer-backdrop" id="commissionDrawer">
    <div class="drawer">
        <div class="drawer-header">
            <span class="drawer-title">Commission Details</span>
            <button class="modal-close" data-drawer-close="commissionDrawer"><i data-lucide="x"></i></button>
        </div>

        <div class="drawer-body">

            {{-- Status steps --}}
            <div class="status-steps" style="margin-bottom:24px;">
                @foreach([
                    ['clock',        'Pending',     'done'],
                    ['loader',       'In Progress', 'active'],
                    ['eye',          'In Review',   ''],
                    ['check-circle', 'Completed',   ''],
                ] as [$icon, $label, $state])
                <div class="status-step {{ $state }}">
                    <div class="step-dot"><i data-lucide="{{ $icon }}"></i></div>
                    <div class="step-label">{{ $label }}</div>
                </div>
                @endforeach
            </div>

            {{-- Details --}}
            <div class="detail-row">
                <div class="detail-row-label">Client</div>
                <div class="detail-row-value fw-600" id="drawer-client">—</div>
            </div>
            <div class="detail-row">
                <div class="detail-row-label">Email</div>
                <div class="detail-row-value" id="drawer-email">—</div>
            </div>
            <div class="detail-row">
                <div class="detail-row-label">Type</div>
                <div class="detail-row-value" id="drawer-type">—</div>
            </div>
            <div class="detail-row">
                <div class="detail-row-label">Description</div>
                <div class="detail-row-value" id="drawer-description">—</div>
            </div>
            <div class="detail-row">
                <div class="detail-row-label">Budget</div>
                <div class="detail-row-value price-tag" id="drawer-budget">—</div>
            </div>
            <div class="detail-row">
                <div class="detail-row-label">Deadline</div>
                <div class="detail-row-value" id="drawer-deadline">—</div>
            </div>
            <div class="detail-row">
                <div class="detail-row-label">Status</div>
                <div class="detail-row-value" id="drawer-status">—</div>
            </div>

        </div>

        <div class="drawer-footer">
            <button class="btn btn-danger" data-status-action="decline">
                <i data-lucide="x-circle"></i> Decline
            </button>
            <button class="btn btn-outline" data-status-action="review">
                <i data-lucide="eye"></i> Move to Review
            </button>
            <button class="btn btn-primary" data-status-action="accept">
                <i data-lucide="check"></i> Accept
            </button>
        </div>
    </div>
</div>

{{-- ── PRICING MODAL ────────────────────────────────────────── --}}
<div class="modal-backdrop" id="pricingModal">
    <div class="modal" style="max-width:580px;">
        <div class="modal-header">
            <span class="modal-title">Commission Pricing</span>
            <button class="modal-close" data-modal-close="pricingModal"><i data-lucide="x"></i></button>
        </div>
        <div class="modal-body">
            <div class="pricing-grid">
                <div class="pricing-card">
                    <div class="pricing-label">Sketch</div>
                    <div class="pricing-price">₱800</div>
                    <div class="pricing-desc">B&W sketch, 1 character</div>
                </div>
                <div class="pricing-card featured">
                    <div class="pricing-badge">Popular</div>
                    <div class="pricing-label">Colored</div>
                    <div class="pricing-price">₱2,500</div>
                    <div class="pricing-desc">Full color, 1 character + BG</div>
                </div>
                <div class="pricing-card">
                    <div class="pricing-label">Illustration</div>
                    <div class="pricing-price">₱5,000</div>
                    <div class="pricing-desc">Complex scene, detailed BG</div>
                </div>
            </div>
            <p class="text-muted" style="font-size:13px;">Prices are starting rates and may vary based on complexity. Each commission is discussed individually.</p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" data-modal-close="pricingModal">Close</button>
            <button class="btn btn-primary"><i data-lucide="save"></i> Update Pricing</button>
        </div>
    </div>
</div>

{{-- ── ADD COMMISSION MODAL ─────────────────────────────────── --}}
<div class="modal-backdrop" id="addCommissionModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">New Commission Request</span>
            <button class="modal-close" data-modal-close="addCommissionModal"><i data-lucide="x"></i></button>
        </div>
        <form action="{{ route('commissions.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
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
                    <textarea name="description" class="form-textarea" placeholder="Describe what the client wants…"></textarea>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Budget (₱)</label>
                        <input type="number" name="budget" class="form-input" placeholder="0">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-input">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close="addCommissionModal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i data-lucide="send"></i> Submit</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/admin/commission.js') }}"></script>
@endpush