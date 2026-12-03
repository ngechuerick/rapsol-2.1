{{-- ══════════════════════════════════════════════════════════
     PARTNERS SECTION
     Bare logo strip, no cards, no plates, logos at full strength.
     Previously the marks carried opacity-50 inside a white card grid,
     which is why they read as washed out. The old `group-hover:grayscale-0`
     was dead: there was no `grayscale` base class for it to undo.
══════════════════════════════════════════════════════════ --}}

<section
    id="partners"
    class="relative border-t border-shark-200 dark:border-shark-800 bg-shark-50/50 dark:bg-shark-900/20"
>
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 dark:bg-shark-700 z-10"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 dark:bg-shark-700 z-10"></div>

    <div class="px-7 md:px-12 lg:px-16 py-16 md:py-20">
        <div class="text-center mb-12 md:mb-14" data-animate>
            <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-shark-600 dark:text-shark-400">Trusted by Our Partners</p>
        </div>

        {{-- Bare logo strip. Height-constrained with w-auto so each mark keeps
             its own aspect ratio; max-w stops the wide landscape mark from
             dominating the square ones. --}}
        <ul
            class="flex flex-wrap items-center justify-center gap-x-14 gap-y-12 md:gap-x-20 lg:gap-x-24"
            data-animate
            data-delay="1"
        >
            @foreach ([
        ['Westkate',     'westkate.png', 600, 400],
        ['SmartiCleaning',          'smarti.svg', 500, 500],
        // ['SmartEdge', 'google-cloud.svg'],
        ['HDF',   'hdf.svg', 263, 270],
        ['Siaya',          'siaya.svg', 438, 438],
        // ['ThinkReal',       'oracle.svg'],
        // ['Siaya',        'cisco.svg'],
    ] as $p)
                <li class="flex items-center justify-center">
                    <img
                        src="{{ asset('images/logos/' . $p[1]) }}"
                        alt="{{ $p[0] }}"
                        width="{{ $p[2] }}"
                        height="{{ $p[3] }}"
                        loading="lazy"
                        class="h-14 md:h-16 w-auto max-w-[11rem] object-contain"
                    />
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════
     CTA SECTION
     Full-width dark band, bold, direct, high contrast
══════════════════════════════════════════════════════════ --}}

<section
    id="cta"
    class="relative border-t border-shark-200 dark:border-shark-800 overflow-hidden bg-shark-900 dark:bg-shark-950"
>
    {{-- The city behind the words, darkened so white text stays readable --}}
    <img
        src="{{ asset('images/photos/about-nairobi.jpg') }}"
        alt=""
        width="1600"
        height="416"
        loading="lazy"
        class="absolute inset-0 w-full h-full object-cover"
    />
    <div class="absolute inset-0 bg-black-pearl-950/85" aria-hidden="true"></div>

    {{-- Large ambient text --}}
    <div
        class="absolute -right-8 -bottom-6 font-display font-black text-[11.25rem] leading-none text-white/3 select-none pointer-events-none"
        aria-hidden="true"
    >
        RTC
    </div>

    <div class="relative px-7 py-20 text-center" data-animate>
        <div
            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-white/25 bg-transparent mb-6"
        >
            <span class="font-mono text-xs text-shark-100 font-semibold tracking-widest uppercase">
                Taking on new projects
            </span>
        </div>

        <h2
            class="font-display text-3xl sm:text-4xl md:text-5xl font-black text-white leading-tight tracking-tight mb-5 max-w-4xl mx-auto"
        >
            Tell us what is slowing you down.<br />
            <span class="text-gold-400">We will show you how we would fix it.</span>
        </h2>

        {{-- This band is dark in BOTH themes, so the text colour must not be
             theme-conditional: shark-500 gave 3.47:1 against shark-900. --}}
        <p class="text-base text-shark-300 leading-relaxed mb-10 max-w-lg mx-auto">Book a free 30-minute call with the people who would do the work. You leave with a clear next step, whether or not you hire us.</p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a
                href="/contact"
                class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl font-display font-semibold text-sm bg-black-pearl-300 hover:bg-black-pearl-400 text-shark-900 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-black/30"
            >
                Book a Free Consultation
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
            </a>
            <a
                href="/services"
                class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl font-display font-semibold text-sm border border-shark-700 hover:border-shark-500 text-shark-300 hover:text-white transition-all duration-200 hover:-translate-y-0.5"
            >
                What we offer
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
            </a>
        </div>

        {{-- Trust signals --}}
        <div class="mt-12 flex flex-wrap items-center justify-center gap-6 pt-8 border-t border-shark-800">
            @foreach (['One accountable partner', 'Agreed response times', 'Data Protection Act, 2019', 'Statutory documents on request'] as $trust)
                <div class="flex items-center gap-2 text-sm text-shark-300">
                    <svg class="w-3.5 h-3.5 text-gold-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    {{ $trust }}
                </div>
            @endforeach
        </div>
    </div>
</section>
