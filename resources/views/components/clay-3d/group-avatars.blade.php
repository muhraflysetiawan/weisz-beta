@props(['class' => 'w-full max-w-[320px] mx-auto'])

@php
    $uid = 'grp_' . \Illuminate\Support\Str::random(6);
@endphp

<div {{ $attributes->merge(['class' => "relative select-none pointer-events-none $class"]) }} aria-hidden="true">
    <svg viewBox="0 0 340 210" class="w-full h-auto overflow-visible drop-shadow-[0_14px_24px_rgba(43,116,174,0.2)]">
        <defs>
            <radialGradient id="{{ $uid }}_sky" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#a8d8fb"/>
                <stop offset="55%" stop-color="#4e99d6"/>
                <stop offset="100%" stop-color="#225e90"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_white" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#ffffff"/>
                <stop offset="60%" stop-color="#eef6fd"/>
                <stop offset="100%" stop-color="#c3def5"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_mint" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#d1fae5"/>
                <stop offset="55%" stop-color="#34d399"/>
                <stop offset="100%" stop-color="#059669"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_gold" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#fef9c3"/>
                <stop offset="55%" stop-color="#facc15"/>
                <stop offset="100%" stop-color="#ca8a04"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_coral" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#ffd1dc"/>
                <stop offset="55%" stop-color="#fb7185"/>
                <stop offset="100%" stop-color="#be123c"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_shadow" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#2b74ae" stop-opacity="0.22"/>
                <stop offset="100%" stop-color="#2b74ae" stop-opacity="0"/>
            </radialGradient>
        </defs>

        <!-- Floor Shadows -->
        <ellipse cx="78" cy="186" rx="44" ry="10" fill="url(#{{ $uid }}_shadow)"/>
        <ellipse cx="170" cy="192" rx="54" ry="11" fill="url(#{{ $uid }}_shadow)"/>
        <ellipse cx="262" cy="186" rx="44" ry="10" fill="url(#{{ $uid }}_shadow)"/>

        <!-- Left Clay Avatar (Psychologist 1) -->
        <g class="animate-clay-bob" style="animation-delay: 0s;">
            <rect x="44" y="114" width="68" height="62" rx="30" fill="url(#{{ $uid }}_mint)"/>
            <ellipse cx="64" cy="126" rx="12" ry="5" fill="#ffffff" opacity="0.4" transform="rotate(-14 64 126)"/>
            <circle cx="78" cy="84" r="30" fill="url(#{{ $uid }}_white)"/>
            <ellipse cx="68" cy="70" rx="10" ry="5" fill="#ffffff" opacity="0.7" transform="rotate(-22 68 70)"/>
            <circle cx="69" cy="82" r="2.8" fill="#182433"/>
            <circle cx="87" cy="82" r="2.8" fill="#182433"/>
            <path d="M72 91 Q78 96 84 91" fill="none" stroke="#182433" stroke-width="2.6" stroke-linecap="round"/>
            <!-- Verified Badge -->
            <circle cx="102" cy="60" r="10" fill="url(#{{ $uid }}_sky)"/>
            <path d="M98 60 L101 63 L106 57" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        </g>

        <!-- Right Clay Avatar (Psychologist 2) -->
        <g class="animate-clay-bob" style="animation-delay: 0.6s;">
            <rect x="228" y="114" width="68" height="62" rx="30" fill="url(#{{ $uid }}_coral)"/>
            <ellipse cx="248" cy="126" rx="12" ry="5" fill="#ffffff" opacity="0.4" transform="rotate(-14 248 126)"/>
            <circle cx="262" cy="84" r="30" fill="url(#{{ $uid }}_white)"/>
            <ellipse cx="252" cy="70" rx="10" ry="5" fill="#ffffff" opacity="0.7" transform="rotate(-22 252 70)"/>
            <circle cx="253" cy="82" r="2.8" fill="#182433"/>
            <circle cx="271" cy="82" r="2.8" fill="#182433"/>
            <path d="M256 91 Q262 96 268 91" fill="none" stroke="#182433" stroke-width="2.6" stroke-linecap="round"/>
            <!-- Star Badge -->
            <circle cx="286" cy="60" r="10" fill="url(#{{ $uid }}_gold)"/>
            <circle cx="286" cy="60" r="3.5" fill="#ffffff"/>
        </g>

        <!-- Center Prominent Clay Avatar (Lead Counselor) -->
        <g class="animate-clay-float" style="animation-delay: 0.25s;">
            <rect x="130" y="106" width="80" height="74" rx="36" fill="url(#{{ $uid }}_sky)"/>
            <ellipse cx="154" cy="120" rx="15" ry="6" fill="#ffffff" opacity="0.42" transform="rotate(-14 154 120)"/>
            <circle cx="170" cy="72" r="35" fill="url(#{{ $uid }}_white)"/>
            <ellipse cx="157" cy="55" rx="12" ry="6" fill="#ffffff" opacity="0.75" transform="rotate(-22 157 55)"/>
            <!-- Glasses / Professional Accent -->
            <circle cx="158" cy="70" r="7.5" fill="none" stroke="#2b74ae" stroke-width="2.4"/>
            <circle cx="182" cy="70" r="7.5" fill="none" stroke="#2b74ae" stroke-width="2.4"/>
            <line x1="165.5" y1="70" x2="174.5" y2="70" stroke="#2b74ae" stroke-width="2.4"/>
            <circle cx="158" cy="70" r="2.5" fill="#182433"/>
            <circle cx="182" cy="70" r="2.5" fill="#182433"/>
            <path d="M163 83 Q170 89 177 83" fill="none" stroke="#182433" stroke-width="2.8" stroke-linecap="round"/>
            <!-- Stethoscope / Heart Emblem -->
            <circle cx="170" cy="144" r="12" fill="url(#{{ $uid }}_white)"/>
            <path d="M170 150 C170 150 163 145 163 141 C163 139 164.5 137.5 166.5 137.5 C168 137.5 169 138.5 170 139.5 C171 138.5 172 137.5 173.5 137.5 C175.5 137.5 177 139 177 141 C177 145 170 150 170 150 Z" fill="url(#{{ $uid }}_coral)"/>
        </g>
    </svg>
</div>
