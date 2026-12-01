{{-- WHY US SECTION

     Four promises about how a project with us runs, one per stage. They are
     commitments a client can hold us to rather than numbers, so keep them
     true: change the wording here if the way we work changes. --}}
<section id="why-us" class="relative border-t border-shark-200 dark:border-shark-800 overflow-hidden">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 dark:bg-shark-700 z-10"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 dark:bg-shark-700 z-10"></div>

    <div class="px-7 pt-16 pb-16">
        {{-- Header --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 mb-12" data-animate>
            <div class="lg:col-span-7">
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-950 dark:text-gold-400 mb-5">Why Rapsoltech</p>
                <h2
                    class="font-display text-3xl md:text-5xl font-bold tracking-tight text-shark-900 dark:text-white leading-[1.08]"
                >
                    You deal with the people<br class="hidden md:block" />
                    doing the work.
                </h2>
            </div>
            <div class="lg:col-span-5 lg:pt-10">
                <p class="text-base text-shark-600 dark:text-shark-400 leading-relaxed">Projects go wrong in the gap between whoever sold the idea and whoever has to build it. We keep both in one team, here in Kenya, and that team answers to you from the first call until long after launch.</p>
            </div>
        </div>

        {{-- Four promises --}}
        <div
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-t border-l border-shark-200 dark:border-shark-800"
        >
            @foreach ([
                [
                    'when'  => 'Before you sign',
                    'title' => 'A clear scope and a clear price',
                    'desc'  => 'You get a written proposal that says what will be built, by when, and what it costs. Nothing starts until you have agreed to it.',
                ],
                [
                    'when'  => 'While we build',
                    'title' => 'You see it as it grows',
                    'desc'  => 'We work in short cycles and show you working software at the end of each one, so you can change direction early instead of at the end.',
                ],
                [
                    'when'  => 'At handover',
                    'title' => 'Your team can run it',
                    'desc'  => 'Every project ends with training and documentation, so the people who use the system every day can run it without calling us.',
                ],
                [
                    'when'  => 'After launch',
                    'title' => 'We stay on call',
                    'desc'  => 'A 90-day support window follows every launch. After that, keep us on a maintenance retainer or take it fully in-house. Your choice.',
                ],
            ] as $i => $promise)
                <div
                    class="p-7 border-r border-b border-shark-200 dark:border-shark-800 bg-white/60 dark:bg-shark-900/20"
                    data-animate
                    data-delay="{{ $i + 1 }}"
                >
                    <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-black-pearl-700 dark:text-gold-400 mb-4">{{ $promise['when'] }}</p>
                    <h3 class="font-display font-bold text-lg text-shark-900 dark:text-white leading-snug mb-3">
                        {{ $promise['title'] }}
                    </h3>
                    <p class="text-sm text-shark-600 dark:text-shark-400 leading-relaxed">{{ $promise['desc'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Close --}}
        <div
            class="mt-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5"
            data-animate
        >
            <p class="font-display text-xl md:text-2xl font-semibold text-shark-900 dark:text-white leading-snug max-w-2xl">Tell us what you are trying to fix. The first conversation is free and commits you to nothing.</p>
            <a
                href="/contact"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-lg font-display font-semibold text-sm shrink-0 bg-black-pearl-900 text-white hover:bg-black-pearl-800 hover:-translate-y-0.5 hover:shadow-md hover:shadow-shark-900/10 transition-all duration-200"
            >
                Book a call
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</section>
