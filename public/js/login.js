document.addEventListener("DOMContentLoaded", () => {

    lucide.createIcons();

    const tabs = document.querySelectorAll(".tab");
    const indicator = document.querySelector(".tab-indicator");

    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");

    tabs.forEach((tab, index) => {
        tab.addEventListener("click", () => {

            // active tab UI
            tabs.forEach(t => t.classList.remove("active"));
            tab.classList.add("active");

            // move indicator
            indicator.style.transform = `translateX(${index * 100}%)`;

            // switch forms
            if (tab.dataset.tab === "login") {
                loginForm.classList.add("active");
                registerForm.classList.remove("active");
            } else {
                registerForm.classList.add("active");
                loginForm.classList.remove("active");
            }
        });
    });

    /* Ripple */
    document.querySelectorAll(".btn-login").forEach(btn => {
        btn.addEventListener("click", function(e) {

            const circle = document.createElement("span");
            circle.classList.add("ripple");

            const d = Math.max(this.clientWidth, this.clientHeight);
            circle.style.width = circle.style.height = d + "px";

            const rect = this.getBoundingClientRect();
            circle.style.left = e.clientX - rect.left - d/2 + "px";
            circle.style.top = e.clientY - rect.top - d/2 + "px";

            this.appendChild(circle);

            setTimeout(() => circle.remove(), 500);
        });
    });

});