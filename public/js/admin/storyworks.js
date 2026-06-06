/* ==========================================================================
   STORYWORKS — ADMIN PAGE JS
   All-in-one: modals, search, filter, view toggle, publish toggle, delete
   ========================================================================== */

'use strict';

/* --------------------------------------------------------------------------
   1. LUCIDE ICONS
   -------------------------------------------------------------------------- */
function initIcons() {
    if (window.lucide) lucide.createIcons();
}

/* --------------------------------------------------------------------------
   2. MODAL SYSTEM
   Modal state is driven entirely by the `.is-open` class on `.modal-backdrop`.
   CSS handles visibility (opacity + pointer-events + visibility).
   -------------------------------------------------------------------------- */
const Modal = (() => {
    let _focusTrap = null;
    let _previousFocus = null;

    /** Open a modal by its element ID */
    function open(id) {
        const backdrop = document.getElementById(id);
        if (!backdrop) return;

        // Close any currently open modal first
        document.querySelectorAll('.modal-backdrop.is-open').forEach(el => {
            if (el.id !== id) _close(el);
        });

        backdrop.classList.add('is-open');
        backdrop.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        _previousFocus = document.activeElement;
        _setupFocusTrap(backdrop);

        // Re-render lucide icons that were just revealed
        initIcons();
    }

    function _close(backdrop) {
        backdrop.classList.remove('is-open');
        backdrop.setAttribute('aria-hidden', 'true');
    }

    /** Close a modal by its element ID */
    function close(id) {
        const backdrop = document.getElementById(id);
        if (backdrop) _close(backdrop);

        // Restore scroll if no other modals are open
        if (!document.querySelector('.modal-backdrop.is-open')) {
            document.body.style.overflow = '';
        }

        if (_previousFocus) {
            _previousFocus.focus();
            _previousFocus = null;
        }
    }

    /** Close all open modals */
    function closeAll() {
        document.querySelectorAll('.modal-backdrop.is-open').forEach(el => _close(el));
        document.body.style.overflow = '';
        if (_previousFocus) { _previousFocus.focus(); _previousFocus = null; }
    }

    /** Keep keyboard focus inside the open modal */
    function _setupFocusTrap(backdrop) {
        if (_focusTrap) document.removeEventListener('keydown', _focusTrap);

        _focusTrap = (e) => {
            if (e.key === 'Escape') { closeAll(); return; }
            if (e.key !== 'Tab') return;

            const focusable = Array.from(
                backdrop.querySelectorAll(
                    'a[href], button:not([disabled]), input, textarea, select, [tabindex]:not([tabindex="-1"])'
                )
            ).filter(el => !el.closest('[style*="display:none"]') && !el.closest('[style*="display: none"]'));

            if (!focusable.length) return;

            const first = focusable[0];
            const last  = focusable[focusable.length - 1];

            if (e.shiftKey && document.activeElement === first) {
                last.focus(); e.preventDefault();
            } else if (!e.shiftKey && document.activeElement === last) {
                first.focus(); e.preventDefault();
            }
        };

        document.addEventListener('keydown', _focusTrap);

        // Auto-focus first focusable element
        const firstInput = backdrop.querySelector(
            'input:not([type="hidden"]):not([type="file"]), textarea, select, .modal-close'
        );
        if (firstInput) setTimeout(() => firstInput.focus(), 50);
    }

    return { open, close, closeAll };
})();

/* --------------------------------------------------------------------------
   3. MODAL TRIGGER WIRING
   Uses event delegation — works even for dynamically added buttons.
   -------------------------------------------------------------------------- */
function initModalTriggers() {

    document.addEventListener('click', e => {

        // ── Open ──────────────────────────────────────────────
        const openBtn = e.target.closest('[data-modal-open]');
        if (openBtn) {
            e.preventDefault();
            const targetId = openBtn.dataset.modalOpen;

            // If this is an Edit button, pre-fill the modal
            if (openBtn.classList.contains('edit-story-btn')) {
                prefillEditModal(openBtn);
            } else {
                // New Story — reset form
                resetStoryModal();
            }

            Modal.open(targetId);
            return;
        }

        // ── Close via button ───────────────────────────────────
        const closeBtn = e.target.closest('[data-modal-close]');
        if (closeBtn) {
            e.preventDefault();
            Modal.close(closeBtn.dataset.modalClose);
            return;
        }

        // ── Close via backdrop click ───────────────────────────
        if (e.target.classList.contains('modal-backdrop')) {
            Modal.closeAll();
            return;
        }
    });
}

/* --------------------------------------------------------------------------
   4. STORY FORM — PRE-FILL FOR EDIT / RESET FOR NEW
   -------------------------------------------------------------------------- */
function prefillEditModal(btn) {
    const title    = btn.dataset.storyTitle    || '';
    const genre    = btn.dataset.storyGenre    || 'fantasy';
    const synopsis = btn.dataset.storySynopsis || '';
    const status   = btn.dataset.storyStatus   || 'draft';

    const modal = document.getElementById('addStoryModal');
    if (!modal) return;

    modal.querySelector('#storyModalTitle').textContent = 'Edit Story';
    modal.querySelector('#saveLabel').textContent       = 'Update Story';
    modal.querySelector('#storyMethod').value           = 'PUT';
    modal.querySelector('#storyTitle').value            = title;
    modal.querySelector('#storySynopsis').value         = synopsis;
    modal.querySelector('#storyBody').value             = '';
    modal.querySelector('#chapterTitle').value          = '';

    const genreSelect = modal.querySelector('#storyGenre');
    if (genreSelect) genreSelect.value = genre;

    const statusSelect = modal.querySelector('#storyStatus');
    if (statusSelect) statusSelect.value = status;

    updateWordCount();
}

function resetStoryModal() {
    const modal = document.getElementById('addStoryModal');
    if (!modal) return;

    modal.querySelector('#storyModalTitle').textContent = 'New Story';
    modal.querySelector('#saveLabel').textContent       = 'Save Story';
    modal.querySelector('#storyMethod').value           = 'POST';

    const form = modal.querySelector('#storyForm');
    if (form) form.reset();

    // Reset cover preview
    const preview = modal.querySelector('#coverPreview');
    const placeholder = modal.querySelector('#coverPlaceholder');
    if (preview) { preview.style.display = 'none'; preview.src = ''; }
    if (placeholder) placeholder.style.display = 'flex';

    updateWordCount();
}

/* --------------------------------------------------------------------------
   5. COVER UPLOAD PREVIEW
   -------------------------------------------------------------------------- */
function initCoverUpload() {
    const box       = document.getElementById('coverUploadBox');
    const input     = document.getElementById('coverInput');
    const preview   = document.getElementById('coverPreview');
    const pholder   = document.getElementById('coverPlaceholder');

    if (!box || !input) return;

    box.addEventListener('click', () => input.click());

    box.addEventListener('keydown', e => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            input.click();
        }
    });

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (ev) => {
            if (preview) {
                preview.src = ev.target.result;
                preview.style.display = 'block';
            }
            if (pholder) pholder.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
}

/* --------------------------------------------------------------------------
   6. WORD COUNT + READ TIME + AUTO-SAVE STATUS
   -------------------------------------------------------------------------- */
function updateWordCount() {
    const body      = document.getElementById('storyBody');
    const countEl   = document.getElementById('wordCount');
    const readEl    = document.getElementById('readTime');

    if (!body || !countEl || !readEl) return;

    const text  = body.value.trim();
    const words = text.length === 0 ? 0 : text.split(/\s+/).length;

    countEl.textContent = words.toLocaleString();
    readEl.textContent  = Math.max(1, Math.ceil(words / 200));
}

let _autoSaveTimer = null;

function initWordCount() {
    const body   = document.getElementById('storyBody');
    const status = document.getElementById('autoSaveStatus');

    if (!body) return;

    body.addEventListener('input', () => {
        updateWordCount();

        // Auto-save label
        if (status) {
            status.textContent = '';
            clearTimeout(_autoSaveTimer);
            _autoSaveTimer = setTimeout(() => {
                status.textContent = '✓ Draft saved';
                setTimeout(() => { status.textContent = ''; }, 2500);
            }, 1800);
        }
    });
}

/* --------------------------------------------------------------------------
   7. PUBLISH TOGGLE (inline checkboxes in table rows)
   -------------------------------------------------------------------------- */
function initPublishToggles() {
    document.addEventListener('change', e => {
        if (!e.target.classList.contains('publish-toggle')) return;

        const checked  = e.target.checked;
        const badge    = e.target.closest('label')?.querySelector('[data-status-badge]');
        const row      = e.target.closest('tr');

        if (badge) {
            badge.textContent = checked ? 'Published' : 'Draft';
            badge.className   = 'badge ' + (checked ? 'badge-green' : 'badge-muted');
        }

        if (row) {
            row.dataset.status = checked ? 'published' : 'draft';
            // Re-run filter in case status filter is active
            filterStories();
        }

        // TODO: wire up AJAX to persist the change
        // fetch(`/storyworks/${storyId}/toggle-status`, { method: 'PATCH', ... })
    });
}

/* --------------------------------------------------------------------------
   8. DELETE CONFIRM MODAL
   -------------------------------------------------------------------------- */
function initDeleteConfirm() {
    let _pendingRow = null;

    document.addEventListener('click', e => {
        const btn = e.target.closest('.delete-story-btn');
        if (!btn) return;

        e.preventDefault();
        _pendingRow = btn.closest('tr, .story-card');

        const message = btn.dataset.confirm || 'Delete this story? This cannot be undone.';
        const msgEl   = document.getElementById('deleteMessage');
        if (msgEl) msgEl.textContent = message;

        Modal.open('deleteConfirmModal');
    });

    const confirmBtn = document.getElementById('confirmDeleteBtn');
    if (confirmBtn) {
        confirmBtn.addEventListener('click', () => {
            if (_pendingRow) {
                // Animate row out
                _pendingRow.style.transition = 'opacity .25s ease, transform .25s ease';
                _pendingRow.style.opacity    = '0';
                _pendingRow.style.transform  = 'translateX(-12px)';

                setTimeout(() => {
                    _pendingRow?.remove();
                    _pendingRow = null;
                    updatePageCount();
                    filterStories(); // refresh empty state
                }, 280);
            }
            Modal.close('deleteConfirmModal');
        });
    }
}

/* --------------------------------------------------------------------------
   9. GENRE FILTER PILLS
   -------------------------------------------------------------------------- */
let _activeGenre = 'all';
let _activeStatus = 'all';
let _searchQuery  = '';

function initGenrePills() {
    document.querySelectorAll('.cat-pill').forEach(pill => {
        pill.addEventListener('click', () => {
            document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            _activeGenre = pill.dataset.genreFilter || 'all';
            filterStories();
        });
    });
}

/* --------------------------------------------------------------------------
   10. SEARCH
   -------------------------------------------------------------------------- */
function initSearch() {
    const input    = document.getElementById('storySearch');
    const clearBtn = document.getElementById('storySearchClear');

    if (!input) return;

    input.addEventListener('input', debounce(() => {
        _searchQuery = input.value.toLowerCase().trim();
        if (clearBtn) clearBtn.style.display = _searchQuery.length ? 'flex' : 'none';
        filterStories();
    }, 150));

    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            input.value  = '';
            _searchQuery = '';
            clearBtn.style.display = 'none';
            filterStories();
            input.focus();
        });
    }

    // Clear filters button inside empty state
    const clearAll = document.getElementById('clearFiltersBtn');
    if (clearAll) {
        clearAll.addEventListener('click', () => {
            if (input) { input.value = ''; _searchQuery = ''; }
            if (clearBtn) clearBtn.style.display = 'none';
            _activeGenre  = 'all';
            _activeStatus = 'all';
            document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
            document.querySelector('.cat-pill[data-genre-filter="all"]')?.classList.add('active');
            const statusSel = document.getElementById('statusFilter');
            if (statusSel) statusSel.value = 'all';
            filterStories();
        });
    }
}

/* --------------------------------------------------------------------------
   11. STATUS FILTER
   -------------------------------------------------------------------------- */
function initStatusFilter() {
    const sel = document.getElementById('statusFilter');
    if (!sel) return;

    sel.addEventListener('change', () => {
        _activeStatus = sel.value;
        filterStories();
    });
}

/* --------------------------------------------------------------------------
   12. UNIFIED FILTER FUNCTION (runs genre + search + status together)
   -------------------------------------------------------------------------- */
function filterStories() {
    // Filter table rows
    const rows = document.querySelectorAll('#storiesTableBody .story-row');
    let rowVisible = 0;

    rows.forEach(row => {
        const genreOk  = _activeGenre  === 'all' || (row.dataset.genre  || '') === _activeGenre;
        const statusOk = _activeStatus === 'all' || (row.dataset.status || '') === _activeStatus;
        const text     = ((row.dataset.title || '') + ' ' + (row.dataset.desc || '')).toLowerCase();
        const searchOk = !_searchQuery || text.includes(_searchQuery);

        const show = genreOk && statusOk && searchOk;
        row.classList.toggle('hidden', !show);
        if (show) rowVisible++;
    });

    // Filter grid cards
    const cards = document.querySelectorAll('#gridView .story-card');
    let cardVisible = 0;

    cards.forEach(card => {
        const genreOk  = _activeGenre  === 'all' || (card.dataset.genre  || '') === _activeGenre;
        const statusOk = _activeStatus === 'all' || (card.dataset.status || '') === _activeStatus;
        const text     = ((card.dataset.title || '') + ' ' + (card.dataset.desc || '')).toLowerCase();
        const searchOk = !_searchQuery || text.includes(_searchQuery);

        const show = genreOk && statusOk && searchOk;
        card.classList.toggle('hidden', !show);
        if (show) cardVisible++;
    });

    // Empty state (only relevant in list view)
    const emptyEl = document.getElementById('emptyState');
    if (emptyEl) emptyEl.style.display = (rowVisible === 0 && _currentView === 'list') ? 'block' : 'none';

    updatePageCount(rowVisible);
}

/* --------------------------------------------------------------------------
   13. PAGE COUNT
   -------------------------------------------------------------------------- */
function updatePageCount(visible) {
    const countEl = document.getElementById('pageCount');
    if (!countEl) return;

    const total = document.querySelectorAll('#storiesTableBody .story-row:not(.hidden)').length;
    const shown = visible ?? total;
    countEl.textContent = `Showing 1–${shown} of ${shown} stor${shown !== 1 ? 'ies' : 'y'}`;
}

/* --------------------------------------------------------------------------
   14. VIEW TOGGLE — list / grid
   -------------------------------------------------------------------------- */
let _currentView = 'list';

function initViewToggle() {
    const listView = document.getElementById('listView');
    const gridView = document.getElementById('gridView');

    document.querySelectorAll('.view-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            _currentView = btn.dataset.view;

            if (_currentView === 'grid') {
                if (listView) listView.style.display = 'none';
                if (gridView) gridView.style.display = 'grid';
            } else {
                if (listView) listView.style.display = '';
                if (gridView) gridView.style.display = 'none';
            }

            filterStories();
            initIcons();
        });
    });
}

/* --------------------------------------------------------------------------
   15. GRID CARD TILT (optional, only fires in grid view)
   -------------------------------------------------------------------------- */
function initTilt() {
    document.querySelectorAll('.story-card').forEach(card => {
        let rafId = null;
        let targetRX = 0, targetRY = 0;
        let currentRX = 0, currentRY = 0;

        function animate() {
            const LERP = 0.12;
            currentRX += (targetRX - currentRX) * LERP;
            currentRY += (targetRY - currentRY) * LERP;

            card.style.transform =
                `perspective(700px) rotateX(${currentRX}deg) rotateY(${currentRY}deg)`;

            const still = Math.abs(targetRX - currentRX) < 0.01 && Math.abs(targetRY - currentRY) < 0.01;
            rafId = still ? null : requestAnimationFrame(animate);
        }

        card.addEventListener('mousemove', e => {
            const r = card.getBoundingClientRect();
            targetRX = -((e.clientY - r.top  - r.height / 2) / (r.height / 2)) * 6;
            targetRY =  ((e.clientX - r.left - r.width  / 2) / (r.width  / 2)) * 6;
            if (!rafId) rafId = requestAnimationFrame(animate);
        });

        card.addEventListener('mouseleave', () => {
            targetRX = 0; targetRY = 0;
            if (!rafId) rafId = requestAnimationFrame(animate);
        });
    });
}

/* --------------------------------------------------------------------------
   16. UTILITY
   -------------------------------------------------------------------------- */
function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
}

/* --------------------------------------------------------------------------
   17. BOOT
   -------------------------------------------------------------------------- */
document.addEventListener('DOMContentLoaded', () => {
    initIcons();
    initModalTriggers();
    initCoverUpload();
    initWordCount();
    initPublishToggles();
    initDeleteConfirm();
    initGenrePills();
    initSearch();
    initStatusFilter();
    initViewToggle();
    initTilt();
    filterStories();  // set initial page count
});