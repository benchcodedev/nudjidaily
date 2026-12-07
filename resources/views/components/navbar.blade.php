@php
    $navItems = config('nudji.nav');
    $shopeeUrl = config('nudji.shop.shopee_url');
    $brandName = config('nudji.brand.name');
@endphp

<header
    x-data="{
        scrolled: false,
        mobileOpen: false,
        init() {
            const onScroll = () => { this.scrolled = window.scrollY > 40; };
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });
        }
    }"
    @keydown.escape.window="mobileOpen = false; $store.ui.searchOpen = false; $store.ui.cartOpen = false"
    :class="scrolled
        ? 'bg-brand-900/95 backdrop-blur-md shadow-lg border-b border-white/10 py-3'
        : 'bg-transparent border-b border-transparent py-5'"
    class="fixed top-0 inset-x-0 z-50 transition-all duration-300"
>
    <div class="container-nudji flex items-center justify-between gap-4">
        {{-- Left: Authentic Nudji Lowercase Oat-Dot Brand Logo --}}
        <a
            href="{{ route('home') }}"
            class="inline-flex items-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-apricot rounded-full pr-1"
            aria-label="{{ $brandName }} — Back to Home"
        >
            <x-brand-logo variant="light" size="md" />
        </a>

        {{-- Center: Primary Navigation Links (Desktop) --}}
        <nav aria-label="Main Navigation" class="hidden lg:flex items-center gap-1 xl:gap-2">
            @foreach ($navItems as $item)
                @php
                    $isActive = request()->routeIs(...$item['match']);
                @endphp
                <a
                    href="{{ route($item['route']) }}"
                    @if($isActive) aria-current="page" @endif
                    class="relative px-3.5 py-2 text-sm font-medium rounded-full transition-colors duration-200 {{ $isActive ? 'text-apricot bg-white/10' : 'text-white/85 hover:text-white hover:bg-white/5' }}"
                >
                    {{ $item['label'] }}
                    @if ($isActive)
                        <span class="absolute left-1/2 -bottom-0.5 -translate-x-1/2 w-1.5 h-1.5 rounded-full bg-apricot" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Right: Search, Cart with Badge, Primary CTA, Mobile Hamburger --}}
        <div class="flex items-center gap-2 sm:gap-2.5">
            <button
                type="button"
                @click="$store.ui.searchOpen = true"
                aria-label="Search flavors or articles"
                class="inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white/90 hover:text-apricot hover:bg-white/10 transition-colors"
            >
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg>
            </button>

            <button
                type="button"
                @click="$store.ui.cartOpen = true"
                aria-label="Open saved shopping list"
                class="relative inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white/90 hover:text-apricot hover:bg-white/10 transition-colors"
            >
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 8h12l-1 12H7L6 8Z" />
                    <path d="M9 8V6a3 3 0 0 1 6 0v2" />
                </svg>
                <span
                    x-text="$store.ui.cartCount"
                    class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-apricot text-ink text-[10px] font-bold flex items-center justify-center leading-none"
                >0</span>
            </button>

            <div class="hidden sm:block">
                <x-button :href="$shopeeUrl" variant="apricot" size="sm" :external="true">
                    Shop Now
                </x-button>
            </div>

            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="mobile-nav-drawer"
                aria-label="Open navigation menu"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full border border-white/20 text-white hover:bg-white/10 transition-colors"
            >
                <svg x-show="!mobileOpen" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg x-show="mobileOpen" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6l-12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer Backdrop --}}
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition.opacity.duration.200ms
        @click="mobileOpen = false"
        class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden"
        aria-hidden="true"
    ></div>

    {{-- Mobile Navigation Drawer --}}
    <div
        id="mobile-nav-drawer"
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed top-0 right-0 z-50 h-dvh w-[84vw] max-w-[340px] bg-brand-900 text-white shadow-2xl border-l border-white/10 flex flex-col justify-between p-6 lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Nudji Daily Mobile Menu"
    >
        <div>
            <div class="flex items-center justify-between pb-6 border-b border-white/10">
                <a href="{{ route('home') }}" @click="mobileOpen = false">
                    <x-brand-logo variant="light" size="md" />
                </a>
                <button
                    type="button"
                    @click="mobileOpen = false"
                    aria-label="Close menu"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-white/20 text-white hover:bg-white/10"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M6 6l12 12M18 6l-12 12" />
                    </svg>
                </button>
            </div>

            <nav aria-label="Mobile Navigation" class="mt-6 flex flex-col gap-1.5">
                @foreach ($navItems as $item)
                    @php
                        $isActive = request()->routeIs(...$item['match']);
                    @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @click="mobileOpen = false"
                        @if($isActive) aria-current="page" @endif
                        class="flex items-center justify-between px-4 py-3 rounded-2xl font-display font-bold text-2xl uppercase tracking-wide transition-colors {{ $isActive ? 'bg-apricot text-ink' : 'text-white/90 hover:bg-white/10' }}"
                    >
                        <span>{{ $item['label'] }}</span>
                        @if ($isActive)
                            <span class="w-2 h-2 rounded-full bg-brand-900"></span>
                        @endif
                    </a>
                @endforeach

                <div class="mt-4 pt-4 border-t border-white/10 flex flex-wrap gap-2">
                    <a href="{{ route('lifestyle') }}" @click="mobileOpen = false" class="text-xs font-medium text-white/80 hover:text-apricot px-3 py-1.5 rounded-full bg-white/5">Lifestyle Stories</a>
                    <a href="{{ route('reviews') }}" @click="mobileOpen = false" class="text-xs font-medium text-white/80 hover:text-apricot px-3 py-1.5 rounded-full bg-white/5">Reviews</a>
                </div>
            </nav>
        </div>

        <div class="pt-6 border-t border-white/10 space-y-3">
            <x-button :href="$shopeeUrl" variant="apricot" size="md" :external="true" class="w-full justify-between">
                Shop Now on Shopee
            </x-button>
            <p class="text-xs text-white/60 text-center">
                Instagram <a href="{{ config('nudji.brand.instagram_url') }}" target="_blank" rel="noopener noreferrer" class="text-apricot hover:underline">{{ config('nudji.brand.instagram_handle') }}</a>
            </p>
        </div>
    </div>
</header>
