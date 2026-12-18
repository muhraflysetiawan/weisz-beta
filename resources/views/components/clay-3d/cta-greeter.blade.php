@props(['class' => 'w-full max-w-[230px] mx-auto'])

@php
    $uid = 'cta_' . \Illuminate\Support\Str::random(6);
@endphp

<div {{ $attributes->merge(['class' => "relative select-none pointer-events-none animate-clay-bob $class"]) }} aria-hidden="true">
    <svg viewBox="0 0 260 230" class="w-full h-auto overflow-visible drop-shadow-[0_16px_26px_rgba(43,116,174,0.24)]">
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
            <radialGradient id="{{ $uid }}_coral" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#ffd1dc"/>
                <stop offset="55%" stop-color="#fb7185"/>
                <stop offset="100%" stop-color="#be123c"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_gold" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#fef9c3"/>
                <stop offset="55%" stop-color="#facc15"/>
                <stop offset="100%" stop-color="#ca8a04"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_mint" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#d1fae5"/>
                <stop offset="55%" stop-color="#34d399"/>
                <stop offset="100%" stop-color="#059669"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_navy" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#486382"/>
                <stop offset="60%" stop-color="#223449"/>
                <stop offset="100%" stop-color="#121d2b"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_shadow" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#2b74ae" stop-opacity="0.24"/>
                <stop offset="100%" stop-color="#2b74ae" stop-opacity="0"/>
            </radialGradient>
        </defs>

        <!-- Floor Shadow -->
        <ellipse cx="130" cy="212" rx="76" ry="13" fill="url(#{{ $uid }}_shadow)"/>

        <!-- Open Arms Celebration -->
        <path d="M84 134 C56 116 48 92 58 76" fill="none" stroke="url(#{{ $uid }}_sky)" stroke-width="20" stroke-linecap="round"/>
        <ellipse cx="58" cy="74" rx="10" ry="9" fill="url(#{{ $uid }}_white)"/>

        <path d="M176 134 C204 116 212 92 202 76" fill="none" stroke="url(#{{ $uid }}_sky)" stroke-width="20" stroke-linecap="round"/>
        <ellipse cx="202" cy="74" rx="10" ry="9" fill="url(#{{ $uid }}_white)"/>

        <!-- Legs -->
        <path d="M110 176 L106 196" fill="none" stroke="url(#{{ $uid }}_navy)" stroke-width="18" stroke-linecap="round"/>
        <path d="M150 176 L154 196" fill="none" stroke="url(#{{ $uid }}_navy)" stroke-width="18" stroke-linecap="round"/>
        <ellipse cx="102" cy="200" rx="14" ry="8" fill="url(#{{ $uid }}_white)"/>
        <ellipse cx="158" cy="200" rx="14" ry="8" fill="url(#{{ $uid }}_white)"/>

        <!-- Torso -->
        <rect x="82" y="108" width="96" height="76" rx="40" fill="url(#{{ $uid }}_sky)"/>
        <ellipse cx="110" cy="122" rx="18" ry="7" fill="#ffffff" opacity="0.35" transform="rotate(-14 110 122)"/>

        <!-- Heart Emblem -->
        <path d="M130 160 C130 160 114 149 114 139 C114 133.5 118.5 130 123 130 C126.5 130 128.5 132 130 134 C131.5 132 133.5 130 137 130 C141.5 130 146 133.5 146 139 C146 149 130 160 130 160 Z" fill="url(#{{ $uid }}_white)"/>

        <!-- Head -->
        <rect x="78" y="34" width="104" height="86" rx="43" fill="url(#{{ $uid }}_white)"/>
        <ellipse cx="108" cy="50" rx="22" ry="8" fill="#ffffff" opacity="0.72" transform="rotate(-12 108 50)"/>
        <rect x="93" y="54" width="74" height="46" rx="22" fill="url(#{{ $uid }}_navy)"/>
        <path d="M110 75 Q116 68 122 75" fill="none" stroke="#8dc5f2" stroke-width="4" stroke-linecap="round"/>
        <path d="M138 75 Q144 68 150 75" fill="none" stroke="#8dc5f2" stroke-width="4" stroke-linecap="round"/>
        <path d="M121 85 Q130 93 139 85" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round"/>

        <!-- Floating Celebration Confetti Clay Orbs -->
        <g class="animate-clay-float" style="animation-delay: 0.2s;">
            <circle cx="38" cy="44" r="8" fill="url(#{{ $uid }}_gold)"/>
            <circle cx="224" cy="46" r="9" fill="url(#{{ $uid }}_coral)"/>
            <circle cx="216" cy="146" r="7" fill="url(#{{ $uid }}_mint)"/>
            <circle cx="44" cy="146" r="6" fill="url(#{{ $uid }}_gold)"/>
        </g>
    </svg>
</div>
