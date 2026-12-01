<?php

namespace Tests\Feature;

use Tests\TestCase;

class SecurityTest extends TestCase
{
    // ── Security headers ─────────────────────────────────────

    public function test_pages_carry_the_security_headers(): void
    {
        $this->withoutVite()->get('/')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
    }

    public function test_error_pages_and_form_redirects_carry_them_too(): void
    {
        $this->withoutVite()->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->post('/contact', [])
            ->assertRedirect()
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_https_only_header_is_sent_over_https_and_not_over_http(): void
    {
        $this->withoutVite()->get('https://localhost/')
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000');

        $this->withoutVite()->get('http://localhost/')
            ->assertHeaderMissing('Strict-Transport-Security');
    }

    // ── Google Analytics ─────────────────────────────────────

    public function test_no_placeholder_analytics_id_is_shipped(): void
    {
        config(['site.google_analytics_id' => '']);

        $html = $this->withoutVite()->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('G-XXXXXXXXXX', $html);
        // An empty ID reaches the page as "", which makes the loader stop
        // before it requests anything from Google.
        $this->assertStringContainsString('const GA_ID = "";', $html);
    }

    public function test_a_configured_analytics_id_reaches_the_page(): void
    {
        config(['site.google_analytics_id' => 'G-TEST123456']);

        $this->withoutVite()->get('/')
            ->assertOk()
            ->assertSee('const GA_ID = "G-TEST123456";', false);
    }
}
