@php
    $brand = config('nudji.brand');
    $shop = config('nudji.shop');
    $contact = config('nudji.contact');
    $footerMenu = config('nudji.footer.menu');
    $footerInfo = config('nudji.footer.info');
@endphp

<footer class="bg-brand-950 text-white pt-16 md:pt-24 pb-10 border-t border-white/10">
    <div class="container-nudji">
        {{-- Top Grid: Brand Summary + 3 Link Columns --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 pb-14 border-b border-white/10">
            {{-- Left Brand Column (Clean, no newsletter form) --}}
            <div class="lg:col-span-4 space-y-5">
                <a
                    href="{{ route('home') }}"
                    aria-label="{{ $brand['name'] }} — Back to Home"
                    class="inline-flex items-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-apricot rounded-full pr-1"
                >
                    <x-brand-logo variant="light" size="lg" />
                </a>

                <p class="text-sm text-white/75 leading-relaxed max-w-xs">
                    {{ $brand['tagline'] }} Approx. 240 kcal, 14g protein, and 9g fiber per sachet — just shake with cold or room-temp water.
                </p>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <a
                        href="{{ $brand['instagram_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Nudji Daily Instagram"
                        class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/5 px-4 py-2 text-xs font-medium text-white/90 hover:border-apricot hover:text-apricot transition-colors"
                    >
                        <x-icon name="instagram" class="w-4 h-4" />
                        <span>{{ $brand['instagram_handle'] }}</span>
                    </a>
                    <a
                        href="{{ $shop['shopee_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Nudji Daily Shopee"
                        class="inline-flex items-center gap-2 rounded-full border border-apricot/40 bg-apricot/10 px-4 py-2 text-xs font-semibold text-apricot hover:bg-apricot hover:text-ink transition-colors"
                    >
                        <x-icon name="shop" class="w-4 h-4" />
                        <span>Shop on Shopee</span>
                    </a>
                </div>
            </div>

            {{-- 3 Columns of Links --}}
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-10 sm:gap-8">
                <div>
                    <h3 class="font-display font-bold text-lg uppercase tracking-wider text-apricot mb-4">Menu</h3>
                    <ul class="space-y-2.5 text-sm text-white/75">
                        @foreach ($footerMenu as $item)
                            <li>
                                <a href="{{ route($item['route']) }}" class="hover:text-apricot transition-colors">
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="font-display font-bold text-lg uppercase tracking-wider text-apricot mb-4">Information</h3>
                    <ul class="space-y-2.5 text-sm text-white/75">
                        @foreach ($footerInfo as $item)
                            <li>
                                <a href="{{ route($item['route']) }}" class="hover:text-apricot transition-colors">
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="font-display font-bold text-lg uppercase tracking-wider text-apricot mb-4">Contact</h3>
                    <ul class="space-y-3 text-sm text-white/75">
                        <li>
                            <a href="{{ $brand['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 hover:text-apricot transition-colors">
                                <x-icon name="instagram" class="w-4 h-4 shrink-0 text-apricot" />
                                <span>Instagram {{ $brand['instagram_handle'] }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ $shop['shopee_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 hover:text-apricot transition-colors">
                                <x-icon name="shop" class="w-4 h-4 shrink-0 text-apricot" />
                                <span>{{ $shop['shopee_label'] }}</span>
                            </a>
                        </li>
                        <li class="inline-flex items-start gap-2">
                            <x-icon name="mail" class="w-4 h-4 shrink-0 text-apricot mt-0.5" />
                            <a href="mailto:{{ $contact['email'] }}" class="hover:text-apricot transition-colors break-all">
                                {{ $contact['email'] }}
                            </a>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-icon name="map-pin" class="w-4 h-4 shrink-0 text-apricot mt-0.5" />
                            <span class="text-white/65 leading-relaxed">{{ $contact['address'] }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Giant Full-Width White Rounded Wordmark Card ("nudji daily®") --}}
        <div class="my-10 md:my-12 rounded-3xl bg-white px-5 sm:px-8 md:px-12 py-6 sm:py-9 md:py-12 overflow-hidden">
            <a
                href="{{ route('home') }}"
                aria-label="{{ $brand['wordmark'] }} — Home"
                class="block w-full text-center select-none"
            >
                <x-brand-logo size="giant" />
            </a>
        </div>

        {{-- Bottom Copyright & Trademark Row --}}
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-white/60 pt-2">
            <p>&copy; {{ $brand['copyright_year'] }} {{ $brand['name'] }}. All rights reserved.</p>

            <p class="inline-flex items-center gap-1.5 text-white/70">
                <span>Crafted by</span>
                <span class="font-display font-extrabold text-sm tracking-[0.14em] uppercase text-apricot">{{ $brand['trademark'] ?? 'BENCHCODE™' }}</span>
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('legal.privacy') }}" class="hover:text-apricot transition-colors">Privacy Policy</a>
                <span aria-hidden="true">•</span>
                <a href="{{ route('legal.terms') }}" class="hover:text-apricot transition-colors">Terms &amp; Conditions</a>
                <span aria-hidden="true">•</span>
                <a href="{{ route('sitemap') }}" class="hover:text-apricot transition-colors">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
