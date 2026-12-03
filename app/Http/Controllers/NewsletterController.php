<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterSignup;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Throwable;

class NewsletterController extends Controller
{
    /**
     * Save a newsletter sign-up to the `subscribers` table and email the
     * site inbox about it.
     *
     * The form sits in the footer of every page, so the visitor is sent back
     * to the page they were on, scrolled to the form, with the outcome shown
     * beside it.
     *
     * Saving and emailing are independent on purpose, exactly as on the
     * contact form. The visitor is told it worked as long as EITHER one
     * succeeded, because either way the address is in your hands. A mail
     * server problem must never stop people from subscribing; it is written
     * to the log instead. Only when both fail are they asked to try again.
     */
    public function subscribe(Request $request)
    {
        $back = redirect()->to(url()->previous() . '#newsletter');

        // Honeypot: hidden from people, filled in by bots.
        if ($request->filled('website')) {
            return $back->with('newsletter_status', 'subscribed');
        }

        $validator = Validator::make($request->only('email'), [
            'email' => ['required', 'email', 'max:150'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email'    => 'Please enter a valid email address.',
        ]);

        // A named error bag keeps these messages out of the contact form's
        // error list when the footer is submitted from the contact page.
        if ($validator->fails()) {
            return $back->withErrors($validator, 'newsletter')->withInput($request->only('email'));
        }

        // Compared in lower case with spaces trimmed, so "Jane@Site.com" and
        // "jane@site.com" count as the same person.
        $email = strtolower(trim($validator->validated()['email']));

        if ($this->isSubscribed($email)) {
            return $back->with('newsletter_status', 'already');
        }

        $saved   = $this->remember($email, url()->previous());
        $emailed = $this->notify($email, url()->previous());

        if (!$saved && !$emailed) {
            return $back
                ->withErrors(['email' => 'Sorry, we could not sign you up just now. Please try again shortly.'], 'newsletter')
                ->withInput($request->only('email'));
        }

        return $back->with('newsletter_status', 'subscribed');
    }

    private function isSubscribed(string $email): bool
    {
        try {
            return Subscriber::where('email', $email)->exists();
        } catch (Throwable $e) {
            Log::warning('Subscribers table could not be read', ['error' => $e->getMessage()]);

            return false;
        }
    }

    /**
     * Save the address. Returns false instead of failing when the database
     * cannot be reached, so the email can still go out.
     */
    private function remember(string $email, string $sourcePage): bool
    {
        try {
            // firstOrCreate, not create: two submissions arriving together
            // must not fail on the unique email column.
            Subscriber::firstOrCreate(
                ['email' => $email],
                ['source_page' => Str::limit($sourcePage, 250, '')],
            );

            return true;
        } catch (Throwable $e) {
            Log::warning('Subscriber could not be saved to the database', [
                'error' => $e->getMessage(),
                'email' => $email,
            ]);

            return false;
        }
    }

    private function notify(string $email, string $sourcePage): bool
    {
        try {
            Mail::to(config('mail.contact_address'))->send(new NewsletterSignup($email, $sourcePage));

            return true;
        } catch (Throwable $e) {
            Log::error('Newsletter sign-up could not be emailed', [
                'error' => $e->getMessage(),
                'email' => $email,
            ]);

            return false;
        }
    }
}
