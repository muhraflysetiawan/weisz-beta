@props(['class' => 'w-full max-w-[280px] mx-auto'])

@php
    $uid = 'faq_' . \Illuminate\Support\Str::random(6);
@endphp

<div {{ $attributes->merge(['class' => "relative select-none pointer-events-none $class"]) }} aria-hidden="true">
    <div class="animate-clay-float">
        <svg viewBox="0 0 300 280" class="w-full h-auto overflow-visible drop-shadow-[0_16px_26px_rgba(43,116,174,0.22)]">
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
                <radialGradient id="{{ $uid }}_shadow" cx="50%" cy="50%" r="50%">
                    <stop offset="0%" stop-color="#2b74ae" stop-opacity="0.24"/>
                    <stop offset="100%" stop-color="#2b74ae" stop-opacity="0"/>
                </radialGradient>
            </defs>

            <!-- Floor Shadow -->
            <ellipse cx="150" cy="256" rx="88" ry="15" fill="url(#{{ $uid }}_shadow)"/>

            <!-- Giant 3D Clay Question Mark Base -->
            <g>
                <path d="M126 112 C126 84 186 80 188 118 C190 144 150 150 150 178" fill="none" stroke="url(#{{ $uid }}_sky)" stroke-width="34" stroke-linecap="round"/>
                <!-- Specular highlight on Question Mark Curve -->
                <path d="M133 102 C142 90 166 89 175 103" fill="none" stroke="#ffffff" stroke-width="6" stroke-linecap="round" opacity="0.45"/>
                <!-- Question Mark Dot -->
                <circle cx="150" cy="226" r="20" fill="url(#{{ $uid }}_sky)"/>
                <ellipse cx="143" cy="218" rx="6" ry="3.5" fill="#ffffff" opacity="0.5" transform="rotate(-25 143 218)"/>
            </g>

            <!-- Thinking Character Seated Above Curve -->
            <g>
                <!-- Legs hanging playfully -->
                <path d="M138 118 L130 136" stroke="url(#{{ $uid }}_navy)" stroke-width="14" stroke-linecap="round"/>
                <path d="M168 116 L176 134" stroke="url(#{{ $uid }}_navy)" stroke-width="14" stroke-linecap="round"/>

                <!-- Torso -->
                <rect x="128" y="76" width="52" height="48" rx="22" fill="url(#{{ $uid }}_white)"/>
                <ellipse cx="144" cy="86" rx="10" ry="4" fill="#ffffff" opacity="0.75"/>

                <!-- Head -->
                <circle cx="154" cy="54" r="28" fill="url(#{{ $uid }}_white)"/>
                <ellipse cx="143" cy="40" rx="10" ry="4.5" fill="#ffffff" opacity="0.75" transform="rotate(-20 143 40)"/>
                <circle cx="146" cy="54" r="3" fill="#182433"/>
                <circle cx="163" cy="54" r="3" fill="#182433"/>
                <path d="M150 64 Q155 67 160 64" fill="none" stroke="#182433" stroke-width="2.6" stroke-linecap="round"/>

                <!-- Thinking Hand on Chin -->
                <path d="M174 96 C188 86 184 70 168 66" fill="none" stroke="url(#{{ $uid }}_sky)" stroke-width="13" stroke-linecap="round"/>
            </g>

            <!-- Bouncing Idea Lightbulb (Top Right) -->
            <g class="animate-clay-bob" style="animation-delay: 0.3s;">
                <circle cx="234" cy="70" r="22" fill="url(#{{ $uid }}_gold)"/>
                <ellipse cx="226" cy="59" rx="7" ry="4" fill="#ffffff" opacity="0.6" transform="rotate(-25 226 59)"/>
                <rect x="225" y="90" width="18" height="10" rx="5" fill="url(#{{ $uid }}_navy)"/>
                <!-- Light rays -->
                <line x1="234" y1="38" x2="234" y2="30" stroke="#facc15" stroke-width="4" stroke-linecap="round"/>
                <line x1="262" y1="54" x2="269" y2="49" stroke="#facc15" stroke-width="4" stroke-linecap="round"/>
                <line x1="264" y1="78" x2="272" y2="80" stroke="#facc15" stroke-width="4" stroke-linecap="round"/>
            </g>
        </svg>
    </div>
</div>
