@props(['step' => 1, 'class' => 'w-14 h-14'])

@php
    $uid = 'proc_' . $step . '_' . \Illuminate\Support\Str::random(6);
    $animClass = in_array((int)$step, [2, 4]) ? 'animate-clay-float' : 'animate-clay-bob';
@endphp

<div {{ $attributes->merge(['class' => "inline-flex items-center justify-center select-none pointer-events-none $animClass $class"]) }} aria-hidden="true">
    <svg viewBox="0 0 80 80" class="w-full h-full overflow-visible drop-shadow-[0_8px_14px_rgba(43,116,174,0.24)]">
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
        </defs>

        <!-- Floor Shadow -->
        <ellipse cx="40" cy="72" rx="22" ry="4.5" fill="#2b74ae" opacity="0.2"/>

        @if((int)$step === 1)
            <!-- Step 1: Clay Heart & Hand Selecting Emotion -->
            <rect x="14" y="14" width="52" height="50" rx="20" fill="url(#{{ $uid }}_white)"/>
            <ellipse cx="30" cy="22" rx="10" ry="3.5" fill="#ffffff" opacity="0.7"/>
            <path d="M40 53 C40 53 23 41 23 31 C23 25.5 27.5 22 32.5 22 C36 22 38.5 24 40 26.5 C41.5 24 44 22 47.5 22 C52.5 22 57 25.5 57 31 C57 41 40 53 40 53 Z" fill="url(#{{ $uid }}_coral)"/>
            <ellipse cx="32" cy="29" rx="3.5" ry="2" fill="#ffffff" opacity="0.55" transform="rotate(-25 32 29)"/>
        @elseif((int)$step === 2)
            <!-- Step 2: 3D Clay Target & Context Lock Orb -->
            <circle cx="40" cy="39" r="25" fill="url(#{{ $uid }}_sky)"/>
            <circle cx="40" cy="39" r="16" fill="url(#{{ $uid }}_white)"/>
            <circle cx="40" cy="39" r="8" fill="url(#{{ $uid }}_coral)"/>
            <ellipse cx="30" cy="24" rx="7" ry="3" fill="#ffffff" opacity="0.55" transform="rotate(-25 30 24)"/>
            <!-- Small Floating Pin -->
            <circle cx="57" cy="20" r="6" fill="url(#{{ $uid }}_gold)"/>
            <ellipse cx="55" cy="18" rx="2" ry="1.2" fill="#ffffff" opacity="0.7"/>
        @elseif((int)$step === 3)
            <!-- Step 3: Clay AI + Expert Orb -->
            <rect x="16" y="18" width="48" height="44" rx="20" fill="url(#{{ $uid }}_sky)"/>
            <ellipse cx="30" cy="25" rx="9" ry="3.5" fill="#ffffff" opacity="0.45" transform="rotate(-15 30 25)"/>
            <rect x="23" y="28" width="34" height="22" rx="11" fill="url(#{{ $uid }}_navy)"/>
            <circle cx="33" cy="39" r="3" fill="#a8d8fb"/>
            <circle cx="47" cy="39" r="3" fill="#a8d8fb"/>
            <path d="M40 18 L40 11" stroke="url(#{{ $uid }}_navy)" stroke-width="4" stroke-linecap="round"/>
            <circle cx="40" cy="9" r="4.5" fill="url(#{{ $uid }}_gold)"/>
        @else
            <!-- Step 4: Growth & Reflection Summary Tablet -->
            <rect x="18" y="15" width="44" height="50" rx="15" fill="url(#{{ $uid }}_white)"/>
            <ellipse cx="32" cy="22" rx="8" ry="3" fill="#ffffff" opacity="0.75"/>
            <rect x="27" y="26" width="26" height="5" rx="2.5" fill="url(#{{ $uid }}_sky)"/>
            <rect x="27" y="36" width="20" height="5" rx="2.5" fill="url(#{{ $uid }}_sky)" opacity="0.7"/>
            <!-- Check / Growth Sprout Badge -->
            <circle cx="54" cy="52" r="12" fill="url(#{{ $uid }}_mint)"/>
            <path d="M49 52 L52.5 55.5 L59.5 48.5" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
        @endif
    </svg>
</div>
