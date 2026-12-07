@props([
    'breadcrumb',
    'doc',
    'reviewNotice',
    'lastUpdated',
    'otherLabel',
    'otherRoute',
])

<x-sections.hero-inner
    :breadcrumb="$breadcrumb"
    badge="LEGAL DOCUMENT"
    :title="$doc['title']"
    :subtitle="$doc['subtitle']"
>
    <p class="text-xs text-apricot pt-1">Last updated: {{ $lastUpdated }}</p>
</x-sections.hero-inner>

<section class="section-pad bg-cream">
    <div class="container-nudji">
        <div class="mb-10 rounded-3xl bg-apricot-soft/75 border-2 border-terracotta/30 p-5 sm:p-6 flex items-start gap-3.5" role="note">
            <span class="rounded-full bg-terracotta text-white font-display font-extrabold text-xs uppercase tracking-wider px-3.5 py-1 shrink-0 mt-0.5">
                TODO Legal
            </span>
            <p class="text-sm text-ink/85 leading-relaxed">
                <strong>{{ $reviewNotice }}</strong>
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <aside class="lg:col-span-4 lg:sticky lg:top-28" aria-label="Table of contents">
                <div class="rounded-3xl bg-white border border-brand-900/10 p-6 shadow-nudji-soft space-y-4">
                    <h2 class="font-display font-extrabold text-xl uppercase text-brand-900">
                        On This Page
                    </h2>
                    <nav>
                        <ul class="space-y-2 text-sm">
                            @foreach ($doc['sections'] as $section)
                                <li>
                                    <a
                                        href="#{{ $section['id'] }}"
                                        class="block rounded-xl px-3 py-2 text-ink/75 hover:bg-cream hover:text-terracotta font-medium transition-colors"
                                    >
                                        {{ $section['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>

                    <div class="pt-4 border-t border-brand-900/10 text-xs text-ink/65 space-y-2">
                        <p>Related document:</p>
                        <a href="{{ route($otherRoute) }}" class="inline-flex items-center gap-1 font-semibold text-terracotta underline underline-offset-4">
                            {{ $otherLabel }} →
                        </a>
                    </div>
                </div>
            </aside>

            <div class="lg:col-span-8">
                <div class="rounded-3xl bg-white border border-brand-900/10 p-6 sm:p-10 shadow-nudji-soft space-y-10">
                    @foreach ($doc['sections'] as $section)
                        <section id="{{ $section['id'] }}" class="scroll-mt-28 space-y-3.5 pb-8 border-b border-brand-900/10 last:border-0 last:pb-0">
                            <h2 class="font-display font-extrabold text-2xl sm:text-3xl uppercase text-brand-900">
                                {{ $section['title'] }}
                            </h2>
                            <div class="space-y-3 text-sm sm:text-base text-ink/80 leading-relaxed">
                                @foreach ($section['paragraphs'] as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
