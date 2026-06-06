/* =========================================================
   COMMISSION PAGE JS
   Depends on: admin.js (Admin global — toast, lucide, etc.)
   ========================================================= */

'use strict';

/* ──────────────────────────────────────────────────────────
   COMMISSION STATE
   ────────────────────────────────────────────────────────── */
const CommissionState = {
    currentId:     null,
    currentStatus: null,
    pendingAction: null,
    pendingCallback: null,
};

/* ──────────────────────────────────────────────────────────
   STATUS DEFINITIONS
   ────────────────────────────────────────────────────────── */
const STATUS_META = {
    'pending':     { label: 'Pending',     pillClass: 'pill-pending',     badgeClass: 'badge-amber',  pipelineIndex: 0 },
    'in-progress': { label: 'In Progress', pillClass: 'pill-in-progress', badgeClass: 'badge-blue',   pipelineIndex: 1 },
    'in-review':   { label: 'In Review',   pillClass: 'pill-in-review',   badgeClass: 'badge-purple', pipelineIndex: 2 },
    'completed':   { label: 'Completed',   pillClass: 'pill-completed',   badgeClass: 'badge-green',  pipelineIndex: 3 },
    'declined':    { label: 'Declined',    pillClass: 'pill-declined',    badgeClass: 'badge-red',    pipelineIndex: -1 },
};

/* Actions available FROM each status */
const STATUS_ACTIONS = {
    'pending':     [
        { action: 'in-progress', label: 'Accept',       icon: 'check',       chipClass: 'chip-accept'   },
        { action: 'declined',    label: 'Decline',      icon: 'x-circle',    chipClass: 'chip-decline'  },
    ],
    'in-progress': [
        { action: 'in-review',   label: 'Move to Review', icon: 'eye',        chipClass: 'chip-review'  },
        { action: 'completed',   label: 'Mark Complete',  icon: 'check-circle',chipClass: 'chip-complete'},
        { action: 'declined',    label: 'Decline',        icon: 'x-circle',   chipClass: 'chip-decline' },
    ],
    'in-review':   [
        { action: 'completed',   label: 'Approve & Complete', icon: 'check-circle', chipClass: 'chip-complete' },
        { action: 'in-progress', label: 'Back to Progress',   icon: 'arrow-left',   chipClass: 'chip-accept'   },
        { action: 'declined',    label: 'Decline',            icon: 'x-circle',     chipClass: 'chip-decline'  },
    ],
    'completed':   [
        { action: 'in-review',   label: 'Reopen for Review',  icon: 'rotate-ccw',   chipClass: 'chip-review'  },
    ],
    'declined':    [
        { action: 'pending',     label: 'Restore to Pending', icon: 'rotate-ccw',   chipClass: 'chip-pending' },
    ],
};

/* Footer primary actions */
const FOOTER_ACTIONS = {
    'pending':     [
        { action: 'in-progress', label: 'Accept Commission', btnClass: 'btn-primary',  icon: 'check' },
        { action: 'declined',    label: 'Decline',           btnClass: 'btn-danger',   icon: 'x'    },
    ],
    'in-progress': [
        { action: 'completed',   label: 'Mark Complete', btnClass: 'btn-primary', icon: 'check-circle' },
    ],
    'in-review':   [
        { action: 'completed',   label: 'Approve', btnClass: 'btn-primary', icon: 'check-circle' },
    ],
    'completed':   [],
    'declined':    [
        { action: 'pending', label: 'Restore', btnClass: 'btn-outline', icon: 'rotate-ccw' },
    ],
};

/* ──────────────────────────────────────────────────────────
   DRAWER
   ────────────────────────────────────────────────────────── */
const drawer = document.getElementById('commissionDrawer');

function openDrawer(data) {
    if (!drawer) return;
    populateDrawer(data);
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function closeDrawer() {
    if (!drawer) return;
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

/* Close on backdrop click (not on panel itself) */
drawer?.addEventListener('click', (e) => {
    if (e.target === drawer) closeDrawer();
});

/* Close buttons */
document.getElementById('closeDrawerBtn')?.addEventListener('click', closeDrawer);
document.getElementById('closeDrawerFooterBtn')?.addEventListener('click', closeDrawer);

/* ESC key closes topmost overlay */
document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    /* Close modals first, then drawer */
    const openModal = document.querySelector('.modal-backdrop.is-open');
    if (openModal) { closeModal(openModal.id); return; }
    if (drawer?.classList.contains('is-open')) closeDrawer();
});

/* ──────────────────────────────────────────────────────────
   POPULATE DRAWER
   ────────────────────────────────────────────────────────── */
function populateDrawer(data) {
    CommissionState.currentId     = data.id;
    CommissionState.currentStatus = data.status;

    /* Text fields */
    setEl('drawerClient',      data.client);
    setEl('drawerEmail',       data.email);
    setEl('drawerType',        data.type);
    setEl('drawerDescription', data.description);
    setEl('drawerBudget',      data.budget);
    setEl('drawerDeadline',    data.deadline);

    /* Drawer subtitle */
    setEl('drawerSubtitle', `ID #${data.id} — ${data.client}`);

    /* Avatar initials */
    const av = document.getElementById('drawerAvatar');
    if (av) av.textContent = data.client.slice(0, 2).toUpperCase();

    /* Status pill */
    updateStatusPill(data.status);

    /* Pipeline */
    updatePipeline(data.status);

    /* Action chips */
    renderStatusActions(data.status);

    /* Footer actions */
    renderFooterActions(data.status);

    /* Reinit lucide icons inside drawer */
    lucide?.createIcons();
}

function setEl(id, value) {
    const el = document.getElementById(id);
    if (el) el.textContent = value ?? '—';
}

/* ── Pipeline ── */
function updatePipeline(status) {
    const meta  = STATUS_META[status];
    const steps = document.querySelectorAll('.pipeline-step');
    const fill  = document.getElementById('pipelineFill');
    const idx   = meta?.pipelineIndex ?? -1;

    steps.forEach((step, i) => {
        step.classList.remove('is-done', 'is-active');
        if (status === 'declined') return;
        if (i < idx)  step.classList.add('is-done');
        if (i === idx) step.classList.add('is-active');
    });

    if (fill) {
        /* Width percentage along the track */
        const pct = idx <= 0 ? 0 : (idx / (steps.length - 1)) * 100;
        fill.style.width = status === 'declined' ? '0%' : `${pct}%`;
    }
}

/* ── Status pill ── */
function updateStatusPill(status) {
    const pill = document.getElementById('drawerStatusPill');
    if (!pill) return;
    const meta = STATUS_META[status] ?? STATUS_META['pending'];
    pill.className = `status-pill ${meta.pillClass}`;
    pill.textContent = meta.label;
}

/* ── Action chips in body ── */
function renderStatusActions(status) {
    const wrap = document.getElementById('statusActions');
    if (!wrap) return;
    const actions = STATUS_ACTIONS[status] ?? [];
    wrap.innerHTML = actions.map(a => `
        <button class="action-chip ${a.chipClass}" data-status-action="${a.action}">
            <i data-lucide="${a.icon}"></i> ${a.label}
        </button>
    `).join('');
}

/* ── Footer primary buttons ── */
function renderFooterActions(status) {
    const wrap = document.getElementById('footerActions');
    if (!wrap) return;
    const actions = FOOTER_ACTIONS[status] ?? [];
    wrap.innerHTML = actions.map(a => `
        <button class="btn ${a.btnClass}" data-status-action="${a.action}">
            <i data-lucide="${a.icon}"></i> ${a.label}
        </button>
    `).join('');
}

/* ──────────────────────────────────────────────────────────
   STATUS ACTION HANDLING (delegated)
   ────────────────────────────────────────────────────────── */
document.addEventListener('click', (e) => {
    const chip = e.target.closest('[data-status-action]');
    if (!chip) return;

    /* Only fire if drawer is open */
    if (!drawer?.classList.contains('is-open')) return;

    const action = chip.dataset.statusAction;
    const id     = CommissionState.currentId;

    /* Confirm dangerous actions */
    if (action === 'declined') {
        openConfirm({
            title:   'Decline Commission?',
            message: `This will mark the commission from client as declined. The client can be notified.`,
            icon:    'alert-triangle',
            iconType:'danger',
            okLabel: 'Yes, Decline',
            okClass: 'btn-danger',
            onConfirm: () => applyStatusChange(id, action),
        });
        return;
    }

    applyStatusChange(id, action);
});

function applyStatusChange(id, newStatus) {
    const meta = STATUS_META[newStatus];
    if (!meta) return;

    /* ── Optimistic UI update ── */
    /* 1. Table badge */
    const badge = document.querySelector(`[data-commission-badge="${id}"]`);
    if (badge) {
        badge.className = `badge ${meta.badgeClass}`;
        badge.textContent = meta.label;
    }

    /* 2. Table row data-status (for filter) */
    const row = document.querySelector(`.commission-row[data-id="${id}"]`);
    if (row) row.dataset.status = newStatus;

    /* 3. Drawer internal state */
    CommissionState.currentStatus = newStatus;
    updateStatusPill(newStatus);
    updatePipeline(newStatus);
    renderStatusActions(newStatus);
    renderFooterActions(newStatus);
    lucide?.createIcons();

    /* 4. Toast */
    const toastMessages = {
        'in-progress': 'Commission accepted — work in progress!',
        'in-review':   'Moved to review stage.',
        'completed':   'Commission marked as complete! 🎉',
        'declined':    'Commission has been declined.',
        'pending':     'Commission restored to pending.',
    };
    showToast(toastMessages[newStatus] ?? 'Status updated.', newStatus === 'declined' ? 'error' : 'success');

    /* TODO: real API call → fetch(`/api/commissions/${id}/status`, { method: 'PATCH', body: JSON.stringify({ status: newStatus }) }) */
}

/* ──────────────────────────────────────────────────────────
   MODALS (generic open / close)
   ────────────────────────────────────────────────────────── */
function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.add('is-open');
    el.setAttribute('aria-hidden', 'false');
    if (id !== 'confirmModal') document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('is-open');
    el.setAttribute('aria-hidden', 'true');
    /* Restore scroll only if no other modals/drawers open */
    const anyOpen = document.querySelector('.modal-backdrop.is-open, .drawer-backdrop.is-open');
    if (!anyOpen) document.body.style.overflow = '';
}

/* Backdrop click to close modals */
document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) closeModal(backdrop.id);
    });
});

/* [data-close-modal] buttons */
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-close-modal]');
    if (btn) closeModal(btn.dataset.closeModal);
});

/* Trigger buttons */
document.getElementById('openPricingBtn')?.addEventListener('click', () => openModal('pricingModal'));
document.getElementById('openAddCommissionBtn')?.addEventListener('click', () => openModal('addCommissionModal'));

/* ──────────────────────────────────────────────────────────
   CONFIRM MODAL
   ────────────────────────────────────────────────────────── */
function openConfirm({ title, message, icon = 'alert-triangle', iconType = 'danger', okLabel = 'Confirm', okClass = 'btn-danger', onConfirm }) {
    setEl('confirmTitle',   title);
    setEl('confirmMessage', message);

    const iconEl = document.getElementById('confirmIcon');
    if (iconEl) {
        iconEl.className = `confirm-icon ${iconType === 'success' ? 'icon-success' : ''}`;
        iconEl.innerHTML = `<i data-lucide="${icon}"></i>`;
    }

    const okBtn = document.getElementById('confirmOkBtn');
    if (okBtn) {
        okBtn.className = `btn ${okClass}`;
        okBtn.textContent = okLabel;
    }

    CommissionState.pendingCallback = onConfirm;
    openModal('confirmModal');
    lucide?.createIcons();
}

document.getElementById('confirmOkBtn')?.addEventListener('click', () => {
    closeModal('confirmModal');
    CommissionState.pendingCallback?.();
    CommissionState.pendingCallback = null;
});

/* ──────────────────────────────────────────────────────────
   VIEW COMMISSION (open drawer from table row)
   ────────────────────────────────────────────────────────── */
document.addEventListener('click', (e) => {
    const btn = e.target.closest('.view-commission-btn');
    if (!btn) return;

    const data = {
        id:          btn.dataset.commissionId,
        client:      btn.dataset.client,
        email:       btn.dataset.email,
        type:        btn.dataset.type,
        description: btn.dataset.description,
        budget:      btn.dataset.budget,
        deadline:    btn.dataset.deadline,
        status:      btn.dataset.status,
    };

    openDrawer(data);
});

/* ──────────────────────────────────────────────────────────
   SEARCH & FILTER
   ────────────────────────────────────────────────────────── */
const searchInput   = document.getElementById('commissionSearch');
const filterSelect  = document.getElementById('commissionFilter');
const sortSelect    = document.getElementById('commissionSort');
const tbody         = document.getElementById('commissionsBody');
const emptyState    = document.getElementById('emptyState');
const pageCount     = document.getElementById('pageCount');

function applyFilters() {
    const query  = (searchInput?.value ?? '').trim().toLowerCase();
    const status = filterSelect?.value ?? 'all';
    const sort   = sortSelect?.value   ?? 'newest';

    const rows   = [...(tbody?.querySelectorAll('.commission-row') ?? [])];
    let visible  = [];

    rows.forEach(row => {
        const name  = row.dataset.name  ?? '';
        const desc  = row.dataset.desc  ?? '';
        const rstat = row.dataset.status ?? '';

        const matchSearch = !query || name.includes(query) || desc.includes(query);
        const matchStatus = status === 'all' || rstat === status;

        if (matchSearch && matchStatus) {
            row.classList.remove('hidden');
            visible.push(row);
        } else {
            row.classList.add('hidden');
        }
    });

    /* Sort visible rows */
    visible.sort((a, b) => {
        switch (sort) {
            case 'budget-high': return (+b.dataset.budget || 0) - (+a.dataset.budget || 0);
            case 'budget-low':  return (+a.dataset.budget || 0) - (+b.dataset.budget || 0);
            case 'oldest':      return (+a.dataset.date   || 0) - (+b.dataset.date   || 0);
            case 'newest':
            default:            return (+b.dataset.date   || 0) - (+a.dataset.date   || 0);
        }
    });
    visible.forEach(row => tbody?.appendChild(row));

    /* Empty state */
    if (emptyState) emptyState.style.display = visible.length === 0 ? 'flex' : 'none';

    /* Page count */
    if (pageCount) pageCount.textContent = `Showing ${visible.length} result${visible.length !== 1 ? 's' : ''}`;
}

searchInput?.addEventListener('input',  applyFilters);
filterSelect?.addEventListener('change', applyFilters);
sortSelect?.addEventListener('change',   applyFilters);

/* Stat tiles trigger filter */
document.querySelectorAll('[data-filter-trigger]').forEach(tile => {
    tile.addEventListener('click', () => {
        const val = tile.dataset.filterTrigger;
        if (filterSelect) {
            filterSelect.value = val;
            filterSelect.dispatchEvent(new Event('change'));
        }
        /* Highlight active tile */
        document.querySelectorAll('[data-filter-trigger]').forEach(t => t.classList.remove('active'));
        tile.classList.add('active');
    });
});

/* Clear filter button in empty state */
document.getElementById('clearFilterBtn')?.addEventListener('click', () => {
    if (searchInput)  searchInput.value  = '';
    if (filterSelect) filterSelect.value = 'all';
    document.querySelectorAll('[data-filter-trigger]').forEach(t => t.classList.remove('active'));
    applyFilters();
});

/* ──────────────────────────────────────────────────────────
   NOTES SAVE
   ────────────────────────────────────────────────────────── */
document.getElementById('saveNotesBtn')?.addEventListener('click', () => {
    const notes = document.getElementById('drawerNotes')?.value ?? '';
    /* TODO: API → save notes for CommissionState.currentId */
    showToast('Notes saved.', 'success');
});

/* ──────────────────────────────────────────────────────────
   TOAST (fallback if Admin.showToast not available)
   ────────────────────────────────────────────────────────── */
function showToast(message, type = 'info') {
    /* Use global Admin toast if available */
    if (typeof Admin !== 'undefined' && Admin.showToast) {
        Admin.showToast(message, type);
        return;
    }

    /* Fallback: local toast */
    let wrap = document.querySelector('.toast-wrap');
    if (!wrap) {
        wrap = document.createElement('div');
        wrap.className = 'toast-wrap';
        document.body.appendChild(wrap);
    }

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span class="toast-dot"></span>${message}`;
    wrap.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('removing');
        toast.addEventListener('animationend', () => toast.remove(), { once: true });
    }, 3200);
}

/* ──────────────────────────────────────────────────────────
   DONUT CHART (commission overview)
   ────────────────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
    /* Run initial filter sort */
    applyFilters();

    /* Draw donut if Admin helper available */
    if (typeof Admin !== 'undefined' && Admin.drawDonut) {
        Admin.drawDonut(
            'commissionDonut',
            [12, 5, 8, 3, 1],
            ['#f59e0b', '#3b82f6', '#9b72f5', '#0fb37d', '#ef4444']
        );
    }

    /* Init lucide on page load */
    lucide?.createIcons();
});