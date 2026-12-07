@props([
    'url' => null,
    'caption' => null,
])

@php
    $targetUrl = $url ?? config('nudji.shop.qr_target_url');
    $label = $caption ?? config('nudji.shop.qr_caption');
@endphp

<a
    href="{{ $targetUrl }}"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="{{ $label }} ({{ $targetUrl }})"
    class="group inline-flex flex-col items-center gap-2 rounded-2xl bg-white p-3.5 shadow-nudji-soft border border-brand-900/10 hover:border-terracotta/50 transition-all duration-200"
>
    {{-- Stylized Nudji QR SVG (replace with final store QR code once official shortlink is confirmed — TODO: confirm with client) --}}
    <svg viewBox="0 0 116 116" class="w-28 h-28 sm:w-32 sm:h-32 text-ink" role="img" aria-hidden="true">
        <rect width="116" height="116" rx="6" fill="#FFFFFF"/>
        <rect x="8" y="8" width="28" height="28" rx="4" fill="none" stroke="currentColor" stroke-width="5"/>
        <rect x="16" y="16" width="12" height="12" rx="2" fill="currentColor"/>
        <rect x="80" y="8" width="28" height="28" rx="4" fill="none" stroke="currentColor" stroke-width="5"/>
        <rect x="88" y="16" width="12" height="12" rx="2" fill="currentColor"/>
        <rect x="8" y="80" width="28" height="28" rx="4" fill="none" stroke="currentColor" stroke-width="5"/>
        <rect x="16" y="88" width="12" height="12" rx="2" fill="currentColor"/>
        <g fill="currentColor">
            <rect x="44" y="8" width="6" height="6" rx="1"/>
            <rect x="54" y="8" width="6" height="6" rx="1"/>
            <rect x="66" y="8" width="6" height="6" rx="1"/>
            <rect x="44" y="18" width="6" height="6" rx="1"/>
            <rect x="60" y="18" width="12" height="6" rx="1"/>
            <rect x="44" y="28" width="12" height="6" rx="1"/>
            <rect x="66" y="28" width="6" height="6" rx="1"/>

            <rect x="8" y="44" width="6" height="6" rx="1"/>
            <rect x="20" y="44" width="12" height="6" rx="1"/>
            <rect x="8" y="56" width="12" height="6" rx="1"/>
            <rect x="26" y="56" width="6" height="6" rx="1"/>
            <rect x="14" y="66" width="12" height="6" rx="1"/>
            <rect x="32" y="66" width="6" height="6" rx="1"/>

            {{-- Warm Nudji apricot center emblem --}}
            <circle cx="58" cy="58" r="15" fill="#F4A950"/>
            <ellipse cx="58" cy="58" rx="4.5" ry="7.5" transform="rotate(-24 58 58)" fill="#FFFFFF"/>

            <rect x="80" y="44" width="12" height="6" rx="1"/>
            <rect x="98" y="44" width="10" height="6" rx="1"/>
            <rect x="80" y="56" width="6" height="6" rx="1"/>
            <rect x="92" y="56" width="16" height="6" rx="1"/>
            <rect x="80" y="66" width="12" height="6" rx="1"/>
            <rect x="100" y="66" width="8" height="6" rx="1"/>

            <rect x="44" y="80" width="6" height="12" rx="1"/>
            <rect x="56" y="80" width="16" height="6" rx="1"/>
            <rect x="80" y="80" width="6" height="6" rx="1"/>
            <rect x="92" y="80" width="16" height="6" rx="1"/>
            <rect x="56" y="92" width="6" height="6" rx="1"/>
            <rect x="68" y="92" width="18" height="6" rx="1"/>
            <rect x="96" y="92" width="12" height="6" rx="1"/>
            <rect x="44" y="102" width="18" height="6" rx="1"/>
            <rect x="70" y="102" width="6" height="6" rx="1"/>
            <rect x="84" y="102" width="10" height="6" rx="1"/>
            <rect x="102" y="102" width="6" height="6" rx="1"/>
        </g>
    </svg>
    <span class="text-[11px] font-medium text-brand-900/75 group-hover:text-terracotta">{{ $label }}</span>
</a>
