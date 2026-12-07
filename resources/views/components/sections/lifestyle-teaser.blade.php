@props(['data'])

<section class="section-pad bg-cream">
    <div class="container-nudji">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-5 space-y-5" data-reveal>
                <x-section-label>{{ $data['label'] }}</x-section-label>
                <h2 class="heading-section text-brand-900">
                    {{ $data['heading'] }}
                </h2>
                <p class="text-base text-ink/80 leading-relaxed">
                    {{ $data['body'] }}
                </p>
                <div class="pt-2">
                    <x-button :href="route('lifestyle')" variant="dark" size="md">
                        {{ $data['cta'] }}
                    </x-button>
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-12 gap-4" data-reveal data-reveal-delay="2">
                <div class="sm:col-span-7">
                    <x-image-slot
                        :src="$data['images'][0]['file']"
                        :alt="$data['images'][0]['alt']"
                        width="720"
                        height="860"
                        tone="light"
                        rounded="rounded-3xl"
                        class="w-full h-full aspect-[4/4.6] sm:aspect-auto sm:min-h-[420px] shadow-nudji-card"
                    />
                </div>
                <div class="sm:col-span-5 grid grid-cols-2 sm:grid-cols-1 gap-4">
                    <x-image-slot
                        :src="$data['images'][1]['file']"
                        :alt="$data['images'][1]['alt']"
                        width="560"
                        height="420"
                        tone="terracotta"
                        rounded="rounded-3xl"
                        :compact="true"
                        class="w-full aspect-[4/3] sm:aspect-auto sm:min-h-[202px] shadow-nudji-card"
                    />
                    <x-image-slot
                        :src="$data['images'][2]['file']"
                        :alt="$data['images'][2]['alt']"
                        width="560"
                        height="420"
                        tone="sky"
                        rounded="rounded-3xl"
                        :compact="true"
                        class="w-full aspect-[4/3] sm:aspect-auto sm:min-h-[202px] shadow-nudji-card"
                    />
                </div>
            </div>
        </div>
    </div>
</section>
