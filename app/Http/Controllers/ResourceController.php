<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(): View
    {
        $articlesConfig = config('nudji_content.articles');
        $items = collect($articlesConfig['items']);
        $featured = $items->firstWhere('featured', true) ?? $items->first();

        return view('pages.resources.index', [
            'categories' => $articlesConfig['categories'],
            'placeholderNotice' => $articlesConfig['placeholder_notice'],
            'featuredArticle' => $featured,
            'articles' => $items->values()->all(),
            'seo' => [
                'title' => 'Resources & Articles' . config('nudji.seo.title_suffix'),
                'description' => 'Mixing tips, simple oatmeal recipe ideas, and everyday lifestyle guides from Nudji Daily.',
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $articlesConfig = config('nudji_content.articles');
        $items = collect($articlesConfig['items']);
        $article = $items->firstWhere('slug', $slug);

        abort_if(! $article, 404);

        $related = $items
            ->reject(fn ($item) => $item['slug'] === $slug)
            ->sortByDesc(fn ($item) => $item['category'] === $article['category'])
            ->take(3)
            ->values()
            ->all();

        return view('pages.resources.show', [
            'article' => $article,
            'relatedArticles' => $related,
            'placeholderNotice' => $articlesConfig['placeholder_notice'],
            'seo' => [
                'title' => $article['title'] . config('nudji.seo.title_suffix'),
                'description' => $article['excerpt'],
                'og_type' => 'article',
            ],
        ]);
    }
}
