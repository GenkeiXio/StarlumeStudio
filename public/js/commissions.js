/* ==========================================================================
   STARLUME — COMMISSIONS PAGE JS  v2.0
   ========================================================================== */

'use strict';

if (window.lucide) lucide.createIcons();

/* ==========================================================================
   1. FAQ ACCORDION
   ========================================================================== */
function initFaq() {
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', () => {
            const item   = question.closest('.faq-item');
            const isOpen = item.classList.contains('open');

            // Close all
            document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));

            // Open clicked if it was closed
            if (!isOpen) item.classList.add('open');
        });

        // Keyboard support
        question.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                question.click();
            }
        });

        question.setAttribute('role', 'button');
        question.setAttribute('tabindex', '0');
    });
}

/* ==========================================================================
   2. CHARACTER COUNTER (for textarea)
   ========================================================================== */
function initCharCounter() {
    const textarea = document.getElementById('request_details');
    const counter  = document.getElementById('requestDetailsCounter');
    if (!textarea || !counter) return;

    const MAX = 2000;

    function update() {
        const len = textarea.value.length;
        counter.textContent = `${len} / ${MAX}`;
        counter.classList.toggle('warn',  len > MAX * 0.8);
        counter.classList.toggle('limit', len >= MAX);
    }

    textarea.addEventListener('input', update);
    update();
}

/* ==========================================================================
   3. REAL-TIME INLINE VALIDATION
   ========================================================================== */
const VALIDATORS = {
    name(val) {
        if (!val.trim())          return 'Your name is required.';
        if (val.trim().length < 2) return 'Name must be at least 2 characters.';
        return null;
    },
    email(val) {
        if (!val.trim()) return 'Email address is required.';
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) return 'Please enter a valid email address.';
        return null;
    },
    commission_type(val) {
        if (!val) return 'Please select a commission type.';
        return null;
    },
    request_details(val) {
        if (!val.trim())           return 'Request details are required.';
        if (val.trim().length < 20) return 'Please describe your request in at least 20 characters.';
        return null;
    },
};

function getFieldError(field) {
    return field.closest('.form-group')?.querySelector('.field-error') || null;
}

function showFieldError(field, message) {
    field.classList.add('invalid');
    const err = getFieldError(field);
    if (err) { err.textContent = message; err.classList.add('show'); }
}

function clearFieldError(field) {
    field.classList.remove('invalid');
    const err = getFieldError(field);
    if (err) err.classList.remove('show');
}

function validateField(field) {
    const validator = VALIDATORS[field.name];
    if (!validator) return true;
    const error = validator(field.value);
    if (error) { showFieldError(field, error); return false; }
    clearFieldError(field);
    return true;
}

function initRealtimeValidation() {
    const form = document.getElementById('commissionForm');
    if (!form) return;

    // Validate on blur (first touch), then on every input after that
    form.querySelectorAll('[name]').forEach(field => {
        let touched = false;

        field.addEventListener('blur', () => {
            touched = true;
            validateField(field);
        });

        field.addEventListener('input', () => {
            if (touched) validateField(field);
        });

        field.addEventListener('change', () => {
            touched = true;
            validateField(field);
        });
    });
}

/* ==========================================================================
   4. FORM SUBMIT — VALIDATION + LOADING STATE
   ========================================================================== */
function initFormSubmit() {
    const form      = document.getElementById('commissionForm');
    const submitBtn = document.getElementById('submitBtn');
    if (!form || !submitBtn) return;

    form.addEventListener('submit', async function (e) {
        // Validate all fields
        let valid = true;
        form.querySelectorAll('[name]').forEach(field => {
            if (!validateField(field)) valid = false;
        });

        if (!valid) {
            e.preventDefault();
            // Scroll to first error
            const firstErr = form.querySelector('.form-control.invalid');
            firstErr?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstErr?.focus();
            return;
        }

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <span class="btn-spinner"></span>
            Sending…
        `;
    });
}

/* ==========================================================================
   5. SESSION FLASH BANNERS — AUTO-DISMISS
   ========================================================================== */
function initBannerDismiss() {
    document.querySelectorAll('.banner.show').forEach(banner => {
        setTimeout(() => {
            banner.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            banner.style.opacity    = '0';
            banner.style.transform  = 'translateY(-6px)';
            setTimeout(() => banner.remove(), 420);
        }, 5000);
    });
}

/* ==========================================================================
   6. SCROLL REVEAL
   ========================================================================== */
function initScrollReveal() {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('in-view');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.08 });

    document.querySelectorAll('.reveal, .reveal-stagger').forEach(el =>
        observer.observe(el)
    );
}

/* ==========================================================================
   7. PERK CARD TILT (lightweight — no RAF needed for simple cards)
   ========================================================================== */
function initPerkTilt() {
    document.querySelectorAll('.perk-card').forEach(card => {
        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();
            const x    = ((e.clientX - rect.left) / rect.width  - 0.5) * 2;
            const y    = ((e.clientY - rect.top)  / rect.height - 0.5) * 2;
            card.style.transform = `translateY(-4px) rotateX(${-y * 5}deg) rotateY(${x * 5}deg)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transition = 'transform 0.55s cubic-bezier(0.23,1,0.32,1), box-shadow 0.28s ease';
            card.style.transform  = '';
            setTimeout(() => card.style.transition = '', 600);
        });

        card.addEventListener('mouseenter', () => {
            card.style.transition = 'transform 0.08s linear, box-shadow 0.08s linear';
        });

        card.style.transformStyle = 'preserve-3d';
        card.style.willChange     = 'transform';
    });
}

/* ==========================================================================
   8. BOOT
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) lucide.createIcons();

    initFaq();
    initCharCounter();
    initRealtimeValidation();
    initFormSubmit();
    initBannerDismiss();
    initScrollReveal();
    initPerkTilt();
});