@props(['name', 'class' => 'h-5 w-5'])

<svg {{ $attributes->merge([
    'class' => $class,
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => '1.8',
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
    'aria-hidden' => 'true',
]) }} viewBox="0 0 24 24">
    @switch($name)
        @case('search')
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
            @break
        @case('map-pin')
            <path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" />
            <circle cx="12" cy="10" r="2.5" />
            @break
        @case('heart')
            <path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7a4.3 4.3 0 0 1 7.5 3.3C19.5 15.9 12 20.5 12 20.5Z" />
            @break
        @case('message')
            <path d="M20 15a3 3 0 0 1-3 3H9l-5 3V6a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v9Z" />
            <path d="M8 9h8M8 13h5" />
            @break
        @case('bell')
            <path d="M18 8a6 6 0 1 0-12 0c0 6-2.5 7-2.5 7h17S18 14 18 8Z" />
            <path d="M10 19a2 2 0 0 0 4 0" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('user')
            <circle cx="12" cy="8" r="4" />
            <path d="M4.5 20a7.5 7.5 0 0 1 15 0" />
            @break
        @case('users')
            <circle cx="9" cy="8" r="3.5" />
            <path d="M2.5 20a6.5 6.5 0 0 1 13 0" />
            <path d="M16 5a3.5 3.5 0 0 1 0 7M18 14.5a6 6 0 0 1 3.5 5.5" />
            @break
        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16" />
            @break
        @case('x')
            <path d="M6 6l12 12M18 6 6 18" />
            @break
        @case('chevron-down')
            <path d="m6 9 6 6 6-6" />
            @break
        @case('chevron-left')
            <path d="m15 6-6 6 6 6" />
            @break
        @case('chevron-right')
            <path d="m9 6 6 6-6 6" />
            @break
        @case('arrow-right')
            <path d="M5 12h14M13 6l6 6-6 6" />
            @break
        @case('arrow-left')
            <path d="M19 12H5M11 6l-6 6 6 6" />
            @break
        @case('camera')
            <path d="M4 8h3l1.5-2h7L17 8h3a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1Z" />
            <circle cx="12" cy="13.5" r="3.5" />
            @break
        @case('shield')
            <path d="M12 3 5 6v5c0 4.6 3 8.4 7 10 4-1.6 7-5.4 7-10V6l-7-3Z" />
            <path d="m9 12 2 2 4-4" />
            @break
        @case('star')
            <path fill="currentColor" stroke="none" d="m12 2.6 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9L12 2.6Z" />
            @break
        @case('tag')
            <path d="M3.5 12.2 11 4.7h5.2a1 1 0 0 1 1 1V11l-7.5 7.5a1.5 1.5 0 0 1-2.1 0l-4.1-4.2a1.5 1.5 0 0 1 0-2.1Z" />
            <circle cx="15" cy="9" r="1.3" fill="currentColor" stroke="none" />
            @break
        @case('check')
            <path d="m5 12.5 4.5 4.5L19 7.5" />
            @break
        @case('check-circle')
            <circle cx="12" cy="12" r="9" />
            <path d="m8.5 12.2 2.4 2.4 4.6-4.8" />
            @break
        @case('alert')
            <path d="M12 4 3 20h18L12 4Z" />
            <path d="M12 10v4.5M12 17.3v.2" />
            @break
        @case('info')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v5M12 7.8v.2" />
            @break
        @case('trash')
            <path d="M4 7h16M9 7V4.5h6V7M6.5 7l.8 12.5h9.4L17.5 7M10 11v5M14 11v5" />
            @break
        @case('edit')
            <path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3Z" />
            <path d="m14 7 3 3" />
            @break
        @case('eye')
            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" />
            <circle cx="12" cy="12" r="3" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3.5 2" />
            @break
        @case('truck')
            <path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z" />
            <circle cx="7" cy="18" r="1.6" />
            <circle cx="17.5" cy="18" r="1.6" />
            @break
        @case('phone')
            <path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4.5 5.7a2 2 0 0 1 2-2.2Z" />
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="3" />
            <path d="m4 8 8 5 8-5" />
            @break
        @case('lock')
            <rect x="5" y="10.5" width="14" height="10" rx="2.5" />
            <path d="M8 10.5V8a4 4 0 0 1 8 0v2.5M12 14.5v2.5" />
            @break
        @case('settings')
            <circle cx="12" cy="12" r="3" />
            <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3h.1a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9v.1a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z" />
            @break
        @case('logout')
            <path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4M15 8l4 4-4 4M19 12H9" />
            @break
        @case('grid')
            <rect x="4" y="4" width="6.5" height="6.5" rx="1.5" />
            <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5" />
            <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5" />
            <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5" />
            @break
        @case('list')
            <path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01" />
            @break
        @case('folder')
            <path d="M3 7a2 2 0 0 1 2-2h4l2 2.5h8a2 2 0 0 1 2 2V18a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z" />
            @break
        @case('flag')
            <path d="M5 21V4M5 4h11l-2 4 2 4H5" />
            @break
        @case('chat')
            <path d="M4 5h16v11H9l-5 4V5Z" />
            <path d="M8 9h8M8 12.5h5" />
            @break
        @case('badge-check')
            <path d="m12 2.8 2.2 1.7 2.8-.2.8 2.7 2.4 1.5-1 2.6 1 2.6-2.4 1.5-.8 2.7-2.8-.2L12 21.2l-2.2-1.5-2.8.2-.8-2.7L3.8 15.7l1-2.6-1-2.6 2.4-1.5.8-2.7 2.8.2L12 2.8Z" />
            <path d="m8.8 12 2.2 2.2 4.2-4.4" />
            @break
        @case('sparkles')
            <path d="m12 3 1.8 4.7L18.5 9.5l-4.7 1.8L12 16l-1.8-4.7L5.5 9.5l4.7-1.8L12 3ZM19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15ZM5 14l.7 1.8L7.5 16.5l-1.8.7L5 19l-.7-1.8L2.5 16.5l1.8-.7L5 14Z" />
            @break
        @case('image')
            <rect x="3" y="4.5" width="18" height="15" rx="3" />
            <circle cx="8.5" cy="10" r="1.5" />
            <path d="m4 17 5-4.5 3.5 3 2.5-2 5 4" />
            @break
        @case('upload')
            <path d="M12 16V4M7.5 8.5 12 4l4.5 4.5M4 16v2.5A1.5 1.5 0 0 0 5.5 20h13a1.5 1.5 0 0 0 1.5-1.5V16" />
            @break
        @case('gift')
            <rect x="3.5" y="8" width="17" height="4" rx="1" />
            <path d="M5 12v7a1.5 1.5 0 0 0 1.5 1.5h11A1.5 1.5 0 0 0 19 19v-7M12 8v12.5M12 8C10 8 7.5 7.5 7.5 5.5A2 2 0 0 1 11.5 5.5C11.9 6.5 12 8 12 8ZM12 8c2 0 4.5-.5 4.5-2.5a2 2 0 0 0-4 0C12.1 6.5 12 8 12 8Z" />
            @break
        @case('wallet')
            <path d="M4 7.5A2.5 2.5 0 0 1 6.5 5H18a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6.5A2.5 2.5 0 0 1 4 16.5v-9Z" />
            <path d="M4 8h13M16 12.5h4" />
            @break
        @case('home')
            <path d="m3 11 9-7.5L21 11M5.5 9.5V20h13V9.5M10 20v-5h4v5" />
            @break
        @case('filter')
            <path d="M4 6h16M7 12h10M10 18h4" />
            @break
        @case('external-link')
            <path d="M14 4h6v6M20 4l-9 9M18 14v4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4" />
            @break
        @case('ban')
            <circle cx="12" cy="12" r="9" />
            <path d="m5.6 5.6 12.8 12.8" />
            @break
        @case('unlock')
            <rect x="5" y="10.5" width="14" height="10" rx="2.5" />
            <path d="M8 10.5V8a4 4 0 0 1 7.6-1.8" />
            @break
        @case('bar-chart')
            <path d="M4 20V10M10 20V4M16 20v-7M22 20H2" />
            @break
        @case('store')
            <path d="M4 9.5 5.5 4h13L20 9.5M4 9.5a2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 5 0M5 12v8h14v-8M9.5 20v-5h5v5" />
            @break
        @case('car')
            <path d="M5 16v-4l2-5h10l2 5v4M3.5 16h17M6.5 16v2.5H9V16M15 16v2.5h2.5V16M7.5 11.5h9" />
            <circle cx="7.5" cy="13.5" r=".6" fill="currentColor" stroke="none" />
            <circle cx="16.5" cy="13.5" r=".6" fill="currentColor" stroke="none" />
            @break
        @case('device')
            <rect x="6.5" y="2.5" width="11" height="19" rx="3" />
            <path d="M10.5 5.5h3M11 18.5h2" />
            @break
        @case('sofa')
            <path d="M5 11V8.5A2.5 2.5 0 0 1 7.5 6h9A2.5 2.5 0 0 1 19 8.5V11M4 12.5a2 2 0 0 1 4 0V15h8v-2.5a2 2 0 0 1 4 0V18H4v-5.5ZM6 18v2M18 18v2" />
            @break
        @case('shirt')
            <path d="m8.5 4-4 2.5 2 4L9 9.5V20h6V9.5l2.5 1 2-4-4-2.5a3.5 3.5 0 0 1-7 0Z" />
            @break
        @case('bike')
            <circle cx="6" cy="16.5" r="3.5" />
            <circle cx="18" cy="16.5" r="3.5" />
            <path d="M6 16.5 9.5 9h4.5l4 7.5M9.5 9 12 16.5M13 9l-1-3h-2.5M17 9h2.5" />
            @break
        @case('baby')
            <path d="M4 15h16l-1.5 4.5h-13L4 15ZM6.5 15v-3a5.5 5.5 0 0 1 11 0v3M8 19.5V21M16 19.5V21M9.5 5.5 8 3M14.5 5.5 16 3" />
            <circle cx="9.5" cy="11" r=".7" fill="currentColor" stroke="none" />
            <circle cx="14.5" cy="11" r=".7" fill="currentColor" stroke="none" />
            @break
        @case('book')
            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H12v16H6.5A2.5 2.5 0 0 0 4 21.5v-16ZM20 5.5A2.5 2.5 0 0 0 17.5 3H12v16h5.5a2.5 2.5 0 0 1 2.5 2.5v-16Z" />
            @break
        @case('gem')
            <path d="M6 4h12l3 5.5L12 21 3 9.5 6 4ZM3 9.5h18M9.5 4 8 9.5 12 21l4-11.5L14.5 4" />
            @break
        @case('briefcase')
            <rect x="3" y="7.5" width="18" height="12.5" rx="2.5" />
            <path d="M8.5 7.5V6a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v1.5M3 12.5h18M12 12.5v2.5" />
            @break
        @case('building')
            <rect x="5" y="3" width="14" height="18" rx="2" />
            <path d="M9 7h1M14 7h1M9 11h1M14 11h1M9 15h1M14 15h1M10.5 21v-3h3v3" />
            @break
        @case('paw')
            <circle cx="7" cy="9" r="1.8" />
            <circle cx="12" cy="6.5" r="1.8" />
            <circle cx="17" cy="9" r="1.8" />
            <circle cx="19" cy="13.5" r="1.6" />
            <path d="M7.5 17.5c0-2.2 2-4.5 4.5-4.5s4.5 2.3 4.5 4.5c0 1.8-1.4 2.8-2.8 2.4-1.1-.3-2.3-.3-3.4 0-1.4.4-2.8-.6-2.8-2.4Z" />
            @break
        @default
            <circle cx="12" cy="12" r="9" />
            <path d="M12 8v4l3 2" />
    @endswitch
</svg>
