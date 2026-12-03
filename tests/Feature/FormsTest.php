<?php

namespace Tests\Feature;

use App\Mail\ContactInquiry;
use App\Mail\NewsletterSignup;
use App\Models\Inquiry;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class FormsTest extends TestCase
{
    // Subscribers are saved to the database; each test gets a clean,
    // in-memory one (see phpunit.xml), never the real database.
    use RefreshDatabase;

    private const INBOX = 'inquiries@rapsoltechconsulting.co.ke';

    protected function setUp(): void
    {
        parent::setUp();

        config(['mail.contact_address' => self::INBOX]);

        // Uploaded CVs are written to private storage; a fake disk keeps
        // tests away from the real files.
        Storage::fake('local');
    }

    private function inquiry(array $overrides = []): array
    {
        return $overrides + [
            'name'     => 'Wanjiku Kamau',
            'email'    => 'wanjiku@client.test',
            'company'  => 'Client Ltd',
            'phone'    => '+254 711 000 111',
            'services' => ['Web & App Development'],
            'budget'   => 'Not sure yet',
            'message'  => 'We need a new customer portal built before the end of the quarter.',
        ];
    }

    // ── Contact form ─────────────────────────────────────────

    public function test_contact_form_emails_the_inquiry_to_the_site_inbox(): void
    {
        Mail::fake();

        $this->post('/contact', $this->inquiry())
            ->assertRedirect(route('contact') . '#contact-form')
            ->assertSessionHas('success', true);

        Mail::assertSent(ContactInquiry::class, function (ContactInquiry $mail) {
            return $mail->hasTo(self::INBOX)
                && $mail->hasReplyTo('wanjiku@client.test')
                && str_contains($mail->envelope()->subject, 'Wanjiku Kamau');
        });
    }

    public function test_contact_email_contains_what_the_visitor_wrote(): void
    {
        $mail = new ContactInquiry($this->inquiry());

        $mail->assertSeeInHtml('Wanjiku Kamau');
        $mail->assertSeeInHtml('+254 711 000 111');
        $mail->assertSeeInHtml('customer portal');
        $mail->assertDontSeeInHtml('Nexus');
    }

    public function test_contact_form_rejects_an_incomplete_inquiry(): void
    {
        Mail::fake();

        $this->post('/contact', $this->inquiry(['email' => 'not-an-email', 'phone' => '', 'message' => 'Too short']))
            ->assertSessionHasErrors(['email', 'phone', 'message']);

        Mail::assertNothingSent();
    }

    public function test_contact_form_silently_drops_bots(): void
    {
        Mail::fake();

        $this->post('/contact', $this->inquiry(['website' => 'http://spam.test']))
            ->assertRedirect(route('contact') . '#contact-form');

        Mail::assertNothingSent();
    }

    public function test_contact_inquiry_is_saved_to_the_database_and_marked_as_emailed(): void
    {
        Mail::fake();

        $this->post('/contact', $this->inquiry())->assertSessionHas('success', true);

        $this->assertSame(1, Inquiry::count());
        $this->assertDatabaseHas('inquiries', [
            'name'     => 'Wanjiku Kamau',
            'email'    => 'wanjiku@client.test',
            'phone'    => '+254 711 000 111',
            'services' => 'Web & App Development',
            'emailed'  => true,
        ]);
    }

    public function test_inquiry_is_kept_in_the_database_when_the_mail_server_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP is down'));

        // The lead is safe in the database, so the visitor is not asked to
        // send it again.
        $this->post('/contact', $this->inquiry())
            ->assertRedirect(route('contact') . '#contact-form')
            ->assertSessionHas('success', true);

        $this->assertDatabaseHas('inquiries', ['email' => 'wanjiku@client.test', 'emailed' => false]);
    }

    public function test_inquiry_is_still_emailed_when_the_database_is_unavailable(): void
    {
        Mail::fake();
        Schema::drop('inquiries');

        $this->post('/contact', $this->inquiry())->assertSessionHas('success', true);

        Mail::assertSent(ContactInquiry::class, 1);
    }

    public function test_visitor_is_asked_to_retry_only_when_both_email_and_database_fail(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP is down'));
        Schema::drop('inquiries');

        $this->post('/contact', $this->inquiry())
            ->assertRedirect(route('contact') . '#contact-form')
            ->assertSessionHasErrors('mail')
            ->assertSessionHasInput('message')
            ->assertSessionMissing('success');
    }

    public function test_bots_and_invalid_submissions_are_not_saved(): void
    {
        Mail::fake();

        $this->post('/contact', $this->inquiry(['website' => 'http://spam.test']));
        $this->post('/contact', $this->inquiry(['email' => 'not-an-email']));

        $this->assertSame(0, Inquiry::count());
    }

    // ── Newsletter form ──────────────────────────────────────

    public function test_newsletter_form_emails_the_signup_to_the_site_inbox(): void
    {
        Mail::fake();

        $this->from('/about')
            ->post('/newsletter', ['email' => 'reader@client.test'])
            ->assertRedirect(url('/about') . '#newsletter')
            ->assertSessionHas('newsletter_status', 'subscribed');

        Mail::assertSent(NewsletterSignup::class, function (NewsletterSignup $mail) {
            return $mail->hasTo(self::INBOX) && $mail->email === 'reader@client.test';
        });
    }

    public function test_newsletter_signup_is_saved_to_the_subscribers_table(): void
    {
        Mail::fake();

        $this->from('/about')->post('/newsletter', ['email' => '  Reader@Client.test ']);

        // Saved once, in lower case, with the page it came from.
        $this->assertSame(1, Subscriber::count());
        $this->assertDatabaseHas('subscribers', [
            'email'       => 'reader@client.test',
            'source_page' => url('/about'),
        ]);

        // Signing up again adds no second row.
        $this->from('/')->post('/newsletter', ['email' => 'reader@client.test']);
        $this->assertSame(1, Subscriber::count());
    }

    public function test_signup_still_reaches_the_inbox_when_the_database_is_unavailable(): void
    {
        Mail::fake();
        // Stands in for cPanel before the table is imported, or with wrong
        // database details in .env.
        Schema::drop('subscribers');

        $this->from('/about')->post('/newsletter', ['email' => 'reader@client.test'])
            ->assertRedirect(url('/about') . '#newsletter')
            ->assertSessionHas('newsletter_status', 'subscribed');

        Mail::assertSent(NewsletterSignup::class, 1);
    }

    public function test_newsletter_form_tells_a_returning_subscriber_they_are_already_on_the_list(): void
    {
        Mail::fake();

        $this->from('/about')->post('/newsletter', ['email' => 'reader@client.test'])
            ->assertSessionHas('newsletter_status', 'subscribed');

        // Same person again, typed with different capitals.
        $this->from('/about')->post('/newsletter', ['email' => 'Reader@Client.test'])
            ->assertRedirect(url('/about') . '#newsletter')
            ->assertSessionHas('newsletter_status', 'already');

        // The inbox hears about them once, not twice.
        Mail::assertSent(NewsletterSignup::class, 1);

        // Someone else is still a new sign-up.
        $this->from('/about')->post('/newsletter', ['email' => 'other@client.test'])
            ->assertSessionHas('newsletter_status', 'subscribed');
    }

    public function test_already_subscribed_message_is_shown_in_the_footer(): void
    {
        $this->withoutVite()
            ->withSession(['newsletter_status' => 'already'])
            ->get('/about')
            ->assertSee('You are already part of our community! Tune in for updates!')
            ->assertDontSee("You're subscribed", false);
    }

    public function test_signup_succeeds_and_is_saved_when_the_mail_server_fails(): void
    {
        // What happened on the live site: the server could not send mail,
        // and every visitor was told the sign-up had failed.
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('SMTP is down'));

        $this->from('/about')->post('/newsletter', ['email' => 'reader@client.test'])
            ->assertRedirect(url('/about') . '#newsletter')
            ->assertSessionHas('newsletter_status', 'subscribed');

        $this->assertDatabaseHas('subscribers', ['email' => 'reader@client.test']);
    }

    public function test_visitor_is_asked_to_retry_a_signup_only_when_both_email_and_database_fail(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('SMTP is down'));
        Schema::drop('subscribers');

        $this->from('/')->post('/newsletter', ['email' => 'reader@client.test'])
            ->assertSessionHasErrorsIn('newsletter', ['email'])
            ->assertSessionMissing('newsletter_status');
    }

    public function test_live_site_sends_through_smtp_then_falls_back_to_the_servers_own_mailer(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.failover.mailers' => ['smtp', 'log']]);
        $this->app['env'] = 'production';

        (new \App\Providers\AppServiceProvider($this->app))->boot();

        $this->assertSame('failover', config('mail.default'));
        $this->assertSame(['smtp', 'sendmail'], config('mail.mailers.failover.mailers'));
        $this->assertInstanceOf(
            \Symfony\Component\Mailer\Transport\FailoverTransport::class,
            app('mail.manager')->mailer('failover')->getSymfonyTransport()
        );
    }

    public function test_mail_fallback_is_left_alone_outside_the_live_site(): void
    {
        config(['mail.default' => 'smtp']);

        (new \App\Providers\AppServiceProvider($this->app))->boot();

        $this->assertSame('smtp', config('mail.default'));
    }

    public function test_newsletter_email_shows_the_address_that_signed_up(): void
    {
        (new NewsletterSignup('reader@client.test', 'https://example.test/about'))
            ->assertSeeInHtml('reader@client.test');
    }

    public function test_newsletter_form_rejects_a_bad_address_in_its_own_error_bag(): void
    {
        Mail::fake();

        $this->from('/contact')
            ->post('/newsletter', ['email' => 'nope'])
            ->assertRedirect(url('/contact') . '#newsletter')
            ->assertSessionHasErrorsIn('newsletter', ['email']);

        Mail::assertNothingSent();
    }

    public function test_newsletter_confirmation_is_shown_in_the_footer(): void
    {
        $this->withoutVite()
            ->withSession(['newsletter_status' => 'subscribed'])
            ->get('/about')
            ->assertSee("You're subscribed", false);
    }

    public function test_newsletter_form_silently_drops_bots(): void
    {
        Mail::fake();

        $this->from('/')->post('/newsletter', ['email' => 'bot@spam.test', 'website' => 'x']);

        Mail::assertNothingSent();
    }

    // ── Job application form ─────────────────────────────────

    public function test_job_application_is_emailed_with_the_cv_attached(): void
    {
        Storage::fake('local');
        config(['mail.default' => 'array']);

        $this->post('/careers/project-manager/apply', [
            'name'  => 'Otieno <b>Odhiambo</b>',
            'email' => 'otieno@applicant.test',
            'role'  => 'Project Manager',
            'cover' => 'I have managed delivery teams for six years and would like to bring that here.',
            'cv'    => UploadedFile::fake()->create('cv.pdf', 120, 'application/pdf'),
        ])->assertRedirect(route('careers.show', 'project-manager') . '#apply')
            ->assertSessionHas('applied', true);

        $sent = app('mailer')->getSymfonyTransport()->messages();
        $this->assertCount(1, $sent);

        $email = $sent[0]->getOriginalMessage();
        $this->assertSame(self::INBOX, $email->getTo()[0]->getAddress());
        $this->assertCount(1, $email->getAttachments());
        // What the applicant typed must arrive escaped, never as live HTML.
        $this->assertStringContainsString('Otieno &lt;b&gt;Odhiambo&lt;/b&gt;', $email->getHtmlBody());
    }

    // ── Abuse protection ─────────────────────────────────────

    public function test_form_submissions_are_rate_limited(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->from('/')->post('/newsletter', ['email' => "reader{$i}@client.test"])->assertRedirect();
        }

        $this->from('/')->post('/newsletter', ['email' => 'one-too-many@client.test'])->assertStatus(429);
    }
}
