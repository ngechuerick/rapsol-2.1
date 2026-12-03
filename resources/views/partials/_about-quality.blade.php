{{-- QUALITY AND COMPLIANCE (about page). Text from section 08 of the 2026 company profile. --}}
<section class="relative border-t border-shark-200 bg-shark-50/50" id="quality">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>

    <div class="px-7 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 mb-10" data-animate>
            <div class="lg:col-span-6">
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-800 mb-4">Standards, ethics and data protection</p>
                <h2 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 leading-tight">Quality and compliance</h2>
            </div>
            <p class="lg:col-span-6 lg:pt-8 text-base text-shark-600 leading-relaxed">We run our business in line with Kenyan law, our clients' requirements and good industry practice.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ([
                ['Legal and tax compliance', 'We are a limited company incorporated in Kenya, and we keep our tax and statutory returns up to date.'],
                ['Public procurement', 'When we bid for and deliver public sector work, we follow the Public Procurement and Asset Disposal Act, 2015 and the requirements of each tender.'],
                ['Data protection and confidentiality', 'We handle client and personal data in line with the Data Protection Act, 2019. We limit access to the people who need it, treat client information as confidential and sign non-disclosure agreements on request.'],
                ['Quality of work', 'We follow documented steps for installation, testing and handover, check work before sign-off, and log and track every issue until it is resolved.'],
                ['Health, safety and environment', 'We follow safe working practices on site, take care with electrical and network installations and dispose of electronic waste through NEMA-licensed handlers.'],
                ['Ethical conduct', 'We do not offer or accept bribes, we declare conflicts of interest, we do not bid for tenders we helped to specify and we compete fairly.'],
            ] as $i => [$title, $desc])
                <div class="rounded-xl border border-shark-200 bg-white p-6" data-animate data-delay="{{ ($i % 3) + 1 }}">
                    <h3 class="font-display font-bold text-lg text-shark-900 leading-snug mb-2.5">{{ $title }}</h3>
                    <p class="text-sm text-shark-600 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>

        <p class="mt-8 text-sm text-shark-700 leading-relaxed max-w-3xl" data-animate><strong class="font-semibold text-shark-900">Statutory documents.</strong> Our certificate of incorporation, CR12, KRA PIN certificate, tax compliance certificate and other statutory documents are available on request.</p>
    </div>
</section>
