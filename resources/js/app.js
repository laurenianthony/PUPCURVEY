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
