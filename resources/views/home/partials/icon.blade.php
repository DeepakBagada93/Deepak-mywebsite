@php
    $name = $name ?? 'check';
@endphp
<svg class="sn-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('plug')
            <path d="M12 22v-5"/>
            <path d="M9 8V2"/>
            <path d="M15 8V2"/>
            <path d="M18 8v3a6 6 0 0 1-12 0V8Z"/>
            @break
        @case('cube')
            <path d="m21 8-9-5-9 5 9 5 9-5Z"/>
            <path d="m3 8 9 5 9-5"/>
            <path d="M3 8v8l9 5 9-5V8"/>
            <path d="M12 13v8"/>
            @break
        @case('layers')
            <path d="m12 2 9 5-9 5-9-5 9-5Z"/>
            <path d="m3 12 9 5 9-5"/>
            <path d="m3 17 9 5 9-5"/>
            @break
        @case('shield')
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
            <path d="m9 12 2 2 4-4"/>
            @break
        @case('backup')
            <path d="M3 12a9 9 0 0 1 15-6.7L21 8"/>
            <path d="M21 3v5h-5"/>
            <path d="M21 12a9 9 0 0 1-15 6.7L3 16"/>
            <path d="M3 21v-5h5"/>
            <path d="m9 12 2 2 4-4"/>
            @break
        @case('ledger')
            <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/>
            <path d="M8 7h8"/>
            <path d="M8 11h8"/>
            <path d="M8 15h5"/>
            @break
        @case('globe')
            <circle cx="12" cy="12" r="10"/>
            <path d="M2 12h20"/>
            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10Z"/>
            @break
        @case('bot')
            <rect width="18" height="12" x="3" y="8" rx="2"/>
            <path d="M12 8V4H8"/>
            <path d="M2 14h2"/>
            <path d="M20 14h2"/>
            <path d="M9 13v2"/>
            <path d="M15 13v2"/>
            @break
        @case('database')
            <ellipse cx="12" cy="5" rx="9" ry="3"/>
            <path d="M3 5v14c0 1.7 4 3 9 3s9-1.3 9-3V5"/>
            <path d="M3 12c0 1.7 4 3 9 3s9-1.3 9-3"/>
            @break
        @case('bucket')
            <path d="M4 20 2 7h20l-2 13Z"/>
            <path d="M2 7h20"/>
            <path d="M9 11v4"/>
            <path d="M15 11v4"/>
            <path d="M6 4h12"/>
            @break
        @case('queue')
            <rect width="16" height="6" x="4" y="3" rx="2"/>
            <rect width="16" height="6" x="4" y="15" rx="2"/>
            <path d="M8 9v6"/>
            <path d="M16 9v6"/>
            @break
        @case('settings')
            <path d="M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z"/>
            <path d="M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
            <path d="M12 2v2"/>
            <path d="M12 20v2"/>
            <path d="m4.9 4.9 1.4 1.4"/>
            <path d="m17.7 17.7 1.4 1.4"/>
            <path d="M2 12h2"/>
            <path d="M20 12h2"/>
            @break
        @case('sparkles')
            <path d="m12 3-1.9 5.1L5 10l5.1 1.9L12 17l1.9-5.1L19 10l-5.1-1.9L12 3Z"/>
            <path d="M5 3v4"/>
            <path d="M3 5h4"/>
            <path d="M19 17v4"/>
            <path d="M17 19h4"/>
            @break
        @case('check')
            <path d="m5 12 4.5 4.5L19 7"/>
            @break
        @case('arrow')
            <path d="M5 12h14"/>
            <path d="m13 6 6 6-6 6"/>
            @break
        @case('copy')
            <rect width="14" height="14" x="8" y="8" rx="2"/>
            <path d="M4 16a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2"/>
            @break
    @endswitch
</svg>
