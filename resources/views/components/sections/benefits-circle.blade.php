@props(['data'])

<section class="section-pad bg-cream-dark/55 border-y border-brand-900/10">
    <div class="container-nudji">
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-12 md:mb-16" data-reveal>
            <x-section-label>{{ $data['label'] }}</x-section-label>
            <h2 class="heading-section text-brand-900">
                {{ $data['heading'] }}
            </h2>
            <p class="text-sm sm:text-base text-ink/75 max-w-xl mx-auto">
                {{ $data['subtitle'] }}
            </p>
        </div>

        {{-- Desktop: 3 points left | Large Dark Espresso Circle center | 3 points right. Mobile: 1 column. --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-center">
            <div class="order-1 lg:order-2 lg:col-span-4 flex justify-center" data-reveal>
                <div class="relative w-[260px] h-[260px] sm:w-[320px] sm:h-[320px] lg:w-[330px] lg:h-[330px] xl:w-[360px] xl:h-[360px] rounded-full bg-brand-900 p-5 sm:p-6 shadow-2xl flex items-center justify-center ring-8 ring-cream">
                    <x-image-slot
                        :src="$data['center_image']"
                        :alt="$data['center_image_alt']"
                        width="640"
                        height="640"
                        tone="dark"
                        rounded="rounded-full"
                        :compact="true"
                        class="w-full h-full border border-apricot/30"
                    />

                    <span class="absolute -bottom-3 left-1/2 -translate-x-1/2 rounded-full bg-terracotta text-white font-display font-extrabold text-sm uppercase tracking-wider px-4 py-1 shadow-md whitespace-nowrap">
                        PER SACHET • NUDJI DAILY
                    </span>
                </div>
            </div>

            <div class="order-2 lg:order-1 lg:col-span-4 space-y-5 sm:space-y-7">
                @foreach ($data['left'] as $index => $item)
                    <div
                        data-reveal
                        data-reveal-delay="{{ $index + 1 }}"
                        class="flex items-start gap-4 lg:flex-row-reverse lg:text-right bg-cream/85 lg:bg-transparent rounded-2xl lg:rounded-none p-4 lg:p-0 border border-brand-900/10 lg:border-0"
                    >
                        <div class="w-11 h-11 rounded-full bg-terracotta text-white flex items-center justify-center shrink-0 shadow-sm ring-4 ring-white">
                            <x-icon :name="$item['icon']" class="w-5 h-5" />
                        </div>
                        <div class="space-y-1">
                            <h3 class="font-display font-bold text-xl sm:text-2xl uppercase text-brand-900 leading-none">
                                {{ $item['title'] }}
                            </h3>
                            <p class="text-sm text-ink/75 leading-relaxed">
                                {{ $item['description'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="order-3 lg:order-3 lg:col-span-4 space-y-5 sm:space-y-7">
                @foreach ($data['right'] as $index => $item)
                    <div
                        data-reveal
                        data-reveal-delay="{{ $index + 1 }}"
                        class="flex items-start gap-4 bg-cream/85 lg:bg-transparent rounded-2xl lg:rounded-none p-4 lg:p-0 border border-brand-900/10 lg:border-0"
                    >
                        <div class="w-11 h-11 rounded-full bg-terracotta text-white flex items-center justify-center shrink-0 shadow-sm ring-4 ring-white">
                            <x-icon :name="$item['icon']" class="w-5 h-5" />
                        </div>
                        <div class="space-y-1">
                            <h3 class="font-display font-bold text-xl sm:text-2xl uppercase text-brand-900 leading-none">
                                {{ $item['title'] }}
                            </h3>
                            <p class="text-sm text-ink/75 leading-relaxed">
                                {{ $item['description'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
