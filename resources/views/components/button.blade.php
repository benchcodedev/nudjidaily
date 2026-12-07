@props([
    'href' => null,
    'variant' => 'apricot',
    'size' => 'md',
    'external' => false,
    'arrow' => true,
    'type' => 'button',
])

@php
    $sizeClasses = match ($size) {
        'sm' => 'text-xs sm:text-sm py-2 pl-4 ' . ($arrow ? 'pr-2 gap-2.5' : 'pr-4'),
        'lg' => 'text-sm sm:text-base py-3 pl-6 ' . ($arrow ? 'pr-2.5 gap-3.5' : 'pr-6'),
        default => 'text-sm py-2.5 pl-5 ' . ($arrow ? 'pr-2 gap-3' : 'pr-5'),
    };

    $variantClasses = match ($variant) {
        'apricot', 'lime' => 'bg-apricot text-ink hover:bg-apricot-hover border border-apricot shadow-nudji-soft',
        'terracotta' => 'bg-terracotta text-white hover:bg-terracotta-dark border border-terracotta shadow-nudji-soft',
        'dark' => 'bg-brand-900 text-white hover:bg-brand-800 border border-brand-900 shadow-nudji-soft',
        'outline-white' => 'bg-transparent text-white border border-white/45 hover:bg-white/10 hover:border-white',
        'outline-dark' => 'bg-transparent text-brand-900 border border-brand-900/30 hover:bg-brand-900 hover:text-white hover:border-brand-900',
        'white' => 'bg-white text-brand-900 hover:bg-cream border border-white shadow-nudji-soft',
        default => 'bg-apricot text-ink hover:bg-apricot-hover border border-apricot',
    };

    $circleClasses = match ($variant) {
        'apricot', 'lime' => 'bg-brand-900 text-apricot',
        'terracotta' => 'bg-white text-terracotta',
        'dark' => 'bg-apricot text-ink',
        'outline-white' => 'bg-white/15 text-white group-hover:bg-white group-hover:text-brand-900',
        'outline-dark' => 'bg-brand-900/10 text-brand-900 group-hover:bg-apricot group-hover:text-ink',
        'white' => 'bg-terracotta text-white',
        default => 'bg-brand-900 text-apricot',
    };

    $circleSize = match ($size) {
        'sm' => 'w-6 h-6',
        'lg' => 'w-9 h-9',
        default => 'w-7 h-7',
    };

    $baseClasses = "group inline-flex items-center justify-center rounded-full font-semibold tracking-tight whitespace-nowrap transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-apricot focus-visible:ring-offset-2 focus-visible:ring-offset-brand-900 {$sizeClasses} {$variantClasses}";
@endphp

@if ($href)
    <a
        href="{{ $href }}"
        @if($external) target="_blank" rel="noopener noreferrer" @endif
        {{ $attributes->merge(['class' => $baseClasses]) }}
    >
        <span>{{ $slot }}</span>
        @if ($arrow)
            <span class="inline-flex items-center justify-center rounded-full transition-colors duration-200 {{ $circleSize }} {{ $circleClasses }}" aria-hidden="true">
                <svg class="w-3.5 h-3.5 transition-transform duration-200 ease-out group-hover:translate-x-0.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3.5 8h9" />
                    <path d="M8.5 4l4 4-4 4" />
                </svg>
            </span>
        @endif
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => $baseClasses]) }}
    >
        <span>{{ $slot }}</span>
        @if ($arrow)
            <span class="inline-flex items-center justify-center rounded-full transition-colors duration-200 {{ $circleSize }} {{ $circleClasses }}" aria-hidden="true">
                <svg class="w-3.5 h-3.5 transition-transform duration-200 ease-out group-hover:translate-x-0.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3.5 8h9" />
                    <path d="M8.5 4l4 4-4 4" />
                </svg>
            </span>
        @endif
    </button>
@endif
