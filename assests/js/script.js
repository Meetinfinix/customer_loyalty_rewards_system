
"use strict";

/*
|--------------------------------------------------------------------------
| Confirm Before Important Actions
|--------------------------------------------------------------------------
*/

document.querySelectorAll("[data-confirm]").forEach((element) => {
    element.addEventListener("click", (event) => {
        const message =
            element.dataset.confirm || "Are you sure you want to continue?";

        if (!confirm(message)) {
            event.preventDefault();
        }
    });
});

/*
|--------------------------------------------------------------------------
| Password Visibility
|--------------------------------------------------------------------------
| Add data-password-toggle to a button next to a password input.
*/

document.querySelectorAll("[data-password-toggle]").forEach((button) => {
    button.addEventListener("click", () => {
        const inputId = button.dataset.passwordToggle;
        const input = document.getElementById(inputId);

        if (!input) return;

        if (input.type === "password") {
            input.type = "text";
            button.textContent = "Hide";
        } else {
            input.type = "password";
            button.textContent = "Show";
        }
    });
});

/*
|--------------------------------------------------------------------------
| Prevent Accidental Multiple Form Submissions
|--------------------------------------------------------------------------
*/

document.querySelectorAll("form[data-prevent-double-submit]").forEach((form) => {
    form.addEventListener("submit", () => {
        const submitButton = form.querySelector(
            'button[type="submit"], input[type="submit"]'
        );

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = "Please wait...";
        }
    });
});

/*
|--------------------------------------------------------------------------
| Auto-hide Flash Messages
|--------------------------------------------------------------------------
*/

document.querySelectorAll(".alert").forEach((alert) => {
    window.setTimeout(() => {
        alert.style.transition = "opacity 0.4s ease";
        alert.style.opacity = "0";

        window.setTimeout(() => {
            alert.remove();
        }, 400);
    }, 4000);
});
