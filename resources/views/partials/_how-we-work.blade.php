{{-- HOW WE WORK SECTION

     Five steps, written from the client's side: what happens, and what they
     walk away with at each one. Keep every line true to how projects are
     actually run; a visitor will hold us to it. --}}
<section
    id="process"
    class="relative border-t border-shark-200 dark:border-shark-800 bg-shark-50/50 dark:bg-shark-900/20"
>
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 dark:bg-shark-700 z-10"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 dark:bg-shark-700 z-10"></div>

    <div class="px-7 pt-16 pb-16">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-12" data-animate>
            <div>
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-950 dark:text-gold-400 mb-3">How we work</p>
                <h2
                    class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 dark:text-white leading-tight"
                >
                    From the first call to go-live,<br class="hidden md:block" />
                    here is what happens.
                </h2>
            </div>
            <p class="text-base text-shark-500 dark:text-shark-400 max-w-xs leading-relaxed md:text-right">Five steps. At each one you know what you are getting and what comes next.</p>
        </div>

        {{-- Steps --}}
        <ol
            class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-px bg-shark-200 dark:bg-shark-800 rounded-xl overflow-hidden border border-shark-200 dark:border-shark-800"
        >
            @foreach ([
                [
                    'title' => 'A 30-minute call',
                    'desc'  => 'You describe the problem in your own words. We ask what it costs you today and what "fixed" would look like. It is free.',
                    'get'   => 'A straight answer on whether we can help',
                ],
                [
                    'title' => 'A written proposal',
                    'desc'  => 'You receive the scope, the timeline, the price and the names of the people who will do the work. We revise it with you until it is right.',
                    'get'   => 'A scope and price to sign off',
                ],
                [
                    'title' => 'Design before build',
                    'desc'  => 'We map how your team works now, then sketch the screens or draft the plan and walk you through it. Changes are cheap at this stage, so this is where we want them.',
                    'get'   => 'A design or plan you have approved',
                ],
                [
                    'title' => 'Build in short cycles',
                    'desc'  => 'The work is delivered in short cycles. Each one ends with a demo of what is working and a written update, so there is never a long silence.',
                    'get'   => 'A demo and a progress note every cycle',
                ],
                [
                    'title' => 'Launch, train, support',
                    'desc'  => 'We go live together, train the people who will use it and hand over the documentation. Then we stay on call for 90 days.',
                    'get'   => 'Training, documentation and 90 days of support',
                ],
            ] as $i => $step)
                <li class="relative bg-white dark:bg-shark-950 p-6 flex flex-col" data-animate data-delay="{{ min($i + 1, 5) }}">
                    <div class="flex items-center gap-3 mb-5">
                        <span
                            class="w-8 h-8 rounded-full bg-black-pearl-900 text-white font-display font-bold text-sm flex items-center justify-center shrink-0"
                            aria-hidden="true"
                            >{{ $i + 1 }}</span
                        >
                        <span class="font-mono text-xs font-bold uppercase tracking-[0.12em] text-shark-500 dark:text-shark-300"
                            >Step {{ $i + 1 }}</span
                        >
                    </div>

                    <h3 class="font-display font-bold text-lg text-shark-900 dark:text-shark-100 leading-snug mb-3">
                        {{ $step['title'] }}
                    </h3>
                    <p class="text-sm text-shark-600 dark:text-shark-400 leading-relaxed mb-6">{{ $step['desc'] }}</p>

                    <div class="mt-auto pt-4 border-t border-shark-100 dark:border-shark-800">
                        <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-black-pearl-700 dark:text-gold-400 mb-1.5">You get</p>
                        <p class="text-sm font-medium text-shark-800 dark:text-shark-200 leading-snug">{{ $step['get'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>

        {{-- Bottom note --}}
        <p class="mt-6 text-center text-sm text-shark-600 dark:text-shark-400" data-animate>How long each step takes depends on the size of the work. Your proposal sets out the dates.</p>
    </div>
</section>
