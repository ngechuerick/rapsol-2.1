{{-- SERVICES SECTION

     The cards are built from ServicesController::allServices(), the same
     list that drives /services, each service page and the navbar menu. Add
     a service there and it appears here by itself, linked to its page.

     $blurbs holds a shorter, plainer line for the home page. A service with
     no entry here falls back to its own 'short' text. --}}
@php
    $blurbs = [
        'app-development'     => 'Websites, mobile apps and internal systems built around how your team actually works, from customer portals to asset registers.',
        'seo'                 => 'Get found on Google by the people already searching for what you sell. An audit, the fixes, and a monthly report in plain language.',
        'ai-integration'      => 'Put AI to work on one real task first: answering customer questions, sorting documents, forecasting demand. Then scale what works.',
        'ui-ux-design'        => 'Screens your customers understand at first glance. We test designs with real users before any code is written.',
        'asset-management'    => 'Portfolio management across real estate, equities and alternative investments, run with discipline and clear reporting.',
        'tech-consulting'     => 'Independent advice before you spend: which system to buy, how to move to the cloud, how to secure what you already have.',
        'business-consulting' => 'Practical help with the decisions behind growth: business plans, financial models, market entry and scaling an SME.',
        'hardware-consulting' => 'Computers, networks and servers supplied, set up and kept running, with scheduled maintenance and on-site support.',
    ];

    $services = \App\Http\Controllers\ServicesController::allServices();
@endphp

<section id="services" class="relative border-t border-shark-200 dark:border-shark-800">
    {{-- Diamond corners --}}
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 dark:bg-shark-700 z-10"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 dark:bg-shark-700 z-10"></div>

    {{-- Section header --}}
    <div class="px-7 pt-16 pb-10" data-animate>
        <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-900 dark:text-gold-400 mb-3">What we do</p>
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <h2
                class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 dark:text-white leading-tight"
            >
                The system, the strategy<br class="hidden md:block" />
                and the people to run it.
            </h2>
            <p class="text-base text-shark-600 dark:text-shark-400 max-w-xs leading-relaxed md:text-right">Hire us for one piece of the work, or hand us the whole project.</p>
        </div>
    </div>

    {{-- Service cards --}}
    <div class="px-7 pb-16 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach (array_values($services) as $i => $svc)
            <a
                href="{{ route('services.show', $svc['slug']) }}"
                class="group flex flex-col border border-shark-200 dark:border-shark-800 rounded-xl p-6 bg-white dark:bg-shark-900/40 hover:border-black-pearl-300 hover:-translate-y-1 hover:shadow-md hover:shadow-shark-900/5 transition-all duration-200"
                data-animate
                data-delay="{{ ($i % 4) + 1 }}"
            >
                <div class="flex items-center justify-between mb-5">
                    <div
                        class="w-10 h-10 rounded-lg flex items-center justify-center bg-black-pearl-50 dark:bg-shark-800 group-hover:bg-black-pearl-100 transition-colors duration-200"
                    >
                        <svg
                            class="w-5 h-5 text-black-pearl-800 dark:text-shark-400"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            {!! $svc['icon'] !!}
                        </svg>
                    </div>
                    <span class="font-mono text-xs font-bold text-shark-400">{{ $svc['num'] }}</span>
                </div>

                <h3 class="font-display font-semibold text-lg text-shark-900 dark:text-white leading-snug mb-2">
                    {{ $svc['title'] }}
                </h3>
                <p class="text-sm text-shark-600 dark:text-shark-400 leading-relaxed mb-5">{{ $blurbs[$svc['slug']] ?? $svc['short'] }}</p>

                <span
                    class="mt-auto inline-flex items-center gap-1.5 text-sm font-semibold text-black-pearl-800 dark:text-shark-300"
                >
                    See how it works
                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </span>
            </a>
        @endforeach
    </div>
</section>
