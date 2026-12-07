@extends('layouts.app')

@section('content')
    <x-sections.hero-inner
        breadcrumb="Resources"
        badge="TIPS & INSPIRATION"
        title="NUDJI DAILY RESOURCES."
        subtitle="Easy mixing guides, simple oatmeal recipe twists, and practical everyday habits for packed schedules."
    />

    <section
        class="section-pad bg-cream"
        x-data="{
            activeCategory: 'All',
            currentPage: 1
        }"
    >
        <div class="container-nudji">
            <div class="mb-8 rounded-2xl bg-cream-dark/85 border border-brand-900/15 px-5 py-3.5 text-xs sm:text-sm text-brand-900 flex items-start gap-2.5" data-reveal>
                <span class="w-2 h-2 rounded-full bg-terracotta mt-1.5 shrink-0"></span>
                <span><strong>Temporary Content:</strong> {{ $placeholderNotice }}</span>
            </div>

            <div class="flex flex-wrap items-center gap-2 mb-10" role="tablist" aria-label="Filter article categories" data-reveal>
                @foreach ($categories as $category)
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="(activeCategory === '{{ $category }}').toString()"
                        @click="activeCategory = '{{ $category }}'"
                        :class="{
                            'bg-brand-900 text-apricot border-brand-900 shadow-sm': activeCategory === '{{ $category }}',
                            'bg-white text-brand-900 border-brand-900/15 hover:bg-cream-dark': activeCategory !== '{{ $category }}'
                        }"
                        class="rounded-full border px-5 py-2 text-sm font-semibold transition-colors"
                    >
                        {{ $category }}
                    </button>
                @endforeach
            </div>

            {{-- Featured Large Article --}}
            @if ($featuredArticle)
                <article
                    x-show="activeCategory === 'All' || activeCategory === '{{ $featuredArticle['category'] }}'"
                    x-transition.opacity.duration.200ms
                    class="nudji-card-hover mb-10 rounded-3xl bg-white border border-brand-900/10 overflow-hidden"
                >
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                        <a href="{{ route('resources.show', $featuredArticle['slug']) }}" class="lg:col-span-6 block p-4 lg:p-5">
                            <x-image-slot
                                :src="$featuredArticle['image']"
                                :alt="$featuredArticle['title']"
                                width="920"
                                height="640"
                                tone="hojicha"
                                rounded="rounded-2xl"
                                class="aspect-[16/10] lg:aspect-auto lg:h-full lg:min-h-[360px] w-full"
                            />
                        </a>

                        <div class="lg:col-span-6 p-6 sm:p-8 lg:p-10 flex flex-col justify-between gap-6">
                            <div class="space-y-4">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-full bg-apricot text-ink px-3 py-1 font-bold uppercase tracking-wider">
                                        Featured Read
                                    </span>
                                    <span class="rounded-full bg-cream px-3 py-1 font-semibold text-terracotta">
                                        {{ $featuredArticle['category'] }}
                                    </span>
                                    <span class="text-ink/60">{{ $featuredArticle['date'] }} • {{ $featuredArticle['read_time'] }}</span>
                                </div>

                                <h2 class="heading-section text-brand-900">
                                    <a href="{{ route('resources.show', $featuredArticle['slug']) }}" class="hover:text-terracotta transition-colors">
                                        {{ $featuredArticle['title'] }}
                                    </a>
                                </h2>

                                <p class="text-base text-ink/75 leading-relaxed">
                                    {{ $featuredArticle['excerpt'] }}
                                </p>
                            </div>

                            <div class="flex items-center justify-between gap-4 pt-4 border-t border-brand-900/10">
                                <x-button :href="route('resources.show', $featuredArticle['slug'])" variant="dark" size="md">
                                    Read Article
                                </x-button>
                                <span class="text-[11px] uppercase tracking-wider text-ink/45 font-semibold">Temporary Draft</span>
                            </div>
                        </div>
                    </div>
                </article>
            @endif

            {{-- Article Cards Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-7">
                @foreach ($articles as $index => $article)
                    <article
                        x-show="activeCategory === 'All' || activeCategory === '{{ $article['category'] }}'"
                        x-transition.opacity.duration.200ms
                        class="nudji-card-hover bg-white border border-brand-900/10 overflow-hidden flex flex-col"
                    >
                        <a href="{{ route('resources.show', $article['slug']) }}" class="block p-3 pb-0">
                            <x-image-slot
                                :src="$article['image']"
                                :alt="$article['title']"
                                width="680"
                                height="460"
                                tone="{{ ['hojicha', 'taro', 'mix', 'terracotta', 'cream', 'sky'][$index % 6] }}"
                                rounded="rounded-2xl"
                                :compact="true"
                                class="aspect-[16/10] w-full"
                            />
                        </a>

                        <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-ink/60">
                                    <span class="rounded-full bg-cream px-2.5 py-0.5 font-semibold text-terracotta">
                                        {{ $article['category'] }}
                                    </span>
                                    <span>{{ $article['read_time'] }}</span>
                                </div>

                                <h3 class="font-display font-bold text-2xl uppercase text-brand-900 leading-[1.03]">
                                    <a href="{{ route('resources.show', $article['slug']) }}" class="hover:text-terracotta transition-colors">
                                        {{ $article['title'] }}
                                    </a>
                                </h3>

                                <p class="text-sm text-ink/75 leading-relaxed line-clamp-3">
                                    {{ $article['excerpt'] }}
                                </p>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-3 border-t border-brand-900/10">
                                <span class="text-xs text-ink/55">{{ $article['date'] }}</span>
                                <a href="{{ route('resources.show', $article['slug']) }}" class="text-sm font-semibold text-terracotta hover:text-brand-900">
                                    Read →
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Display-only Pagination UI --}}
            <nav aria-label="Article pagination (display)" class="mt-14 flex items-center justify-center gap-2">
                <button
                    type="button"
                    disabled
                    class="rounded-full border border-brand-900/15 bg-white/60 px-4 py-2 text-xs font-semibold text-ink/40 cursor-not-allowed"
                >
                    ← Previous
                </button>
                <span aria-current="page" class="w-9 h-9 rounded-full bg-terracotta text-white text-sm font-bold flex items-center justify-center">1</span>
                <button
                    type="button"
                    @click="currentPage = 1"
                    class="w-9 h-9 rounded-full border border-brand-900/15 bg-white text-brand-900 text-sm font-semibold flex items-center justify-center hover:bg-cream-dark transition-colors"
                    title="Display pagination (all 6 articles are shown on page 1)"
                >2</button>
                <button
                    type="button"
                    disabled
                    class="rounded-full border border-brand-900/15 bg-white/60 px-4 py-2 text-xs font-semibold text-ink/40 cursor-not-allowed"
                >
                    Next →
                </button>
            </nav>
        </div>
    </section>

    <x-sections.cta-banner />
@endsection
