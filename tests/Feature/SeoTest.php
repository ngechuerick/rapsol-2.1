<?php

namespace Tests\Feature;

use App\Http\Controllers\ServicesController;
use App\Support\Site;
use Tests\TestCase;

class SeoTest extends TestCase
{
    /** Every page that should appear in search results. */
    private function indexablePages(): array
    {
        $pages = ['/', '/about', '/services', '/careers', '/contact', '/privacy', '/terms', '/cookie-policy'];

        // The gallery is checked whenever its route is switched on.
        if (\Illuminate\Support\Facades\Route::has('gallery')) {
            $pages[] = '/gallery';
        }

        foreach (ServicesController::allServices() as $service) {
            $pages[] = '/services/' . $service['slug'];
        }

        return $pages;
    }

    private function page(string $path): string
    {
        return $this->withoutVite()->get($path)->assertOk()->getContent();
    }

    /** The text of a tag attribute, with HTML entities turned back into characters. */
    private function meta(string $html, string $pattern): array
    {
        preg_match_all($pattern, $html, $m);

        return array_map(fn (string $v) => html_entity_decode($v, ENT_QUOTES), $m[1]);
    }

    public function test_every_page_has_one_title_and_one_description_of_a_sensible_length(): void
    {
        foreach ($this->indexablePages() as $path) {
            $html = $this->page($path);

            $titles = $this->meta($html, '#<title>(.*?)</title>#s');
            $this->assertCount(1, $titles, "$path: title tags");
            $this->assertGreaterThanOrEqual(25, mb_strlen(trim($titles[0])), "$path: title too short");
            $this->assertLessThanOrEqual(65, mb_strlen(trim($titles[0])), "$path: title too long: {$titles[0]}");

            $descriptions = $this->meta($html, '#<meta name="description" content="([^"]*)"#');
            $this->assertCount(1, $descriptions, "$path: meta descriptions");
            $this->assertGreaterThanOrEqual(70, mb_strlen($descriptions[0]), "$path: description too short");
            $this->assertLessThanOrEqual(160, mb_strlen($descriptions[0]), "$path: description too long");
        }
    }

    public function test_no_two_pages_share_a_title_or_a_description(): void
    {
        $titles = $descriptions = [];

        foreach ($this->indexablePages() as $path) {
            $html = $this->page($path);
            $titles[$path] = $this->meta($html, '#<title>(.*?)</title>#s')[0];
            $descriptions[$path] = $this->meta($html, '#<meta name="description" content="([^"]*)"#')[0];
        }

        $this->assertSame(count($titles), count(array_unique($titles)), 'Two pages share a title.');
        $this->assertSame(count($descriptions), count(array_unique($descriptions)), 'Two pages share a description.');
    }

    public function test_every_page_has_exactly_one_h1_and_no_skipped_heading_levels(): void
    {
        foreach ($this->indexablePages() as $path) {
            $body = preg_replace('#<(script|style)\b.*?</\1>#is', ' ', $this->page($path));

            $this->assertSame(1, preg_match_all('#<h1\b#i', $body), "$path: number of <h1> tags");

            preg_match_all('#<h([1-6])\b#i', $body, $m);
            $levels = array_map('intval', $m[1]);
            for ($i = 1; $i < count($levels); $i++) {
                $this->assertLessThanOrEqual(
                    $levels[$i - 1] + 1,
                    $levels[$i],
                    "$path: heading jumps from h{$levels[$i - 1]} to h{$levels[$i]}"
                );
            }
        }
    }

    public function test_every_image_has_alt_text_and_a_stated_size(): void
    {
        foreach ($this->indexablePages() as $path) {
            preg_match_all('#<img\b[^>]*>#s', $this->page($path), $m);

            foreach ($m[0] as $img) {
                $this->assertMatchesRegularExpression('/\balt=/', $img, "$path: image without alt: $img");
                $this->assertMatchesRegularExpression('/\bwidth=/', $img, "$path: image without width: $img");
                $this->assertMatchesRegularExpression('/\bheight=/', $img, "$path: image without height: $img");
            }
        }
    }

    public function test_pages_carry_canonical_and_social_sharing_tags(): void
    {
        $html = $this->page('/about');

        $this->assertStringContainsString('<link rel="canonical" href="' . url('/about') . '"', $html);
        $this->assertStringContainsString('<meta name="robots" content="index, follow"', $html);

        foreach (['og:title', 'og:description', 'og:url', 'og:image', 'twitter:card'] as $tag) {
            $this->assertMatchesRegularExpression('#<meta (property|name)="' . $tag . '" content="[^"]+"#', $html, "missing $tag");
        }
    }

    public function test_canonical_address_ignores_the_query_string(): void
    {
        $html = $this->withoutVite()->get('/contact?utm_source=newsletter')->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="' . url('/contact') . '"', $html);
    }

    public function test_on_the_live_site_every_address_search_engines_see_uses_the_official_domain(): void
    {
        // Visitor arrives on the "www" address; the official one is without it.
        $this->app['env'] = 'production';
        config(['app.url' => 'https://rapsoltechconsulting.co.ke']);

        $this->assertSame('https://rapsoltechconsulting.co.ke', Site::url());
        $this->assertSame('https://rapsoltechconsulting.co.ke/services/seo', Site::url('/services/seo'));

        $html = $this->withoutVite()->get('https://www.rapsoltechconsulting.co.ke/about')->assertOk()->getContent();
        $this->assertStringContainsString('<link rel="canonical" href="https://rapsoltechconsulting.co.ke/about"', $html);

        $sitemap = $this->get('https://www.rapsoltechconsulting.co.ke/sitemap.xml')->getContent();
        $this->assertStringContainsString('<loc>https://rapsoltechconsulting.co.ke/contact</loc>', $sitemap);
        $this->assertStringNotContainsString('www.rapsoltechconsulting', $sitemap);

        $robots = $this->get('https://www.rapsoltechconsulting.co.ke/robots.txt')->getContent();
        $this->assertStringContainsString('Sitemap: https://rapsoltechconsulting.co.ke/sitemap.xml', $robots);
    }

    public function test_the_404_page_asks_not_to_be_indexed(): void
    {
        $this->withoutVite()->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('<meta name="robots" content="noindex, follow"', false);
    }

    /** All structured data blocks on a page, decoded, keyed by their @type. */
    private function schema(string $path): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $this->page($path), $m);

        $out = [];
        foreach ($m[1] as $json) {
            $data = json_decode($json, true);
            $this->assertIsArray($data, "$path: structured data is not valid JSON");
            $out[$data['@type']] = $data;
        }

        return $out;
    }

    public function test_every_page_describes_the_organisation_in_structured_data(): void
    {
        $schema = $this->schema('/');

        $this->assertSame('Rapsoltech Integrated Solutions Limited', $schema['Organization']['name']);
        $this->assertSame('+254103184092', $schema['Organization']['telephone']);
        $this->assertSame('KE', $schema['Organization']['address']['addressCountry']);
        $this->assertArrayHasKey('WebSite', $schema);
    }

    public function test_placeholder_social_addresses_are_not_claimed_as_ours(): void
    {
        config(['site.socials' => ['twitter' => 'https://x.com/', 'facebook' => 'https://www.facebook.com/', 'linkedin' => '']]);
        $this->assertArrayNotHasKey('sameAs', $this->schema('/')['Organization']);

        config(['site.socials' => ['twitter' => 'https://x.com/rapsoltech', 'facebook' => 'https://www.facebook.com/', 'linkedin' => '']]);
        $this->assertSame(['https://x.com/rapsoltech'], $this->schema('/')['Organization']['sameAs']);
    }

    public function test_contact_page_exposes_every_faq_to_search_engines(): void
    {
        $faq = $this->schema('/contact')['FAQPage'];

        $this->assertCount(10, $faq['mainEntity']);
        $this->assertSame('How quickly will you respond to my inquiry?', $faq['mainEntity'][0]['name']);
        $this->assertNotEmpty($faq['mainEntity'][0]['acceptedAnswer']['text']);
    }

    public function test_each_service_page_has_service_and_breadcrumb_data(): void
    {
        foreach (ServicesController::allServices() as $service) {
            $schema = $this->schema('/services/' . $service['slug']);

            $this->assertSame($service['title'], $schema['Service']['name']);
            $this->assertSame(url('/services/' . $service['slug']), $schema['Service']['url']);
            $this->assertCount(3, $schema['BreadcrumbList']['itemListElement']);
        }
    }

    public function test_fonts_load_from_the_page_head_not_from_inside_the_stylesheet(): void
    {
        $this->assertStringContainsString('<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin', $this->page('/'));
        $this->assertStringNotContainsString('@import url("https://fonts.googleapis.com', file_get_contents(resource_path('css/app.css')));
    }

    public function test_no_page_loads_the_oversized_logo(): void
    {
        $this->assertStringNotContainsString('westkate.svg', $this->page('/'));
        $this->assertLessThan(400 * 1024, filesize(public_path('images/logos/westkate.png')));
    }

    public function test_ampersands_in_titles_are_not_double_encoded_in_sharing_tags(): void
    {
        $html = $this->page('/');

        $this->assertStringContainsString('content="Rapsoltech Integrated Solutions | IT, Consulting &amp; Supply"', $html);
        $this->assertStringNotContainsString('&amp;amp;', $html);
    }
}
