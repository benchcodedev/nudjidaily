@extends('layouts.app')

@section('content')
    <x-sections.hero-inner
        :breadcrumb="$lifestyle['hero']['breadcrumb']"
        badge="LIFESTYLE STORIES"
        :title="$lifestyle['hero']['title']"
        :subtitle="$lifestyle['hero']['subtitle']"
    />

    <x-sections.marquee />

    {{-- 4 Zig-Zag Scenarios --}}
    <section class="section-pad bg-cream">
        <div class="container-nudji space-y-20 md:space-y-28">
            @foreach ($lifestyle['scenarios'] as $index => $scenario)
                @php
                    $recommended = $variantsBySlug->get($scenario['recommended_slug']);
                    $recTone = match ($scenario['recommended_slug']) {
                        'hojicha' => 'hojicha',
                        'taro' => 'taro',
                        default => 'mix',
                    };
                @endphp

                <article class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                    <div class="lg:col-span-6 {{ $index % 2 === 1 ? 'lg:order-2' : '' }}" data-reveal>
                        <div class="relative">
                            <x-image-slot
                                :src="$scenario['image']"
                                :alt="$scenario['image_alt']"
                                width="860"
                                height="760"
                                tone="{{ $index % 2 === 0 ? 'mix' : 'hojicha' }}"
                                rounded="rounded-3xl"
                                class="aspect-[4/3.6] w-full shadow-nudji-card"
                            />
                            <span class="absolute bottom-5 left-5 rounded-full bg-brand-900/90 backdrop-blur-sm text-apricot font-display font-bold text-lg uppercase tracking-wider px-4 py-1.5 shadow-md">
                                {{ $scenario['title'] }}
                            </span>
                        </div>
                    </div>

                    <div class="lg:col-span-6 {{ $index % 2 === 1 ? 'lg:order-1' : '' }} space-y-5" data-reveal data-reveal-delay="2">
                        <x-section-label>{{ $scenario['label'] }} • {{ $scenario['title'] }}</x-section-label>
                        <h2 class="heading-section text-brand-900">
                            {{ $scenario['heading'] }}
                        </h2>
                        <p class="text-base sm:text-lg text-ink/80 leading-relaxed">
                            {{ $scenario['story'] }}
                        </p>

                        @if ($recommended)
                            <div class="pt-2">
                                <div class="rounded-3xl bg-white border border-brand-900/10 p-4 sm:p-5 shadow-nudji-soft flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                    <a href="{{ route('products.show', $recommended['slug']) }}" class="w-20 h-20 rounded-2xl bg-cream p-2 border border-brand-900/10 shrink-0">
                                        <x-image-slot
                                            :src="$recommended['image']"
                                            :alt="'Nudji Daily ' . $recommended['name']"
                                            width="180"
                                            height="180"
                                            :tone="$recTone"
                                            rounded="rounded-xl"
                                            :compact="true"
                                            class="w-full h-full"
                                        />
                                    </a>

                                    <div class="flex-1 space-y-1">
                                        <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-terracotta">
                                            Recommended Match
                                        </span>
                                        <h3 class="font-display font-extrabold text-2xl uppercase text-brand-900 leading-none">
                                            Nudji Daily {{ $recommended['name'] }}
                                        </h3>
                                        <p class="text-xs sm:text-sm text-ink/70 leading-snug">
                                            {{ $scenario['recommended_reason'] }}
                                        </p>
                                    </div>

                                    <x-button :href="route('products.show', $recommended['slug'])" variant="apricot" size="sm" class="shrink-0">
                                        Explore
                                    </x-button>
                                </div>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <x-sections.cta-banner />
@endsection
