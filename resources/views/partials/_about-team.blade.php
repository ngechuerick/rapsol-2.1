<section class="relative border-t border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/20">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-zinc-300 dark:bg-zinc-700"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-zinc-300 dark:bg-zinc-700"></div>

    <div class="px-7 py-16">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10" data-animate>
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="text-sm font-semibold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400"
                        >Leadership</span
                    >
                </div>
                <h2
                    class="font-display text-3xl md:text-4xl font-bold tracking-tight text-zinc-900 dark:text-white leading-tight"
                >
                    The people behind Rapsoltech
                </h2>
            </div>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 max-w-xs md:text-right">The people you will actually work with.</p>
        </div>

        {{-- To show a real photo, save it in public/images/team/ and put its
             path in place of `null` on that person's line, for example
             'images/team/josephat.jpg'. Square photos work best. --}}
        {{-- A centred wrapping row rather than a fixed grid, so a short last
             row (5 people on a 3-wide screen leaves 2) sits in the middle
             instead of hanging off the left. Widths: 2 per row on phones,
             3 on tablets and laptops, 5 on wide screens. --}}
        <div class="flex flex-wrap justify-center gap-4">
            @foreach ([
                ['Josephat M.', 'Co-Founder & CEO',    'Former Logistics Manager and CEO with 15 years industrial experience.', null],
                ['Erick N.',    'Co-Founder & CTO',    'Leads our engineering work, from system design through to delivery.', null],
                ['Kennedy M.',  'Head of Consulting',  'Leads our consulting work, helping clients plan before they invest.', null],
                ['Cynthia W.',  'Head of Business IT', 'Makes sure the systems we deliver fit the way a business runs day to day.', null],
                ['R. Kamau',    'Head of Business Development', 'Leads client relationships, partnerships and new business growth.', null],
            ] as $i => [$name, $role, $bio, $photo])
                <div
                    class="w-[calc(50%-0.5rem)] md:w-[calc(33.333%-0.667rem)] xl:w-[calc(20%-0.8rem)] flex flex-col items-center text-center px-5 py-7 border border-zinc-200 dark:border-zinc-800 rounded-xl bg-white dark:bg-zinc-950 hover:-translate-y-1 transition-all duration-300"
                    data-animate
                    data-delay="{{ $i + 1 }}"
                >
                    <img
                        src="{{ asset($photo ?? 'images/team/default-user.png') }}"
                        alt="{{ $photo ? $name : '' }}"
                        width="96"
                        height="96"
                        loading="lazy"
                        class="w-24 h-24 rounded-full object-cover border border-zinc-200 dark:border-zinc-800 mb-4"
                    />
                    <div class="font-display font-semibold text-base text-zinc-900 dark:text-white">{{ $name }}</div>
                    <div class="text-xs font-semibold uppercase tracking-widest text-gold-800 dark:text-gold-400 mt-1">
                        {{ $role }}
                    </div>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed mt-3">{{ $bio }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
