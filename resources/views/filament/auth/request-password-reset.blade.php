<x-filament-panels::page.simple>
    {{-- Render a hook to allow injecting content before the password reset request form. --}}
    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_PASSWORD_RESET_REQUEST_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

    {{-- Main form for requesting a password reset link. --}}
    <x-filament-panels::form id="form" wire:submit="request">
        {{-- Render the form fields defined in the Filament page class. --}}
        {{ $this->form }}

        {{-- Render the form actions (e.g., submit button) with responsive width. --}}
        <x-filament-panels::form.actions
            :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()" />
    </x-filament-panels::form>

    {{-- Link to navigate back to the login page. --}}
    <p class="admin-reset-login">
        <a href="{{ filament()->getLoginUrl() }}">Back to login</a>
    </p>

    {{-- Render a hook to allow injecting content after the password reset request form. --}}
    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_PASSWORD_RESET_REQUEST_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}
</x-filament-panels::page.simple>