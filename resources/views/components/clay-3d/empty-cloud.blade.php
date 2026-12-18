@props(['class' => 'w-24 h-24 mx-auto'])

@php
    $uid = 'empty_' . \Illuminate\Support\Str::random(6);
@endphp

<div {{ $attributes->merge(['class' => "relative select-none pointer-events-none animate-clay-float $class"]) }} aria-hidden="true">
    <svg viewBox="0 0 120 100" class="w-full h-full overflow-visible drop-shadow-[0_12px_20px_rgba(43,116,174,0.2)]">
        <defs>
            <radialGradient id="{{ $uid }}_white" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#ffffff"/>
                <stop offset="60%" stop-color="#ecf5fc"/>
                <stop offset="100%" stop-color="#c2dcf2"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_sky" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#b5e0ff"/>
                <stop offset="55%" stop-color="#4e99d6"/>
                <stop offset="100%" stop-color="#205b8c"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_gold" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#fef9c3"/>
                <stop offset="55%" stop-color="#facc15"/>
                <stop offset="100%" stop-color="#ca8a04"/>
            </radialGradient>
        </defs>

        <ellipse cx="60" cy="88" rx="34" ry="6" fill="#2b74ae" opacity="0.18"/>

        <!-- Soft Cloud -->
        <path d="M32 68 C20 68 14 58 18 47 C21 38 30 34 39 36 C45 23 62 20 74 29 C86 26 100 35 100 49 C100 61 90 68 78 68 Z" fill="url(#{{ $uid }}_white)"/>
        <ellipse cx="52" cy="32" rx="14" ry="5" fill="#ffffff" opacity="0.75" transform="rotate(-14 52 32)"/>

        <!-- Gentle Eyes on Cloud -->
        <circle cx="50" cy="50" r="2.8" fill="#182433"/>
        <circle cx="68" cy="50" r="2.8" fill="#182433"/>
        <path d="M55 57 Q59 60 63 57" fill="none" stroke="#182433" stroke-width="2.4" stroke-linecap="round"/>

        <!-- Floating Magnifier / Star -->
        <g class="animate-clay-bob" style="animation-delay: 0.4s;">
            <circle cx="94" cy="24" r="8" fill="url(#{{ $uid }}_gold)"/>
            <circle cx="24" cy="26" r="5" fill="url(#{{ $uid }}_sky)"/>
        </g>
    </svg>
</div>
