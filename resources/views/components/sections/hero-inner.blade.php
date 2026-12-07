@props([
    'breadcrumb' => '',
    'parentLabel' => null,
    'parentUrl' => null,
    'title' => '',
    'subtitle' => '',
    'badge' => null,
])

<section class="relative min-h-[46vh] md:min-h-[50vh] flex items-end hero-botanical-bg text-white overflow-hidden pt-32 pb-14 md:pb-16">
    <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.08] text-apricot" viewBox="0 0 1440 500" preserveAspectRatio="xMidYMid slice">
        <ellipse fill="currentColor" cx="1360" cy="140" rx="140" ry="220" transform="rotate(25 1360 140)" />
        <ellipse fill="currentColor" cx="90" cy="430" rx="140" ry="180" transform="rotate(-24 90 430)" />
    </svg>

    <div class="container-nudji relative z-10 w-full">
        <div class="max-w-3xl space-y-5">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-white/70">
                <a href="{{ route('home') }}" class="hover:text-apricot transition-colors">Home</a>
                <span aria-hidden="true" class="text-white/40">/</span>
                @if ($parentLabel && $parentUrl)
                    <a href="{{ $parentUrl }}" class="hover:text-apricot transition-colors">{{ $parentLabel }}</a>
                    <span aria-hidden="true" class="text-white/40">/</span>
                @endif
                <span class="text-apricot font-medium" aria-current="page">{{ $breadcrumb }}</span>
            </nav>

            @if ($badge)
                <div>
                    <x-section-label tone="apricot">{{ $badge }}</x-section-label>
                </div>
            @endif

            <h1 class="heading-display text-white">
                {{ $title }}
            </h1>

            @if ($subtitle)
                <p class="text-base sm:text-lg text-white/80 leading-relaxed max-w-2xl">
                    {{ $subtitle }}
                </p>
            @endif

            {{ $slot }}
        </div>
    </div>
</section>
