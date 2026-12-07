@props(['data', 'showButton' => true])

<section class="section-pad bg-cream">
    <div class="container-nudji">
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-12 md:mb-14" data-reveal>
            <x-section-label>{{ $data['label'] }}</x-section-label>
            <h2 class="heading-section text-brand-900">
                {{ $data['heading'] }}
            </h2>
            <p class="text-sm sm:text-base text-ink/75 max-w-xl mx-auto">
                {{ $data['subtitle'] }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7 md:gap-8">
            @foreach ($data['steps'] as $index => $step)
                <article
                    data-reveal
                    data-reveal-delay="{{ $index + 1 }}"
                    class="group flex flex-col items-center text-center"
                >
                    <div class="relative w-full">
                        <x-image-slot
                            :src="$step['image']"
                            :alt="$step['alt']"
                            width="680"
                            height="640"
                            tone="{{ $index === 1 ? 'mix' : ($index === 2 ? 'terracotta' : 'hojicha') }}"
                            rounded="rounded-3xl"
                            class="aspect-[4/3.6] w-full shadow-nudji-card transition-transform duration-300 group-hover:-translate-y-1"
                        />

                        {{-- Overlapping Terracotta Number Badge (01, 02, 03) --}}
                        <span class="absolute -bottom-5 left-1/2 -translate-x-1/2 w-11 h-11 rounded-full bg-terracotta text-white font-display font-extrabold text-lg flex items-center justify-center shadow-md ring-4 ring-cream">
                            {{ $step['number'] }}
                        </span>
                    </div>

                    <div class="mt-9 space-y-2 max-w-xs">
                        <h3 class="heading-card text-brand-900">
                            {{ $step['title'] }}
                        </h3>
                        <p class="text-sm text-ink/75 leading-relaxed">
                            {{ $step['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($showButton)
            <div class="mt-12 text-center" data-reveal>
                <x-button :href="route('how-to-use')" variant="dark" size="md">
                    {{ $data['cta'] }}
                </x-button>
            </div>
        @endif
    </div>
</section>
