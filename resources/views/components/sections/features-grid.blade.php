@props(['data'])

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

        {{-- 3x2 Grid of Toasted Oat Cream-Dark Cards (ONLY 6 verified facts) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">
            @foreach ($data['items'] as $index => $item)
                <article
                    data-reveal
                    data-reveal-delay="{{ ($index % 3) + 1 }}"
                    class="nudji-card-hover bg-cream-dark border border-brand-900/10 p-6 sm:p-7 flex flex-col justify-between gap-6"
                >
                    <div class="w-11 h-11 rounded-2xl bg-white text-terracotta flex items-center justify-center shadow-sm border border-brand-900/10">
                        <x-icon :name="$item['icon']" class="w-5 h-5" />
                    </div>

                    <div class="space-y-2">
                        <h3 class="heading-card text-brand-900">
                            {{ $item['title'] }}
                        </h3>
                        <p class="text-sm text-ink/75 leading-relaxed">
                            {{ $item['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
