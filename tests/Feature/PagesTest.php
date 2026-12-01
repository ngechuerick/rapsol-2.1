<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    public static function publicPages(): array
    {
        return [
            'home'          => ['/'],
            'about'         => ['/about'],
            'services'      => ['/services'],
            'careers'       => ['/careers'],
            'a job'         => ['/careers/senior-fullstack-engineer'],
            'contact'       => ['/contact'],
            'privacy'       => ['/privacy'],
            'terms'         => ['/terms'],
            'cookie policy' => ['/cookie-policy'],
        ];
    }

    #[DataProvider('publicPages')]
    public function test_public_page_loads(string $path): void
    {
        $this->withoutVite()->get($path)->assertOk();
    }

    public function test_every_service_page_loads(): void
    {
        foreach (\App\Http\Controllers\ServicesController::allServices() as $service) {
            $this->withoutVite()->get('/services/' . $service['slug'])->assertOk();
        }
    }

    public function test_unknown_page_shows_the_branded_404(): void
    {
        $this->withoutVite()
            ->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('Subscribe');
    }

    public function test_blog_is_switched_off(): void
    {
        $this->withoutVite()->get('/blog')->assertNotFound();
    }

    public function test_gallery_is_switched_off_and_nothing_links_to_it(): void
    {
        $this->withoutVite()->get('/gallery')->assertNotFound();

        foreach (['/', '/about', '/contact', '/services', '/careers'] as $path) {
            $this->withoutVite()->get($path)->assertDontSee('href="/gallery"', false);
        }

        $this->get('/sitemap.xml')->assertDontSee('/gallery');
    }

    public function test_about_page_no_longer_makes_the_unverified_claims(): void
    {
        $this->withoutVite()->get('/about')
            ->assertOk()
            ->assertSee('2026')
            ->assertDontSee('$2.4B')
            ->assertDontSee('340+')
            ->assertDontSee('120+')
            ->assertDontSee('tier-1')
            ->assertDontSee('CMA Kenya')
            ->assertDontSee('98%')
            ->assertDontSee('2018')
            ->assertDontSee('Seven years');
    }

    public function test_no_page_names_the_old_template_brand(): void
    {
        foreach (self::publicPages() as [$path]) {
            $this->withoutVite()->get($path)->assertDontSee('Nexus Africa');
        }
    }

    public function test_social_icons_link_to_the_configured_profiles(): void
    {
        config(['site.socials' => [
            'twitter'  => 'https://x.com/example',
            'facebook' => 'https://www.facebook.com/example',
            'linkedin' => '',
        ]]);

        // The contact page carries them twice: its own panel and the footer.
        $html = $this->withoutVite()->get('/contact')->assertOk()->getContent();

        $this->assertSame(2, substr_count($html, 'href="https://x.com/example"'));
        $this->assertSame(2, substr_count($html, 'href="https://www.facebook.com/example"'));
        $this->assertStringContainsString('Follow us', $html);
        // A profile with no address gets no icon rather than a dead link.
        $this->assertStringNotContainsString('on LinkedIn', $html);
    }

    public function test_social_block_is_hidden_when_no_profile_is_set(): void
    {
        config(['site.socials' => ['twitter' => '', 'facebook' => '', 'linkedin' => '']]);

        $this->withoutVite()->get('/contact')->assertOk()->assertDontSee('Follow us');
    }

    public function test_founders_show_the_default_avatar(): void
    {
        $this->assertFileExists(public_path('images/team/default-user.png'));

        $html = $this->withoutVite()->get('/about')->assertOk()->getContent();

        $this->assertSame(5, substr_count($html, 'images/team/default-user.png'));
    }

    public function test_robots_txt_lets_search_engines_in_and_points_at_the_sitemap(): void
    {
        $response = $this->get('/robots.txt')->assertOk();

        $this->assertStringStartsWith('text/plain', $response->headers->get('Content-Type'));

        $lines = array_map('trim', explode("\n", trim($response->getContent())));

        $this->assertContains('User-agent: *', $lines);
        // An empty Disallow means "nothing is off limits". "Disallow: /"
        // would hide the whole site from Google.
        $this->assertContains('Disallow:', $lines);
        $this->assertNotContains('Disallow: /', $lines);
        $this->assertContains('Sitemap: ' . url('/sitemap.xml'), $lines);
    }

    public function test_sitemap_is_valid_and_every_address_in_it_loads(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringStartsWith('application/xml', $response->headers->get('Content-Type'));

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'The sitemap is not well-formed XML.');
        $this->assertSame('http://www.sitemaps.org/schemas/sitemap/0.9', $xml->getNamespaces()['']);

        $addresses = [];
        foreach ($xml->url as $url) {
            $addresses[] = (string) $url->loc;
        }

        $this->assertContains(url('/'), $addresses);
        $this->assertContains(url('/contact'), $addresses);
        $this->assertSame($addresses, array_unique($addresses), 'The sitemap lists a page twice.');
        // The blog is switched off, so it must not be advertised.
        $this->assertEmpty(array_filter($addresses, fn (string $a) => str_contains($a, '/blog')));

        // One entry per service page, so a new service is picked up by itself.
        $services = array_filter($addresses, fn (string $a) => str_contains($a, '/services/'));
        $this->assertCount(count(\App\Http\Controllers\ServicesController::allServices()), $services);

        foreach ($addresses as $address) {
            $this->withoutVite()->get($address)->assertOk();
        }
    }
}
