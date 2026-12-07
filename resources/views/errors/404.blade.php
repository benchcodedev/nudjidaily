@extends('layouts.app')

@php
    $seo = [
        'title' => 'Page Not Found (404) | Nudji Daily',
        'description' => 'The page you are looking for could not be found on Nudji Daily.',
    ];
@endphp

@section('content')
    <section class="min-h-[82vh] hero-botanical-bg text-white flex items-center pt-32 pb-20">
        <div class="container-nudji">
            <div class="max-w-2xl mx-auto text-center space-y-6">
                <x-section-label tone="apricot">PAGE NOT FOUND</x-section-label>

                <div class="font-display font-extrabold text-[clamp(6rem,18vw,11rem)] leading-[0.85] text-apricot select-none">
                    404
                </div>

                <h1 class="heading-section text-white">
                    OOPS, THIS PAGE ISN’T HERE.
                </h1>

                <p class="text-base sm:text-lg text-white/80 leading-relaxed max-w-lg mx-auto">
                    The link you followed may have moved or been mistyped. No worries — head back home or browse our oatmeal flavors instead.
                </p>

                <div class="flex flex-wrap items-center justify-center gap-3.5 pt-2">
                    <x-button :href="route('home')" variant="apricot" size="lg">
                        Back to Home
                    </x-button>
                    <x-button :href="route('products.index')" variant="outline-white" size="lg">
                        Explore Flavors
                    </x-button>
                </div>
            </div>
        </div>
    </section>
@endsection
