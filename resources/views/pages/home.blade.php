@extends('layouts.app')

@section('content')
    {{-- 1. Hero (~100vh, hijau tua + selection box lime pada NUDJI DAILY) --}}
    <x-sections.hero-home :hero="$home['hero']" />

    {{-- 2. Marquee strip pertama --}}
    <x-sections.marquee />

    {{-- 3. The Modern Problem ("MASALAHNYA") --}}
    <x-sections.modern-problem :data="$home['modern_problem']" />

    {{-- 4. About ringkas ("SOLUSINYA") --}}
    <x-sections.about-teaser :data="$home['about_teaser']" />

    {{-- 5. Features 3x2 kartu cream-dark (HANYA 6 fakta terverifikasi) --}}
    <x-sections.features-grid :data="$home['features']" />

    {{-- 6. Product showcase bento grid campuran --}}
    <x-sections.product-showcase-bento :data="$home['bento']" />

    {{-- 7. Benefits lingkaran besar hijau tua + 3 poin kiri & 3 poin kanan --}}
    <x-sections.benefits-circle :data="$home['benefits']" />

    {{-- 8. Lifestyle teaser + kolase 3 foto --}}
    <x-sections.lifestyle-teaser :data="$home['lifestyle_teaser']" />

    {{-- 9. How it works (3 kartu foto bernomor 01-03) --}}
    <x-sections.how-it-works :data="$home['how_it_works']" />

    {{-- 10. Marquee strip kedua --}}
    <x-sections.marquee />

    {{-- 11. Varian rasa (Swiper carousel, slide tengah scale 1, lainnya 0.85) --}}
    <x-sections.flavors-carousel :variants="$variants" />

    {{-- 12. Comparison table --}}
    <x-sections.comparison-table :comparison="$comparison" />

    {{-- 13. Teaser Resources (3 artikel terbaru) --}}
    <x-sections.resources-teaser :articles="$latestArticles" />

    {{-- 14. CTA Banner --}}
    <x-sections.cta-banner :data="$home['cta_banner']" />
@endsection
