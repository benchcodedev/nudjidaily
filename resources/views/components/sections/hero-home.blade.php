@props(['hero'])

@php
    $shopeeUrl = config('nudji.shop.shopee_url');
@endphp

<section class="relative min-h-[100svh] flex items-center hero-botanical-bg text-white overflow-hidden pt-28 pb-16 lg:pt-32 lg:pb-20">
    {{-- Subtle floating oat grain & organic silhouette texture --}}
    <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.09] text-apricot" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice">
        <g fill="currentColor">
            <ellipse cx="90" cy="740" rx="140" ry="240" transform="rotate(-28 90 740)" />
            <ellipse cx="1360" cy="180" rx="130" ry="230" transform="rotate(24 1360 180)" />
            <ellipse cx="1280" cy="700" rx="90" ry="160" transform="rotate(-18 1280 700)" opacity="0.6" />
            <ellipse cx="720" cy="450" rx="520" ry="300" fill="none" stroke="currentColor" stroke-width="1" opacity="0.45" />
        </g>
    </svg>

    <div class="container-nudji relative z-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
            {{-- Left Copy Column --}}
            <div class="lg:col-span-7 space-y-6">
                <div data-reveal>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 backdrop-blur-sm px-4 py-1.5 text-xs sm:text-sm font-medium text-cream">
                        <span class="w-2 h-2 rounded-full bg-apricot" aria-hidden="true"></span>
                        {{ $hero['badge'] }}
                    </span>
                </div>

                <h1 class="heading-hero text-white space-y-1" data-reveal data-reveal-delay="1">
                    <span class="block">{{ $hero['line_1'] }}</span>
                    <span class="block">
                        <span class="hero-selection-box">
                            {{ $hero['line_highlight'] }}
                            <span class="hero-selection-handle -top-1.5 -left-1.5" aria-hidden="true"></span>
                            <span class="hero-selection-handle -top-1.5 -right-1.5" aria-hidden="true"></span>
                            <span class="hero-selection-handle -bottom-1.5 -left-1.5" aria-hidden="true"></span>
                            <span class="hero-selection-handle -bottom-1.5 -right-1.5" aria-hidden="true"></span>
                        </span>
                    </span>
                    <span class="block">{{ $hero['line_3'] }}</span>
                </h1>

                <p class="text-base sm:text-lg text-white/80 leading-relaxed max-w-xl" data-reveal data-reveal-delay="2">
                    {{ $hero['subtitle'] }}
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-2" data-reveal data-reveal-delay="3">
                    <x-button :href="$shopeeUrl" variant="apricot" size="lg" :external="true">
                        {{ $hero['primary_cta'] }}
                    </x-button>
                    <x-button :href="route('products.index')" variant="outline-white" size="lg">
                        {{ $hero['secondary_cta'] }}
                    </x-button>
                </div>

                {{-- Micro factual proof strip --}}
                <div class="pt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm text-white/75" data-reveal data-reveal-delay="4">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-apricot"></span>
                        ~240 kcal / sachet
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-apricot"></span>
                        14g Protein
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-apricot"></span>
                        9g Fiber
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-apricot"></span>
                        No hot water needed
                    </span>
                </div>
            </div>

            {{-- Right Visual Column: Product Photo + Floating Callout Chips --}}
            <div class="lg:col-span-5 relative flex justify-center lg:justify-end" data-reveal data-reveal-delay="2">
                <div class="relative w-full max-w-[430px]">
                    <div aria-hidden="true" class="absolute -inset-4 rounded-full bg-terracotta/25 blur-3xl"></div>

                    <x-image-slot
                        :src="$hero['image']"
                        :alt="$hero['image_alt']"
                        width="860"
                        height="1040"
                        :eager="true"
                        tone="dark"
                        rounded="rounded-[2rem]"
                        class="relative aspect-[4/4.8] w-full shadow-2xl border border-white/15"
                    />

                    {{-- Floating Nutrition & Cold-Water Callout Chips --}}
                    <div class="hidden sm:flex items-center gap-2.5 absolute -left-6 top-10 rounded-2xl bg-cream text-ink px-3.5 py-2.5 shadow-xl border border-brand-900/10">
                        <span class="w-8 h-8 rounded-full bg-terracotta text-white flex items-center justify-center">
                            <x-icon name="protein" class="w-4 h-4" />
                        </span>
                        <div class="leading-tight">
                            <p class="font-display font-extrabold text-lg leading-none">14G PROTEIN</p>
                            <p class="text-[11px] text-ink/65">per sachet</p>
                        </div>
                    </div>

                    <div class="hidden sm:flex items-center gap-2.5 absolute -right-4 bottom-12 rounded-2xl bg-apricot text-ink px-3.5 py-2.5 shadow-xl">
                        <span class="w-8 h-8 rounded-full bg-brand-900 text-apricot flex items-center justify-center">
                            <x-icon name="cold" class="w-4 h-4" />
                        </span>
                        <div class="leading-tight">
                            <p class="font-display font-extrabold text-lg leading-none">COLD / REGULAR WATER</p>
                            <p class="text-[11px] text-ink/75">shake in seconds</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
