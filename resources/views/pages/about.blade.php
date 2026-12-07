@extends('layouts.app')

@section('content')
    <x-sections.hero-inner
        :breadcrumb="$about['hero']['breadcrumb']"
        badge="OUR STORY"
        :title="$about['hero']['title']"
        :subtitle="$about['hero']['subtitle']"
    />

    <x-sections.marquee />

    {{-- Brand Story (Alternating Photo + Text Columns) --}}
    <section class="section-pad bg-cream">
        <div class="container-nudji space-y-16 md:space-y-24">
            @foreach ($about['stories'] as $index => $story)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                    <div class="lg:col-span-6 {{ $index % 2 === 1 ? 'lg:order-2' : '' }}" data-reveal>
                        <x-image-slot
                            :src="$story['image']"
                            :alt="$story['image_alt']"
                            width="840"
                            height="740"
                            tone="{{ $index % 2 === 0 ? 'sky' : 'hojicha' }}"
                            rounded="rounded-3xl"
                            class="aspect-[4/3.5] w-full shadow-nudji-card"
                        />
                    </div>

                    <div class="lg:col-span-6 {{ $index % 2 === 1 ? 'lg:order-1' : '' }} space-y-5" data-reveal data-reveal-delay="2">
                        <x-section-label>{{ $story['label'] }}</x-section-label>
                        <h2 class="heading-section text-brand-900">
                            {{ $story['heading'] }}
                        </h2>
                        <div class="space-y-4 text-base text-ink/80 leading-relaxed">
                            @foreach ($story['body'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Mission & Values (4 Icon Cards) --}}
    <section class="section-pad bg-cream-dark/55 border-y border-brand-900/10">
        <div class="container-nudji">
            <div class="text-center max-w-3xl mx-auto space-y-4 mb-12" data-reveal>
                <x-section-label>{{ $about['values']['label'] }}</x-section-label>
                <h2 class="heading-section text-brand-900">
                    {{ $about['values']['heading'] }}
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6">
                @foreach ($about['values']['items'] as $index => $item)
                    <article
                        data-reveal
                        data-reveal-delay="{{ $index + 1 }}"
                        class="nudji-card-hover bg-cream border border-brand-900/10 p-6 sm:p-7 flex flex-col justify-between gap-6"
                    >
                        <div class="w-11 h-11 rounded-2xl bg-terracotta text-white flex items-center justify-center">
                            <x-icon :name="$item['icon']" class="w-5 h-5" />
                        </div>
                        <div class="space-y-2">
                            <h3 class="heading-card text-brand-900">{{ $item['title'] }}</h3>
                            <p class="text-sm text-ink/75 leading-relaxed">{{ $item['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Key Numbers per Sachet --}}
    <x-sections.nutrition-facts
        :items="$nutritionSummary"
        label="BY THE NUMBERS"
        heading="BALANCED, PRACTICAL, MEASURED."
    />

    {{-- Why Oatmeal (Neutral, no exaggerated health claims) --}}
    <section class="section-pad bg-cream">
        <div class="container-nudji">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6 space-y-5" data-reveal>
                    <x-section-label>{{ $about['why_oatmeal']['label'] }}</x-section-label>
                    <h2 class="heading-section text-brand-900">
                        {{ $about['why_oatmeal']['heading'] }}
                    </h2>
                    <div class="space-y-4 text-base text-ink/80 leading-relaxed">
                        @foreach ($about['why_oatmeal']['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    <p class="text-xs text-ink/60 bg-cream-dark/70 rounded-2xl px-4 py-3 border border-brand-900/10">
                        {{ $about['why_oatmeal']['note'] }}
                    </p>
                    <div class="pt-2 flex flex-wrap gap-3">
                        <x-button :href="route('products.index')" variant="dark" size="md">
                            Explore Flavors
                        </x-button>
                        <x-button :href="route('how-to-use')" variant="outline-dark" size="md">
                            How It Works
                        </x-button>
                    </div>
                </div>

                <div class="lg:col-span-6" data-reveal data-reveal-delay="2">
                    <x-image-slot
                        :src="$about['why_oatmeal']['image']"
                        :alt="$about['why_oatmeal']['image_alt']"
                        width="840"
                        height="760"
                        tone="dark"
                        rounded="rounded-3xl"
                        class="aspect-[4/3.6] w-full shadow-nudji-card"
                    />
                </div>
            </div>
        </div>
    </section>

    <x-sections.cta-banner />
@endsection
