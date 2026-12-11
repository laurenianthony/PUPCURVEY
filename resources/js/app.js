import './bootstrap';
import Alpine from 'alpinejs';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import { registerSurveys } from './surveys';

// Register custom Alpine components for the survey builder.
registerSurveys(Alpine);
window.Alpine = Alpine;

// Define the workspace shell component to handle sidebar state and live notifications.
Alpine.data('workspaceShell', unreadCount => ({
    sidebarOpen: false,
    sidebarCollapsed: false,
    accountMenuOpen: false,
    unreadCount: Number(unreadCount) || 0,
    liveNotice: '',
    noticeTimeout: null,

    // Toggle the sidebar based on screen size.
    toggleSidebar() {
        if (window.matchMedia('(max-width: 760px)').matches) {
            this.sidebarOpen = false;
            return;
        }

        this.sidebarCollapsed = !this.sidebarCollapsed;
    },

    init() {
        // Restore the sidebar state from local storage.
        this.sidebarCollapsed = localStorage.getItem('pupcurvey-sidebar-collapsed') === 'true';

        // Persist sidebar state changes to local storage.
        this.$watch('sidebarCollapsed', collapsed => {
            localStorage.setItem('pupcurvey-sidebar-collapsed', String(collapsed));
        });

        // Listen for incoming real-time notifications.
        window.addEventListener('pupcurvey-notification', event => {
            this.unreadCount += 1;
            this.liveNotice = `${event.detail.title}: ${event.detail.message}`;

            // Reset the notice visibility timer.
            window.clearTimeout(this.noticeTimeout);
            this.noticeTimeout = window.setTimeout(() => {
                this.liveNotice = '';
            }, 7000);
        });

        // Listen for connection status updates.
        window.addEventListener('pupcurvey-live-status', event => {
            this.liveNotice = event.detail;
            window.clearTimeout(this.noticeTimeout);
            this.noticeTimeout = window.setTimeout(() => {
                this.liveNotice = '';
            }, 7000);
        });
    },
}));

// Initialize WebSocket connection for live notifications if the user is authenticated.
const notificationWorkspace = document.querySelector('[data-notification-user]');
if (notificationWorkspace) {
    const appKey = import.meta.env.VITE_REVERB_APP_KEY;

    // Skip Reverb entirely when the client build has no public app key.
    if (appKey) {
      try {
        window.Pusher = Pusher;
        const scheme = import.meta.env.VITE_REVERB_SCHEME ?? 'https';

        // Configure the Laravel Echo instance to connect to the Reverb server.
        const echo = new Echo({
            broadcaster: 'reverb',
            key: appKey,
            wsHost: import.meta.env.VITE_REVERB_HOST ?? window.location.hostname,
            wsPort: Number(import.meta.env.VITE_REVERB_PORT ?? 80),
            wssPort: Number(import.meta.env.VITE_REVERB_PORT ?? 443),
            forceTLS: scheme === 'https',
            enabledTransports: ['ws', 'wss'],
            authEndpoint: '/broadcasting/auth',
            auth: {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
            },
        });
        window.Echo = echo;

        // Subscribe to the user's private channel to listen for new notifications.
        echo.private(`App.Models.User.${notificationWorkspace.dataset.notificationUser}`)
            .listen('.notification.created', event => {
                // Dispatch a custom event to notify the Alpine component.
                window.dispatchEvent(new CustomEvent('pupcurvey-notification', {
                    detail: event.notification,
                }));

                // Reload the notifications page to refresh the list.
                if (window.location.pathname === '/notifications') {
                    window.setTimeout(() => window.location.reload(), 150);
                }
            });

        // Handle WebSocket connection errors and notify the user.
        echo.connector.pusher.connection.bind('error', error => {
            console.error('Live notification connection failed.', error);
            window.dispatchEvent(new CustomEvent('pupcurvey-live-status', {
                detail: 'Live notifications are temporarily unavailable. Refresh the page to retry.',
            }));
        });
      } catch (error) {
        console.error('Live notification initialization failed.', error);
        window.dispatchEvent(new CustomEvent('pupcurvey-live-status', {
            detail: 'Live notifications are temporarily unavailable. Refresh the page to retry.',
        }));
      }
    }
}

// Start the Alpine.js framework.
Alpine.start();

// Apply accessibility attributes to form fields with validation errors.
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
