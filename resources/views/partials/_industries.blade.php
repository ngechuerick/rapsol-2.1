{{-- ══════════════════════════════════════════════════════════
     INDUSTRIES SECTION
     Interactive sector grid, Alpine.js active state
     Hovering reveals sector description + client count
══════════════════════════════════════════════════════════ --}}

<section id="industries" class="relative border-t border-zinc-200 dark:border-zinc-800" x-data="{ active: 'fintech' }">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-zinc-300 dark:bg-zinc-700 z-10"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-zinc-300 dark:bg-zinc-700 z-10"></div>

    <div class="px-7 pt-16 pb-16">
        <div class="mb-10" data-animate>
            <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-950 dark:text-gold-400 mb-3">Industries</p>
            <h2
                class="font-display text-3xl md:text-4xl font-bold tracking-tight text-zinc-900 dark:text-white leading-tight"
            >
                Sectors we serve
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            {{-- Sector list (left 2/3) --}}
            <div class="lg:col-span-2 grid grid-cols-2 md:grid-cols-3 gap-3" data-animate data-delay="1">
                @foreach ([
                    ['id' => 'consulting',    'label' => 'Consulting',           'clients' => '42 clients',  'icon' => '<path d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/>'],
                    ['id' => 'realestate', 'label' => 'Real Estate',       'clients' => '28 clients',  'icon' => '<path d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z"/>'],
                    ['id' => 'logistics', 'label' => 'Logistics',        'clients' => '15 clients',  'icon' => '<path d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z"/>'],
                    ['id' => 'sme',        'label' => 'SMEs',              'clients' => '95 clients',  'icon' => '<path d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z"/>'],
                    ['id' => 'healthcare', 'label' => 'Healthcare',        'clients' => '19 clients',  'icon' => '<path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>'],
                    ['id' => 'agritech',   'label' => 'AgriTech',          'clients' => '12 clients',  'icon' => '<path d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/>'],
                    ['id' => 'tailored',   'label' => 'Tailored to You',   'clients' => '',            'icon' => '<path d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75"/>'],
                ] as $sector)
                    <button
                        @click="active = '{{ $sector['id'] }}'"
                        class="group text-left p-4 rounded-xl border transition-all duration-300 cursor-pointer"
                        :class="active === '{{ $sector['id'] }}'
                            ? 'border-black-pearl-300 dark:border-gold-400 bg-black-pearl-50 dark:bg-gold-950/30'
                            : 'border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/40 hover:border-zinc-300 dark:hover:border-zinc-700'"
                    >
                        <div
                            class="w-8 h-8 rounded-lg flex items-center justify-center mb-3 transition-colors duration-300"
                            :class="active === '{{ $sector['id'] }}'
                             ? 'bg-black-pearl-200 dark:bg-gold-900/40'
                             : 'bg-zinc-100 dark:bg-zinc-800 group-hover:bg-zinc-200 dark:group-hover:bg-zinc-700'"
                        >
                            <svg
                                class="w-4 h-4 transition-colors duration-300"
                                :class="active === '{{ $sector['id'] }}' ? 'text-black-pearl-950 dark:text-gold-400' : 'text-zinc-500 dark:text-zinc-400'"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                viewBox="0 0 24 24"
                            >
                                {!! $sector['icon'] !!}
                            </svg>
                        </div>

                        <div
                            class="font-display font-semibold text-lg transition-colors duration-300"
                            :class="active === '{{ $sector['id'] }}' ? 'text-black-pearl-950 dark:text-gold-400' : 'text-zinc-900 dark:text-white'"
                        >
                            {{ $sector['label'] }}
                        </div>
                        {{-- <div
                            class="font-mono text-sm mt-1 transition-colors duration-300"
                            :class="active === '{{ $sector['id'] }}' ? 'text-black-pearl-800 dark:text-gold-400/70' : 'text-zinc-500 dark:text-zinc-400'"
                        >
                            {{ $sector['clients'] }}
                        </div> --}}
                    </button>
                @endforeach
            </div>

            {{-- Detail panel (right 1/3) --}}
            <div class="sticky top-20" data-animate data-delay="2">
                @foreach ([
    ['id' => 'consulting', 'title' => 'Consulting',
     'desc' => 'Strategic technology and business advisory for organisations navigating growth and change. We guide leadership teams through digital transformation, operational improvement, and the technology decisions that shape their next chapter  combining analytical rigour with on-the-ground East African experience.',
     'highlights' => ['Digital transformation strategy', 'Technology roadmaps', 'Operational improvement', 'Financial & business advisory']],

    ['id' => 'realestate', 'title' => 'Real Estate & PropTech',
     'desc' => 'Property management systems, estate portals, asset valuation models, and investor reporting dashboards.',
     'highlights' => ['Property management systems', 'Investor reporting portals', 'Asset valuation models', 'Tenant management platforms']],

    ['id' => 'logistics', 'title' => 'Logistics & Supply Chain',
     'desc' => 'Fleet management systems, route optimisation engines, warehouse management platforms, and real-time shipment tracking. We help transport and distribution businesses cut costs and move goods faster across East Africa\'s complex corridors.',
     'highlights' => ['Fleet & route optimisation', 'Warehouse management systems', 'Real-time shipment tracking', 'Last-mile delivery platforms']],

    ['id' => 'sme', 'title' => 'Small & Medium Enterprises',
     'desc' => 'From first website to ERP implementation, we scale with SMEs at every stage, combining affordable tech with strategic financial guidance.',
     'highlights' => ['Digital presence setup', 'ERP & CRM implementation', 'Access to finance', 'Growth strategy workshops']],

    ['id' => 'healthcare', 'title' => 'Healthcare & MedTech',
     'desc' => 'Hospital management systems, telemedicine platforms, medical supply chain solutions, and patient data management  all built to international health data standards.',
     'highlights' => ['Hospital management systems', 'Telemedicine platforms', 'Supply chain solutions', 'Patient data management']],

    ['id' => 'agritech', 'title' => 'Agriculture & AgriTech',
     'desc' => 'Farm management tools, commodity trading platforms, smallholder finance solutions, and supply chain traceability systems connecting Kenya\'s agricultural economy.',
     'highlights' => ['Farm management tools', 'Commodity trading platforms', 'Smallholder finance', 'Supply chain traceability']],

    ['id' => 'tailored', 'title' => 'Tailored to Your Business',
     'desc' => 'Not on this list? Most of what we build starts outside a neat category. We begin with how your organisation actually works, then design the system or the plan around it, rather than bending you to fit a ready-made product.',
     'highlights' => ['Built around your own process', 'Works with the tools you already use', 'Starts small and grows with you', 'Your team trained to run it']],
] as $detail)
                    <div
                        x-show="active === '{{ $detail['id'] }}'"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="border border-zinc-200 dark:border-zinc-800 rounded-xl p-6 bg-white dark:bg-zinc-900/40"
                        style="display: none"
                    >
                        <h3 class="font-display font-bold text-base text-zinc-900 dark:text-white mb-3">
                            {{ $detail['title'] }}
                        </h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed mb-5">{{ $detail['desc'] }}</p>
                        <div class="space-y-2">
                            @foreach ($detail['highlights'] as $h)
                                <div class="flex items-start gap-2.5 text-sm text-zinc-600 dark:text-zinc-400 leading-snug">
                                    <svg class="w-4 h-4 text-gold-600 dark:text-gold-400 shrink-0 mt-px" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    {{ $h }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
