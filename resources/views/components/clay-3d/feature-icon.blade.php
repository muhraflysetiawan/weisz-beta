@props(['icon' => 'shield', 'class' => 'w-12 h-12'])

@php
    $uid = 'ficon_' . $icon . '_' . \Illuminate\Support\Str::random(6);
@endphp

<div {{ $attributes->merge(['class' => "relative inline-flex items-center justify-center rounded-[18px] bg-gradient-to-br from-[#e6f2fc] via-[#cfe6fa] to-[#a6d4f7] dark:from-[#243950] dark:via-[#1c2e42] dark:to-[#152333] border border-white/80 dark:border-[#8dc5f2]/25 shadow-[0_10px_20px_-6px_rgba(43,116,174,0.34),inset_2px_2px_4px_rgba(255,255,255,0.85)] dark:shadow-[0_10px_22px_-6px_rgba(0,0,0,0.5),inset_2px_2px_4px_rgba(141,197,242,0.16)] transition-transform duration-300 group-hover:scale-110 select-none pointer-events-none $class"]) }} aria-hidden="true">
    <svg viewBox="0 0 48 48" class="w-7 h-7 overflow-visible drop-shadow-[0_4px_8px_rgba(43,116,174,0.26)]">
        <defs>
            <radialGradient id="{{ $uid }}_primary" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#9dd3fc"/>
                <stop offset="55%" stop-color="#2b74ae"/>
                <stop offset="100%" stop-color="#174973"/>
            </radialGradient>
            <radialGradient id="{{ $uid }}_coral" cx="35%" cy="30%" r="70%">
                <stop offset="0%" stop-color="#ffd1dc"/>
                <stop offset="55%" stop-color="#fb7185"/>
                <stop offset="100%" stop-color="#be123c"/>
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
        </defs>

        @if($icon === 'shield')
            <path d="M24 5 L39 11 V23 C39 32.5 32.5 40 24 43 C15.5 40 9 32.5 9 23 V11 Z" fill="url(#{{ $uid }}_primary)"/>
            <path d="M18 24 L22 28 L30 19" fill="none" stroke="#ffffff" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
            <ellipse cx="18" cy="14" rx="5" ry="2.2" fill="#ffffff" opacity="0.45" transform="rotate(-22 18 14)"/>
        @elseif($icon === 'brain')
            <rect x="8" y="10" width="32" height="28" rx="14" fill="url(#{{ $uid }}_primary)"/>
            <circle cx="19" cy="24" r="3.5" fill="#ffffff"/>
            <circle cx="29" cy="24" r="3.5" fill="#ffffff"/>
            <path d="M19 31 Q24 35 29 31" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="24" cy="6" r="3.5" fill="url(#{{ $uid }}_gold)"/>
        @elseif($icon === 'clock')
            <circle cx="24" cy="24" r="17" fill="url(#{{ $uid }}_mint)"/>
            <circle cx="24" cy="24" r="12" fill="#ffffff" opacity="0.92"/>
            <path d="M24 16 V24 L30 27" fill="none" stroke="#059669" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
        @else
            <path d="M24 41 C24 41 9 30 9 20 C9 14.5 13.5 10 18.5 10 C21.5 10 23.2 12 24 14 C24.8 12 26.5 10 29.5 10 C34.5 10 39 14.5 39 20 C39 30 24 41 24 41 Z" fill="url(#{{ $uid }}_coral)"/>
            <ellipse cx="17" cy="17" rx="4" ry="2.2" fill="#ffffff" opacity="0.55" transform="rotate(-28 17 17)"/>
        @endif
    </svg>
</div>
