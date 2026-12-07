@extends('layouts.app')

@section('content')
    @php
        $shopeeUrl = config('nudji.shop.shopee_url');
    @endphp

    <x-sections.hero-inner
        breadcrumb="Products"
        badge="PRODUCT EXPERIENCE"
        title="CHOOSE YOUR NUDJI DAILY FLAVOR & PACK."
        subtitle="Explore Hojicha, Taro, and our Mix Pack. Practical oatmeal nutrition ready with cold or room-temperature water — zero hot water needed."
    />

    {{-- Filter / Tabs (All, Single, Bundles) + Variant Grid --}}
    <section
        class="section-pad bg-cream"
        x-data="{
            activeTab: 'all',
            matches(variant) {
                if (this.activeTab === 'all') return true;
                return variant.available_in.includes(this.activeTab);
            }
        }"
    >
        <div class="container-nudji">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10" data-reveal>
                <div class="inline-flex flex-wrap items-center gap-2 rounded-full bg-cream-dark p-1.5 border border-brand-900/10 w-fit" role="tablist" aria-label="Filter product format">
                    @foreach (['all' => 'All', 'single' => 'Single', 'bundle' => 'Bundles'] as $key => $label)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeTab === '{{ $key }}').toString()"
                            @click="activeTab = '{{ $key }}'"
                            :class="{
                                'bg-brand-900 text-apricot shadow-sm': activeTab === '{{ $key }}',
                                'text-brand-900 hover:bg-cream': activeTab !== '{{ $key }}'
                            }"
                            class="rounded-full px-5 py-2 text-sm font-semibold transition-all duration-200"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <p class="text-xs text-ink/65 max-w-md md:text-right">
                    {{ $priceNote }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-7">
                @foreach ($variants as $variant)
                    @php
                        $tone = match ($variant['slug']) {
                            'hojicha' => 'hojicha',
                            'taro' => 'taro',
                            default => 'mix',
                        };
                    @endphp
                    <article
                        x-show="matches(@js($variant))"
                        x-transition.opacity.duration.200ms
                        class="nudji-card-hover bg-white border border-brand-900/10 p-6 sm:p-7 flex flex-col justify-between"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-5">
                                <span class="rounded-full bg-cream px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-terracotta">
                                    {{ $variant['badge'] }}
                                </span>
                                <button
                                    type="button"
                                    @click="$store.ui.toggleFavorite('{{ $variant['slug'] }}')"
                                    :aria-pressed="$store.ui.isFavorite('{{ $variant['slug'] }}').toString()"
                                    aria-label="Favorite {{ $variant['name'] }}"
                                    class="w-9 h-9 rounded-full border border-brand-900/15 flex items-center justify-center transition-colors"
                                    :class="$store.ui.isFavorite('{{ $variant['slug'] }}') ? 'bg-terracotta text-white border-terracotta' : 'bg-cream/60 text-brand-900 hover:bg-cream'"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" :fill="$store.ui.isFavorite('{{ $variant['slug'] }}') ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                    </svg>
                                </button>
                            </div>

                            <a href="{{ route('products.show', $variant['slug']) }}" class="block mx-auto w-52 h-52 rounded-full bg-cream p-3 border border-brand-900/10 mb-6 transition-transform duration-300 hover:scale-[1.03]">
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

                            <div class="space-y-2 text-center">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-terracotta/80">
                                    {{ $variant['subtitle'] }}
                                </p>
                                <h2 class="font-display font-extrabold text-3xl sm:text-4xl uppercase text-brand-900 leading-none">
                                    <a href="{{ route('products.show', $variant['slug']) }}" class="hover:text-terracotta transition-colors">
                                        {{ $variant['name'] }}
                                    </a>
                                </h2>
                                <p class="text-sm font-semibold text-brand-900 pt-1">
                                    {{ $variant['price_range'] }}
                                </p>
                                <p class="text-sm text-ink/75 leading-relaxed pt-1">
                                    {{ $variant['short_description'] }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 pt-5 border-t border-brand-900/10 space-y-2.5">
                            <x-button :href="$shopeeUrl" variant="apricot" size="md" :external="true" class="w-full justify-between">
                                Shop on Shopee
                            </x-button>
                            <div class="grid grid-cols-2 gap-2">
                                <a
                                    href="{{ route('products.show', $variant['slug']) }}"
                                    class="inline-flex items-center justify-center rounded-full border border-brand-900/20 px-4 py-2 text-xs font-semibold text-brand-900 hover:bg-brand-900 hover:text-white transition-colors"
                                >
                                    View Details
                                </a>
                                <button
                                    type="button"
                                    @click="$store.ui.addToCart({ slug: '{{ $variant['slug'] }}', name: '{{ $variant['name'] }}', packLabel: '6-Sachet Pack', priceLabel: 'Rp134,000' })"
                                    class="inline-flex items-center justify-center rounded-full bg-cream-dark px-4 py-2 text-xs font-semibold text-brand-900 hover:bg-apricot transition-colors"
                                >
                                    + Save Pick
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Bundle Options Overview --}}
            <div class="mt-16 pt-14 border-t border-brand-900/10">
                <div class="text-center max-w-2xl mx-auto space-y-3 mb-10" data-reveal>
                    <x-section-label>BUNDLE OPTIONS</x-section-label>
                    <h2 class="heading-section text-brand-900">
                        STOCK UP FOR YOUR WEEKLY PACE.
                    </h2>
                    <p class="text-xs sm:text-sm text-ink/70">
                        {{ $priceNote }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach ($packages as $index => $pkg)
                        <div
                            data-reveal
                            data-reveal-delay="{{ $index + 1 }}"
                            class="nudji-card-hover p-6 sm:p-7 border flex flex-col justify-between gap-6 {{ $pkg['id'] === 'pack-12' ? 'bg-brand-900 text-white border-brand-900' : 'bg-cream-dark border-brand-900/10 text-ink' }}"
                        >
                            <div class="space-y-3">
                                <span class="inline-flex rounded-full px-3 py-1 text-[11px] font-semibold uppercase tracking-wider {{ $pkg['id'] === 'pack-12' ? 'bg-apricot text-ink' : 'bg-white text-terracotta' }}">
                                    {{ $pkg['badge'] }}
                                </span>
                                <h3 class="font-display font-extrabold text-3xl uppercase {{ $pkg['id'] === 'pack-12' ? 'text-white' : 'text-brand-900' }}">
                                    {{ $pkg['label'] }}
                                </h3>
                                <p class="font-display font-extrabold text-4xl {{ $pkg['id'] === 'pack-12' ? 'text-apricot' : 'text-terracotta' }}">
                                    {{ $pkg['price'] }}
                                </p>
                                <p class="text-xs {{ $pkg['id'] === 'pack-12' ? 'text-white/70' : 'text-ink/60' }}">
                                    {{ $pkg['price_per_sachet'] }}
                                </p>
                                <p class="text-sm leading-relaxed {{ $pkg['id'] === 'pack-12' ? 'text-white/80' : 'text-ink/75' }}">
                                    {{ $pkg['description'] }}
                                </p>
                            </div>

                            <x-button
                                :href="$shopeeUrl"
                                variant="{{ $pkg['id'] === 'pack-12' ? 'apricot' : 'terracotta' }}"
                                size="sm"
                                :external="true"
                                class="w-full justify-between"
                            >
                                Shop on Shopee
                            </x-button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-sections.nutrition-facts :items="$nutritionSummary" />

    <x-sections.comparison-table :comparison="$comparison" />

    <x-sections.cta-banner />
@endsection
