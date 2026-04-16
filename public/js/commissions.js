lucide.createIcons();

    // FAQ accordion
    function toggleFaq(questionEl) {
        const item = questionEl.closest('.faq-item');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
    }

    // Client-side form validation
    const form = document.getElementById('commissionForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            let valid = true;
            const required = form.querySelectorAll('[required]');
            required.forEach(field => {
                const err = field.parentElement.querySelector('.field-error');
                if (!field.value.trim()) {
                    field.classList.add('invalid');
                    if (err) { err.textContent = 'This field is required.'; err.classList.add('show'); }
                    valid = false;
                } else {
                    field.classList.remove('invalid');
                    if (err) err.classList.remove('show');
                }
            });
            // Email format
            const emailField = form.querySelector('#email');
            if (emailField && emailField.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value)) {
                emailField.classList.add('invalid');
                const err = emailField.parentElement.querySelector('.field-error');
                if (err) { err.textContent = 'Please enter a valid email address.'; err.classList.add('show'); }
                valid = false;
            }
            if (!valid) e.preventDefault();
        });
    }