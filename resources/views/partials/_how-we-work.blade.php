{{-- HOW WE WORK (home page)

     The five steps from the 2026 company profile, each with what the
     client receives at the end of it. --}}
<section id="process" class="relative border-t border-shark-200 bg-shark-50/50">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>

    <div class="px-7 pt-16 pb-16">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-12" data-animate>
            <div>
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-gold-800 dark:text-gold-400 mb-3">How we work</p>
                <h2 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 leading-tight">
                    Every engagement follows<br class="hidden md:block" />
                    the same five steps.
                </h2>
            </div>
            <p class="text-base text-shark-600 max-w-sm leading-relaxed md:text-right">The approach scales with the work: replacing a set of printers might move through it in a week, while a new ERP system may take several months.</p>
        </div>

        {{-- On site: cabling done properly is part of "Deliver" --}}
        <img
            src="{{ asset('images/photos/networks-cloud.jpg') }}"
            alt="A technician testing network cables in a cabinet"
            width="1600"
            height="528"
            loading="lazy"
            class="w-full h-48 md:h-64 object-cover rounded-2xl border border-shark-200 mb-8"
            data-animate
        />

        {{-- Steps --}}
        <ol class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-px bg-shark-200 rounded-xl overflow-hidden border border-shark-200">
            @foreach ([
                [
                    'title' => 'Understand',
                    'desc'  => 'We listen first. We meet the people involved, visit the site where needed and learn how work really gets done, what the budget is and what success looks like.',
                    'get'   => 'A clear statement of the problem and the goals we agree on',
                ],
                [
                    'title' => 'Analyse',
                    'desc'  => 'We assess the current situation, from systems and processes to risks and costs, and compare the options, including whether you need to spend money at all.',
                    'get'   => 'Findings and options, with costs, benefits and risks',
                ],
                [
                    'title' => 'Design',
                    'desc'  => 'We shape the chosen solution around quality, cost, time and risk, and agree the plan, responsibilities and acceptance criteria before work begins.',
                    'get'   => 'A proposal with scope, timelines, pricing and measures of success',
                ],
                [
                    'title' => 'Deliver',
                    'desc'  => 'We implement carefully and keep you informed throughout. We test before handover and train the people who will use the solution.',
                    'get'   => 'A working solution, documentation and trained users',
                ],
                [
                    'title' => 'Support',
                    'desc'  => 'We stay involved after go-live through support agreements, regular check-ins and reviews that look for ways to improve.',
                    'get'   => 'Support you can reach and regular performance reports',
                ],
            ] as $i => $step)
                <li class="relative bg-white p-6 flex flex-col" data-animate data-delay="{{ min($i + 1, 5) }}">
                    <div class="flex items-center gap-3 mb-5">
                        <span
                            class="w-8 h-8 rounded-full bg-gold-100 text-gold-900 font-display font-bold text-sm flex items-center justify-center shrink-0"
                            aria-hidden="true"
                            >{{ $i + 1 }}</span
                        >
                        <span class="font-mono text-xs font-bold uppercase tracking-[0.12em] text-gold-800">Step {{ $i + 1 }}</span>
                    </div>

                    <h3 class="font-display font-bold text-lg text-shark-900 leading-snug mb-3">{{ $step['title'] }}</h3>
                    <p class="text-sm text-shark-600 leading-relaxed mb-6">{{ $step['desc'] }}</p>

                    <div class="mt-auto pt-4 border-t border-shark-100">
                        <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-gold-800 mb-1.5">You receive</p>
                        <p class="text-sm font-medium text-shark-800 leading-snug">{{ $step['get'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
