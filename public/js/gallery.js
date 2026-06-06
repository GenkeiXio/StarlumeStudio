/* ==========================================================================
   STARLUME — GALLERY PAGE JS  v4.0
   ========================================================================== */

'use strict';

/* ==========================================================================
   1. LUCIDE INIT
   ========================================================================== */
if (window.lucide) lucide.createIcons();

/* ==========================================================================
   2. IMAGE LAZY-LOAD + FADE IN
      Adds .loaded class after the browser fetches the image so CSS can
      fade it in smoothly instead of a hard pop.
   ========================================================================== */
function initImageLoad() {
    document.querySelectorAll('.art-card-image img').forEach(img => {
        if (img.complete) {
            img.classList.add('loaded');
        } else {
            img.addEventListener('load',  () => img.classList.add('loaded'), { once: true });
            img.addEventListener('error', () => img.classList.add('loaded'), { once: true });
        }
    });
}

/* ==========================================================================
   3. LIGHTBOX
      — stores the full ordered list of visible cards so prev/next works
      — keyboard: Escape, ArrowLeft, ArrowRight
   ========================================================================== */
let lightboxCards  = [];   // all currently-visible .art-card elements
let lightboxIndex  = -1;   // which one is open

function buildLightboxList() {
    lightboxCards = [...document.querySelectorAll('#galleryGrid .art-card')]
        .filter(c => c.style.display !== 'none');
}

function openLightbox(indexOrId, title, desc, imgSrc, tagsStr) {
    // Support being called with a numeric card index (prev/next)
    // or with the original (id, title, ...) signature from the blade template.
    // The blade still passes art_id as first arg; we resolve by data-id.
    let idx = typeof indexOrId === 'number' && indexOrId < 100
        ? indexOrId   // direct index (prev/next)
        : lightboxCards.findIndex(c => c.dataset.id == indexOrId);

    if (idx < 0) idx = 0;
    lightboxIndex = idx;

    const card = lightboxCards[idx];
    if (card) {
        title   = title   || card.querySelector('.art-card-title')?.textContent || 'Untitled';
        desc    = desc    || card.querySelector('.art-card-desc')?.textContent  || '';
        imgSrc  = imgSrc  || card.querySelector('.art-card-image img')?.src     || '';
        tagsStr = tagsStr || [...card.querySelectorAll('.art-tag')].map(t => t.textContent).join(', ');
    }

    const lb      = document.getElementById('lightbox');
    const titleEl = document.getElementById('lightboxTitle');
    const descEl  = document.getElementById('lightboxDesc');
    const imgEl   = document.getElementById('lightboxImage');
    const tagsEl  = document.getElementById('lightboxTags');
    const counter = document.getElementById('lightboxCounter');
    if (!lb) return;

    // Populate text
    titleEl.textContent = title || 'Untitled';
    descEl.textContent  = desc  || 'No description.';

    // Populate image
    if (imgSrc) {
        imgEl.innerHTML = '';
        const img = document.createElement('img');
        img.alt = title || 'Artwork';
        img.src = imgSrc;
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.35s ease';
        img.addEventListener('load', () => { img.style.opacity = '1'; }, { once: true });
        imgEl.appendChild(img);
    } else {
        imgEl.innerHTML = '<div class="lightbox-placeholder"><i data-lucide="image-off"></i></div>';
        if (window.lucide) lucide.createIcons();
    }

    // Populate tags
    tagsEl.innerHTML = tagsStr
        ? tagsStr.split(',').map(t => t.trim()).filter(Boolean)
            .map(t => `<span class="art-tag">${t}</span>`).join('')
        : '';

    // Update counter
    if (counter) counter.textContent = `${lightboxIndex + 1} / ${lightboxCards.length}`;

    // Show/hide nav arrows
    document.getElementById('lightboxPrev').style.display = lightboxCards.length > 1 ? '' : 'none';
    document.getElementById('lightboxNext').style.display = lightboxCards.length > 1 ? '' : 'none';

    lb.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function lightboxGo(direction) {
    if (!lightboxCards.length) return;
    lightboxIndex = (lightboxIndex + direction + lightboxCards.length) % lightboxCards.length;
    // Pull data from the card element
    const card    = lightboxCards[lightboxIndex];
    const title   = card.querySelector('.art-card-title')?.textContent || '';
    const desc    = card.querySelector('.art-card-desc')?.textContent  || '';
    const imgSrc  = card.querySelector('.art-card-image img')?.src     || '';
    const tagsStr = [...card.querySelectorAll('.art-tag')].map(t => t.textContent).join(', ');
    openLightbox(lightboxIndex, title, desc, imgSrc, tagsStr);
}

function closeLightboxDirect() {
    const lb = document.getElementById('lightbox');
    if (!lb) return;
    lb.classList.remove('open');
    document.body.style.overflow = '';
}

function closeLightbox(e) {
    if (e.target === document.getElementById('lightbox')) closeLightboxDirect();
}

// Keyboard navigation
document.addEventListener('keydown', e => {
    const lb = document.getElementById('lightbox');
    if (!lb?.classList.contains('open')) return;
    if (e.key === 'Escape')     { closeLightboxDirect(); return; }
    if (e.key === 'ArrowLeft')  { lightboxGo(-1); return; }
    if (e.key === 'ArrowRight') { lightboxGo(1);  return; }
});

/* ==========================================================================
   4. GALLERY FILTER — chips + search with count badges
   ========================================================================== */
const searchInput = document.getElementById('gallerySearch');
const clearBtn    = document.getElementById('searchClear');
let   activeTag   = 'all';

// Chip clicks
document.querySelectorAll('#tagFilters .chip').forEach(chip => {
    chip.addEventListener('click', () => {
        document.querySelectorAll('#tagFilters .chip').forEach(c => c.classList.remove('active'));
        chip.classList.add('active');
        activeTag = (chip.dataset.tag || '').toLowerCase();
        filterGallery();
    });
});

// Search
searchInput?.addEventListener('input', debounce(() => {
    if (clearBtn) clearBtn.classList.toggle('visible', searchInput.value.length > 0);
    filterGallery();
}, 160));

clearBtn?.addEventListener('click', () => {
    if (searchInput) searchInput.value = '';
    clearBtn.classList.remove('visible');
    filterGallery();
    searchInput?.focus();
});

function filterGallery() {
    const query = searchInput?.value.toLowerCase().trim() || '';
    const cards = document.querySelectorAll('#galleryGrid .art-card');
    let   total  = 0;

    // Per-tag counts for badge display
    const tagCounts = {};

    cards.forEach(card => {
        const tags  = (card.dataset.tags  || '').toLowerCase();
        const title = (card.dataset.title || '').toLowerCase();
        const searchOk = !query || title.includes(query) || tags.includes(query);
        const tagOk    = activeTag === 'all' || tags.includes(activeTag);
        const show     = searchOk && tagOk;

        card.style.display = show ? '' : 'none';
        card.style.opacity = show ? '' : '0';

        if (searchOk) {   // count regardless of chip filter (for badge totals)
            tags.split(',').forEach(t => {
                const clean = t.trim();
                if (clean) tagCounts[clean] = (tagCounts[clean] || 0) + 1;
            });
        }
        if (show) total++;
    });

    // Update count badges on chips
    document.querySelectorAll('#tagFilters .chip[data-tag]').forEach(chip => {
        const badge = chip.querySelector('.chip-count');
        if (!badge) return;
        const tag = (chip.dataset.tag || '').toLowerCase();
        if (tag === 'all') {
            badge.textContent = [...cards].filter(c => c.style.display !== 'none').length
                || total;
        } else {
            badge.textContent = tagCounts[tag] || 0;
        }
    });

    // Update results summary
    const countEl = document.getElementById('galleryResultCount');
    if (countEl) countEl.innerHTML = `Showing <strong>${total}</strong> artwork${total !== 1 ? 's' : ''}`;

    // Empty state
    const emptyEl = document.getElementById('emptyState');
    if (emptyEl) emptyEl.style.display = total === 0 ? 'block' : 'none';

    // Rebuild lightbox list with only visible cards
    buildLightboxList();

    if (window.lucide) lucide.createIcons();
}

/* ==========================================================================
   5. 3-D TILT + GLOW + SPARKLES + BURST PARTICLES
      Uses requestAnimationFrame so the GPU isn't hammered every mousemove.
   ========================================================================== */
function initTilt() {
    // Last known frame timestamp for sparkle throttle
    let lastSparkle = 0;

    document.querySelectorAll('.art-card').forEach(card => {
        let rafId = null;
        let targetRX = 0, targetRY = 0, targetScale = 1;
        let currentRX = 0, currentRY = 0, currentScale = 1;

        // Smooth lerp animation loop
        function animate() {
            currentRX   += (targetRX    - currentRX)   * 0.14;
            currentRY   += (targetRY    - currentRY)   * 0.14;
            currentScale += (targetScale - currentScale) * 0.14;

            card.style.transform =
                `rotateX(${currentRX}deg) rotateY(${currentRY}deg) scale(${currentScale}) translateZ(0)`;

            const stillMoving =
                Math.abs(targetRX - currentRX) > 0.01 ||
                Math.abs(targetRY - currentRY) > 0.01 ||
                Math.abs(targetScale - currentScale) > 0.0005;

            if (stillMoving) rafId = requestAnimationFrame(animate);
            else rafId = null;
        }

        card.addEventListener('mouseenter', () => {
            card.classList.add('tilt-active');
            card.classList.remove('tilt-leave');
            targetScale = 1.038;
            if (!rafId) rafId = requestAnimationFrame(animate);
            spawnBurstParticles(card);
        });

        card.addEventListener('mousemove', e => {
            const rect    = card.getBoundingClientRect();
            const x       = e.clientX - rect.left;
            const y       = e.clientY - rect.top;
            const cx      = rect.width  / 2;
            const cy      = rect.height / 2;

            targetRX = -((y - cy) / cy) * 9;   // ±9 deg
            targetRY =  ((x - cx) / cx) * 9;

            // Glow tracks cursor
            card.style.setProperty('--mx', `${x}px`);
            card.style.setProperty('--my', `${y}px`);

            if (!rafId) rafId = requestAnimationFrame(animate);

            // Throttled sparkle trail — max 18 per second
            const now = performance.now();
            if (now - lastSparkle > 55) {
                lastSparkle = now;
                spawnSparkle(card, x, y);
            }
        });

        card.addEventListener('mouseleave', () => {
            card.classList.remove('tilt-active');
            card.classList.add('tilt-leave');

            targetRX = 0; targetRY = 0; targetScale = 1;
            card.style.removeProperty('--mx');
            card.style.removeProperty('--my');

            if (!rafId) rafId = requestAnimationFrame(animate);
        });
    });
}

/* ==========================================================================
   6. SPARKLE TRAIL
   ========================================================================== */
function spawnSparkle(card, x, y) {
    const s = document.createElement('span');
    s.className = 'sparkle';

    // Slight jitter so they don't stack perfectly
    const jx = (Math.random() - 0.5) * 16;
    const jy = (Math.random() - 0.5) * 16;
    s.style.left = `${x + jx}px`;
    s.style.top  = `${y + jy}px`;

    // Pink → violet hue range
    const hue = Math.floor(Math.random() * 70) + 280;
    const lit = Math.floor(Math.random() * 20) + 80;
    s.style.background = `radial-gradient(circle, hsl(${hue},100%,${lit}%), transparent)`;

    const size = 4 + Math.random() * 4;
    s.style.width  = `${size}px`;
    s.style.height = `${size}px`;

    card.appendChild(s);
    setTimeout(() => s.remove(), 860);
}

/* ==========================================================================
   7. BURST PARTICLES (mouseenter)
   ========================================================================== */
function spawnBurstParticles(card) {
    const container = card.querySelector('.art-particles');
    if (!container) return;

    const COLORS = ['#f9a8d4','#c4b5fd','#93c5fd','#fde68a','#6ee7b7'];
    const count   = 8;

    for (let i = 0; i < count; i++) {
        const p = document.createElement('div');
        p.className = 'art-particle';

        p.style.left  = `${12 + Math.random() * 76}%`;
        p.style.top   = `${45 + Math.random() * 45}%`;
        p.style.animationDelay = `${i * 55}ms`;

        const size = 4 + Math.random() * 5;
        p.style.width  = `${size}px`;
        p.style.height = `${size}px`;
        p.style.background = `radial-gradient(circle, ${COLORS[i % COLORS.length]}, transparent)`;

        container.appendChild(p);
        setTimeout(() => p.remove(), 1350);
    }
}

/* ==========================================================================
   8. SCROLL REVEAL
   ========================================================================== */
function initScrollReveal() {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('in-view');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.08 });

    document.querySelectorAll('.reveal, .reveal-stagger').forEach(el => observer.observe(el));
}

/* ==========================================================================
   9. UTILITY
   ========================================================================== */
function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
}

/* ==========================================================================
   10. BOOT
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) lucide.createIcons();

    initImageLoad();
    buildLightboxList();
    filterGallery();        // set initial chip counts
    initTilt();
    initScrollReveal();

    // Wire lightbox nav buttons
    document.getElementById('lightboxPrev')?.addEventListener('click', () => lightboxGo(-1));
    document.getElementById('lightboxNext')?.addEventListener('click', () => lightboxGo(1));

    // Touch swipe on lightbox
    let touchStartX = 0;
    document.getElementById('lightbox')?.addEventListener('touchstart', e => {
        touchStartX = e.changedTouches[0].clientX;
    }, { passive: true });
    document.getElementById('lightbox')?.addEventListener('touchend', e => {
        const dx = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > 50) lightboxGo(dx < 0 ? 1 : -1);
    }, { passive: true });
});

window.addEventListener('scroll', () => {
    const hero = document.querySelector('.page-hero');
    let offset = window.scrollY;
    hero.style.backgroundPositionY = offset * 0.4 + 'px';
});