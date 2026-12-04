{{-- OUR PURPOSE AND VALUES (about page). Text from section 02 of the 2026 company profile. --}}
<section class="relative border-t border-shark-200 bg-shark-50/50">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>

    {{-- Purpose --}}
    <div class="px-7 pt-16 pb-10" data-animate>
        <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-gold-800 dark:text-gold-400 mb-4">What drives us</p>
        <p class="font-display text-2xl md:text-3xl font-semibold text-shark-900 leading-snug max-w-4xl">Our purpose is simple: to keep the systems and services behind an organisation working, so its people can get on with serving customers, members, patients, students and communities.</p>
    </div>

    {{-- Vision / Mission --}}
    <div class="px-7 pb-14 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="border-l-2 border-black-pearl-900 pl-6" data-animate>
            <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-shark-600 mb-3">Our vision</h2>
            <p class="font-display text-lg md:text-xl font-medium text-shark-900 leading-snug">To be a trusted partner for integrated technology and business solutions, first in Kenya, then across Africa and beyond.</p>
        </div>
        <div class="border-l-2 border-gold-500 pl-6" data-animate data-delay="1">
            <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-shark-600 mb-3">Our mission</h2>
            <p class="font-display text-lg md:text-xl font-medium text-shark-900 leading-snug">To give organisations reliable technology, sound advice and operational support they can count on, delivered by one accountable team that knows their business.</p>
        </div>
    </div>

    {{-- Values --}}
    <div class="px-7 pb-16">
        <div class="mb-8" data-animate>
            <h2 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900">Our values</h2>
            <p class="text-base text-shark-600 mt-2">Six values guide how we work with clients, partners and each other.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-px bg-shark-200 border border-shark-200 rounded-xl overflow-hidden">
            @foreach ([
                ['Integrity', 'We quote honestly, tell clients when something is not worth buying and keep our word, including when no one is checking.'],
                ['Excellence', 'We finish the job properly: neat cabling, tested systems, clear documentation and a handover the client\'s team can follow.'],
                ['Reliability', 'We turn up when we say we will, respond within the times we agree and keep clients informed when plans change.'],
                ['Innovation', 'We look for simpler and smarter ways to solve problems, and we adopt new tools only when they help.'],
                ['Customer focus', 'We design around the people who will use a solution every day, including their skills, their budget and their working conditions.'],
                ['Accountability', 'We own our work. If something we delivered fails, we fix it first, then explain what happened and how we will prevent it.'],
            ] as $i => [$title, $desc])
                <div class="bg-white p-6" data-animate data-delay="{{ ($i % 3) + 1 }}">
                    <p class="font-mono text-xs font-bold text-gold-800 mb-3">0{{ $i + 1 }}</p>
                    <h3 class="font-display font-bold text-lg text-shark-900 mb-2">{{ $title }}</h3>
                    <p class="text-sm text-shark-600 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
