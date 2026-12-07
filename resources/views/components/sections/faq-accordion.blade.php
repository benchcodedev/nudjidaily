@props([
    'faqs',
    'label' => 'FAQ',
    'heading' => 'FREQUENTLY ASKED QUESTIONS.',
    'subtitle' => 'Curious about mixing, flavors, or packs? Find quick answers below.',
])

<section class="section-pad bg-cream">
    <div class="container-nudji">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-28" data-reveal>
                <x-section-label>{{ $label }}</x-section-label>
                <h2 class="heading-section text-brand-900">
                    {{ $heading }}
                </h2>
                <p class="text-sm sm:text-base text-ink/75 leading-relaxed">
                    {{ $subtitle }}
                </p>
                <div class="pt-2">
                    <x-button :href="route('contact')" variant="outline-dark" size="sm">
                        Ask Our Team Directly
                    </x-button>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-3.5" x-data="{ openIndex: 0 }">
                @foreach ($faqs as $index => $faq)
                    <div
                        data-reveal
                        data-reveal-delay="{{ ($index % 4) + 1 }}"
                        class="rounded-3xl bg-white border border-brand-900/10 shadow-nudji-soft overflow-hidden transition-colors"
                        :class="openIndex === {{ $index }} ? 'border-terracotta/40' : ''"
                    >
                        <h3>
                            <button
                                type="button"
                                @click="openIndex = openIndex === {{ $index }} ? null : {{ $index }}"
                                :aria-expanded="(openIndex === {{ $index }}).toString()"
                                aria-controls="faq-panel-{{ $index }}"
                                class="w-full flex items-center justify-between gap-4 px-6 py-5 text-left"
                            >
                                <span class="font-sans font-semibold text-base sm:text-lg text-brand-900 normal-case tracking-normal leading-snug">
                                    {{ $faq['question'] }}
                                </span>
                                <span
                                    class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 transition-all duration-200"
                                    :class="openIndex === {{ $index }} ? 'bg-terracotta text-white rotate-180' : 'bg-cream text-brand-900'"
                                    aria-hidden="true"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m4 6 4 4 4-4" />
                                    </svg>
                                </span>
                            </button>
                        </h3>

                        <div
                            id="faq-panel-{{ $index }}"
                            x-show="openIndex === {{ $index }}"
                            x-cloak
                            class="px-6 pb-6 text-sm sm:text-base text-ink/80 leading-relaxed space-y-3 border-t border-brand-900/5 pt-4"
                        >
                            <p>{{ $faq['answer'] }}</p>
                            @if (!empty($faq['needs_confirmation']) && !empty($faq['todo_note']))
                                <p class="inline-flex items-center gap-1.5 rounded-xl bg-cream-dark px-3 py-1.5 text-xs text-brand-900/80">
                                    <span class="w-1.5 h-1.5 rounded-full bg-terracotta"></span>
                                    {{ $faq['todo_note'] }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
