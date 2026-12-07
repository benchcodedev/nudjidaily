@props(['data'])

<section class="section-pad bg-cream overflow-hidden">
    <div class="container-nudji">
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-12 md:mb-16" data-reveal>
            <x-section-label>{{ $data['label'] }}</x-section-label>
            <h2 class="heading-section text-brand-900">
                {{ $data['heading'] }}
            </h2>
        </div>

        {{-- 4 Vertical Polaroid Cards: 2x2 grid on mobile, overlapping alternating rotations (-4°, +3°, -3°, +4°) on desktop --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 lg:gap-0 items-center max-w-5xl mx-auto py-2 lg:py-6">
            @foreach ($data['cards'] as $index => $card)
                <div
                    data-reveal
                    data-reveal-delay="{{ $index + 1 }}"
                    class="relative lg:-mx-2.5 {{ $card['rotation'] }} transition-transform duration-300 ease-out hover:rotate-0 hover:z-20 hover:-translate-y-1.5"
                >
                    <div class="rounded-2xl bg-white p-2 sm:p-2.5 pb-4 sm:pb-5 shadow-nudji-card border border-brand-900/10">
                        <x-image-slot
                            :src="$card['image']"
                            :alt="$card['alt']"
                            width="520"
                            height="640"
                            tone="{{ $index % 2 === 0 ? 'mix' : 'hojicha' }}"
                            rounded="rounded-xl"
                            :compact="true"
                            class="aspect-[4/4.8] w-full"
                        />
                        <p class="mt-3.5 text-center font-display font-extrabold text-base sm:text-lg md:text-xl uppercase tracking-wide text-brand-900">
                            {{ $card['title'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <p class="mt-10 md:mt-12 text-center text-sm sm:text-base text-ink/75 max-w-xl mx-auto leading-relaxed" data-reveal>
            {{ $data['caption'] }}
        </p>
    </div>
</section>
