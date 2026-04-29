/* =========================================================
   COMMISSION PAGE JS
   Depends on: admin.js (Admin global)
   ========================================================= */

document.addEventListener('DOMContentLoaded', () => {

    /* ── OPEN COMMISSION DRAWER ──────────────────────────── */
    document.querySelectorAll('.commission-card').forEach(card => {
        card.addEventListener('click', () => {
            const id    = card.dataset.commissionId;
            const data  = getCommissionData(id);   // replace with real fetch
            populateDrawer(data);
            Admin.openDrawer('commissionDrawer');
        });
    });

    /* ── STATUS ACTION BUTTONS ───────────────────────────── */
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-status-action]');
        if (!btn) return;

        const action = btn.dataset.statusAction;
        const id     = btn.dataset.id;

        const messages = {
            accept:   'Commission accepted! Client will be notified.',
            decline:  'Commission declined.',
            complete: 'Commission marked as complete!',
            review:   'Moved to review stage.',
        };

        Admin.showToast(messages[action] || 'Status updated.', action === 'decline' ? 'error' : 'success');

        // Optimistic UI update
        const badge = document.querySelector(`[data-commission-badge="${id}"]`);
        if (badge) updateBadge(badge, action);

        Admin.closeDrawer('commissionDrawer');
    });

    /* ── CHART: COMMISSION DONUT ─────────────────────────── */
    Admin.drawDonut(
        'commissionDonut',
        [12, 5, 8, 3],
        ['#f59e0b', '#3b82f6', '#9b72f5', '#0fb37d']
    );

});

/* ── POPULATE DRAWER ─────────────────────────────────────── */
function populateDrawer(data) {
    if (!data) return;
    const fields = ['client', 'email', 'type', 'description', 'budget', 'deadline', 'status'];
    fields.forEach(f => {
        const el = document.getElementById(`drawer-${f}`);
        if (el) el.textContent = data[f] ?? '—';
    });
}

/* ── PLACEHOLDER DATA ────────────────────────────────────── */
function getCommissionData(id) {
    // Replace with fetch('/api/commissions/' + id)
    return {
        client:      'Sample Client',
        email:       'client@example.com',
        type:        'Digital Illustration',
        description: 'Full character illustration with background, semi-realistic style.',
        budget:      '₱3,500',
        deadline:    'May 15, 2025',
        status:      'Pending',
    };
}

/* ── UPDATE BADGE ────────────────────────────────────────── */
function updateBadge(el, action) {
    const map = {
        accept:   ['badge-blue',   'In Progress'],
        decline:  ['badge-red',    'Declined'],
        complete: ['badge-green',  'Completed'],
        review:   ['badge-purple', 'In Review'],
    };
    const [cls, label] = map[action] ?? [];
    if (!cls) return;
    el.className = `badge ${cls}`;
    el.textContent = label;
}