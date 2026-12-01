import './bootstrap';
import Alpine from 'alpinejs';
import { registerSurveys } from './surveys';

registerSurveys(Alpine);
window.Alpine = Alpine;
Alpine.start();

for (const message of document.querySelectorAll('[data-error-field]')) {
    const name = message.dataset.errorField.split('.')[0];
    const controls = [...document.getElementsByName(name), ...document.getElementsByName(name + '[]')];
    for (const control of controls) {
        if (control.type === 'hidden') continue;
        control.setAttribute('aria-invalid', 'true');
        control.setAttribute('aria-describedby', [control.getAttribute('aria-describedby'), message.id].filter(Boolean).join(' '));
    }
}

// Allow users to check their password before submitting the form.
for (const toggle of document.querySelectorAll('[data-password-toggle]')) {
    const input = document.getElementById(toggle.getAttribute('aria-controls'));
    if (!(input instanceof HTMLInputElement)) continue;

    toggle.addEventListener('click', () => {
        // Change only visibility so the entered password remains unchanged.
        const isVisible = input.type === 'password';
        input.type = isVisible ? 'text' : 'password';
        toggle.setAttribute('aria-label', isVisible ? 'Hide password' : 'Show password');
        toggle.setAttribute('aria-pressed', String(isVisible));
        toggle.querySelector('[data-eye-open]').toggleAttribute('hidden', isVisible);
        toggle.querySelector('[data-eye-closed]').toggleAttribute('hidden', !isVisible);
    });
}

// Remove temporary notices after their display time ends.
for (const notice of document.querySelectorAll('[data-auto-dismiss]')) {
    const delay = Number(notice.dataset.autoDismiss);
    if (!Number.isFinite(delay) || delay <= 0) continue;

    // Remove logout notices after the user has time to read them.
    window.setTimeout(() => notice.remove(), delay);
}
