@props(['class' => 'w-12 h-12'])

@php
    $uid = 'bot_' . \Illuminate\Support\Str::random(6);
@endphp

<div {{ $attributes->merge(['class' => "inline-flex items-center justify-center select-none pointer-events-none animate-clay-bob $class"]) }} aria-hidden="true">
    <svg viewBox="0 0 80 80" class="w-full h-full overflow-visible drop-shadow-[0_10px_16px_rgba(43,116,174,0.26)]">
        <defs>
            <radialGradient id="{{ $uid }}_sky" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#b5e0ff"/>
                <stop offset="55%" stop-color="#4e99d6"/>
                <stop offset="100%" stop-color="#205b8c"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_white" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#ffffff"/>
                <stop offset="60%" stop-color="#ecf5fc"/>
                <stop offset="100%" stop-color="#c2dcf2"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_navy" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#486382"/>
                <stop offset="60%" stop-color="#223449"/>
                <stop offset="100%" stop-color="#121d2b"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_gold" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#fef9c3"/>
                <stop offset="55%" stop-color="#facc15"/>
                <stop offset="100%" stop-color="#ca8a04"/>
            </radialGradient>
        </defs>

        <!-- Floor Shadow -->
        <ellipse cx="40" cy="73" rx="20" ry="4" fill="#2b74ae" opacity="0.22"/>

        <!-- Antenna -->
        <path d="M40 20 L40 12" stroke="url(#{{ $uid }}_navy)" stroke-width="4" stroke-linecap="round"/>
        <circle cx="40" cy="10" r="4.5" fill="url(#{{ $uid }}_gold)"/>

        <!-- Ears -->
        <rect x="9" y="34" width="8" height="16" rx="4" fill="url(#{{ $uid }}_sky)"/>
        <rect x="63" y="34" width="8" height="16" rx="4" fill="url(#{{ $uid }}_sky)"/>

        <!-- Head -->
        <rect x="14" y="20" width="52" height="44" rx="22" fill="url(#{{ $uid }}_white)"/>
        <ellipse cx="29" cy="27" rx="10" ry="3.5" fill="#ffffff" opacity="0.75" transform="rotate(-12 29 27)"/>

        <!-- Screen -->
        <rect x="21" y="29" width="38" height="25" rx="12" fill="url(#{{ $uid }}_navy)"/>
        <path d="M29 41 Q33 37 37 41" fill="none" stroke="#8dc5f2" stroke-width="3" stroke-linecap="round"/>
        <path d="M43 41 Q47 37 51 41" fill="none" stroke="#8dc5f2" stroke-width="3" stroke-linecap="round"/>
        <path d="M36 47 Q40 50 44 47" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round"/>
    </svg>
</div>
