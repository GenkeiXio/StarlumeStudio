lucide.createIcons();

    // ===== LIGHTBOX =====
    function openLightbox(id, title, desc, imgSrc, tagsStr) {
        const lb = document.getElementById('lightbox');
        document.getElementById('lightboxTitle').textContent = title;
        document.getElementById('lightboxDesc').textContent = desc || 'No description.';

        const imgEl = document.getElementById('lightboxImage');
        if (imgSrc) {
            imgEl.innerHTML = `<img src="${imgSrc}" alt="${title}">`;
        } else {
            imgEl.innerHTML = `<div class="lightbox-placeholder"><i data-lucide="image-off"></i></div>`;
            lucide.createIcons();
        }

        const tagsEl = document.getElementById('lightboxTags');
        tagsEl.innerHTML = tagsStr
            ? tagsStr.split(',').map(t => `<span class="art-tag">${t.trim()}</span>`).join('')
            : '';

        lb.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeLightboxDirect() {
        document.getElementById('lightbox').classList.remove('open');
        document.body.style.overflow = '';
    }
    function closeLightbox(e) {
        if (e.target === document.getElementById('lightbox')) closeLightboxDirect();
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightboxDirect(); });

    // ===== FILTER CHIPS =====
    const chips = document.querySelectorAll('#tagFilters .chip');
    const searchInput = document.getElementById('gallerySearch');
    let activeTag = 'all';

    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            chips.forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            activeTag = chip.dataset.tag;
            filterGallery();
        });
    });

    searchInput?.addEventListener('input', filterGallery);

    function filterGallery() {
        const query = searchInput?.value.toLowerCase().trim() || '';
        const cards = document.querySelectorAll('#galleryGrid .art-card');
        let visible = 0;

        cards.forEach(card => {
            const tags = (card.dataset.tags || '').toLowerCase();
            const title = (card.dataset.title || '').toLowerCase();
            const tagMatch = activeTag === 'all' || tags.includes(activeTag);
            const searchMatch = !query || title.includes(query) || tags.includes(query);

            if (tagMatch && searchMatch) {
                card.style.display = '';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });

        document.getElementById('emptyState').style.display = visible === 0 ? 'block' : 'none';
        lucide.createIcons();
    }