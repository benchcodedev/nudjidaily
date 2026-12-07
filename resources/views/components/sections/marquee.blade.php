@props(['items' => null])

@php
    $marqueeItems = $items ?? config('nudji.marquee_items');
@endphp

<div class="bg-terracotta border-y border-white/15 py-3.5 sm:py-4 marquee-wrapper" aria-label="Nudji Daily Highlights">
    <div class="marquee-track">
        @for ($track = 0; $track < 2; $track++)
            <div class="flex items-center shrink-0" @if($track === 1) aria-hidden="true" @endif>
                @for ($repeat = 0; $repeat < 3; $repeat++)
                    @foreach ($marqueeItems as $word)
                        <span class="font-display font-bold text-lg sm:text-xl md:text-2xl uppercase tracking-[0.06em] text-white px-4 sm:px-6 whitespace-nowrap">
                            {{ $word }}
                        </span>
                        <span class="text-apricot-soft font-display font-extrabold text-xl sm:text-2xl select-none" aria-hidden="true">+</span>
                    @endforeach
                @endfor
            </div>
        @endfor
    </div>
</div>
