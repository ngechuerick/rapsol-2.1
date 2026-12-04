@php
    /* $errors is only shared on routes that run the web middleware. Error
       pages (a 404 for an unknown URL, for one) render this footer without
       it, so fall back to an empty bag instead of failing. */
    $newsletterErrors = isset($errors) ? $errors->newsletter : new \Illuminate\Support\MessageBag();
@endphp

<footer class="bg-zinc-900 dark:bg-zinc-950 text-zinc-400 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 md:px-6 border-l border-r border-dashed border-zinc-600 dark:border-zinc-800">
        {{-- ── TOP GRID ── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 py-14">
            {{-- Brand --}}
            <div class="sm:col-span-2 lg:col-span-1">
                <img
                    src="{{ asset('images/logo-light.svg') }}"
                    alt="{{ config('app.name') }}"
                    width="1081"
                    height="1081"
                    class="h-16 w-auto mb-4"
                    loading="lazy"
                />
                <p class="text-sm leading-relaxed text-zinc-400 mb-6 max-w-60">Dependable IT, practical advice and the supplies, logistics and support services that keep organisations working.</p>

                {{-- Direct contact --}}
                <ul class="space-y-2 text-sm">
                    <li>
                        <a
                            href="tel:+254103184092"
                            class="text-zinc-400 hover:text-white transition-colors duration-200"
                        >
                            +254 103 184 092
                        </a>
                    </li>
                    <li>
                        <a
                            href="mailto:info@rapsoltechconsulting.co.ke"
                            class="text-zinc-400 hover:text-white transition-colors duration-200"
                        >
                            info@rapsoltechconsulting.co.ke
                        </a>
                    </li>
                </ul>

                {{-- Social icons: addresses are set in config/site.php --}}
                <x-social-links tone="dark" class="mt-6" />
            </div>

            {{-- Navigation --}}
            <div>
                <h4 class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-zinc-300 mb-5">
                    Navigation
                </h4>
                <ul class="space-y-2">
                    {{-- Gallery appears only while its route in routes/web.php is switched on --}}
                    @foreach (array_filter([
                        'Home'     => '/',
                        'About'    => '/about',
                        'Services' => '/services',
                        'Gallery'  => Route::has('gallery') ? '/gallery' : null,
                        'Careers'  => '/careers',
                        'Contact'  => '/contact',
                    ]) as $label => $href)
                        <li>
                            <a
                                href="{{ $href }}"
                                class="text-sm text-zinc-400 hover:text-white transition-colors duration-200"
                            >
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Legal --}}
            <div>
                <h4 class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-zinc-300 mb-5">Legal</h4>
                <ul class="space-y-3">
                    @foreach ([
                        'Privacy Policy'   => '/privacy',
                        'Terms of Service' => '/terms',
                        'Cookie Policy'    => '/cookie-policy',
                    ] as $label => $href)
                        <li>
                            <a
                                href="{{ $href }}"
                                class="text-sm text-zinc-400 hover:text-white transition-colors duration-200"
                            >
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Newsletter. Posts to NewsletterController, which emails the
                 sign-up to the site inbox and returns here (#newsletter)
                 with the outcome. Errors use their own "newsletter" bag so
                 they never appear in the contact form's error list. --}}
            <div id="newsletter" class="scroll-mt-20">
                <h4 class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-zinc-300 mb-5">
                    Stay Updated
                </h4>

                @if (session('newsletter_status'))
                    <div
                        class="flex items-start gap-2.5 p-3.5 rounded-lg border border-emerald-500/30 bg-emerald-500/10"
                        role="status"
                    >
                        <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <p class="text-sm text-emerald-300 leading-relaxed">
                            @if (session('newsletter_status') === 'already')
                                You are already part of our community! Tune in for updates!
                            @else
                                You're subscribed. Thank you, we'll keep you posted.
                            @endif
                        </p>
                    </div>
                @else
                    <p class="text-sm text-zinc-400 leading-relaxed mb-5">Get updates on new projects and articles delivered to your inbox. No spam.</p>
                    <form
                        action="{{ route('newsletter.subscribe') }}"
                        method="POST"
                        class="space-y-2"
                        x-data="{ sending: false }"
                        @submit="sending = true"
                        @pageshow.window="sending = false"
                    >
                        @csrf

                        {{-- Honeypot: hidden from people, filled in by bots --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="newsletter-website">Leave this field empty</label>
                            <input
                                type="text"
                                id="newsletter-website"
                                name="website"
                                tabindex="-1"
                                autocomplete="off"
                            />
                        </div>

                        <label for="newsletter-email" class="sr-only">Email address</label>
                        <input
                            type="email"
                            id="newsletter-email"
                            name="email"
                            value="{{ $newsletterErrors->any() ? old('email') : '' }}"
                            placeholder="your@email.com"
                            autocomplete="email"
                            required
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-white/4 border text-zinc-300 placeholder-zinc-400 focus:outline-none focus:border-white/20 transition-colors duration-200
                                {{ $newsletterErrors->any() ? 'border-red-400/60' : 'border-white/8' }}"
                        />
                        @if ($newsletterErrors->any())
                            <p class="text-sm text-red-400" role="alert">{{ $newsletterErrors->first() }}</p>
                        @endif
                        <button
                            type="submit"
                            :disabled="sending"
                            :class="sending ? 'opacity-70 cursor-wait' : ''"
                            class="w-full cursor-pointer py-2.5 rounded-lg text-sm font-medium bg-white text-zinc-900 hover:bg-zinc-100 transition-colors duration-200"
                        >
                            <span x-show="!sending" class="inline-flex items-center gap-2">Subscribe → </span>
                            <span
                                x-show="sending"
                                style="display: none"
                                class="inline-flex items-center gap-2"
                                role="status"
                            >
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4Z"></path>
                                </svg>
                                Subscribing...
                            </span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- ── BOTTOM BAR ── --}}
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 py-6 border-t border-white/6">
            <span class="font-mono text-sm text-zinc-400">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </span>
            <div class="flex items-center gap-5">
                <a href="/privacy" class="text-xs text-zinc-400 hover:text-white transition-colors">Privacy</a>
                <a href="/terms" class="text-xs text-zinc-400 hover:text-white transition-colors">Terms</a>
                <a href="/cookie-policy" class="text-xs text-zinc-400 hover:text-white transition-colors">Cookies</a>
            </div>
        </div>
    </div>
</footer>
