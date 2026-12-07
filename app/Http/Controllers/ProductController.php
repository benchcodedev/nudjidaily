<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = config('nudji_content.products');

        return view('pages.products.index', [
            'variants' => $products['variants'],
            'packages' => $products['packages'],
            'priceNote' => $products['price_note'],
            'comparison' => $products['comparison'],
            'nutritionSummary' => config('nudji.nutrition_summary'),
            'seo' => [
                'title' => 'Products & Flavors' . config('nudji.seo.title_suffix'),
                'description' => 'Explore Nudji Daily flavors: Hojicha, Taro, and Mix Pack in 6-sachet and 12-sachet bundles. Approx. 240 kcal, 14g protein, 9g fiber per sachet.',
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $products = config('nudji_content.products');
        $variants = collect($products['variants']);
        $variant = $variants->firstWhere('slug', $slug);

        abort_if(! $variant, 404);

        $otherVariants = $variants->reject(fn ($item) => $item['slug'] === $slug)->values()->all();

        return view('pages.products.show', [
            'variant' => $variant,
            'packages' => $products['packages'],
            'priceNote' => $products['price_note'],
            'allVariants' => $variants->values()->all(),
            'otherVariants' => $otherVariants,
            'howToUseSteps' => config('nudji_content.pages.home.how_it_works.steps'),
            'seo' => [
                'title' => $variant['name'] . ' — Nudji Daily Flavor' . config('nudji.seo.title_suffix'),
                'description' => $variant['short_description'] . ' Approx. 240 kcal, 14g protein, and 9g fiber per sachet.',
                'og_type' => 'product',
            ],
        ]);
    }
}
