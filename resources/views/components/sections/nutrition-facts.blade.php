@props([
    'items' => null,
    'label' => 'NUTRITION PER SACHET',
    'heading' => 'CLEAR NUMBERS IN EVERY SACHET.',
    'subtitle' => 'Oatmeal-based practical nutrition you can mix or shake with cold or room-temperature water — zero hot water needed.',
])

@php
    $summary = $items ?? config('nudji.nutrition_summary');
@endphp

<section class="section-pad bg-brand-900 text-white">
    <div class="container-nudji">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-10 md:mb-12" data-reveal>
            <div class="lg:col-span-7 space-y-4">
                <x-section-label tone="apricot">{{ $label }}</x-section-label>
                <h2 class="heading-section text-white">
                    {{ $heading }}
                </h2>
            </div>
            <div class="lg:col-span-5">
                <p class="text-sm sm:text-base text-white/75 leading-relaxed">
                    {{ $subtitle }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            @foreach ($summary as $index => $stat)
                <div
                    data-reveal
                    data-reveal-delay="{{ $index + 1 }}"
                    class="rounded-3xl bg-white/[0.07] border border-white/15 p-6 sm:p-7 flex flex-col justify-between gap-4 hover:bg-white/[0.11] transition-colors"
                >
                    <span class="text-xs font-semibold uppercase tracking-[0.16em] text-apricot">
                        {{ $stat['label'] }}
                    </span>
                    <div>
                        <p class="font-display font-extrabold text-5xl sm:text-6xl text-white leading-none">
                            {{ $stat['value'] }}<span class="text-2xl sm:text-3xl text-apricot ml-1">{{ $stat['unit'] }}</span>
                        </p>
                        <p class="mt-2 text-xs sm:text-sm text-white/70">
                            {{ $stat['caption'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
