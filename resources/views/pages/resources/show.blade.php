@extends('layouts.app')

@section('content')
    <x-sections.hero-inner
        :breadcrumb="$article['category']"
        parentLabel="Resources"
        :parentUrl="route('resources.index')"
        :badge="$article['category']"
        :title="$article['title']"
    >
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-2 text-xs sm:text-sm text-white/75">
            <span>{{ $article['date'] }}</span>
            <span aria-hidden="true">•</span>
            <span>{{ $article['read_time'] }}</span>
            @if (!empty($article['is_placeholder']))
                <span class="rounded-full bg-white/10 border border-white/20 px-3 py-0.5 text-apricot text-xs font-medium">
                    Temporary Content
                </span>
            @endif
        </div>
    </x-sections.hero-inner>

    <article class="section-pad bg-cream">
        <div class="container-nudji">
            <div class="max-w-3xl mx-auto">
                <div class="mb-8" data-reveal>
                    <x-image-slot
                        :src="$article['image']"
                        :alt="$article['title']"
                        width="1100"
                        height="640"
                        :eager="true"
                        tone="hojicha"
                        rounded="rounded-3xl"
                        class="aspect-[16/9.5] w-full shadow-nudji-card"
                    />
                </div>

                <div class="mb-8 rounded-2xl bg-cream-dark/80 border border-brand-900/15 px-5 py-3.5 text-xs sm:text-sm text-brand-900">
                    <strong>Editorial Note:</strong> {{ $placeholderNotice }}
                </div>

                <div class="rounded-3xl bg-white border border-brand-900/10 p-6 sm:p-10 shadow-nudji-soft space-y-6">
                    <p class="text-lg sm:text-xl font-medium text-brand-900 leading-relaxed border-b border-brand-900/10 pb-6">
                        {{ $article['excerpt'] }}
                    </p>

                    <div class="space-y-5 text-base text-ink/85 leading-relaxed">
                        @foreach ($article['body'] as $block)
                            @if ($block['type'] === 'heading')
                                <h2 class="font-display font-extrabold text-2xl sm:text-3xl uppercase text-brand-900 pt-3">
                                    {{ $block['text'] }}
                                </h2>
                            @elseif ($block['type'] === 'paragraph')
                                <p>{{ $block['text'] }}</p>
                            @elseif ($block['type'] === 'list')
                                <ul class="space-y-2.5 pl-1">
                                    @foreach ($block['items'] as $li)
                                        <li class="flex items-start gap-3">
                                            <span class="w-5 h-5 rounded-full bg-apricot text-ink flex items-center justify-center shrink-0 mt-1">
                                                <x-icon name="check" class="w-3 h-3" />
                                            </span>
                                            <span>{{ $li }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @elseif ($block['type'] === 'note')
                                <aside class="rounded-2xl bg-cream p-4 sm:p-5 border border-brand-900/10 text-xs sm:text-sm text-ink/75">
                                    {{ $block['text'] }}
                                </aside>
                            @endif
                        @endforeach
                    </div>

                    <div
                        class="pt-8 mt-8 border-t border-brand-900/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                        x-data="{
                            copied: false,
                            copyLink() {
                                navigator.clipboard?.writeText(window.location.href).then(() => {
                                    this.copied = true;
                                    setTimeout(() => this.copied = false, 2400);
                                });
                            }
                        }"
                    >
                        <span class="text-xs font-bold uppercase tracking-[0.14em] text-brand-900">Share This Article</span>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <button
                                type="button"
                                @click="copyLink()"
                                class="inline-flex items-center gap-2 rounded-full border border-brand-900/20 bg-cream px-4 py-2 text-xs font-semibold text-brand-900 hover:bg-brand-900 hover:text-apricot transition-colors"
                            >
                                <span x-text="copied ? 'Link Copied ✓' : 'Copy Link'"></span>
                            </button>

                            <a
                                href="https://wa.me/?text={{ urlencode($article['title'] . ' — ' . url()->current()) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-full bg-terracotta text-white px-4 py-2 text-xs font-semibold hover:bg-terracotta-dark transition-colors"
                            >
                                <x-icon name="whatsapp" class="w-3.5 h-3.5" />
                                <span>WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <a href="{{ route('resources.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-terracotta hover:text-brand-900">
                        ← Back to All Resources
                    </a>
                </div>
            </div>
        </div>
    </article>

    <section class="section-pad bg-cream-dark/45 border-t border-brand-900/10">
        <div class="container-nudji">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div class="space-y-3">
                    <x-section-label>READ NEXT</x-section-label>
                    <h2 class="heading-section text-brand-900">RELATED ARTICLES.</h2>
                </div>
                <x-button :href="route('resources.index')" variant="outline-dark" size="sm">
                    All Articles
                </x-button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($relatedArticles as $idx => $rel)
                    <article class="nudji-card-hover bg-white border border-brand-900/10 overflow-hidden flex flex-col">
                        <a href="{{ route('resources.show', $rel['slug']) }}" class="block p-3 pb-0">
                            <x-image-slot
                                :src="$rel['image']"
                                :alt="$rel['title']"
                                width="640"
                                height="420"
                                tone="{{ ['mix', 'taro', 'hojicha'][$idx % 3] }}"
                                rounded="rounded-2xl"
                                :compact="true"
                                class="aspect-[16/10] w-full"
                            />
                        </a>
                        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                            <div class="space-y-2">
                                <span class="inline-block rounded-full bg-cream px-2.5 py-0.5 text-[11px] font-semibold text-terracotta">
                                    {{ $rel['category'] }}
                                </span>
                                <h3 class="font-display font-bold text-xl uppercase text-brand-900 leading-tight">
                                    <a href="{{ route('resources.show', $rel['slug']) }}" class="hover:text-terracotta">{{ $rel['title'] }}</a>
                                </h3>
                            </div>
                            <a href="{{ route('resources.show', $rel['slug']) }}" class="text-xs font-semibold text-terracotta hover:underline">
                                Read Article →
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-sections.cta-banner />
@endsection
