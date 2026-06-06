/* ==========================================================================
   STARLUME — STORIES PAGE JS  v2.0
   ========================================================================== */

'use strict';

/* ==========================================================================
   1. LUCIDE INIT
   ========================================================================== */
if (window.lucide) lucide.createIcons();

/* ==========================================================================
   2. IMAGE FADE-IN ON LOAD
   ========================================================================== */
function initImageLoad() {
    document.querySelectorAll('.story-cover img').forEach(img => {
        if (img.complete) {
            img.classList.add('loaded');
        } else {
            img.addEventListener('load',  () => img.classList.add('loaded'), { once: true });
            img.addEventListener('error', () => img.classList.add('loaded'), { once: true });
        }
    });
}

/* ==========================================================================
   3. FILTER — genre chips + search  (debounced)
   ========================================================================== */
const searchInput = document.getElementById('storySearch');
const clearBtn    = document.getElementById('storySearchClear');
let   activeGenre = 'all';

// Genre chip clicks
document.querySelectorAll('#genreFilters .chip').forEach(chip => {
    chip.addEventListener('click', () => {
        document.querySelectorAll('#genreFilters .chip').forEach(c => c.classList.remove('active'));
        chip.classList.add('active');
        activeGenre = chip.dataset.genre;
        filterStories();
    });
});

// Search input
searchInput?.addEventListener('input', debounce(() => {
    if (clearBtn) clearBtn.classList.toggle('visible', searchInput.value.length > 0);
    filterStories();
}, 160));

// Clear button
clearBtn?.addEventListener('click', () => {
    if (searchInput) searchInput.value = '';
    clearBtn.classList.remove('visible');
    filterStories();
    searchInput?.focus();
});

function filterStories() {
    const query = searchInput?.value.toLowerCase().trim() || '';
    const cards = document.querySelectorAll('#storiesGrid .story-card');
    let visible = 0;

    cards.forEach(card => {
        const genre = (card.dataset.genre || '').toLowerCase();
        const title = (card.dataset.title || '').toLowerCase();
        const desc  = (card.dataset.desc  || '').toLowerCase();

        const genreOk  = activeGenre === 'all' || genre === activeGenre;
        const searchOk = !query || title.includes(query) || desc.includes(query) || genre.includes(query);
        const show     = genreOk && searchOk;

        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    // Results count
    const countEl = document.getElementById('storiesResultCount');
    if (countEl) countEl.innerHTML = `Showing <strong>${visible}</strong> stor${visible !== 1 ? 'ies' : 'y'}`;

    // Empty state
    const emptyEl = document.getElementById('emptyState');
    if (emptyEl) emptyEl.style.display = visible === 0 ? 'block' : 'none';

    if (window.lucide) lucide.createIcons();
}

/* ==========================================================================
   4. 3-D TILT + GLOW + SPARKLES + BURST PARTICLES
      requestAnimationFrame-based smooth lerp — same approach as gallery
   ========================================================================== */
function initTilt() {
    let lastSparkle = 0;

    document.querySelectorAll('.story-card').forEach(card => {
        let rafId = null;
        let targetRX = 0, targetRY = 0, targetScale = 1;
        let currentRX = 0, currentRY = 0, currentScale = 1;

        function animate() {
            const LERP = 0.13;
            currentRX    += (targetRX    - currentRX)    * LERP;
            currentRY    += (targetRY    - currentRY)    * LERP;
            currentScale += (targetScale - currentScale) * LERP;

            card.style.transform =
                `rotateX(${currentRX}deg) rotateY(${currentRY}deg) scale(${currentScale}) translateZ(0)`;

            const stillMoving =
                Math.abs(targetRX - currentRX) > 0.01 ||
                Math.abs(targetRY - currentRY) > 0.01 ||
                Math.abs(targetScale - currentScale) > 0.0005;

            rafId = stillMoving ? requestAnimationFrame(animate) : null;
        }

        card.addEventListener('mouseenter', () => {
            card.classList.add('tilt-active');
            card.classList.remove('tilt-leave');
            targetScale = 1.033;
            if (!rafId) rafId = requestAnimationFrame(animate);
            spawnBurstParticles(card);
        });

        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();
            const x    = e.clientX - rect.left;
            const y    = e.clientY - rect.top;

            targetRX = -((y - rect.height / 2) / (rect.height / 2)) * 8;
            targetRY =  ((x - rect.width  / 2) / (rect.width  / 2)) * 8;

            card.style.setProperty('--mx', `${x}px`);
            card.style.setProperty('--my', `${y}px`);

            if (!rafId) rafId = requestAnimationFrame(animate);

            // Throttle sparkles to ~18 per second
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
   5. SPARKLE TRAIL
   ========================================================================== */
function spawnSparkle(card, x, y) {
    const s = document.createElement('span');
    s.className = 'story-sparkle';

    // Warm palette: amber → pink → mauve
    const HUES = [25, 340, 280, 38, 0];
    const hue  = HUES[Math.floor(Math.random() * HUES.length)];
    const size = 4 + Math.random() * 4;

    s.style.left   = `${x + (Math.random() - 0.5) * 18}px`;
    s.style.top    = `${y + (Math.random() - 0.5) * 18}px`;
    s.style.width  = `${size}px`;
    s.style.height = `${size}px`;
    s.style.background = `radial-gradient(circle, hsl(${hue},100%,88%), transparent)`;

    card.appendChild(s);
    setTimeout(() => s.remove(), 900);
}

/* ==========================================================================
   6. BURST PARTICLES (mouseenter)
   ========================================================================== */
function spawnBurstParticles(card) {
    const container = card.querySelector('.story-particles');
    if (!container) return;

    // Warm cozy palette
    const COLORS = ['#fcd34d', '#fca5a5', '#f9a8d4', '#c4b5fd', '#fde68a'];
    const count  = 8;

    for (let i = 0; i < count; i++) {
        const p = document.createElement('div');
        p.className = 'story-particle';

        const size = 4 + Math.random() * 5;
        p.style.width  = `${size}px`;
        p.style.height = `${size}px`;
        p.style.left   = `${12 + Math.random() * 76}%`;
        p.style.top    = `${45 + Math.random() * 45}%`;
        p.style.animationDelay   = `${i * 55}ms`;
        p.style.background       = `radial-gradient(circle, ${COLORS[i % COLORS.length]}, transparent)`;

        container.appendChild(p);
        setTimeout(() => p.remove(), 1350);
    }
}

/* ==========================================================================
   7. SCROLL REVEAL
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
   8. UTILITY
   ========================================================================== */
function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
}

/* ==========================================================================
   9. BOOT
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) lucide.createIcons();
    initImageLoad();
    filterStories();   // set initial count
    initTilt();
    initScrollReveal();
});