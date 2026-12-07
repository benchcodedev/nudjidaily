@php
    $seoTitle = $seo['title'] ?? config('nudji.seo.default_title');
    $seoDescription = $seo['description'] ?? config('nudji.seo.default_description');
    $ogType = $seo['og_type'] ?? 'website';
    $canonicalUrl = url()->current();
    $shopeeUrl = config('nudji.shop.shopee_url');

    $searchableVariants = collect(config('nudji_content.products.variants'))->map(fn ($v) => [
        'type' => 'Product',
        'title' => $v['name'] . ' — ' . $v['subtitle'],
        'excerpt' => $v['short_description'],
        'url' => route('products.show', $v['slug']),
    ]);

    $searchableArticles = collect(config('nudji_content.articles.items'))->map(fn ($a) => [
        'type' => 'Article • ' . $a['category'],
        'title' => $a['title'],
        'excerpt' => $a['excerpt'],
        'url' => route('resources.show', $a['slug']),
    ]);

    $searchIndex = $searchableVariants->merge($searchableArticles)->values()->all();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    {{-- Open Graph & Twitter Meta --}}
    <meta property="og:site_name" content="{{ config('nudji.brand.name') }}">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="theme-color" content="#3D1C10">

    {{-- Google Fonts: Barlow Condensed (headings), DM Sans (body), Nunito (nudji rounded wordmark) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&family=Nunito:wght@800;900&display=swap" rel="stylesheet">

    <script>document.documentElement.classList.add('js-enabled');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-cream text-ink font-sans selection:bg-apricot selection:text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-full focus:bg-apricot focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-ink">
        Skip to main content
    </a>

    <x-navbar />

    <main id="main-content" class="flex-1 page-enter">
        @yield('content')
    </main>

    <x-footer />

    {{-- Global Search Modal (Alpine.js) --}}
    <div
        x-data="{
            query: '',
            items: @js($searchIndex),
            get filtered() {
                const q = this.query.trim().toLowerCase();
                if (!q) return this.items.slice(0, 6);
                return this.items.filter(item =>
                    item.title.toLowerCase().includes(q) ||
                    item.excerpt.toLowerCase().includes(q) ||
                    item.type.toLowerCase().includes(q)
                );
            }
        }"
        x-show="$store.ui.searchOpen"
        x-cloak
        x-transition.opacity.duration.200ms
        class="fixed inset-0 z-[70] flex items-start justify-center bg-black/65 backdrop-blur-sm p-4 pt-20 sm:pt-28"
        role="dialog"
        aria-modal="true"
        aria-label="Search Nudji Daily"
        @click.self="$store.ui.searchOpen = false"
    >
        <div class="w-full max-w-xl rounded-3xl bg-cream text-ink shadow-2xl border border-brand-900/15 overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-brand-900/10 bg-white">
                <svg class="w-5 h-5 text-brand-900/60 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg>
                <label for="global-search-input" class="sr-only">Search flavors or articles</label>
                <input
                    id="global-search-input"
                    type="search"
                    x-model="query"
                    x-effect="if ($store.ui.searchOpen) { $nextTick(() => $el.focus()) }"
                    placeholder="Search flavors (Hojicha, Taro, Mix Pack) or articles..."
                    class="w-full bg-transparent text-sm sm:text-base text-ink placeholder:text-ink/45 focus:outline-none"
                >
                <button
                    type="button"
                    @click="$store.ui.searchOpen = false"
                    aria-label="Close search"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-full hover:bg-cream text-ink/70"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M6 6l12 12M18 6l-12 12" />
                    </svg>
                </button>
            </div>

            <div class="max-h-[60vh] overflow-y-auto p-3 space-y-1.5">
                <template x-if="filtered.length === 0">
                    <p class="py-8 text-center text-sm text-ink/60">No matches found for "<span x-text="query"></span>".</p>
                </template>
                <template x-for="item in filtered" :key="item.url">
                    <a
                        :href="item.url"
                        @click="$store.ui.searchOpen = false"
                        class="block rounded-2xl p-3.5 hover:bg-white transition-colors"
                    >
                        <span class="inline-block text-[10px] font-semibold uppercase tracking-[0.14em] text-terracotta bg-apricot/35 px-2.5 py-0.5 rounded-full mb-1" x-text="item.type"></span>
                        <h3 class="font-display font-bold text-lg uppercase text-ink leading-tight" x-text="item.title"></h3>
                        <p class="text-xs text-ink/65 line-clamp-1 mt-0.5" x-text="item.excerpt"></p>
                    </a>
                </template>
            </div>
        </div>
    </div>

    {{-- Global Quick Bag Drawer (Alpine.js — Frontend Only -> Checkout on Shopee) --}}
    <div
        x-show="$store.ui.cartOpen"
        x-cloak
        x-transition.opacity.duration.200ms
        class="fixed inset-0 z-[70] flex justify-end bg-black/60 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-label="Nudji Daily Saved Bag"
        @click.self="$store.ui.cartOpen = false"
    >
        <div class="w-full max-w-md h-dvh bg-cream text-ink shadow-2xl flex flex-col justify-between p-6 overflow-y-auto">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-brand-900/10">
                    <div>
                        <h2 class="font-display font-extrabold text-2xl uppercase text-brand-900">Your Saved Picks</h2>
                        <p class="text-xs text-ink/60">Quick list before checking out on Shopee</p>
                    </div>
                    <button
                        type="button"
                        @click="$store.ui.cartOpen = false"
                        aria-label="Close bag"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-brand-900/15 hover:bg-white"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M6 6l12 12M18 6l-12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-5 space-y-3">
                    <template x-if="$store.ui.cart.length === 0">
                        <div class="rounded-3xl bg-cream-dark/70 p-6 text-center space-y-3">
                            <p class="font-display font-bold text-xl uppercase text-brand-900">Your bag is empty</p>
                            <p class="text-sm text-ink/70">Explore Hojicha, Taro, or our Mix Pack to save your picks or shop straight on Shopee.</p>
                            <a href="{{ route('products.index') }}" @click="$store.ui.cartOpen = false" class="inline-flex items-center gap-1.5 text-sm font-semibold text-terracotta underline underline-offset-4">
                                Explore All Flavors
                            </a>
                        </div>
                    </template>

                    <template x-for="item in $store.ui.cart" :key="item.key">
                        <div class="rounded-2xl bg-white p-4 border border-brand-900/10 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-display font-bold text-lg uppercase text-brand-900 leading-tight" x-text="item.name"></p>
                                <p class="text-xs text-ink/65" x-text="item.packLabel + ' • ' + item.priceLabel"></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="$store.ui.updateQty(item.key, -1)" aria-label="Decrease quantity" class="w-7 h-7 rounded-full border border-brand-900/20 text-sm font-bold hover:bg-cream">−</button>
                                <span class="text-sm font-semibold min-w-[18px] text-center" x-text="item.qty"></span>
                                <button type="button" @click="$store.ui.updateQty(item.key, 1)" aria-label="Increase quantity" class="w-7 h-7 rounded-full border border-brand-900/20 text-sm font-bold hover:bg-cream">+</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="pt-5 border-t border-brand-900/10 space-y-3">
                <x-button :href="$shopeeUrl" variant="apricot" size="md" :external="true" class="w-full justify-between">
                    Continue to Shopee
                </x-button>
                <template x-if="$store.ui.cart.length > 0">
                    <button type="button" @click="$store.ui.clearCart()" class="w-full text-center text-xs text-ink/55 hover:text-terracotta underline underline-offset-4">
                        Clear saved list
                    </button>
                </template>
            </div>
        </div>
    </div>
</body>
</html>
