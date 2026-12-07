@extends('layouts.app')

@section('content')
    <x-sections.hero-inner
        breadcrumb="Reviews"
        badge="COMMUNITY STORIES"
        title="WHAT PEOPLE SAY ABOUT NUDJI DAILY."
        subtitle="Customer review showcase built to highlight verified everyday stories from the Nudji community."
    />

    <section class="section-pad bg-cream">
        <div class="container-nudji space-y-12">
            {{-- CLEAR PLACEHOLDER DISCLOSURE BANNER --}}
            <div class="rounded-3xl bg-apricot-soft/80 border-2 border-terracotta/30 p-6 sm:p-7 flex flex-col sm:flex-row items-start gap-4 shadow-nudji-soft" role="note">
                <span class="inline-flex items-center justify-center rounded-full bg-terracotta text-white font-display font-extrabold text-sm uppercase tracking-wider px-4 py-1.5 shrink-0">
                    Sample / Placeholder
                </span>
                <div class="space-y-1">
                    <h2 class="font-display font-extrabold text-2xl uppercase text-brand-900 leading-tight">
                        {{ $reviews['placeholder_banner_title'] }}
                    </h2>
                    <p class="text-sm text-ink/85 leading-relaxed">
                        {{ $reviews['placeholder_banner_text'] }}
                    </p>
                </div>
            </div>

            {{-- Rating Summary Card --}}
            <div class="rounded-3xl bg-brand-900 text-white p-7 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center" data-reveal>
                <div class="lg:col-span-4 space-y-2 lg:border-r lg:border-white/15 lg:pr-8">
                    <span class="inline-block rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-apricot">
                        Sample Rating Summary
                    </span>
                    <div class="flex items-baseline gap-2 pt-1">
                        <span class="font-display font-extrabold text-6xl sm:text-7xl text-apricot leading-none">{{ $reviews['summary']['rating'] }}</span>
                        <span class="font-display font-bold text-2xl text-white/60">/ {{ $reviews['summary']['out_of'] }}</span>
                    </div>
                    <div class="flex items-center gap-1 text-apricot" aria-label="Sample 5 out of 5 stars">
                        @for ($i = 0; $i < 5; $i++)
                            <x-icon name="star" class="w-5 h-5" />
                        @endfor
                    </div>
                    <p class="text-xs text-white/70 pt-1">{{ $reviews['summary']['total_label'] }}</p>
                </div>

                <div class="lg:col-span-8 space-y-4">
                    <h3 class="font-display font-bold text-2xl sm:text-3xl uppercase text-white">
                        WHAT CUSTOMERS LOVE MOST (SAMPLE THEMES)
                    </h3>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach ($reviews['summary']['highlights'] as $chip)
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-4 py-2 text-sm text-cream">
                                <span class="w-2 h-2 rounded-full bg-apricot"></span>
                                {{ $chip }}
                            </span>
                        @endforeach
                    </div>
                    <p class="text-xs text-white/65">
                        Tried Nudji Daily already? Tag us on Instagram <a href="{{ config('nudji.brand.instagram_url') }}" target="_blank" rel="noopener noreferrer" class="text-apricot underline">{{ config('nudji.brand.instagram_handle') }}</a> or leave a review on Shopee.
                    </p>
                </div>
            </div>

            {{-- Review Cards Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($reviews['items'] as $index => $review)
                    <article
                        data-reveal
                        data-reveal-delay="{{ ($index % 3) + 1 }}"
                        class="nudji-card-hover bg-white border border-brand-900/10 p-6 sm:p-7 flex flex-col justify-between gap-6"
                    >
                        <div class="space-y-4">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-0.5 text-terracotta" aria-label="{{ $review['rating'] }} stars">
                                    @for ($s = 0; $s < $review['rating']; $s++)
                                        <x-icon name="star" class="w-4 h-4" />
                                    @endfor
                                </div>
                                <span class="rounded-full bg-cream-dark px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand-900">
                                    Sample Review
                                </span>
                            </div>

                            <blockquote class="text-sm sm:text-base text-ink/80 leading-relaxed">
                                “{{ $review['quote'] }}”
                            </blockquote>
                        </div>

                        <div class="pt-4 border-t border-brand-900/10 space-y-0.5">
                            <p class="font-display font-bold text-lg uppercase text-brand-900">{{ $review['author'] }}</p>
                            <p class="text-xs text-ink/60">{{ $review['context'] }}</p>
                            <p class="text-[11px] text-ink/45">{{ $review['source'] }} • {{ $review['date'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-sections.cta-banner />
@endsection
