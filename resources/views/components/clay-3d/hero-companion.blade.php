@props(['class' => 'w-full max-w-[340px] mx-auto'])

@php
    $uid = 'hero_' . \Illuminate\Support\Str::random(6);
@endphp

<div {{ $attributes->merge(['class' => "relative select-none pointer-events-none $class"]) }} aria-hidden="true">
    <div class="animate-clay-float">
        <svg viewBox="0 0 360 320" class="w-full h-auto overflow-visible drop-shadow-[0_18px_28px_rgba(43,116,174,0.22)]">
            <defs>
                <!-- Soft Cloud Clay White -->
                <radialGradient id="{{ $uid }}_white" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#ffffff"/>
                    <stop offset="58%" stop-color="#eef6fd"/>
                    <stop offset="100%" stop-color="#c3def5"/>
                </radialGradient>
                <!-- Sky Blue Clay -->
                <radialGradient id="{{ $uid }}_sky" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#a8d8fb"/>
                    <stop offset="55%" stop-color="#4e99d6"/>
                    <stop offset="100%" stop-color="#225e90"/>
                </radialGradient>
                <!-- Deep Ocean Accent -->
                <radialGradient id="{{ $uid }}_navy" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#486382"/>
                    <stop offset="60%" stop-color="#223449"/>
                    <stop offset="100%" stop-color="#121d2b"/>
                </radialGradient>
                <!-- Warm Peach / Heart Accent -->
                <radialGradient id="{{ $uid }}_coral" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#ffd1dc"/>
                    <stop offset="55%" stop-color="#fb7185"/>
                    <stop offset="100%" stop-color="#be123c"/>
                </radialGradient>
                <!-- Sunny Gold Sparkle -->
                <radialGradient id="{{ $uid }}_gold" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#fef9c3"/>
                    <stop offset="55%" stop-color="#facc15"/>
                    <stop offset="100%" stop-color="#ca8a04"/>
                </radialGradient>
                <!-- Soft Mint Leaf -->
                <radialGradient id="{{ $uid }}_mint" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#d1fae5"/>
                    <stop offset="55%" stop-color="#34d399"/>
                    <stop offset="100%" stop-color="#059669"/>
                </radialGradient>
                <!-- Floor Shadow -->
                <radialGradient id="{{ $uid }}_shadow" cx="50%" cy="50%" r="50%">
                    <stop offset="0%" stop-color="#2b74ae" stop-opacity="0.25"/>
                    <stop offset="100%" stop-color="#2b74ae" stop-opacity="0"/>
                </radialGradient>
            </defs>

            <!-- Soft Ground Shadow -->
            <ellipse cx="180" cy="292" rx="112" ry="18" fill="url(#{{ $uid }}_shadow)"/>

            <!-- Back Floating Cloud Left -->
            <g class="animate-clay-bob" style="animation-delay: 0.4s;">
                <path d="M46 138 C32 138 22 128 24 115 C26 103 37 96 48 98 C54 84 72 80 84 90 C96 87 109 96 109 110 C109 125 97 138 82 138 Z" fill="url(#{{ $uid }}_white)"/>
                <ellipse cx="56" cy="96" rx="14" ry="5" fill="#ffffff" opacity="0.65" transform="rotate(-14 56 96)"/>
            </g>

            <!-- Back Floating Cloud Right -->
            <g class="animate-clay-bob" style="animation-delay: 1s;">
                <path d="M270 100 C258 100 250 92 251 81 C253 71 262 65 272 67 C277 55 292 52 302 60 C312 58 323 65 323 77 C323 89 313 100 300 100 Z" fill="url(#{{ $uid }}_white)"/>
                <ellipse cx="280" cy="64" rx="12" ry="4" fill="#ffffff" opacity="0.65" transform="rotate(-12 280 64)"/>
            </g>

            <!-- Main WeisZ 3D Clay Mascot Character -->
            <g>
                <!-- Left Arm (Waving Warmly) -->
                <path d="M124 198 C96 188 84 168 92 152" fill="none" stroke="url(#{{ $uid }}_sky)" stroke-width="24" stroke-linecap="round"/>
                <ellipse cx="91" cy="149" rx="12" ry="11" fill="url(#{{ $uid }}_white)"/>
                <ellipse cx="87" cy="145" rx="4" ry="2.5" fill="#ffffff" opacity="0.7"/>

                <!-- Right Arm (Holding Heart/Care) -->
                <path d="M236 198 C258 206 270 222 258 236" fill="none" stroke="url(#{{ $uid }}_sky)" stroke-width="24" stroke-linecap="round"/>
                <ellipse cx="255" cy="238" rx="11" ry="10" fill="url(#{{ $uid }}_white)"/>

                <!-- Legs -->
                <path d="M155 244 L152 272" fill="none" stroke="url(#{{ $uid }}_navy)" stroke-width="22" stroke-linecap="round"/>
                <path d="M205 244 L208 272" fill="none" stroke="url(#{{ $uid }}_navy)" stroke-width="22" stroke-linecap="round"/>
                <!-- Clay Shoes -->
                <ellipse cx="147" cy="276" rx="18" ry="11" fill="url(#{{ $uid }}_white)"/>
                <ellipse cx="213" cy="276" rx="18" ry="11" fill="url(#{{ $uid }}_white)"/>

                <!-- Torso (Soft Chubby Clay Capsule) -->
                <rect x="122" y="164" width="116" height="94" rx="48" fill="url(#{{ $uid }}_sky)"/>
                <ellipse cx="152" cy="182" rx="22" ry="10" fill="#ffffff" opacity="0.32" transform="rotate(-18 152 182)"/>

                <!-- Chest Empathy Emblem (White Clay Circle + Soft Heart) -->
                <circle cx="180" cy="212" r="24" fill="url(#{{ $uid }}_white)"/>
                <path d="M180 224 C180 224 166 214 166 205 C166 200 170 197 174 197 C177 197 179 199 180 201 C181 199 183 197 186 197 C190 197 194 200 194 205 C194 214 180 224 180 224 Z" fill="url(#{{ $uid }}_coral)"/>
                <ellipse cx="173" cy="203" rx="3" ry="2" fill="#ffffff" opacity="0.55" transform="rotate(-25 173 203)"/>

                <!-- Head (Plump Round Clay Head) -->
                <rect x="116" y="72" width="128" height="104" rx="52" fill="url(#{{ $uid }}_white)"/>
                <!-- Specular Top-Left Clay Highlight -->
                <ellipse cx="152" cy="92" rx="26" ry="11" fill="#ffffff" opacity="0.72" transform="rotate(-14 152 92)"/>

                <!-- Soft Clay Ears / Headphones -->
                <rect x="103" y="106" width="18" height="36" rx="9" fill="url(#{{ $uid }}_sky)"/>
                <rect x="239" y="106" width="18" height="36" rx="9" fill="url(#{{ $uid }}_sky)"/>
                <ellipse cx="109" cy="114" rx="3.5" ry="7" fill="#ffffff" opacity="0.45"/>
                <ellipse cx="245" cy="114" rx="3.5" ry="7" fill="#ffffff" opacity="0.45"/>

                <!-- Visor / Calm Face Screen -->
                <rect x="134" y="96" width="92" height="58" rx="26" fill="url(#{{ $uid }}_navy)"/>
                <ellipse cx="160" cy="106" rx="18" ry="5" fill="#ffffff" opacity="0.18" transform="rotate(-8 160 106)"/>

                <!-- Warm Happy Eyes + Rosy Cheeks -->
                <path d="M153 123 Q160 115 167 123" fill="none" stroke="#8dc5f2" stroke-width="4.5" stroke-linecap="round"/>
                <path d="M193 123 Q200 115 207 123" fill="none" stroke="#8dc5f2" stroke-width="4.5" stroke-linecap="round"/>
                <ellipse cx="151" cy="133" rx="6" ry="3.5" fill="#fb7185" opacity="0.55"/>
                <ellipse cx="209" cy="133" rx="6" ry="3.5" fill="#fb7185" opacity="0.55"/>
                <!-- Gentle Smile -->
                <path d="M170 133 Q180 142 190 133" fill="none" stroke="#ffffff" stroke-width="3.8" stroke-linecap="round"/>

                <!-- Top Sprout / Antenna of Calm -->
                <path d="M180 72 C180 56 186 48 194 45" fill="none" stroke="url(#{{ $uid }}_sky)" stroke-width="6" stroke-linecap="round"/>
                <path d="M192 46 C204 34 220 40 214 54 C208 62 195 56 192 46 Z" fill="url(#{{ $uid }}_mint)"/>
                <ellipse cx="204" cy="45" rx="4" ry="2" fill="#ffffff" opacity="0.55" transform="rotate(-20 204 45)"/>
            </g>

            <!-- Floating Mini Bot Companion (Left) -->
            <g class="animate-clay-bob" style="animation-delay: 0.2s;">
                <rect x="44" y="164" width="52" height="44" rx="22" fill="url(#{{ $uid }}_sky)"/>
                <ellipse cx="60" cy="173" rx="10" ry="4" fill="#ffffff" opacity="0.45" transform="rotate(-15 60 173)"/>
                <rect x="52" y="175" width="36" height="22" rx="11" fill="url(#{{ $uid }}_navy)"/>
                <circle cx="63" cy="186" r="3.2" fill="#a8d8fb"/>
                <circle cx="77" cy="186" r="3.2" fill="#a8d8fb"/>
                <path d="M70 164 L70 155" stroke="url(#{{ $uid }}_navy)" stroke-width="4" stroke-linecap="round"/>
                <circle cx="70" cy="153" r="5" fill="url(#{{ $uid }}_gold)"/>
            </g>

            <!-- Floating Clay Heart (Right) -->
            <g class="animate-clay-bob" style="animation-delay: 0.7s;">
                <path d="M300 178 C300 178 278 163 278 148 C278 139 285 133 293 133 C297 133 299 136 300 139 C301 136 303 133 307 133 C315 133 322 139 322 148 C322 163 300 178 300 178 Z" fill="url(#{{ $uid }}_coral)"/>
                <ellipse cx="290" cy="144" rx="4.5" ry="2.8" fill="#ffffff" opacity="0.6" transform="rotate(-28 290 144)"/>
            </g>

            <!-- Sparkle Stars -->
            <g class="animate-clay-bob" style="animation-delay: 1.2s;">
                <path d="M104 68 L108 58 L112 68 L122 72 L112 76 L108 86 L104 76 L94 72 Z" fill="url(#{{ $uid }}_gold)"/>
                <circle cx="266" cy="212" r="6" fill="url(#{{ $uid }}_gold)"/>
                <circle cx="282" cy="198" r="3.5" fill="url(#{{ $uid }}_sky)"/>
            </g>
        </svg>
    </div>
</div>
