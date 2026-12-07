@props(['data'])

<section class="relative section-pad bg-cream overflow-hidden">
    {{-- Giant transparent watermark text behind --}}
    <div
        aria-hidden="true"
        class="pointer-events-none select-none absolute top-6 md:top-10 right-0 left-0 text-right container-nudji overflow-hidden"
    >
        <span class="font-display font-extrabold uppercase text-terracotta/[0.08] leading-none tracking-tight whitespace-nowrap text-[clamp(4.5rem,14vw,12rem)]">
            {{ $data['watermark'] }}
        </span>
    </div>

    <div class="container-nudji relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-6" data-reveal>
                <x-image-slot
                    :src="$data['image']"
                    :alt="$data['image_alt']"
                    width="880"
                    height="940"
                    tone="sky"
                    rounded="rounded-3xl"
                    class="aspect-[4/4.2] w-full shadow-nudji-card"
                />
            </div>

            <div class="lg:col-span-6 space-y-5 lg:pt-8" data-reveal data-reveal-delay="2">
                <x-section-label>{{ $data['label'] }}</x-section-label>
                <h2 class="heading-section text-brand-900">
                    {{ $data['heading'] }}
                </h2>
                <p class="text-base sm:text-lg text-ink/80 leading-relaxed max-w-lg">
                    {{ $data['body'] }}
                </p>
                <div class="pt-2">
                    <x-button :href="route('about')" variant="apricot" size="md">
                        {{ $data['cta'] }}
                    </x-button>
                </div>
            </div>
        </div>
    </div>
</section>
