@props(['class' => 'w-full max-w-[340px] mx-auto'])

@php
    $uid = 'about_' . \Illuminate\Support\Str::random(6);
@endphp

<div {{ $attributes->merge(['class' => "relative select-none pointer-events-none $class"]) }} aria-hidden="true">
    <div class="animate-clay-float">
        <svg viewBox="0 0 360 280" class="w-full h-auto overflow-visible drop-shadow-[0_16px_26px_rgba(43,116,174,0.2)]">
            <defs>
                <radialGradient id="{{ $uid }}_white" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#ffffff"/>
                    <stop offset="60%" stop-color="#eef6fd"/>
                    <stop offset="100%" stop-color="#c3def5"/>
                </radialGradient>
                <radialGradient id="{{ $uid }}_sky" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#a8d8fb"/>
                    <stop offset="55%" stop-color="#4e99d6"/>
                    <stop offset="100%" stop-color="#225e90"/>
                </radialGradient>
                <radialGradient id="{{ $uid }}_teal" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#99f6e4"/>
                    <stop offset="55%" stop-color="#2dd4bf"/>
                    <stop offset="100%" stop-color="#0f766e"/>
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
                <radialGradient id="{{ $uid }}_shadow" cx="50%" cy="50%" r="50%">
                    <stop offset="0%" stop-color="#2b74ae" stop-opacity="0.24"/>
                    <stop offset="100%" stop-color="#2b74ae" stop-opacity="0"/>
                </radialGradient>
            </defs>

            <!-- Ground Shadows -->
            <ellipse cx="118" cy="248" rx="64" ry="13" fill="url(#{{ $uid }}_shadow)"/>
            <ellipse cx="244" cy="248" rx="64" ry="13" fill="url(#{{ $uid }}_shadow)"/>

            <!-- Character 1 (User / Storyteller - Left) -->
            <g class="animate-clay-bob" style="animation-delay: 0s;">
                <!-- Body -->
                <rect x="76" y="142" width="84" height="84" rx="40" fill="url(#{{ $uid }}_white)"/>
                <ellipse cx="102" cy="158" rx="16" ry="7" fill="#ffffff" opacity="0.75" transform="rotate(-14 102 158)"/>
                <!-- Warm Arm Reaching -->
                <path d="M148 178 C164 172 170 162 164 152" fill="none" stroke="url(#{{ $uid }}_white)" stroke-width="18" stroke-linecap="round"/>
                <!-- Head -->
                <circle cx="118" cy="108" r="38" fill="url(#{{ $uid }}_sky)"/>
                <ellipse cx="104" cy="89" rx="14" ry="7" fill="#ffffff" opacity="0.48" transform="rotate(-22 104 89)"/>
                <!-- Calm Expression -->
                <circle cx="108" cy="106" r="3.5" fill="#182433"/>
                <circle cx="128" cy="106" r="3.5" fill="#182433"/>
                <path d="M112 117 Q118 123 124 117" fill="none" stroke="#182433" stroke-width="3.2" stroke-linecap="round"/>
                <ellipse cx="101" cy="114" rx="4.5" ry="2.5" fill="#fb7185" opacity="0.45"/>
                <ellipse cx="135" cy="114" rx="4.5" ry="2.5" fill="#fb7185" opacity="0.45"/>
            </g>

            <!-- Character 2 (WeisZ Empathetic Companion - Right) -->
            <g class="animate-clay-bob" style="animation-delay: 0.5s;">
                <!-- Body -->
                <rect x="202" y="138" width="84" height="88" rx="40" fill="url(#{{ $uid }}_sky)"/>
                <ellipse cx="226" cy="154" rx="16" ry="7" fill="#ffffff" opacity="0.38" transform="rotate(-14 226 154)"/>
                <!-- Listening Arm -->
                <path d="M214 176 C196 170 190 162 196 152" fill="none" stroke="url(#{{ $uid }}_sky)" stroke-width="18" stroke-linecap="round"/>
                <!-- Head -->
                <rect x="200" y="68" width="88" height="74" rx="36" fill="url(#{{ $uid }}_white)"/>
                <ellipse cx="224" cy="82" rx="18" ry="7" fill="#ffffff" opacity="0.7" transform="rotate(-12 224 82)"/>
                <rect x="212" y="84" width="64" height="42" rx="20" fill="url(#{{ $uid }}_navy)"/>
                <path d="M227 104 Q233 98 239 104" fill="none" stroke="#8dc5f2" stroke-width="3.8" stroke-linecap="round"/>
                <path d="M249 104 Q255 98 261 104" fill="none" stroke="#8dc5f2" stroke-width="3.8" stroke-linecap="round"/>
                <path d="M236 113 Q244 120 252 113" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round"/>
            </g>

            <!-- Center Floating Empathy Heart & Speech Bubble -->
            <g class="animate-clay-bob" style="animation-delay: 0.25s;">
                <rect x="152" y="42" width="56" height="40" rx="18" fill="url(#{{ $uid }}_white)"/>
                <ellipse cx="170" cy="50" rx="12" ry="4" fill="#ffffff" opacity="0.75"/>
                <path d="M180 71 C180 71 168 62 168 55 C168 51 171 48 175 48 C177.5 48 179 49.5 180 51 C181 49.5 182.5 48 185 48 C189 48 192 51 192 55 C192 62 180 71 180 71 Z" fill="url(#{{ $uid }}_coral)"/>
            </g>

            <!-- Ambient Floating Calm Orbs -->
            <g class="animate-clay-bob" style="animation-delay: 1s;">
                <circle cx="52" cy="86" r="10" fill="url(#{{ $uid }}_teal)"/>
                <ellipse cx="49" cy="82" rx="3" ry="2" fill="#ffffff" opacity="0.55"/>
                <circle cx="312" cy="96" r="12" fill="url(#{{ $uid }}_coral)"/>
                <ellipse cx="308" cy="91" rx="4" ry="2.2" fill="#ffffff" opacity="0.55"/>
            </g>
        </svg>
    </div>
</div>
