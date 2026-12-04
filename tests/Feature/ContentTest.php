<?php

namespace Tests\Feature;

use App\Http\Controllers\ServicesController;
use App\Mail\ContactInquiry;
use App\Mail\NewsletterSignup;
use Tests\TestCase;

class ContentTest extends TestCase
{
    /** Every page a visitor can open. */
    private function allPages(): array
    {
        $pages = ['/', '/about', '/services', '/careers', '/contact', '/privacy', '/terms', '/cookie-policy', '/this-page-does-not-exist'];

        // The gallery is checked whenever its route is switched on.
        if (\Illuminate\Support\Facades\Route::has('gallery')) {
            $pages[] = '/gallery';
        }

        foreach (ServicesController::allServices() as $service) {
            $pages[] = '/services/' . $service['slug'];
        }

        foreach (['senior-fullstack-engineer', 'ai-ml-engineer', 'senior-uiux-designer', 'mobile-developer',
            'business-strategy-consultant', 'financial-analyst', 'digital-marketing-manager', 'project-manager'] as $job) {
            $pages[] = '/careers/' . $job;
        }

        return $pages;
    }

    private function assertNoLongDashes(string $html, string $where): void
    {
        foreach (['—' => 'em dash', '–' => 'en dash', '&mdash;' => '&mdash;', '&ndash;' => '&ndash;', '&#8212;' => '&#8212;'] as $needle => $name) {
            $at = strpos($html, $needle);
            $this->assertFalse(
                $at,
                "$where contains an $name near: " . ($at === false ? '' : trim(substr($html, max(0, $at - 60), 130)))
            );
        }
    }

    public function test_no_page_contains_a_long_dash(): void
    {
        foreach ($this->allPages() as $path) {
            $this->assertNoLongDashes($this->withoutVite()->get($path)->getContent(), $path);
        }
    }

    public function test_no_email_contains_a_long_dash(): void
    {
        $inquiry = new ContactInquiry([
            'name' => 'Test Person', 'email' => 'person@client.test', 'phone' => '+254 711 000 111',
            'services' => ['Web & App Development'], 'message' => 'A message long enough to be accepted by the form.',
        ]);
        $signup = new NewsletterSignup('reader@client.test', 'https://example.test/about');

        $this->assertNoLongDashes($inquiry->render(), 'The inquiry email');
        $this->assertNoLongDashes($inquiry->envelope()->subject, 'The inquiry email subject');
        $this->assertNoLongDashes($signup->render(), 'The newsletter email');
        $this->assertNoLongDashes($signup->envelope()->subject, 'The newsletter email subject');
    }

    public function test_home_page_shows_no_testimonials(): void
    {
        $this->withoutVite()->get('/')
            ->assertOk()
            ->assertDontSee('Testimonials')
            ->assertDontSee('Heard from our clients')
            ->assertDontSee('James Mwangi')
            ->assertDontSee('Equity Bank')
            ->assertDontSee('strategic partners in');
    }

    public function test_home_page_lists_every_real_service_with_a_link_to_its_page(): void
    {
        $html = $this->withoutVite()->get('/')->assertOk()->getContent();

        foreach (ServicesController::allServices() as $service) {
            $this->assertStringContainsString(e($service['title']), $html);
            $this->assertStringContainsString('href="' . route('services.show', $service['slug']) . '"', $html);
        }
    }

    public function test_home_page_no_longer_makes_the_unverified_number_claims(): void
    {
        $this->withoutVite()->get('/')
            ->assertOk()
            ->assertDontSee('340+')
            ->assertDontSee('3 licenses')
            ->assertDontSee('8+ yrs')
            ->assertDontSee('Built for Africa');
    }

    public function test_forms_show_a_sending_state_on_their_buttons(): void
    {
        $this->withoutVite()->get('/contact')
            ->assertOk()
            ->assertSee('@submit="sending = true"', false)
            ->assertSee('Sending...')
            ->assertSee('Subscribing...');
    }

    public function test_contact_page_has_the_expanded_faq(): void
    {
        $this->withoutVite()->get('/contact')
            ->assertOk()
            ->assertSee('How much will my project cost?')
            ->assertSee('What happens after the project goes live?')
            ->assertSee('Will our information stay confidential?');
    }

    public function test_pages_carry_the_first_visit_loader_and_it_is_hidden_without_javascript(): void
    {
        $html = $this->withoutVite()->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('id="site-loader"', $html);
        // Hidden unless the head script switches it on, so a visitor with
        // JavaScript off is never left looking at a loader that cannot close.
        $this->assertMatchesRegularExpression('/#site-loader\s*\{\s*display:\s*none;/', $html);
        $this->assertStringContainsString('sessionStorage.getItem("rtc-loaded")', $html);
        // The switch-on script must come before the loader markup.
        $this->assertLessThan(strpos($html, 'id="site-loader"'), strpos($html, 'setAttribute("data-loading", "on")'));
    }

    public function test_project_write_ups_do_not_name_clients(): void
    {
        foreach (['/', '/about'] as $path) {
            $this->withoutVite()->get($path)
                ->assertOk()
                ->assertDontSee('Human Development Fund')
                ->assertDontSee('HDF tracked')
                ->assertDontSee('Excel sheets')
                ->assertDontSee('tracked its assets');
        }
    }
}
