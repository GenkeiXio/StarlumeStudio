/* =========================================================
   ARTWORKS PAGE JS
   Depends on: admin.js (Admin global), Lucide icons
   ========================================================= */

document.addEventListener('DOMContentLoaded', () => {

    /* ── BULK SELECT ─────────────────────────────────────── */
    Admin.initBulkSelect('artworksTable', 'bulkBar');

    /* ── VIEW TOGGLE (grid / list) ───────────────────────── */
    // Handled by admin.js generic view-toggle logic

    /* ── TAG INPUT ───────────────────────────────────────── */
    initTagInput('tagWrap', 'tagInput', 'tagsHidden');

    /* ── DROPZONE ────────────────────────────────────────── */
    initDropzone('dropzone', 'fileInput', 'previewGrid');

    /* ── CATEGORY PILL FILTER ────────────────────────────── */
    document.querySelectorAll('.cat-pill').forEach(pill => {
        pill.addEventListener('click', () => {
            document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
            pill.classList.add('active');

            const cat = pill.dataset.category;
            document.querySelectorAll('[data-category]').forEach(row => {
                row.style.display = cat === 'all' || row.dataset.category === cat ? '' : 'none';
            });
        });
    });

    /* ── DELETE ROW ──────────────────────────────────────── */
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-delete-row]');
        if (!btn) return;
        const row = btn.closest('tr, .artwork-card');
        if (row) {
            row.style.opacity = '0';
            row.style.transform = 'scale(.95)';
            row.style.transition = 'all .3s ease';
            setTimeout(() => row.remove(), 300);
            Admin.showToast('Artwork deleted successfully.', 'success');
        }
    });

});

/* ── TAG INPUT HELPER ────────────────────────────────────── */
function initTagInput(wrapId, inputId, hiddenId) {
    const wrap   = document.getElementById(wrapId);
    const input  = document.getElementById(inputId);
    const hidden = document.getElementById(hiddenId);
    if (!wrap || !input) return;

    const tags = [];

    function render() {
        wrap.querySelectorAll('.tag-chip').forEach(c => c.remove());

        tags.forEach((tag, i) => {
            const chip = document.createElement('span');
            chip.className = 'tag-chip';
            chip.innerHTML = `${tag} <button type="button"><i data-lucide="x"></i></button>`;
            chip.querySelector('button').addEventListener('click', () => {
                tags.splice(i, 1);
                render();
            });
            wrap.insertBefore(chip, input);
        });

        if (hidden) hidden.value = tags.join(',');
        lucide.createIcons();
    }

    input.addEventListener('keydown', (e) => {
        if ((e.key === 'Enter' || e.key === ',') && input.value.trim()) {
            e.preventDefault();
            const val = input.value.trim().replace(/,/g, '');
            if (val && !tags.includes(val)) {
                tags.push(val);
                render();
            }
            input.value = '';
        }
        if (e.key === 'Backspace' && input.value === '' && tags.length) {
            tags.pop();
            render();
        }
    });

    wrap.addEventListener('click', () => input.focus());
}

/* ── DROPZONE HELPER ─────────────────────────────────────── */
function initDropzone(dropzoneId, inputId, previewGridId) {
    const dropzone    = document.getElementById(dropzoneId);
    const fileInput   = document.getElementById(inputId);
    const previewGrid = document.getElementById(previewGridId);
    if (!dropzone || !fileInput) return;

    dropzone.addEventListener('click', () => fileInput.click());

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });

    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
        handleFiles(e.dataTransfer.files);
    });

    fileInput.addEventListener('change', () => handleFiles(fileInput.files));

    function handleFiles(files) {
        if (!previewGrid) return;
        [...files].forEach(file => {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'artwork-row-thumb';
                img.style.cssText = 'width:80px;height:80px;border-radius:12px;object-fit:cover;border:1px solid var(--border);animation:fadeIn .3s ease;';
                previewGrid.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }
}