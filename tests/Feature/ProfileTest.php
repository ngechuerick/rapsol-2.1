<?php

namespace Tests\Feature;

use App\Http\Controllers\ServicesController;
use Tests\TestCase;

/**
 * The website follows the 2026 company profile. These tests pin the parts a
 * future edit is most likely to drift on: the company's name, its eleven
 * services, its contact details and the old addresses that must keep working.
 */
class ProfileTest extends TestCase
{
    private function pages(): array
    {
        $pages = ['/', '/about', '/services', '/careers', '/contact', '/privacy', '/terms', '/cookie-policy', '/no-such-page'];

        // The gallery is checked whenever its route is switched on.
        if (\Illuminate\Support\Facades\Route::has('gallery')) {
            $pages[] = '/gallery';
        }

        foreach (ServicesController::allServices() as $service) {
            $pages[] = '/services/' . $service['slug'];
        }

        return $pages;
    }

    public function test_the_company_name_is_never_misspelled(): void
    {
        foreach ($this->pages() as $path) {
            $html = $this->withoutVite()->get($path)->getContent();

            $this->assertStringNotContainsStringIgnoringCase('Intergrated', $html, "$path still says Intergrated");
            $this->assertStringContainsString('Integrated', $html, "$path does not name the company");
            // The address is given as Ruiru, Kiambu County; the estate name is deliberately left out.
            $this->assertStringNotContainsStringIgnoringCase('Lelani', $html, "$path mentions Lelani");
        }

        $this->assertSame('Rapsoltech Integrated Solutions Limited', config('app.name'));
    }

    public function test_there_are_eleven_services_in_five_areas_and_each_has_a_page_with_its_photo(): void
    {
        $services = ServicesController::allServices();
        $areas = ServicesController::areas();

        $this->assertCount(11, $services);
        $this->assertCount(5, $areas);

        foreach ($services as $slug => $service) {
            $this->assertArrayHasKey($service['area'], $areas, "$slug has an unknown area");
            $this->assertFileExists(public_path('images/photos/' . $service['photo']), "$slug: photo missing");

            $this->withoutVite()->get('/services/' . $slug)
                ->assertOk()
                ->assertSee($service['title'])
                ->assertSee('What we provide')
                ->assertSee('What it means for you')
                ->assertSee('Suited to')
                ->assertSee('images/photos/' . $service['photo'], false);
        }
    }

    public function test_service_addresses_from_before_the_profile_redirect_to_their_replacement(): void
    {
        foreach (ServicesController::retiredSlugs() as $old => $new) {
            $this->assertArrayHasKey($new, ServicesController::allServices(), "$old points at a page that does not exist");

            $this->get('/services/' . $old)
                ->assertStatus(301)
                ->assertRedirect(route('services.show', $new));
        }
    }

    public function test_the_services_page_groups_services_under_each_area(): void
    {
        $response = $this->withoutVite()->get('/services')->assertOk();

        foreach (ServicesController::areas() as $area) {
            $response->assertSee($area['title']);
        }
        foreach (ServicesController::allServices() as $service) {
            $response->assertSee($service['title']);
        }
    }

    public function test_contact_details_match_the_profile(): void
    {
        $this->withoutVite()->get('/contact')
            ->assertOk()
            ->assertSee('+254 103 184 092')
            // The WhatsApp button turns the locally written number in
            // config/site.php into the international form wa.me needs.
            ->assertSee('https://wa.me/254717733360', false)
            ->assertSee('Ruiru, Kiambu County, Kenya')
            ->assertDontSee('Lelani')
            ->assertSee('Monday to Friday, 8.00 am to 5.00 pm')
            ->assertSee('https://x.com/rapsoltechcons', false)
            ->assertDontSee('Westlands');
    }

    public function test_home_page_carries_the_tagline_the_hero_photo_and_the_six_commitments(): void
    {
        $this->withoutVite()->get('/')
            ->assertOk()
            ->assertSee('Integrated Solutions. Reliable Results.')
            ->assertSee('images/photos/hero-nairobi.jpg', false)
            ->assertSee('One accountable partner')
            ->assertSee('In it for the long term')
            ->assertSee('Understand')
            ->assertSee('Financial services, SACCOs and microfinance');
    }

    public function test_about_page_follows_the_profile(): void
    {
        $this->withoutVite()->get('/about')
            ->assertOk()
            ->assertSee('To be a trusted partner for integrated technology and business solutions')
            ->assertSee('Accountability')
            ->assertSee('Where we are going')
            ->assertSee('Quality and compliance')
            ->assertSee('NEMA-licensed');
    }

    public function test_every_photo_is_a_reasonable_size_for_the_web(): void
    {
        foreach (glob(public_path('images/photos/*.jpg')) as $photo) {
            $this->assertLessThan(260 * 1024, filesize($photo), basename($photo) . ' is too large');
        }
        $this->assertCount(13, glob(public_path('images/photos/*.jpg')));
    }
}
