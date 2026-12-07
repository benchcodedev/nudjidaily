@extends('layouts.app')

@section('content')
    @php
        $shopeeUrl = config('nudji.shop.shopee_url');
        $tone = match ($variant['slug']) {
            'hojicha' => 'hojicha',
            'taro' => 'taro',
            default => 'mix',
        };
        $defaultPack = collect($packages)->firstWhere('id', 'pack-6') ?? $packages[0];
    @endphp

    <section class="hero-botanical-bg text-white pt-28 pb-10">
        <div class="container-nudji">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-white/70">
                <a href="{{ route('home') }}" class="hover:text-apricot transition-colors">Home</a>
                <span aria-hidden="true" class="text-white/40">/</span>
                <a href="{{ route('products.index') }}" class="hover:text-apricot transition-colors">Products</a>
                <span aria-hidden="true" class="text-white/40">/</span>
                <span class="text-apricot font-medium" aria-current="page">{{ $variant['name'] }}</span>
            </nav>
        </div>
    </section>

    <section
        class="section-pad bg-cream"
        x-data="{
            activeImage: 0,
            selectedPackId: '{{ $defaultPack['id'] }}',
            activeTab: 'description',
            packages: @js($packages),
            get selectedPack() {
                return this.packages.find(p => p.id === this.selectedPackId) || this.packages[0];
            }
        }"
    >
        <div class="container-nudji">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                {{-- Left Column: Interactive Photo Gallery --}}
                <div class="lg:col-span-6 space-y-4">
                    <div class="rounded-3xl bg-white p-4 sm:p-5 border border-brand-900/10 shadow-nudji-card">
                        @foreach ($variant['gallery'] as $idx => $media)
                            <div x-show="activeImage === {{ $idx }}" @if($idx > 0) x-cloak @endif>
                                <x-image-slot
                                    :src="$media['file']"
                                    :alt="$media['alt']"
                                    width="900"
                                    height="900"
                                    :eager="$idx === 0"
                                    :tone="$tone"
                                    rounded="rounded-2xl"
                                    class="aspect-square w-full"
                                />
                            </div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        @foreach ($variant['gallery'] as $idx => $media)
                            <button
                                type="button"
                                @click="activeImage = {{ $idx }}"
                                :class="activeImage === {{ $idx }} ? 'ring-2 ring-terracotta border-terracotta' : 'border-brand-900/15 opacity-75 hover:opacity-100'"
                                class="rounded-2xl bg-white p-1.5 border transition-all overflow-hidden text-left"
                                aria-label="View photo {{ $idx + 1 }}: {{ $media['alt'] }}"
                            >
                                <x-image-slot
                                    :src="$media['file']"
                                    :alt="$media['alt']"
                                    width="260"
                                    height="260"
                                    :tone="$tone"
                                    rounded="rounded-xl"
                                    :compact="true"
                                    class="aspect-square w-full"
                                />
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Right Column: Details, Pack Radio Pills, Shopee CTA, Nutrition --}}
                <div class="lg:col-span-6 space-y-6">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-4">
                            <x-section-label>{{ $variant['badge'] }}</x-section-label>
                            <button
                                type="button"
                                @click="$store.ui.toggleFavorite('{{ $variant['slug'] }}')"
                                :aria-pressed="$store.ui.isFavorite('{{ $variant['slug'] }}').toString()"
                                class="inline-flex items-center gap-1.5 rounded-full border border-brand-900/15 px-3.5 py-1.5 text-xs font-semibold transition-colors"
                                :class="$store.ui.isFavorite('{{ $variant['slug'] }}') ? 'bg-terracotta text-white border-terracotta' : 'bg-white text-brand-900 hover:bg-cream-dark'"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" :fill="$store.ui.isFavorite('{{ $variant['slug'] }}') ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                </svg>
                                <span x-text="$store.ui.isFavorite('{{ $variant['slug'] }}') ? 'Saved' : 'Favorite'"></span>
                            </button>
                        </div>

                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-terracotta">
                            {{ $variant['subtitle'] }}
                        </p>
                        <h1 class="heading-display text-brand-900">
                            NUDJI DAILY {{ $variant['name'] }}
                        </h1>
                        <p class="text-base text-ink/80 leading-relaxed">
                            {{ $variant['description'] }}
                        </p>
                    </div>

                    {{-- Package Radio Pills --}}
                    <div class="space-y-3 pt-2">
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-xs font-bold uppercase tracking-[0.14em] text-brand-900">Select Pack Size</span>
                            <span class="font-display font-extrabold text-2xl text-terracotta" x-text="selectedPack.price"></span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5" role="radiogroup" aria-label="Nudji Daily pack options">
                            @foreach ($packages as $pkg)
                                <button
                                    type="button"
                                    role="radio"
                                    :aria-checked="(selectedPackId === '{{ $pkg['id'] }}').toString()"
                                    @click="selectedPackId = '{{ $pkg['id'] }}'"
                                    :class="{
                                        'bg-brand-900 text-white border-brand-900 shadow-md': selectedPackId === '{{ $pkg['id'] }}',
                                        'bg-white text-ink border-brand-900/15 hover:border-terracotta/50': selectedPackId !== '{{ $pkg['id'] }}'
                                    }"
                                    class="rounded-2xl border p-3.5 text-left transition-all"
                                >
                                    <span class="block text-xs font-bold leading-snug">{{ $pkg['label'] }}</span>
                                    <span
                                        class="block text-sm font-display font-extrabold uppercase mt-1"
                                        :class="selectedPackId === '{{ $pkg['id'] }}' ? 'text-apricot' : 'text-terracotta'"
                                    >{{ $pkg['price'] }}</span>
                                </button>
                            @endforeach
                        </div>
                        <p class="text-[11px] text-ink/60">{{ $priceNote }}</p>
                    </div>

                    {{-- Buy on Shopee + Save to Quick Bag --}}
                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                        <x-button :href="$shopeeUrl" variant="apricot" size="lg" :external="true" class="flex-1 justify-between">
                            Buy on Shopee
                        </x-button>
                        <button
                            type="button"
                            @click="$store.ui.addToCart({ slug: '{{ $variant['slug'] }}', name: '{{ $variant['name'] }}', packLabel: selectedPack.label, priceLabel: selectedPack.price })"
                            class="inline-flex items-center justify-center rounded-full border border-brand-900/25 bg-white px-6 py-3 text-sm font-semibold text-brand-900 hover:bg-brand-900 hover:text-white transition-colors"
                        >
                            + Save to List
                        </button>
                    </div>

                    {{-- Per Sachet Nutrition Quick Panel --}}
                    <div class="rounded-3xl bg-brand-900 text-white p-6 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="font-display font-bold text-xl uppercase text-apricot">Per Sachet Snapshot</h2>
                            <span class="text-xs text-white/70">No hot water needed</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach (config('nudji.nutrition_summary') as $stat)
                                <div class="rounded-2xl bg-white/10 px-3.5 py-3 text-center">
                                    <p class="font-display font-extrabold text-2xl text-apricot leading-none">
                                        {{ $stat['value'] }}<span class="text-sm ml-0.5 text-white">{{ $stat['unit'] }}</span>
                                    </p>
                                    <p class="mt-1 text-[11px] text-white/75">{{ $stat['label'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Quick How To Use Mini Strip --}}
                    <div class="rounded-3xl bg-cream-dark/80 border border-brand-900/10 p-5 space-y-3">
                        <h2 class="font-display font-bold text-lg uppercase text-brand-900">Quick Prep Guide</h2>
                        <ol class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs text-ink/80">
                            @foreach ($howToUseSteps as $step)
                                <li class="rounded-2xl bg-white/85 p-3 space-y-1">
                                    <span class="font-display font-extrabold text-base text-terracotta">{{ $step['number'] }}. {{ $step['title'] }}</span>
                                    <p class="leading-snug text-ink/70">{{ $step['description'] }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>

            {{-- Detail Tabs (Description / Nutrition / How to Use) --}}
            <div class="mt-14 md:mt-16 rounded-3xl bg-white border border-brand-900/10 shadow-nudji-card p-6 sm:p-8 md:p-10">
                <div class="flex flex-wrap gap-2 border-b border-brand-900/10 pb-5 mb-6" role="tablist" aria-label="Product details">
                    @foreach (['description' => 'Description', 'nutrition' => 'Nutrition', 'how-to-use' => 'How to Use'] as $tabKey => $tabLabel)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeTab === '{{ $tabKey }}').toString()"
                            @click="activeTab = '{{ $tabKey }}'"
                            :class="{
                                'bg-brand-900 text-apricot': activeTab === '{{ $tabKey }}',
                                'bg-cream text-brand-900 hover:bg-cream-dark': activeTab !== '{{ $tabKey }}'
                            }"
                            class="rounded-full px-5 py-2 text-sm font-semibold transition-colors"
                        >
                            {{ $tabLabel }}
                        </button>
                    @endforeach
                </div>

                {{-- Tab 1: Description --}}
                <div x-show="activeTab === 'description'" class="space-y-4 max-w-3xl">
                    <h2 class="heading-card text-brand-900">Flavor Notes &amp; Experience</h2>
                    <p class="text-base text-ink/80 leading-relaxed">{{ $variant['description'] }}</p>
                    <ul class="space-y-2 pt-2">
                        @foreach ($variant['taste_notes'] as $note)
                            <li class="flex items-center gap-2.5 text-sm text-ink/80">
                                <span class="w-5 h-5 rounded-full bg-apricot text-ink flex items-center justify-center shrink-0">
                                    <x-icon name="check" class="w-3.5 h-3.5" />
                                </span>
                                <span>{{ $note }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="text-sm text-terracotta font-semibold pt-2">
                        Best for: <span class="font-normal text-ink/80">{{ $variant['best_for'] }}</span>
                    </p>
                </div>

                {{-- Tab 2: Nutrition --}}
                <div x-show="activeTab === 'nutrition'" x-cloak class="space-y-4 max-w-2xl">
                    <h2 class="heading-card text-brand-900">Nutrition Facts per Sachet</h2>
                    <dl class="divide-y divide-brand-900/10 border-y border-brand-900/10">
                        @foreach ($variant['nutrition'] as $row)
                            <div class="py-3.5 flex items-center justify-between gap-4 text-sm">
                                <dt class="font-medium text-ink/75">{{ $row['label'] }}</dt>
                                <dd class="font-semibold text-brand-900 text-right">{{ $row['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <p class="text-xs text-ink/60">
                        Please refer to the official package label for complete ingredient and allergen listings. (TODO: confirm with client if a full nutrition facts table should be added.)
                    </p>
                </div>

                {{-- Tab 3: How to Use --}}
                <div x-show="activeTab === 'how-to-use'" x-cloak class="space-y-4 max-w-3xl">
                    <h2 class="heading-card text-brand-900">How to Prepare {{ $variant['name'] }}</h2>
                    <ol class="space-y-3 text-sm sm:text-base text-ink/80">
                        @foreach ($howToUseSteps as $step)
                            <li class="flex items-start gap-3">
                                <span class="w-7 h-7 rounded-full bg-terracotta text-white font-display font-bold text-sm flex items-center justify-center shrink-0 mt-0.5">{{ $step['number'] }}</span>
                                <div>
                                    <strong class="text-brand-900">{{ $step['title'] }}:</strong>
                                    <span>{{ $step['description'] }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <div class="pt-2">
                        <a href="{{ route('how-to-use') }}" class="text-sm font-semibold text-terracotta underline underline-offset-4 hover:text-brand-900">
                            Read full preparation guide &amp; FAQ →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-sections.flavors-carousel
        :variants="$allVariants"
        label="EXPLORE MORE"
        heading="OTHER NUDJI DAILY FLAVORS."
        subtitle="Try every flavor or grab our Mix Pack to switch between Hojicha and Taro all week."
        :initialSlide="0"
    />

    <x-sections.cta-banner />
@endsection
