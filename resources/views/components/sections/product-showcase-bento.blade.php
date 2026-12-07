@props(['data'])

<section class="section-pad bg-cream">
    <div class="container-nudji">
        {{-- Section Header Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end mb-10 md:mb-12" data-reveal>
            <div class="lg:col-span-7 space-y-4">
                <x-section-label>{{ $data['label'] }}</x-section-label>
                <h2 class="heading-section text-brand-900">
                    {{ $data['heading'] }}
                </h2>
            </div>
            <div class="lg:col-span-5 lg:text-right">
                <p class="text-sm sm:text-base text-ink/75 leading-relaxed lg:ml-auto max-w-md">
                    {{ $data['subtitle'] }}
                </p>
            </div>
        </div>

        {{-- Mixed Bento Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 md:gap-5">
            {{-- Left Column Stack (4 cols) --}}
            <div class="lg:col-span-4 flex flex-col gap-4 md:gap-5">
                {{-- Dark Espresso Card: SHAKE. SIP. GO. --}}
                <div data-reveal class="nudji-card-hover bg-brand-900 text-white p-7 sm:p-8 flex flex-col justify-between min-h-[210px]">
                    <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-widest text-apricot">
                        nudji daily
                    </span>
                    <div class="space-y-2.5 mt-6">
                        <h3 class="font-display font-extrabold text-3xl sm:text-4xl uppercase leading-[0.95] text-apricot">
                            {{ $data['dark_card_title'] }}
                        </h3>
                        <p class="text-sm text-white/80 leading-relaxed">
                            {{ $data['dark_card_body'] }}
                        </p>
                    </div>
                </div>

                {{-- Photo Card --}}
                <div data-reveal data-reveal-delay="1" class="nudji-card-hover overflow-hidden flex-1">
                    <x-image-slot
                        src="about-sky.jpg"
                        alt="Nudji Daily iced oatmeal shake held against a sunny sky"
                        width="720"
                        height="840"
                        tone="sky"
                        rounded="rounded-3xl"
                        class="w-full h-full min-h-[280px] md:min-h-[340px]"
                    />
                </div>
            </div>

            {{-- Center Column Stack (4 cols) --}}
            <div class="lg:col-span-4 flex flex-col gap-4 md:gap-5">
                {{-- Top Photo Card --}}
                <div data-reveal data-reveal-delay="1" class="nudji-card-hover overflow-hidden">
                    <x-image-slot
                        src="flavor-hojicha.jpg"
                        alt="Nudji Daily Hojicha oatmeal pouch and chilled oat glass"
                        width="720"
                        height="520"
                        tone="hojicha"
                        rounded="rounded-3xl"
                        class="w-full aspect-[4/3]"
                    />
                </div>

                {{-- Toasted Oat Cream-Dark Text Card --}}
                <div data-reveal data-reveal-delay="2" class="nudji-card-hover bg-cream-dark border border-brand-900/10 p-7 flex flex-col justify-center min-h-[170px] space-y-2">
                    <h3 class="font-display font-extrabold text-2xl sm:text-3xl uppercase text-brand-900">
                        {{ $data['text_card_title'] }}
                    </h3>
                    <p class="text-sm text-ink/75 leading-relaxed">
                        {{ $data['text_card_body'] }}
                    </p>
                </div>

                {{-- Bottom Photo Card --}}
                <div data-reveal data-reveal-delay="3" class="nudji-card-hover overflow-hidden flex-1">
                    <x-image-slot
                        src="flavor-taro.jpg"
                        alt="Nudji Daily Taro oatmeal pouch and creamy iced shake"
                        width="720"
                        height="480"
                        tone="taro"
                        rounded="rounded-3xl"
                        class="w-full h-full min-h-[190px]"
                    />
                </div>
            </div>

            {{-- Right Column Stack (4 cols) --}}
            <div class="md:col-span-2 lg:col-span-4 flex flex-col gap-4 md:gap-5">
                {{-- Tall Photo Card --}}
                <div data-reveal data-reveal-delay="2" class="nudji-card-hover overflow-hidden flex-1">
                    <x-image-slot
                        src="usecase-workout.jpg"
                        alt="Active wellness routine with Nudji Daily shaker bottle"
                        width="720"
                        height="960"
                        tone="terracotta"
                        rounded="rounded-3xl"
                        class="w-full h-full min-h-[300px] lg:min-h-[410px]"
                    />
                </div>

                {{-- 1 Plain Solid Apricot Gold Accent Card --}}
                <a
                    href="{{ route('products.index') }}"
                    data-reveal
                    data-reveal-delay="3"
                    aria-label="Explore Nudji Daily flavors"
                    class="group nudji-card-hover bg-apricot text-ink p-6 sm:p-7 min-h-[145px] flex flex-col justify-between"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-[0.15em] text-ink/75">
                            {{ $data['accent_card_label'] }}
                        </span>
                        <span class="w-8 h-8 rounded-full bg-brand-900 text-apricot flex items-center justify-center transition-transform duration-200 group-hover:translate-x-0.5">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.5 8h9" />
                                <path d="M8.5 4l4 4-4 4" />
                            </svg>
                        </span>
                    </div>
                    <p class="font-display font-extrabold text-3xl uppercase text-brand-900 leading-none">
                        EXPLORE FLAVORS →
                    </p>
                </a>
            </div>
        </div>
    </div>
</section>
