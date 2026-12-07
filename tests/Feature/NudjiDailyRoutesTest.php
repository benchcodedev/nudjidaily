<?php

namespace Tests\Feature;

use Tests\TestCase;

class NudjiDailyRoutesTest extends TestCase
{
    public function test_all_primary_pages_return_200_with_unique_seo_meta(): void
    {
        $routes = [
            '/',
            '/about',
            '/how-to-use',
            '/products',
            '/lifestyle',
            '/resources',
            '/reviews',
            '/contact',
            '/privacy-policy',
            '/terms',
        ];

        $titles = [];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $content = $response->getContent();

            $this->assertStringContainsString('Nudji Daily', $content, "Missing brand name on {$uri}");
            $this->assertStringContainsString('<html lang="en">', $content, "Missing English lang attribute on {$uri}");
            $this->assertMatchesRegularExpression('/<title>(.+?)<\/title>/', $content, "Missing title on {$uri}");
            $this->assertMatchesRegularExpression('/<meta name="description" content="(.+?)"/', $content, "Missing meta description on {$uri}");
            $this->assertMatchesRegularExpression('/<meta property="og:title" content="(.+?)"/', $content, "Missing og:title on {$uri}");

            preg_match('/<title>(.+?)<\/title>/', $content, $matches);
            $titles[$uri] = $matches[1] ?? '';

            $lower = strtolower($content);
            $this->assertStringNotContainsString('lorem ipsum', $lower, "Lorem ipsum found on {$uri}");
            $this->assertStringNotContainsString('nourishify', $lower, "Reference brand leak on {$uri}");
            $this->assertStringNotContainsString('bpom', $lower, "Unverified BPOM claim on {$uri}");
            $this->assertStringNotContainsString('halal', $lower, "Unverified halal claim on {$uri}");
            $this->assertStringNotContainsString('sugar-free', $lower, "Unverified sugar-free claim on {$uri}");
            $this->assertStringNotContainsString('tanpa gula', $lower, "Unverified tanpa gula claim on {$uri}");
        }

        $this->assertCount(count($routes), array_unique($titles), 'Page titles must be unique per page.');
    }

    public function test_all_product_variant_detail_pages_return_200(): void
    {
        foreach (config('nudji_content.products.variants') as $variant) {
            $response = $this->get('/products/' . $variant['slug']);
            $response->assertStatus(200);
            $response->assertSee($variant['name']);
        }
    }

    public function test_all_resource_article_detail_pages_return_200(): void
    {
        foreach (config('nudji_content.articles.items') as $article) {
            $response = $this->get('/resources/' . $article['slug']);
            $response->assertStatus(200);
            $response->assertSee($article['title']);
        }
    }

    public function test_legacy_indonesian_urls_redirect_cleanly(): void
    {
        $this->get('/tentang')->assertRedirect('/about');
        $this->get('/produk')->assertRedirect('/products');
        $this->get('/produk/hojicha')->assertRedirect('/products/hojicha');
        $this->get('/produk/mix-rasa')->assertRedirect('/products/mix-pack');
        $this->get('/kontak')->assertRedirect('/contact');
    }

    public function test_sitemap_xml_returns_valid_xml_with_all_urls(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<urlset', false);
        $response->assertSee('/products/hojicha');
        $response->assertSee('/privacy-policy');
    }

    public function test_unknown_routes_return_branded_404(): void
    {
        foreach (['/non-existent-page', '/products/unknown-flavor', '/resources/unknown-article'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(404);
            $response->assertSee('404');
            $response->assertSee('Nudji Daily');
        }
    }

    public function test_navbar_and_footer_internal_links_have_no_dead_links(): void
    {
        $html = $this->get('/')->assertStatus(200)->getContent();

        preg_match('/<header.*?<\/header>/s', $html, $headerMatch);
        preg_match('/<footer.*?<\/footer>/s', $html, $footerMatch);

        $combined = ($headerMatch[0] ?? '') . "\n" . ($footerMatch[0] ?? '');
        preg_match_all('/href="([^"]+)"/', $combined, $hrefMatches);

        $appUrl = rtrim(config('app.url'), '/');
        $internalPaths = collect($hrefMatches[1] ?? [])
            ->filter(fn ($href) => str_starts_with($href, '/') || str_starts_with($href, $appUrl))
            ->map(fn ($href) => str_starts_with($href, $appUrl) ? (parse_url($href, PHP_URL_PATH) ?: '/') : $href)
            ->unique()
            ->values();

        $this->assertNotEmpty($internalPaths, 'No internal links found in navbar/footer.');

        foreach ($internalPaths as $path) {
            $this->get($path)->assertStatus(200);
        }
    }
}
