@extends('layouts.app')

@section('content')
    <x-sections.hero-inner
        :breadcrumb="$howToUse['hero']['breadcrumb']"
        badge="PREPARATION GUIDE"
        :title="$howToUse['hero']['title']"
        :subtitle="$howToUse['hero']['subtitle']"
    />

    <x-sections.marquee />

    {{-- 3 Big Zig-Zag Steps --}}
    <section class="section-pad bg-cream">
        <div class="container-nudji space-y-16 md:space-y-24">
            @foreach ($howToUse['steps'] as $index => $step)
                <article class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                    <div class="lg:col-span-6 {{ $index % 2 === 1 ? 'lg:order-2' : '' }}" data-reveal>
                        <div class="relative">
                            <x-image-slot
                                :src="$step['image']"
                                :alt="$step['image_alt']"
                                width="840"
                                height="700"
                                tone="{{ $index === 1 ? 'mix' : ($index === 2 ? 'terracotta' : 'hojicha') }}"
                                rounded="rounded-3xl"
                                class="aspect-[4/3.3] w-full shadow-nudji-card"
                            />
                            <span class="absolute top-5 left-5 w-14 h-14 rounded-full bg-terracotta text-white font-display font-extrabold text-2xl flex items-center justify-center shadow-lg ring-4 ring-cream">
                                {{ $step['number'] }}
                            </span>
                        </div>
                    </div>

                    <div class="lg:col-span-6 {{ $index % 2 === 1 ? 'lg:order-1' : '' }} space-y-5" data-reveal data-reveal-delay="2">
                        <x-section-label>{{ $step['label'] }}</x-section-label>
                        <h2 class="heading-section text-brand-900">
                            {{ $step['title'] }}
                        </h2>
                        <p class="text-base sm:text-lg text-ink/80 leading-relaxed">
                            {{ $step['description'] }}
                        </p>
                        <div class="rounded-2xl bg-cream-dark/80 border border-brand-900/10 px-4 py-3.5 text-sm text-brand-900 flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-terracotta text-white flex items-center justify-center shrink-0 mt-0.5">
                                <x-icon name="check" class="w-3 h-3" />
                            </span>
                            <span>{{ $step['tip'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Serving Tips Section --}}
    <section class="section-pad bg-brand-900 text-white">
        <div class="container-nudji">
            <div class="text-center max-w-3xl mx-auto space-y-4 mb-12" data-reveal>
                <x-section-label tone="apricot">{{ $howToUse['serving_tips']['label'] }}</x-section-label>
                <h2 class="heading-section text-white">
                    {{ $howToUse['serving_tips']['heading'] }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($howToUse['serving_tips']['items'] as $index => $tip)
                    <article
                        data-reveal
                        data-reveal-delay="{{ $index + 1 }}"
                        class="rounded-3xl bg-white/[0.07] border border-white/15 p-7 space-y-4 hover:bg-white/[0.11] transition-colors"
                    >
                        <div class="w-12 h-12 rounded-2xl bg-apricot text-ink flex items-center justify-center">
                            <x-icon :name="$tip['icon']" class="w-5 h-5" />
                        </div>
                        <h3 class="heading-card text-white">{{ $tip['title'] }}</h3>
                        <p class="text-sm text-white/75 leading-relaxed">{{ $tip['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-sections.faq-accordion :faqs="$faqs" />

    <x-sections.cta-banner />
@endsection
