@props([
    'src' => 'placeholder.jpg',
    'alt' => 'Nudji Daily',
    'width' => 800,
    'height' => 800,
    'eager' => false,
    'tone' => 'cream',
    'rounded' => 'rounded-2xl',
    'compact' => false,
    'imgClass' => '',
])

@php
    $cleanSrc = ltrim($src, '/');
    $exists = file_exists(public_path('images/' . $cleanSrc));

    $toneClasses = match ($tone) {
        'dark', 'green' => 'from-[#582917] via-[#3D1C10] to-[#261109] text-white/90 border-white/15',
        'terracotta' => 'from-[#F18753] via-[#E56A36] to-[#C65221] text-white border-white/20',
        'apricot', 'lime' => 'from-[#FAD089] via-[#F7B452] to-[#E99A34] text-ink border-brand-900/15',
        'sky' => 'from-[#59AEE0] via-[#8ECBF0] to-[#E6F2FA] text-brand-900 border-brand-900/10',
        'hojicha' => 'from-[#DEC9A2] via-[#ECDEC2] to-[#F7EFE0] text-brand-900 border-brand-900/10',
        'taro' => 'from-[#DAC5E6] via-[#E9DCF0] to-[#F6EFFA] text-brand-900 border-brand-900/10',
        'mix' => 'from-[#F5D0A4] via-[#F6E2C5] to-[#FBF3E6] text-brand-900 border-brand-900/10',
        'light' => 'from-[#FFFDF9] via-[#FBF5EC] to-[#F1E4D3] text-brand-900 border-brand-900/10',
        default => 'from-[#F1E4D3] via-[#F6ECDF] to-[#E8D6BE] text-brand-900 border-brand-900/10',
    };

    $pillClasses = match ($tone) {
        'dark', 'green', 'terracotta' => 'bg-black/35 text-apricot border-white/15',
        default => 'bg-white/85 text-brand-900 border-brand-900/15',
    };
@endphp

@if ($exists)
    <div {{ $attributes->merge(['class' => 'relative overflow-hidden ' . $rounded]) }}>
        <img
            src="{{ asset('images/' . $cleanSrc) }}"
            alt="{{ $alt }}"
            width="{{ $width }}"
            height="{{ $height }}"
            @unless($eager) loading="lazy" @endunless
            decoding="async"
            class="w-full h-full object-cover {{ $imgClass }}"
        >
    </div>
@else
    <div
        role="img"
        aria-label="{{ $alt }}"
        {{ $attributes->merge(['class' => "relative overflow-hidden border bg-gradient-to-br {$toneClasses} {$rounded} flex flex-col items-center justify-center text-center select-none"]) }}
    >
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.12]" viewBox="0 0 400 400" preserveAspectRatio="xMidYMid slice">
            <defs>
                <pattern id="nudji-grid-{{ md5($cleanSrc . $tone) }}" width="32" height="32" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.2" fill="currentColor" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#nudji-grid-{{ md5($cleanSrc . $tone) }})" />
            <ellipse cx="330" cy="70" rx="95" ry="120" transform="rotate(-24 330 70)" fill="none" stroke="currentColor" stroke-width="1.2" />
            <ellipse cx="70" cy="340" rx="110" ry="135" transform="rotate(-24 70 340)" fill="none" stroke="currentColor" stroke-width="1.2" />
        </svg>

        <div class="relative z-10 px-4 py-3 flex flex-col items-center gap-2 max-w-[90%]">
            @unless($compact)
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-current/20 bg-white/25 backdrop-blur-sm">
                    <svg class="w-4 h-4 opacity-80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="3" />
                        <circle cx="8.5" cy="10.5" r="1.5" />
                        <path d="m21 15-4.5-4.5L9 18" />
                    </svg>
                </span>
            @endunless

            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-[11px] font-medium tracking-wide backdrop-blur-sm {{ $pillClasses }}">
                <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                <span class="truncate max-w-[180px] sm:max-w-[220px]">{{ $cleanSrc }}</span>
            </span>

            @unless($compact)
                <p class="text-[11px] leading-snug opacity-75 max-w-[220px] line-clamp-2">{{ $alt }}</p>
            @endunless
        </div>
    </div>
@endif
