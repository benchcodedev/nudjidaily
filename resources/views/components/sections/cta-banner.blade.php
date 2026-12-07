@props(['data' => null])

@php
    $cta = $data ?? config('nudji_content.pages.home.cta_banner');
    $shopeeUrl = config('nudji.shop.shopee_url');
    $instagramUrl = config('nudji.brand.instagram_url');
    $instagramHandle = config('nudji.brand.instagram_handle');
    $skyExists = file_exists(public_path('images/' . ltrim($cta['sky_image'], '/')));
@endphp

<section class="pb-16 md:pb-24 pt-6 bg-cream">
    <div class="container-nudji">
        <div
            data-reveal
            class="relative rounded-[2rem] overflow-hidden cta-sky-bg shadow-nudji-card border border-brand-900/10 min-h-[420px] md:min-h-[460px]"
        >
            @if ($skyExists)
                <img
                    src="{{ asset('images/' . ltrim($cta['sky_image'], '/')) }}"
                    alt="Bright sunny sky with soft white clouds"
                    width="1440"
                    height="620"
                    loading="lazy"
                    decoding="async"
                    class="absolute inset-0 w-full h-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-brand-950/20 via-transparent to-transparent" aria-hidden="true"></div>
            @endif

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-end p-6 sm:p-10 md:p-12">
                <div class="lg:col-span-6">
                    <div class="rounded-3xl bg-white/95 backdrop-blur-md p-6 sm:p-8 shadow-xl border border-white max-w-lg space-y-5">
                        <div class="space-y-2 text-center sm:text-left">
                            <x-section-label>START TODAY</x-section-label>
                            <h2 class="heading-section text-brand-900">
                                {{ $cta['heading'] }}
                            </h2>
                            <p class="text-sm text-ink/75 leading-relaxed">
                                {{ $cta['subtitle'] }}
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center gap-5 pt-1">
                            <x-qr-code />

                            <div class="flex flex-col gap-3 w-full sm:w-auto flex-1">
                                <x-button :href="$shopeeUrl" variant="terracotta" size="md" :external="true" class="w-full justify-between">
                                    Shop Now
                                </x-button>
                                <x-button :href="$instagramUrl" variant="outline-dark" size="md" :external="true" class="w-full justify-between">
                                    {{ $instagramHandle }}
                                </x-button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 flex justify-center lg:justify-end">
                    <div class="w-full max-w-[360px]">
                        <x-image-slot
                            :src="$cta['product_image']"
                            :alt="$cta['product_alt']"
                            width="720"
                            height="760"
                            tone="terracotta"
                            rounded="rounded-3xl"
                            class="aspect-[4/4.2] w-full shadow-2xl border-4 border-white/75"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
