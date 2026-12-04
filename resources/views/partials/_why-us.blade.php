{{-- WHY WORK WITH US (home page)

     The six commitments from the 2026 company profile, word for word. They
     are promises a client can hold us to, so only change them here if the
     profile changes. --}}
<section id="why-us" class="relative border-t border-shark-200 overflow-hidden">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>

    <div class="px-7 pt-16 pb-16">
        {{-- Header --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 mb-12" data-animate>
            <div class="lg:col-span-7">
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-gold-800 dark:text-gold-400 mb-5">Why work with us</p>
                <h2 class="font-display text-3xl md:text-5xl font-bold tracking-tight text-shark-900 leading-[1.08]">
                    One team, accountable<br class="hidden md:block" />
                    for the result.
                </h2>
            </div>
            <div class="lg:col-span-5 lg:pt-10">
                <p class="text-base text-shark-600 leading-relaxed">Many organisations end up managing several suppliers at once, and when something breaks, nobody sees the whole picture. We built Rapsoltech to change that. These are the commitments we make to every client.</p>
            </div>
        </div>

        {{-- People at work: the helpdesk and the data desk --}}
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-4 mb-12" data-animate>
            <img
                src="{{ asset('images/photos/managed-it-support.jpg') }}"
                alt="A support technician wearing a headset at a helpdesk"
                width="1600"
                height="528"
                loading="lazy"
                class="sm:col-span-3 w-full h-56 md:h-72 object-cover rounded-2xl border border-shark-200"
            />
            <img
                src="{{ asset('images/photos/data-analytics-ai.jpg') }}"
                alt="An analyst reviewing dashboards on two monitors"
                width="1600"
                height="528"
                loading="lazy"
                class="sm:col-span-2 w-full h-56 md:h-72 object-cover rounded-2xl border border-shark-200"
            />
        </div>

        {{-- Six commitments --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 border-t border-l border-shark-200">
            @foreach ([
                ['One accountable partner', 'Technology, consulting, supply and logistics under one roof. When a job involves several of them, you make one call and we coordinate the rest.'],
                ['Clear and dependable', 'Agreed response times, named contacts and regular updates. You will always know who is handling your request and what happens next.'],
                ['Practical innovation', 'We use cloud platforms, automation and AI where they make work easier or cheaper, and we explain them in plain language.'],
                ['Local understanding', 'We know the Kenyan business environment: KRA systems, M-Pesa, the Data Protection Act, public procurement rules, unreliable power and the realities of working across counties.'],
                ['Value for money', 'We recommend what fits your needs and budget, quote transparently and look for savings in licensing, cloud and supply costs.'],
                ['In it for the long term', 'We judge our success by how long clients stay with us. We grow when our clients grow, so we build services that expand as their needs change.'],
            ] as $i => [$title, $desc])
                <div class="p-7 border-r border-b border-shark-200 bg-white/60" data-animate data-delay="{{ ($i % 3) + 1 }}">
                    <p class="font-mono text-xs font-bold text-gold-800 mb-4">0{{ $i + 1 }}</p>
                    <h3 class="font-display font-bold text-lg text-shark-900 leading-snug mb-3">{{ $title }}</h3>
                    <p class="text-sm text-shark-600 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>

        {{-- Our promise --}}
        <div class="mt-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5" data-animate>
            <div class="max-w-2xl">
                <p class="font-display text-xl md:text-2xl font-semibold text-shark-900 leading-snug">Integrated Solutions. Reliable Results.</p>
                <p class="text-base text-shark-600 leading-relaxed mt-2">Our tagline is a promise we expect to be held to. Every job is delivered by people who take ownership of the result.</p>
            </div>
            <a
                href="{{ route('contact') }}"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-lg font-display font-semibold text-sm shrink-0 bg-black-pearl-900 text-white hover:bg-black-pearl-800 hover:-translate-y-0.5 hover:shadow-md hover:shadow-shark-900/10 transition-all duration-200"
            >
                Talk to us
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</section>
