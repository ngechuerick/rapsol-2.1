{{-- INDUSTRIES WE SERVE (home page)

     The eight sectors from the 2026 company profile, plus one closing card
     for organisations that fit none of them. Every description is on the
     page (nothing hidden behind a click), which is better for visitors on
     phones and for search engines. --}}
<section id="industries" class="relative border-t border-shark-200">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>

    <div class="px-7 pt-16 pb-16">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10" data-animate>
            <div>
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-gold-800 dark:text-gold-400 mb-3">Who we work with</p>
                <h2 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 leading-tight">
                    Industries we serve
                </h2>
            </div>
            <p class="text-base text-shark-600 max-w-sm leading-relaxed md:text-right">Organisations of many sizes and missions. What they share is a need for technology and operations they can depend on.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ([
                ['NGOs and development organisations', 'We support field offices and remote sites, track donor-funded assets, protect beneficiary data and build monitoring and evaluation systems that make donor reporting easier.'],
                ['Corporate and private sector', 'We keep systems running and secure, supply equipment on time and give management the reports they need to run the business well.'],
                ['Government and public institutions', 'We support ICT infrastructure, records management and data protection, and we supply goods and services in line with public procurement rules.'],
                ['SMEs and start-ups', 'We give growing companies affordable managed IT, websites, payment integrations and business systems priced for a young company\'s budget.'],
                ['Education and training institutions', 'We set up computer labs and campus networks, implement school management systems and train teaching and administrative staff to use them.'],
                ['Healthcare and social enterprises', 'We protect patient and client records, keep clinical and administrative systems running and keep IT equipment working, with costs that suit social enterprises.'],
                ['Financial services, SACCOs and microfinance', 'We integrate M-Pesa and banking channels, strengthen security and automate reconciliation and regulatory reporting, so members and regulators can trust the numbers.'],
                ['Manufacturing, trade and distribution', 'We implement ERP, inventory and fleet systems, connect invoicing to KRA eTIMS and show what is happening from the warehouse to the customer.'],
            ] as $i => [$title, $desc])
                <div class="rounded-xl border border-shark-200 bg-white p-6" data-animate data-delay="{{ ($i % 3) + 1 }}">
                    <h3 class="font-display font-bold text-lg text-shark-900 leading-snug mb-2.5">{{ $title }}</h3>
                    <p class="text-sm text-shark-600 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach

            {{-- Tailored to you --}}
            <div class="rounded-xl bg-black-pearl-950 p-6 flex flex-col" data-animate data-delay="3">
                <h3 class="font-display font-bold text-lg text-white leading-snug mb-2.5">Not on this list?</h3>
                <p class="text-sm text-shark-200 leading-relaxed mb-5">Each sector has its own pressures, and we shape our services around them. Tell us how your organisation works and we will tailor the answer to it.</p>
                <a href="{{ route('contact') }}" class="mt-auto inline-flex items-center gap-1.5 text-sm font-semibold text-gold-400 hover:text-gold-300 transition-colors">
                    Talk to us
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>
