@props([
    'variants',
    'label' => 'FLAVOR LINEUP',
    'heading' => 'FIND YOUR EVERYDAY FAVORITE.',
    'subtitle' => 'Pick your signature flavor or grab the Mix Pack so you can switch between Hojicha and Taro all week.',
    'showAllButton' => true,
    'initialSlide' => 1,
])

<section class="section-pad bg-cream overflow-hidden" data-flavors-carousel-root>
    <div class="container-nudji">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end mb-10 md:mb-12" data-reveal>
            <div class="lg:col-span-6 space-y-4">
                <x-section-label>{{ $label }}</x-section-label>
                <h2 class="heading-section text-brand-900">
                    {{ $heading }}
                </h2>
            </div>

            <div class="lg:col-span-6 flex flex-col sm:flex-row lg:justify-end sm:items-end gap-4">
                <div class="space-y-3 max-w-sm lg:text-right">
                    <p class="text-sm text-ink/75 leading-relaxed">
                        {{ $subtitle }}
                    </p>
                    @if ($showAllButton)
                        <div class="flex items-center lg:justify-end gap-3">
                            <x-button :href="route('products.index')" variant="dark" size="sm">
                                View All Flavors
                            </x-button>
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button
                        type="button"
                        data-swiper-prev
                        aria-label="Previous flavor"
                        class="w-10 h-10 rounded-full border border-brand-900/20 bg-white text-brand-900 flex items-center justify-center hover:bg-terracotta hover:text-white hover:border-terracotta transition-colors"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12.5 8h-9" />
                            <path d="M7.5 4l-4 4 4 4" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        data-swiper-next
                        aria-label="Next flavor"
                        class="w-10 h-10 rounded-full border border-brand-900/20 bg-white text-brand-900 flex items-center justify-center hover:bg-terracotta hover:text-white hover:border-terracotta transition-colors"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3.5 8h9" />
                            <path d="M8.5 4l4 4-4 4" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div
            class="swiper flavors-swiper"
            data-flavors-swiper
            data-initial-slide="{{ min($initialSlide, max(count($variants) - 1, 0)) }}"
        >
            <div class="swiper-wrapper items-stretch">
                @foreach ($variants as $variant)
                    @php
                        $tone = match ($variant['slug']) {
                            'hojicha' => 'hojicha',
                            'taro' => 'taro',
                            default => 'mix',
                        };
                    @endphp
                    <div class="swiper-slide h-auto">
                        <article class="flavor-card h-full rounded-3xl bg-white border border-brand-900/10 p-6 sm:p-7 flex flex-col justify-between text-center relative">
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="inline-flex items-center rounded-full bg-cream px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-terracotta">
                                    {{ $variant['badge'] }}
                                </span>

                                <button
                                    type="button"
                                    @click="$store.ui.toggleFavorite('{{ $variant['slug'] }}')"
                                    :aria-pressed="$store.ui.isFavorite('{{ $variant['slug'] }}').toString()"
                                    aria-label="Save {{ $variant['name'] }} as favorite"
                                    class="w-9 h-9 rounded-full border border-brand-900/15 flex items-center justify-center transition-colors"
                                    :class="$store.ui.isFavorite('{{ $variant['slug'] }}') ? 'bg-terracotta text-white border-terracotta' : 'bg-cream/60 text-brand-900 hover:bg-cream'"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" :fill="$store.ui.isFavorite('{{ $variant['slug'] }}') ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                    </svg>
                                </button>
                            </div>

                            <a href="{{ route('products.show', $variant['slug']) }}" class="block mx-auto my-2 w-44 h-44 sm:w-52 sm:h-52 rounded-full bg-cream p-3 border border-brand-900/10 transition-transform duration-300 hover:scale-[1.03]">
                                <x-image-slot
                                    :src="$variant['image']"
                                    :alt="'Nudji Daily ' . $variant['name'] . ' flavor'"
                                    width="460"
                                    height="460"
                                    :tone="$tone"
                                    rounded="rounded-full"
                                    :compact="true"
                                    class="w-full h-full"
                                />
                            </a>

                            <div class="mt-5 space-y-2.5 flex-1 flex flex-col justify-between">
                                <div class="space-y-2">
                                    <h3 class="font-display font-extrabold text-3xl uppercase text-brand-900 leading-none">
                                        <a href="{{ route('products.show', $variant['slug']) }}" class="hover:text-terracotta transition-colors">
                                            {{ $variant['name'] }}
                                        </a>
                                    </h3>
                                    <p class="text-xs font-medium uppercase tracking-widest text-terracotta/85">
                                        {{ $variant['price_range'] }}
                                    </p>
                                    <p class="text-sm text-ink/75 leading-relaxed line-clamp-3">
                                        {{ $variant['short_description'] }}
                                    </p>
                                </div>

                                <div class="pt-5">
                                    <a
                                        href="{{ route('products.show', $variant['slug']) }}"
                                        class="flavor-card-cta group inline-flex w-full items-center justify-center gap-2 rounded-full border border-brand-900/20 bg-cream/70 px-5 py-2.5 text-sm font-semibold text-brand-900 hover:bg-terracotta hover:text-white hover:border-terracotta transition-colors"
                                    >
                                        <span>View Details</span>
                                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3.5 8h9" />
                                            <path d="M8.5 4l4 4-4 4" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="swiper-pagination !bottom-0"></div>
        </div>
    </div>
</section>
