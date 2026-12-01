<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiry;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    /**
     * Validate the inquiry, save it to the `inquiries` table and email it to
     * the site inbox.
     *
     * The two are independent on purpose. The visitor is told it worked as
     * long as EITHER one succeeded, because either way the inquiry is in
     * your hands: in the inbox, in the database, or both. Only when both
     * fail are they asked to try again.
     */
    public function send(Request $request)
    {
        // Honeypot: the "website" field is hidden from people, so only bots
        // fill it in. Pretend it worked and keep nothing.
        if ($request->filled('website')) {
            return $this->backToForm()->with('success', true);
        }

        $validated = $request->validate([
            'name'       => ['required', 'string', 'min:2', 'max:100'],
            'email'      => ['required', 'email', 'max:150'],
            'company'    => ['nullable', 'string', 'max:100'],
            'phone'      => ['required', 'string', 'min:7', 'max:30'],
            'services'   => ['nullable', 'array', 'max:10'],
            'services.*' => ['string', 'max:60'],
            'budget'     => ['nullable', 'string', 'max:50'],
            'message'    => ['required', 'string', 'min:20', 'max:3000'],
        ], [
            'name.required'    => 'Please enter your full name.',
            'name.min'         => 'Your name must be at least 2 characters.',
            'email.required'   => 'Please enter your email address.',
            'email.email'      => 'Please enter a valid email address.',
            'phone.required'   => 'Please enter a phone number we can reach you on.',
            'phone.min'        => 'Please enter a valid phone number.',
            'message.required' => 'Please write a message before submitting.',
            'message.min'      => 'Your message must be at least 20 characters.',
        ]);

        $inquiry = $this->store($validated);
        $emailed = $this->email($validated);

        if ($inquiry && $emailed) {
            $this->markEmailed($inquiry);
        }

        if (!$inquiry && !$emailed) {
            return $this->backToForm()
                ->withInput()
                ->withErrors([
                    'mail' => 'Sorry, we could not send your message just now. Please try again, or email us directly at '
                        . config('mail.contact_address') . '.',
                ]);
        }

        return $this->backToForm()->with('success', true);
    }

    /**
     * Save the inquiry. Returns null instead of failing when the database
     * cannot be reached, so the email can still go out.
     */
    private function store(array $data): ?Inquiry
    {
        try {
            return Inquiry::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'company'  => $data['company'] ?? null,
                'phone'    => $data['phone'],
                'services' => !empty($data['services']) ? implode(', ', $data['services']) : null,
                'budget'   => $data['budget'] ?? null,
                'message'  => $data['message'],
                'emailed'  => false,
            ]);
        } catch (Throwable $e) {
            Log::warning('Contact inquiry could not be saved to the database', [
                'error' => $e->getMessage(),
                'from'  => $data['email'],
            ]);

            return null;
        }
    }

    private function email(array $data): bool
    {
        try {
            Mail::to(config('mail.contact_address'))->send(new ContactInquiry($data));

            return true;
        } catch (Throwable $e) {
            Log::error('Contact inquiry could not be emailed', [
                'error' => $e->getMessage(),
                'from'  => $data['email'],
            ]);

            return false;
        }
    }

    private function markEmailed(Inquiry $inquiry): void
    {
        try {
            $inquiry->update(['emailed' => true]);
        } catch (Throwable $e) {
            Log::warning('Inquiry could not be marked as emailed', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Back to the form itself, not the top of the page, so the confirmation
     * or the errors are on screen.
     */
    private function backToForm()
    {
        return redirect()->to(route('contact') . '#contact-form');
    }
}
