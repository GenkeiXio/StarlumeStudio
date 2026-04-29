/* =========================================================
   ADMIN PANEL — CORE JS  v3.0
   ========================================================= */

'use strict';

/* ══════════════════════════════════════════════════════════
   THEME  — single source of truth
   Note: FOUC prevention is handled inline in <head>.
   This module just wires up the toggle buttons.
   ══════════════════════════════════════════════════════════ */

/**
 * Apply a theme and persist it.
 * @param {boolean} dark
 * @param {boolean} [save=true] – whether to write to localStorage
 */
function applyTheme(dark, save = true) {
    document.body.classList.toggle('dark', dark);
    if (save) localStorage.setItem('theme', dark ? 'dark' : 'light');

    // Sync all theme-icon elements (sidebar + topbar)
    const icon = dark ? 'sun' : 'moon';
    document.querySelectorAll('[data-theme-icon]').forEach(el => {
        el.setAttribute('data-lucide', icon);
    });

    // Re-render Lucide icons
    if (typeof lucide !== 'undefined') lucide.createIcons();

    // Update aria-label on theme buttons
    const label = dark ? 'Switch to light mode' : 'Switch to dark mode';
    document.querySelectorAll('[data-theme-toggle]').forEach(btn => {
        btn.setAttribute('aria-label', label);
    });
}

function toggleTheme() {
    applyTheme(!document.body.classList.contains('dark'));
}

// Wire every element with data-theme-toggle
document.addEventListener('click', e => {
    if (e.target.closest('[data-theme-toggle]')) toggleTheme();
});

// Honour system preference as fallback (only when no explicit choice saved)
if (!localStorage.getItem('theme')) {
    const prefDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(prefDark, false); // don't save — keep following system
}

// Listen for OS-level theme changes (when no explicit choice saved)
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
    if (!localStorage.getItem('theme')) applyTheme(e.matches, false);
});

/* ══════════════════════════════════════════════════════════
   SIDEBAR — desktop collapse
   ══════════════════════════════════════════════════════════ */
const sidebar     = document.getElementById('sidebar');
const collapseBtn = document.getElementById('collapseBtn');

function setCollapsed(collapsed, save = true) {
    if (!sidebar) return;
    sidebar.classList.toggle('collapsed', collapsed);

    // Update aria-expanded on the collapse button
    if (collapseBtn) {
        collapseBtn.setAttribute('aria-expanded', String(!collapsed));
        collapseBtn.setAttribute('aria-label', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
    }

    if (save) localStorage.setItem('sidebarCollapsed', String(collapsed));

    // Rotate icon via CSS (handled by `.sidebar.collapsed ~ ... .collapse-btn i`)
    // We also toggle a body class for the CSS selector that can't use sibling combinator
    document.body.classList.toggle('sidebar-collapsed', collapsed);
}

collapseBtn?.addEventListener('click', () => {
    setCollapsed(!sidebar.classList.contains('collapsed'));
});

// Restore state on load
const savedCollapse = localStorage.getItem('sidebarCollapsed') === 'true';
setCollapsed(savedCollapse, false);

/* ══════════════════════════════════════════════════════════
   SIDEBAR — mobile drawer
   ══════════════════════════════════════════════════════════ */
const menuToggle     = document.getElementById('menuToggle');
const sidebarOverlay = document.getElementById('sidebarOverlay');

function openMobileSidebar() {
    sidebar?.classList.add('open');
    sidebarOverlay?.classList.add('active');
    document.body.style.overflow = 'hidden';
    menuToggle?.setAttribute('aria-expanded', 'true');
}

function closeMobileSidebar() {
    sidebar?.classList.remove('open');
    sidebarOverlay?.classList.remove('active');
    document.body.style.overflow = '';
    menuToggle?.setAttribute('aria-expanded', 'false');
}

menuToggle?.addEventListener('click', openMobileSidebar);
sidebarOverlay?.addEventListener('click', closeMobileSidebar);

// Close sidebar when a nav link is clicked on mobile
sidebar?.querySelectorAll('.menu-item').forEach(item => {
    item.addEventListener('click', () => {
        if (window.innerWidth <= 768) closeMobileSidebar();
    });
});

// ── Swipe-to-close on mobile sidebar ──────────────────────
let touchStartX = 0;
let touchStartY = 0;

sidebar?.addEventListener('touchstart', e => {
    touchStartX = e.touches[0].clientX;
    touchStartY = e.touches[0].clientY;
}, { passive: true });

sidebar?.addEventListener('touchend', e => {
    const dx = e.changedTouches[0].clientX - touchStartX;
    const dy = e.changedTouches[0].clientY - touchStartY;
    // Swipe left (dx < -50) and more horizontal than vertical
    if (dx < -50 && Math.abs(dx) > Math.abs(dy)) {
        closeMobileSidebar();
    }
}, { passive: true });

// ── Swipe-right-from-edge to open on mobile ───────────────
document.addEventListener('touchstart', e => {
    touchStartX = e.touches[0].clientX;
    touchStartY = e.touches[0].clientY;
}, { passive: true });

document.addEventListener('touchend', e => {
    // Only trigger if swipe started from left edge (<= 20px)
    if (touchStartX > 20) return;
    const dx = e.changedTouches[0].clientX - touchStartX;
    const dy = e.changedTouches[0].clientY - touchStartY;
    if (dx > 60 && Math.abs(dx) > Math.abs(dy) && window.innerWidth <= 768) {
        openMobileSidebar();
    }
}, { passive: true });

/* ══════════════════════════════════════════════════════════
   KEYBOARD SHORTCUTS
   ══════════════════════════════════════════════════════════ */
document.addEventListener('keydown', e => {
    // Escape — close sidebar drawer or modal
    if (e.key === 'Escape') {
        closeMobileSidebar();
        closeAllModals();
        document.getElementById('globalSearch')?.blur();
    }

    // ⌘K / Ctrl+K — focus global search
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        const s = document.getElementById('globalSearch');
        s?.focus();
        s?.select();
    }

    // [ — toggle sidebar collapse on desktop
    if (e.key === '[' && !e.metaKey && !e.ctrlKey && !e.altKey
        && !['INPUT','TEXTAREA','SELECT'].includes(document.activeElement?.tagName)) {
        if (window.innerWidth > 768) {
            setCollapsed(!sidebar?.classList.contains('collapsed'));
        }
    }
});

/* ══════════════════════════════════════════════════════════
   TOAST
   ══════════════════════════════════════════════════════════ */
const toastEl = document.getElementById('toast');

/**
 * showToast(message, type, duration)
 * @param {string} message
 * @param {'success'|'error'|'info'} type
 * @param {number} duration  ms before auto-hide (default 3500)
 */
function showToast(message, type = 'success', duration = 3500) {
    if (!toastEl) return;

    const name   = toastEl.dataset.name || 'Admin';
    const textEl = toastEl.querySelector('.toast-text');
    const iconEl = toastEl.querySelector('.toast-icon');

    if (!message) message = `Welcome back, ${name}! ✨`;

    if (textEl) textEl.textContent = message;

    const icons = { success: 'check-circle', error: 'alert-circle', info: 'info' };
    if (iconEl) {
        iconEl.setAttribute('data-lucide', icons[type] || 'check-circle');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    toastEl.classList.remove('show', 'is-error', 'is-info');
    if (type === 'error') toastEl.classList.add('is-error');
    if (type === 'info')  toastEl.classList.add('is-info');

    // Force reflow so the remove/add cycle re-triggers CSS transition
    void toastEl.offsetWidth;

    toastEl.classList.add('show');

    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => {
        toastEl.classList.remove('show');
    }, duration);
}

// Close button on toast
toastEl?.querySelector('.toast-close')?.addEventListener('click', () => {
    toastEl.classList.remove('show');
    clearTimeout(window._toastTimer);
});

// Auto-show welcome toast on first load
window.addEventListener('load', () => {
    setTimeout(() => showToast(), 700);
});

/* ══════════════════════════════════════════════════════════
   MODAL HELPERS
   ══════════════════════════════════════════════════════════ */
function openModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';

    // Trap focus inside modal
    const focusable = modal.querySelectorAll(
        'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
    );
    focusable[0]?.focus();
}

function closeModal(id) {
    document.getElementById(id)?.classList.remove('open');
    document.body.style.overflow = '';
}

function closeAllModals() {
    document.querySelectorAll('.modal-backdrop.open').forEach(m => {
        m.classList.remove('open');
    });
    document.body.style.overflow = '';
}

document.addEventListener('click', e => {
    if (e.target.closest('[data-modal-close]')) {
        closeModal(e.target.closest('[data-modal-close]').dataset.modalClose);
    }
    if (e.target.classList.contains('modal-backdrop')) {
        e.target.classList.remove('open');
        document.body.style.overflow = '';
    }
    if (e.target.closest('[data-modal-open]')) {
        openModal(e.target.closest('[data-modal-open]').dataset.modalOpen);
    }
});

/* ══════════════════════════════════════════════════════════
   DRAWER HELPERS
   ══════════════════════════════════════════════════════════ */
function openDrawer(id) {
    document.getElementById(id)?.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeDrawer(id) {
    document.getElementById(id)?.classList.remove('open');
    document.body.style.overflow = '';
}

document.addEventListener('click', e => {
    if (e.target.closest('[data-drawer-close]')) {
        closeDrawer(e.target.closest('[data-drawer-close]').dataset.drawerClose);
    }
    if (e.target.classList.contains('drawer-backdrop')) {
        e.target.classList.remove('open');
        document.body.style.overflow = '';
    }
    if (e.target.closest('[data-drawer-open]')) {
        openDrawer(e.target.closest('[data-drawer-open]').dataset.drawerOpen);
    }
});

/* ══════════════════════════════════════════════════════════
   VIEW TOGGLE (grid / list)
   ══════════════════════════════════════════════════════════ */
document.querySelectorAll('.view-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const parent = btn.closest('.view-toggle');
        parent?.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const view     = btn.dataset.view;
        const targetId = btn.dataset.target;
        const target   = targetId ? document.getElementById(targetId) : null;
        if (!target) return;

        target.classList.toggle('grid-view', view === 'grid');
        target.classList.toggle('list-view', view === 'list');
    });
});

/* ══════════════════════════════════════════════════════════
   LIVE SEARCH (table filter)
   ══════════════════════════════════════════════════════════ */
document.querySelectorAll('[data-search]').forEach(input => {
    const targetId = input.dataset.search;

    input.addEventListener('input', () => {
        const q = input.value.toLowerCase().trim();
        document.querySelectorAll(`#${targetId} [data-searchable]`).forEach(row => {
            row.style.display = q === '' || row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
});

/* ══════════════════════════════════════════════════════════
   FILTER SELECT
   ══════════════════════════════════════════════════════════ */
document.querySelectorAll('[data-filter]').forEach(select => {
    select.addEventListener('change', () => {
        const val  = select.value;
        document.querySelectorAll(`#${select.dataset.filter} [data-status]`).forEach(row => {
            row.style.display = val === 'all' || row.dataset.status === val ? '' : 'none';
        });
    });
});

/* ══════════════════════════════════════════════════════════
   CONFIRM DELETE
   ══════════════════════════════════════════════════════════ */
document.addEventListener('click', e => {
    const btn = e.target.closest('[data-confirm]');
    if (!btn) return;
    if (!confirm(btn.dataset.confirm || 'Are you sure?')) e.preventDefault();
});

/* ══════════════════════════════════════════════════════════
   BULK SELECTION
   ══════════════════════════════════════════════════════════ */
function initBulkSelect(tableId, bulkBarId) {
    const table   = document.getElementById(tableId);
    const bulkBar = document.getElementById(bulkBarId);
    if (!table || !bulkBar) return;

    const selectAll = table.querySelector('[data-select-all]');
    const countEl   = bulkBar.querySelector('[data-bulk-count]');

    function updateBar() {
        const checked = table.querySelectorAll('[data-select-row]:checked');
        bulkBar.classList.toggle('hidden', checked.length === 0);
        if (countEl) countEl.textContent = checked.length;
    }

    selectAll?.addEventListener('change', () => {
        table.querySelectorAll('[data-select-row]').forEach(cb => {
            cb.checked = selectAll.checked;
        });
        updateBar();
    });

    table.addEventListener('change', e => {
        if (e.target.matches('[data-select-row]')) {
            if (!e.target.checked && selectAll) selectAll.checked = false;
            updateBar();
        }
    });
}

/* ══════════════════════════════════════════════════════════
   DROPDOWN (simple)
   ══════════════════════════════════════════════════════════ */
document.addEventListener('click', e => {
    const trigger = e.target.closest('[data-dropdown]');

    document.querySelectorAll('.dropdown-menu.open').forEach(m => {
        if (!trigger || m.id !== trigger.dataset.dropdown) m.classList.remove('open');
    });

    if (trigger) {
        document.getElementById(trigger.dataset.dropdown)?.classList.toggle('open');
    }
});

/* ══════════════════════════════════════════════════════════
   AUTO-DISMISS FLASH MESSAGES
   ══════════════════════════════════════════════════════════ */
document.querySelectorAll('.flash-msg').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity .4s ease, transform .4s ease';
        el.style.opacity    = '0';
        el.style.transform  = 'translateY(-4px) scale(.97)';
        setTimeout(() => el.remove(), 420);
    }, 4500);
});

/* ══════════════════════════════════════════════════════════
   COUNT-UP ANIMATION  (bug-fixed version)
   ══════════════════════════════════════════════════════════ */
function animateCount(el, to, duration = 1200) {
    if (!el || isNaN(to)) return;

    const startTime = performance.now();

    function step(now) {
        const elapsed  = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        // Ease-out cubic
        const eased    = 1 - Math.pow(1 - progress, 3);

        el.textContent = Math.round(eased * to).toLocaleString();

        if (progress < 1) requestAnimationFrame(step);
    }

    requestAnimationFrame(step);
}

// Use IntersectionObserver so counts animate when they scroll into view
const countObserver = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el     = entry.target;
        const target = parseInt(el.dataset.count, 10);
        if (!isNaN(target)) animateCount(el, target);
        obs.unobserve(el);
    });
}, { threshold: 0.2 });

document.querySelectorAll('[data-count]').forEach(el => countObserver.observe(el));

/* ══════════════════════════════════════════════════════════
   CHART HELPERS (lightweight canvas — no dependencies)
   ══════════════════════════════════════════════════════════ */

/** Tiny sparkline */
function drawSparkline(canvasId, data, color = '#e8408a') {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const W = canvas.width, H = canvas.height;
    const min = Math.min(...data), max = Math.max(...data);
    const range = max - min || 1;

    const pts = data.map((v, i) => ({
        x: (i / (data.length - 1)) * W,
        y: H - ((v - min) / range) * (H * .8) - H * .1,
    }));

    ctx.clearRect(0, 0, W, H);

    const grad = ctx.createLinearGradient(0, 0, 0, H);
    grad.addColorStop(0, color + '55');
    grad.addColorStop(1, color + '00');

    ctx.beginPath();
    ctx.moveTo(pts[0].x, pts[0].y);
    pts.slice(1).forEach(p => ctx.lineTo(p.x, p.y));
    ctx.lineTo(W, H); ctx.lineTo(0, H);
    ctx.closePath();
    ctx.fillStyle = grad;
    ctx.fill();

    ctx.beginPath();
    ctx.moveTo(pts[0].x, pts[0].y);
    pts.slice(1).forEach(p => ctx.lineTo(p.x, p.y));
    ctx.strokeStyle = color;
    ctx.lineWidth = 2;
    ctx.lineJoin = 'round';
    ctx.stroke();
}

/** Bar chart */
function drawBarChart(canvasId, labels, data, color = '#9b72f5') {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const W = canvas.width, H = canvas.height;
    const max = Math.max(...data) || 1;
    const gap = 8;
    const barW = (W - gap * (data.length + 1)) / data.length;

    ctx.clearRect(0, 0, W, H);

    // Grid lines
    ctx.strokeStyle = 'rgba(155,114,245,.1)';
    ctx.lineWidth = 1;
    for (let i = 1; i <= 4; i++) {
        const y = H - (H * .8 * i / 4) - H * .1;
        ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(W, y); ctx.stroke();
    }

    data.forEach((v, i) => {
        const barH = (v / max) * (H * .8);
        const x = gap + i * (barW + gap);
        const y = H - barH - H * .05;

        const grad = ctx.createLinearGradient(0, y, 0, H);
        grad.addColorStop(0, color);
        grad.addColorStop(1, color + '55');

        ctx.beginPath();
        ctx.roundRect(x, y, barW, barH, [5, 5, 0, 0]);
        ctx.fillStyle = grad;
        ctx.fill();

        ctx.fillStyle = '#9488ad';
        ctx.font = '11px DM Sans, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(labels[i] ?? '', x + barW / 2, H - 2);
    });
}

/** Donut chart */
function drawDonut(canvasId, data, colors) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const cx = canvas.width / 2, cy = canvas.height / 2;
    const radius = Math.min(cx, cy) - 16;
    const inner  = radius * .62;
    const total  = data.reduce((a, b) => a + b, 0) || 1;

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    let start = -Math.PI / 2;
    data.forEach((v, i) => {
        const sweep = (v / total) * Math.PI * 2;
        ctx.beginPath();
        ctx.moveTo(cx, cy);
        ctx.arc(cx, cy, radius, start, start + sweep);
        ctx.closePath();
        ctx.fillStyle = colors[i % colors.length];
        ctx.fill();
        start += sweep;
    });

    // Inner hole — use computed CSS variable so it respects dark mode
    const cardColor = getComputedStyle(document.body)
        .getPropertyValue('--card').trim() || '#ffffff';
    ctx.beginPath();
    ctx.arc(cx, cy, inner, 0, Math.PI * 2);
    ctx.fillStyle = cardColor;
    ctx.fill();
}

/* ══════════════════════════════════════════════════════════
   GLOBAL API
   ══════════════════════════════════════════════════════════ */
window.Admin = {
    /* Theme */
    applyTheme,
    toggleTheme,

    /* Sidebar */
    setCollapsed,
    openMobileSidebar,
    closeMobileSidebar,

    /* Notifications */
    showToast,

    /* Modals & drawers */
    openModal,
    closeModal,
    closeAllModals,
    openDrawer,
    closeDrawer,

    /* Charts */
    drawSparkline,
    drawBarChart,
    drawDonut,
    animateCount,

    /* Tables */
    initBulkSelect,
};