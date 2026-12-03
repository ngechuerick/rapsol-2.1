{{-- WHO WE ARE (about page). Text from section 01 of the 2026 company profile. --}}
<section class="relative border-t border-shark-200">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>

    <div class="px-7 py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">
        {{-- Story --}}
        <div class="lg:col-span-7" data-animate>
            <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-800 mb-4">Who we are</p>
            <h2 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 leading-tight mb-6">
                One roof, one team accountable for the result.
            </h2>
            <div class="space-y-4 text-base text-shark-700 leading-relaxed">
                <p>Many organisations end up managing several suppliers at once: one for computers, another for the network, someone else for software, a transporter, a stationery supplier and, when something breaks, nobody who sees the whole picture. We built Rapsoltech to change that. We bring technology, business consulting, procurement, logistics and corporate support under one roof, with one team accountable for the result.</p>
                <p>Technology sits at the centre of our work. We support computers, networks and cloud services, protect data, build websites, apps and business systems, and help teams make sense of their numbers. Around that core, we source equipment and supplies, coordinate transport and deliveries, manage fleets and assets, and provide the support services that offices, institutions and events depend on.</p>
                <p>Every engagement starts with understanding how a client really works: the budget, the people who will use the solution, the power and connectivity conditions on the ground and the regulations they answer to. We then recommend what fits, deliver it properly and stay on to support it. We would rather earn a long relationship than make a one-off sale.</p>
                <p>Our head office is in Ruiru, within the Nairobi metropolitan area. We serve clients across Nairobi and other parts of Kenya, and we plan to grow with them into East Africa and, over time, across the continent.</p>
            </div>
        </div>

        {{-- Company at a glance --}}
        <div class="lg:col-span-5" data-animate data-delay="1">
            <div class="rounded-xl border border-shark-200 bg-white overflow-hidden">
                <h2 class="px-6 py-4 font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-800 bg-black-pearl-50/60 border-b border-shark-200">
                    Company at a glance
                </h2>
                <dl class="divide-y divide-shark-200">
                    @foreach ([
                        ['Registered name', 'Rapsoltech Integrated Solutions Limited'],
                        ['What we do', 'Technology and digital services, business consulting, procurement and supply, logistics and operations, and corporate and institutional support'],
                        ['Who we serve', 'Companies, SMEs, NGOs and development partners, government and public institutions, schools and colleges, healthcare providers, and financial and trading businesses'],
                        ['Head office', 'Ruiru, Kiambu County, Kenya'],
                        ['Coverage', 'Nairobi metropolitan area and other parts of Kenya, with planned growth into East Africa'],
                        ['Office hours', 'Monday to Friday, 8.00 am to 5.00 pm'],
                    ] as [$term, $detail])
                        <div class="px-6 py-4">
                            <dt class="text-sm font-semibold text-shark-900 mb-1">{{ $term }}</dt>
                            <dd class="text-sm text-shark-600 leading-relaxed">{{ $detail }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </div>
</section>
