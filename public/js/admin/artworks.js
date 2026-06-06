/**
 * artworks.js  –  Admin Artworks Page
 *
 * Features:
 *   • Modal open / close (backdrop click, Escape, ✕, Cancel)
 *   • Add mode  → POST to artworks.store
 *   • Edit mode → PUT  to artworks.update/{id}  (method spoofing)
 *   • Full field population when editing
 *   • Current image preview when editing
 *   • Image dropzone + preview
 *   • Tag chip input
 *   • Search / status / category filters (combined)
 *   • List ↔ Grid view toggle
 *   • Bulk-select checkbox bar
 *   • Row delete → real DELETE fetch with animated removal
 *   • Toast notifications (success / error)
 *   • Form submit loading state
 */

/* ══════════════════════════════════════════════════════════════
   TOAST  — lightweight notification system
   ══════════════════════════════════════════════════════════════ */

function showToast(message, type = 'success') {
    const existing = document.getElementById('toastContainer');
    const container = existing ?? createToastContainer();

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.setAttribute('role', 'status');
    toast.setAttribute('aria-live', 'polite');

    const icon = type === 'success' ? '✓' : '✕';
    toast.innerHTML = `
        <span class="toast-icon">${icon}</span>
        <span class="toast-msg">${escHtml(message)}</span>
        <button class="toast-close" aria-label="Dismiss" onclick="this.parentElement.remove()">×</button>
    `;

    container.appendChild(toast);

    // Animate in
    requestAnimationFrame(() => toast.classList.add('toast-visible'));

    // Auto-dismiss after 4 s
    setTimeout(() => {
        toast.classList.remove('toast-visible');
        toast.addEventListener('transitionend', () => toast.remove(), { once: true });
    }, 4000);
}

function createToastContainer() {
    const el = document.createElement('div');
    el.id = 'toastContainer';
    el.className = 'toast-container';
    document.body.appendChild(el);
    return el;
}

/* ══════════════════════════════════════════════════════════════
   MODAL HELPERS
   ══════════════════════════════════════════════════════════════ */

function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    // Add both class names used across admin scripts so behavior is consistent
    el.classList.add('is-open');
    el.classList.add('open');
    document.body.classList.add('modal-open');
    // For short viewports where the modal is taller than the window,
    // avoid forcing `overflow: hidden` on the body so the backdrop can scroll.
    const modalCard = el.querySelector('.modal');
    const fitsInViewport = modalCard ? (modalCard.offsetHeight <= (window.innerHeight - 48)) : true;
    if (fitsInViewport) {
        document.body.style.overflow = 'hidden';
        el.dataset._overflowLocked = 'true';
    } else {
        // ensure backdrop itself is scrollable (CSS handles this)
        el.dataset._overflowLocked = 'false';
    }
    const focusable = el.querySelector(
        'button:not([disabled]), [href], input:not([type="hidden"]):not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])'
    );
    if (focusable) setTimeout(() => focusable.focus(), 60);
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('is-open');
    el.classList.remove('open');
    document.body.classList.remove('modal-open');
    // restore body overflow only if we changed it when opening
    try {
        if (el && el.dataset._overflowLocked === 'true') {
            document.body.style.overflow = '';
        }
    } catch (e) {
        document.body.style.overflow = '';
    }
}

window.openModal  = openModal;
window.closeModal = closeModal;

/* Escape key closes any open modal */
document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    document.querySelectorAll('.modal-backdrop.is-open').forEach(m => closeModal(m.id));
});

/* ══════════════════════════════════════════════════════════════
   UTILITY
   ══════════════════════════════════════════════════════════════ */

function escHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function getCsrf() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

/* Animate a row/card out, then remove it */
function animateRemove(el, callback) {
    if (!el) return callback?.();
    el.style.transition = 'opacity .25s ease, transform .25s ease, max-height .3s ease';
    el.style.overflow   = 'hidden';
    el.style.maxHeight  = el.offsetHeight + 'px';

    requestAnimationFrame(() => {
        el.style.opacity   = '0';
        el.style.transform = 'scale(.96)';
        el.style.maxHeight = '0';
        el.style.padding   = '0';
        el.style.margin    = '0';
    });

    el.addEventListener('transitionend', () => {
        el.remove();
        callback?.();
    }, { once: true });
}

/* ══════════════════════════════════════════════════════════════
   DOM READY
   ══════════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {

    /* ── Lucide icons ── */
    if (typeof lucide !== 'undefined') lucide.createIcons();

    /* ─────────────────────────────────────────────────────────
       TELEPORT MODAL TO <BODY>
       Admin layout wrappers often create CSS stacking contexts
       (overflow, transform, contain) that trap position:fixed
       descendants. Moving the modal to a direct child of <body>
       guarantees it renders on top of everything.
    ───────────────────────────────────────────────────────── */
    const artworkModal = document.getElementById('addArtworkModal');
    if (artworkModal && artworkModal.parentElement !== document.body) {
        document.body.appendChild(artworkModal);
    }

    /* ── Pick up server-side flash messages ── */
    const flashEl = document.getElementById('flashToast');
    if (flashEl) {
        showToast(flashEl.dataset.message, flashEl.dataset.type || 'success');
    }

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       FORM REFERENCES
    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    const artworkForm    = document.getElementById('artworkForm');
    const formMethod     = document.getElementById('formMethod');
    const modalTitleEl   = document.getElementById('modalTitle');
    const submitBtn      = document.getElementById('formSubmitBtn');
    const submitBtnLabel = document.getElementById('submitBtnLabel');

    /* Store base action (POST for new artworks) */
    const BASE_ACTION = artworkForm?.action ?? '';

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       RESET MODAL → Add state
    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    function resetModal() {
        if (modalTitleEl)   modalTitleEl.textContent        = 'Add New Artwork';
        if (submitBtnLabel) submitBtnLabel.textContent      = 'Save Artwork';
        if (artworkForm)    artworkForm.action              = BASE_ACTION;
        if (formMethod)     formMethod.value                = '';
        artworkForm?.reset();

        // Hide current-image preview
        const ciWrap = document.getElementById('currentImageWrap');
        const ciImg  = document.getElementById('currentImagePreview');
        if (ciWrap) ciWrap.style.display = 'none';
        if (ciImg)  ciImg.src = '';

        clearPreviews();
        clearTags();
    }

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       POPULATE MODAL → Edit state
    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    function populateEditModal(btn) {
        const id          = btn.dataset.artworkId;
        const title       = btn.dataset.editTitle       ?? '';
        const description = btn.dataset.editDescription ?? '';
        const category    = btn.dataset.editCategory    ?? 'digital';
        const status      = btn.dataset.editStatus      ?? 'draft';
        const medium      = btn.dataset.editMedium      ?? '';
        const tagsStr     = btn.dataset.editTags        ?? '';
        const imageUrl    = btn.dataset.editImage       ?? '';

        // Modal meta
        if (modalTitleEl)   modalTitleEl.textContent        = 'Edit Artwork';
        if (submitBtnLabel) submitBtnLabel.textContent      = 'Update Artwork';

        // Switch form to PUT on the correct resource
        if (artworkForm) {
            const updateUrl = BASE_ACTION.replace(/\/artworks$/, `/artworks/${id}`);
            artworkForm.action = updateUrl;
        }
        if (formMethod) formMethod.value = 'PUT';

        // Populate fields
        setVal('artworkTitle',    title);
        setVal('artworkDesc',     description);
        setVal('artworkMedium',   medium);
        setSelect('artworkCategory', category);
        setSelect('artworkStatus',   status);

        // Tags
        clearTags();
        if (tagsStr) {
            tagsStr.split(',').map(t => t.trim()).filter(Boolean).forEach(addTag);
        }

        // Current image preview
        clearPreviews();
        const wrap = document.getElementById('currentImageWrap');
        const img  = document.getElementById('currentImagePreview');
        if (imageUrl && wrap && img) {
            img.src = imageUrl;
            wrap.style.display = 'block';
        } else if (wrap) {
            wrap.style.display = 'none';
        }
    }

    function setVal(id, value) {
        const el = document.getElementById(id);
        if (el) el.value = value;
    }

    function setSelect(id, value) {
        const el = document.getElementById(id);
        if (!el) return;
        const opt = el.querySelector(`option[value="${CSS.escape(value)}"]`);
        if (opt) el.value = value;
    }

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       MODAL WIRING
    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */

    // "Add Artwork" button
    document.getElementById('openAddModal')?.addEventListener('click', () => {
        resetModal();
        openModal('addArtworkModal');
    });

    // Edit buttons (delegated — works for list AND grid)
    document.addEventListener('click', (e) => {
        const editBtn = e.target.closest('.artwork-edit-btn');
        if (!editBtn) return;
        populateEditModal(editBtn);
        openModal('addArtworkModal');
    });

    // Close: ✕ button
    document.getElementById('modalCloseBtn')?.addEventListener('click', () => closeModal('addArtworkModal'));

    // Close: Cancel button
    document.getElementById('modalCancelBtn')?.addEventListener('click', () => closeModal('addArtworkModal'));

    // Close: click dark backdrop (not the modal card itself)
    document.getElementById('addArtworkModal')?.addEventListener('click', (e) => {
        if (e.target === e.currentTarget) closeModal('addArtworkModal');
    });

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       FORM SUBMIT — loading state
    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    artworkForm?.addEventListener('submit', () => {
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '.7';
            if (submitBtnLabel) submitBtnLabel.textContent = 'Saving…';
        }
    });

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       IMAGE DROPZONE
    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    const dropzone    = document.getElementById('dropzone');
    const fileInput   = document.getElementById('fileInput');
    const previewGrid = document.getElementById('previewGrid');

    if (dropzone && fileInput) {
        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('drag-over');
        });
        dropzone.addEventListener('dragleave', () => dropzone.classList.remove('drag-over'));
        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('drag-over');
            handleFiles(e.dataTransfer.files);
        });
        fileInput.addEventListener('change', () => handleFiles(fileInput.files));
    }

    function handleFiles(files) {
        clearPreviews();
        // Hide current-image wrap if user picks a new file
        const wrap = document.getElementById('currentImageWrap');
        if (wrap) wrap.style.display = 'none';

        [...files].forEach(file => {
            if (!file.type.startsWith('image/')) return;
            if (file.size > 10 * 1024 * 1024) {
                showToast(`"${file.name}" exceeds 10 MB — skipped.`, 'error');
                return;
            }
            const reader = new FileReader();
            reader.onload = (ev) => addPreview(ev.target.result, file.name);
            reader.readAsDataURL(file);
        });
    }

    function addPreview(src, name) {
        if (!previewGrid) return;
        const wrap = document.createElement('div');
        wrap.className = 'preview-item';

        const img = document.createElement('img');
        img.src = src;
        img.alt = name;

        const btn = document.createElement('button');
        btn.className = 'remove-preview';
        btn.type  = 'button';
        btn.innerHTML = '×';
        btn.title = 'Remove';
        btn.addEventListener('click', () => {
            wrap.remove();
            // If no previews left, show current image again (if editing)
            if (!previewGrid.children.length) {
                const ciWrap = document.getElementById('currentImageWrap');
                const ciImg  = document.getElementById('currentImagePreview');
                if (ciImg?.src && ciImg.src !== window.location.href) {
                    if (ciWrap) ciWrap.style.display = 'block';
                }
            }
        });

        wrap.append(img, btn);
        previewGrid.appendChild(wrap);
    }

    function clearPreviews() {
        if (previewGrid) previewGrid.innerHTML = '';
    }

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       TAG INPUT
    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    const tagWrap    = document.getElementById('tagWrap');
    const tagInputEl = document.getElementById('tagInput');
    const tagsHidden = document.getElementById('tagsHidden');
    const tags       = [];

    function renderTags() {
        if (!tagWrap || !tagInputEl) return;
        tagWrap.querySelectorAll('.tag-chip').forEach(c => c.remove());

        tags.forEach((tag, i) => {
            const chip = document.createElement('span');
            chip.className = 'tag-chip';
            chip.innerHTML = `${escHtml(tag)}<button type="button" title="Remove ${escHtml(tag)}" aria-label="Remove tag ${escHtml(tag)}">×</button>`;
            chip.querySelector('button').addEventListener('click', () => {
                tags.splice(i, 1);
                renderTags();
            });
            tagWrap.insertBefore(chip, tagInputEl);
        });

        if (tagsHidden) tagsHidden.value = tags.join(',');
    }

    function addTag(value) {
        const val = value.trim().replace(/,/g, '');
        if (!val || tags.includes(val)) return;
        tags.push(val);
        renderTags();
    }

    function clearTags() {
        tags.length = 0;
        renderTags();
    }

    if (tagInputEl) {
        tagInputEl.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addTag(tagInputEl.value);
                tagInputEl.value = '';
            } else if (e.key === 'Backspace' && !tagInputEl.value) {
                tags.pop();
                renderTags();
            }
        });
        tagInputEl.addEventListener('blur', () => {
            if (tagInputEl.value.trim()) {
                addTag(tagInputEl.value);
                tagInputEl.value = '';
            }
        });
        tagWrap?.addEventListener('click', () => tagInputEl.focus());
    }

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       SEARCH + STATUS + CATEGORY  (combined)
    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    const searchInput  = document.querySelector('.search-input[data-search]');
    const filterSelect = document.querySelector('.filter-select[data-filter]');

    searchInput?.addEventListener('input', applyFilters);
    filterSelect?.addEventListener('change', applyFilters);

    document.querySelectorAll('.cat-pill').forEach(pill => {
        pill.addEventListener('click', () => {
            document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            applyFilters();
        });
    });

    function applyFilters() {
        const query    = searchInput  ? searchInput.value.toLowerCase().trim() : '';
        const status   = filterSelect ? filterSelect.value : 'all';
        const catPill  = document.querySelector('.cat-pill.active');
        const category = catPill ? catPill.dataset.category : 'all';

        document.querySelectorAll('#artworksTableBody tr[data-searchable]').forEach(row => {
            const matchSearch   = !query || row.textContent.toLowerCase().includes(query);
            const matchStatus   = status   === 'all' || row.dataset.status   === status;
            const matchCategory = category === 'all' || row.dataset.category === category;
            row.style.display = matchSearch && matchStatus && matchCategory ? '' : 'none';
        });

        document.querySelectorAll('.artwork-grid-card').forEach(card => {
            const matchSearch   = !query || card.textContent.toLowerCase().includes(query);
            const matchCategory = category === 'all' || card.dataset.category === category;
            card.style.display  = matchSearch && matchCategory ? '' : 'none';
        });
    }

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       VIEW TOGGLE (list ↔ grid)
    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    document.querySelectorAll('.view-btn[data-view]').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.target ?? 'artworkViewContainer');
            document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            target?.classList.toggle('grid-mode', btn.dataset.view === 'grid');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    });

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       BULK SELECT
    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    const bulkBar   = document.getElementById('bulkBar');
    const bulkCount = document.querySelector('[data-bulk-count]');
    const selectAll = document.querySelector('[data-select-all]');

    function updateBulkBar() {
        const checked = document.querySelectorAll('[data-select-row]:checked');
        bulkBar?.classList.toggle('hidden', checked.length === 0);
        if (bulkCount) bulkCount.textContent = checked.length;
    }

    selectAll?.addEventListener('change', () => {
        document.querySelectorAll('[data-select-row]').forEach(cb => cb.checked = selectAll.checked);
        updateBulkBar();
    });

    document.addEventListener('change', (e) => {
        if (!e.target.matches('[data-select-row]')) return;
        const all     = document.querySelectorAll('[data-select-row]');
        const checked = document.querySelectorAll('[data-select-row]:checked');
        if (selectAll) selectAll.checked = all.length === checked.length && all.length > 0;
        updateBulkBar();
    });

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       DELETE ROW  –  real fetch DELETE
    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    document.addEventListener('click', (e) => {
        const delBtn = e.target.closest('[data-delete-row]');
        if (!delBtn) return;

        const msg = delBtn.dataset.confirm ?? 'Delete this artwork? This cannot be undone.';
        if (!confirm(msg)) return;

        const id      = delBtn.dataset.artworkId;
        const isDemo  = String(id).startsWith('demo-');

        // Optimistic: animate the row / card out immediately
        const row  = delBtn.closest('tr');
        const card = delBtn.closest('.artwork-grid-card');

        animateRemove(row);
        animateRemove(card, updateBulkBar);

        if (isDemo) {
            // Demo rows have no real DB record — just remove visually
            showToast('Demo row removed.', 'success');
            return;
        }

        // Build DELETE url — same base path as store but with {id}
        const deleteUrl = BASE_ACTION.replace(/\/artworks$/, `/artworks/${id}`);

        fetch(deleteUrl, {
            method: 'POST',   // use POST + _method spoofing for max compatibility
            headers: {
                'X-CSRF-TOKEN': getCsrf(),
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: '_method=DELETE',
        })
        .then(async (res) => {
            if (res.ok) {
                showToast('Artwork deleted successfully.', 'success');
            } else {
                // Something went wrong — reload to restore state
                showToast('Delete failed. Reloading…', 'error');
                setTimeout(() => location.reload(), 1500);
            }
        })
        .catch(() => {
            showToast('Network error. Reloading…', 'error');
            setTimeout(() => location.reload(), 1500);
        });
    });

}); // end DOMContentLoaded