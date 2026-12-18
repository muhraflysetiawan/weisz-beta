@props(['class' => 'w-20 h-20 mx-auto'])

@php
    $uid = 'auth_' . \Illuminate\Support\Str::random(6);
@endphp

<div {{ $attributes->merge(['class' => "relative select-none pointer-events-none animate-clay-bob $class"]) }} aria-hidden="true">
    <svg viewBox="0 0 110 100" class="w-full h-full overflow-visible drop-shadow-[0_12px_20px_rgba(43,116,174,0.24)]">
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
            <radialGradient id="{{ $uid }}_navy" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#486382"/>
                <stop offset="60%" stop-color="#223449"/>
                <stop offset="100%" stop-color="#121d2b"/>
            </radialGradient>
        </defs>

        <ellipse cx="55" cy="91" rx="30" ry="6" fill="#2b74ae" opacity="0.22"/>

        <!-- Rounded Shield / Companion Body -->
        <rect x="23" y="20" width="64" height="62" rx="28" fill="url(#{{ $uid }}_sky)"/>
        <ellipse cx="42" cy="30" rx="13" ry="5" fill="#ffffff" opacity="0.45" transform="rotate(-14 42 30)"/>

        <!-- Visor -->
        <rect x="33" y="34" width="44" height="28" rx="14" fill="url(#{{ $uid }}_navy)"/>
        <path d="M42 47 Q46 42 50 47" fill="none" stroke="#8dc5f2" stroke-width="3.2" stroke-linecap="round"/>
        <path d="M60 47 Q64 42 68 47" fill="none" stroke="#8dc5f2" stroke-width="3.2" stroke-linecap="round"/>
        <path d="M51 54 Q55 58 59 54" fill="none" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round"/>

        <!-- Floating Care Heart -->
        <g class="animate-clay-float" style="animation-delay: 0.3s;">
            <circle cx="84" cy="24" r="12" fill="url(#{{ $uid }}_white)"/>
            <path d="M84 30 C84 30 77 25 77 21 C77 18.5 79 17 81 17 C82.5 17 83.5 18 84 19 C84.5 18 85.5 17 87 17 C89 17 91 18.5 91 21 C91 25 84 30 84 30 Z" fill="url(#{{ $uid }}_coral)"/>
        </g>
    </svg>
</div>
