<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $home = config('nudji_content.pages.home');
        $products = config('nudji_content.products');
        $articles = array_slice(config('nudji_content.articles.items'), 0, 3);

        return view('pages.home', [
            'home' => $home,
            'variants' => $products['variants'],
            'comparison' => $products['comparison'],
            'latestArticles' => $articles,
            'seo' => [
                'title' => config('nudji.seo.default_title'),
                'description' => config('nudji.seo.default_description'),
                'og_type' => 'website',
            ],
        ]);
    }

    public function about(): View
    {
        $about = config('nudji_content.pages.about');

        return view('pages.about', [
            'about' => $about,
            'nutritionSummary' => config('nudji.nutrition_summary'),
            'seo' => [
                'title' => 'About Us' . config('nudji.seo.title_suffix'),
                'description' => 'Meet Nudji Daily — your practical oatmeal meal replacement that mixes or shakes with cold or room-temp water, no hot water needed.',
            ],
        ]);
    }

    public function howToUse(): View
    {
        $howToUse = config('nudji_content.pages.how_to_use');
        $faqs = config('nudji_content.faqs');

        return view('pages.how-to-use', [
            'howToUse' => $howToUse,
            'faqs' => $faqs,
            'seo' => [
                'title' => 'How It Works & FAQ' . config('nudji.seo.title_suffix'),
                'description' => '3 simple steps to prepare Nudji Daily with cold or room-temp water — no hot water needed — plus serving tips and FAQs.',
            ],
        ]);
    }

    public function lifestyle(): View
    {
        $lifestyle = config('nudji_content.pages.lifestyle');
        $variants = collect(config('nudji_content.products.variants'))->keyBy('slug');

        return view('pages.lifestyle', [
            'lifestyle' => $lifestyle,
            'variantsBySlug' => $variants,
            'seo' => [
                'title' => 'Lifestyle Stories' . config('nudji.seo.title_suffix'),
                'description' => 'Discover how Nudji Daily fits busy mornings, workouts, traveling, and workday schedules effortlessly.',
            ],
        ]);
    }

    public function reviews(): View
    {
        $reviews = config('nudji_content.reviews');

        return view('pages.reviews', [
            'reviews' => $reviews,
            'seo' => [
                'title' => 'Customer Reviews' . config('nudji.seo.title_suffix'),
                'description' => 'Customer review showcase page for Nudji Daily (currently showing clearly labeled layout placeholders to be replaced with verified testimonials).',
            ],
        ]);
    }

    public function contact(): View
    {
        $contactPage = config('nudji_content.pages.contact');
        $contactInfo = config('nudji.contact');
        $shortFaqs = array_slice(config('nudji_content.faqs'), 0, 4);

        return view('pages.contact', [
            'contactPage' => $contactPage,
            'contactInfo' => $contactInfo,
            'shortFaqs' => $shortFaqs,
            'seo' => [
                'title' => 'Contact Us' . config('nudji.seo.title_suffix'),
                'description' => 'Get in touch with Nudji Daily via WhatsApp, Instagram @nudjidaily, or Shopee for flavors, bundles, and partnerships.',
            ],
        ]);
    }

    public function privacy(): View
    {
        $legal = config('nudji_content.pages.legal');

        return view('pages.legal.privacy', [
            'doc' => $legal['privacy'],
            'reviewNotice' => $legal['review_notice'],
            'lastUpdated' => $legal['last_updated'],
            'seo' => [
                'title' => 'Privacy Policy' . config('nudji.seo.title_suffix'),
                'description' => 'General privacy policy for the Nudji Daily informational website.',
            ],
        ]);
    }

    public function terms(): View
    {
        $legal = config('nudji_content.pages.legal');

        return view('pages.legal.terms', [
            'doc' => $legal['terms'],
            'reviewNotice' => $legal['review_notice'],
            'lastUpdated' => $legal['last_updated'],
            'seo' => [
                'title' => 'Terms & Conditions' . config('nudji.seo.title_suffix'),
                'description' => 'General terms and conditions for browsing the Nudji Daily product website.',
            ],
        ]);
    }

    public function sitemap(): Response
    {
        $staticUrls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('how-to-use'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('products.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('lifestyle'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('resources.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('reviews'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('contact'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('legal.privacy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => route('legal.terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        $productUrls = collect(config('nudji_content.products.variants'))->map(fn ($variant) => [
            'loc' => route('products.show', $variant['slug']),
            'priority' => '0.9',
            'changefreq' => 'weekly',
        ])->all();

        $articleUrls = collect(config('nudji_content.articles.items'))->map(fn ($article) => [
            'loc' => route('resources.show', $article['slug']),
            'priority' => '0.7',
            'changefreq' => 'monthly',
        ])->all();

        $urls = array_merge($staticUrls, $productUrls, $articleUrls);

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
