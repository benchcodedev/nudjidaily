@props(['articles'])

<section class="section-pad bg-cream">
    <div class="container-nudji">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-10 md:mb-12" data-reveal>
            <div class="space-y-4">
                <x-section-label>RESOURCES</x-section-label>
                <h2 class="heading-section text-brand-900">
                    DAILY TIPS &amp; INSPIRATION.
                </h2>
            </div>

            <x-button :href="route('resources.index')" variant="dark" size="md">
                View All
            </x-button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-7">
            @foreach ($articles as $index => $article)
                <article
                    data-reveal
                    data-reveal-delay="{{ $index + 1 }}"
                    class="nudji-card-hover bg-white border border-brand-900/10 overflow-hidden flex flex-col"
                >
                    <a href="{{ route('resources.show', $article['slug']) }}" class="block p-3 pb-0">
                        <x-image-slot
                            :src="$article['image']"
                            :alt="$article['title']"
                            width="680"
                            height="460"
                            tone="{{ $index === 0 ? 'hojicha' : ($index === 1 ? 'taro' : 'mix') }}"
                            rounded="rounded-2xl"
                            :compact="true"
                            class="aspect-[16/10.5] w-full"
                        />
                    </a>

                    <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-ink/60">
                                <span class="rounded-full bg-cream px-2.5 py-0.5 font-semibold text-terracotta">
                                    {{ $article['category'] }}
                                </span>
                                <span>{{ $article['read_time'] }}</span>
                            </div>

                            <h3 class="font-display font-bold text-2xl uppercase text-brand-900 leading-[1.02]">
                                <a href="{{ route('resources.show', $article['slug']) }}" class="hover:text-terracotta transition-colors">
                                    {{ $article['title'] }}
                                </a>
                            </h3>

                            <p class="text-sm text-ink/75 leading-relaxed line-clamp-3">
                                {{ $article['excerpt'] }}
                            </p>
                        </div>

                        <a
                            href="{{ route('resources.show', $article['slug']) }}"
                            class="group inline-flex items-center gap-1.5 text-sm font-semibold text-terracotta hover:text-brand-900 transition-colors"
                        >
                            <span>Read Article</span>
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.5 8h9" />
                                <path d="M8.5 4l4 4-4 4" />
                            </svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
