@props(['name', 'class' => ''])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
    @case('survey')
    <path d="M8 4h8l4 4v12H4V4h4Z" />
    <path d="M14 4v5h5M8 13h8M8 17h5" />
    @break
    @case('inbox')
    <path d="M4 5h16v14H4z" />
    <path d="M4 13h5l2 3h2l2-3h5" />
    @break
    @case('document-list')
    <!-- Document list icon - used for "My surveys" sidebar link (students only) -->
    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z" />
    @break
    @case('wallet')
    <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H20v16H6a2 2 0 0 1-2-2V6.5Z" />
    <path d="M4 7h16M15 13h.01" />
    @break
    @case('bell')
    <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" />
    @break
    @case('settings')
    <path d="M12 8.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z" />
    <path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.5.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.5-.9l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.5-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.5.9l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 1.8Z" />
    @break
    @case('logout')
    <path d="M10 17l5-5-5-5M15 12H3" />
    <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
    @break
    @case('menu')
    <path d="M4 6h16M4 12h16M4 18h16" />
    @break
    @case('panel')
    <rect x="3" y="4" width="18" height="16" rx="2" />
    <path d="M9 4v16" />
    @break
    @case('chevron-down')
    <path d="m6 9 6 6 6-6" />
    @break
    @case('chevron-right')
    <path d="m9 6 6 6-6 6" />
    @break
    @case('clock')
    <circle cx="12" cy="12" r="9" />
    <path d="M12 7v5l3 2" />
    @break
    @case('eye')
    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z" />
    <circle cx="12" cy="12" r="2.5" />
    @break
    @case('close')
    <path d="m6 6 12 12M18 6 6 18" />
    @break
    @case('search')
    <circle cx="10.8" cy="10.8" r="6.8" />
    <path d="m16 16 4.5 4.5" />
    @break
    @case('filter')
    <path d="M4 5h16l-6.2 7.1v5.5l-3.6 1.9v-7.4L4 5Z" />
    @break
    @case('edit')
    <path d="m14 5 5 5M4 20l4.3-.9L19 8.4 15.6 5 5 15.6 4 20Z" />
    @break
    @case('results')
    <path d="M4 19V5M4 19h17" />
    <path d="m7 15 4-4 3 2 6-7" />
    @break
    @case('users')
    <path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20" />
    <circle cx="10" cy="7.5" r="3.5" />
    <path d="M17 11a3.5 3.5 0 1 0-1.1-6.8M16 15h1.5a3.5 3.5 0 0 1 3.5 3.5V20" />
    @break
    @case('graduation-cap')
    <path d="m2 9 10-5 10 5-10 5L2 9Z" />
    <path d="M6 11v5c3.5 3 8.5 3 12 0v-5M22 9v6" />
    @break
    @case('download')
    <path d="M12 3v12m-5-5 5 5 5-5" />
    <path d="M5 17v4h14v-4" />
    @break
    @case('check')
    <circle cx="12" cy="12" r="9" />
    <path d="m8 12 2.5 2.5L16.5 9" />
    @break
    @case('trash')
    <path d="M4 7h16M10 11v6M14 11v6M5 7l1 14h12l1-14M9 7V4h6v3" />
    @break
    @case('external')
    <path d="M14 4h6v6M20 4l-9 9" />
    <path d="M18 13v6H4V5h6" />
    @break
    @endswitch
</svg>