{{-- OUR WORK SECTION

     Three systems we have built, each told the same way: the problem it
     solves, then what it does. Clients are deliberately not named and
     their own circumstances are not described; keep it that way. No durations or headline numbers;
     only add a figure here if the client would confirm it.

     To add a project, copy one block in the list below. --}}
<section
    id="case-studies"
    class="relative border-t border-shark-200 dark:border-shark-800 bg-shark-50/30 dark:bg-shark-900/10"
>
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 dark:bg-shark-700 z-10"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 dark:bg-shark-700 z-10"></div>

    <div class="px-7 pt-16 pb-16">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10" data-animate>
            <div>
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-950 dark:text-gold-400 mb-3">Our work</p>
                <h2
                    class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 dark:text-white leading-tight"
                >
                    Systems our clients<br />now run on.
                </h2>
            </div>
            <p class="text-base text-shark-600 dark:text-shark-400 max-w-xs leading-relaxed md:text-right">Each one started as a daily frustration. Here is what it was, and what we built in its place.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            @foreach ([
                [
                    'sector'  => 'NGO',
                    'title'   => 'Asset management system',
                    'client'  => null,
                    'problem' => 'Organisations with many assets often cannot say with confidence what they own, where it is, or who is responsible for it. Keeping those records by hand is slow, and mistakes are easy to make.',
                    'built'   => [
                        'An asset management system that keeps every asset in one register',
                        'A tag on every asset, so each item can be identified and traced',
                        'Existing records brought into the system',
                        'Training for the staff who now run it day to day',
                    ],
                ],
                [
                    'sector'  => 'Cleaning services',
                    'title'   => 'Cleaning job scheduling system',
                    'client'  => null,
                    'problem' => 'A cleaning company has many jobs running across different sites and many workers to place on them. Organising that by hand makes it hard to see who is working where, and when.',
                    'built'   => [
                        'Every cleaning job recorded with its site, date and time',
                        'Workers scheduled onto shifts for each job',
                        'One schedule supervisors can check to see who is on which shift',
                        'A clear view of each worker\'s upcoming shifts',
                    ],
                ],
                [
                    'sector'  => 'Real estate',
                    'title'   => 'Property management platform',
                    'client'  => null,
                    'problem' => 'Properties, tenants and rent were being managed separately, so getting a full picture of the portfolio meant pulling information together by hand.',
                    'built'   => [
                        'One system holding the properties, their units and their tenants',
                        'Rent collection recorded and tracked in the same place',
                        'Dashboards showing how the whole portfolio is performing',
                    ],
                ],
            ] as $i => $project)
                <article
                    class="flex flex-col border border-shark-200 dark:border-shark-800 rounded-xl overflow-hidden bg-white dark:bg-shark-900/40"
                    data-animate
                    data-delay="{{ $i + 1 }}"
                >
                    <div class="h-1 bg-linear-to-r from-black-pearl-950 to-gold-400"></div>

                    <div class="p-7 flex flex-col flex-1">
                        <span
                            class="self-start inline-flex items-center px-2.5 py-1 rounded-md text-xs font-mono font-bold uppercase tracking-wider bg-black-pearl-100 dark:bg-shark-800 text-black-pearl-950 dark:text-shark-300 mb-5"
                        >
                            {{ $project['sector'] }}
                        </span>

                        <h3 class="font-display font-bold text-xl text-shark-900 dark:text-white leading-tight">
                            {{ $project['title'] }}
                        </h3>
                        @if ($project['client'])
                            <p class="text-sm font-medium text-shark-500 dark:text-shark-400 mt-1">{{ $project['client'] }}</p>
                        @endif

                        <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-shark-500 dark:text-shark-400 mt-6 mb-2">The problem</p>
                        <p class="text-sm text-shark-600 dark:text-shark-400 leading-relaxed">{{ $project['problem'] }}</p>

                        <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-black-pearl-700 dark:text-gold-400 mt-6 mb-3">What we built</p>
                        <ul class="space-y-2.5">
                            @foreach ($project['built'] as $item)
                                <li class="flex items-start gap-2.5 text-sm text-shark-700 dark:text-shark-300 leading-snug">
                                    <svg class="w-4 h-4 text-gold-600 dark:text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Demo request: sends the visitor to the contact form --}}
        <div
            class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4 text-center sm:text-left"
            data-animate
        >
            <p class="text-base text-shark-600 dark:text-shark-400">Want to see one of these systems in action?</p>
            <a
                href="{{ route('contact') }}#contact-form"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-lg font-display font-semibold text-sm shrink-0 bg-black-pearl-900 text-white hover:bg-black-pearl-800 hover:-translate-y-0.5 hover:shadow-md hover:shadow-shark-900/10 transition-all duration-200"
            >
                Request a demo
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</section>
