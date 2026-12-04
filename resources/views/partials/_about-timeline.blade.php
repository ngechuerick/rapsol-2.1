{{-- WHERE WE ARE GOING (about page). Text from section 03 of the 2026 company profile. --}}
<section class="relative border-t border-shark-200">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>

    <div class="px-7 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 mb-10" data-animate>
            <div class="lg:col-span-6">
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-gold-800 dark:text-gold-400 mb-4">2026 to 2050</p>
                <h2 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 leading-tight">Where we are going</h2>
            </div>
            <p class="lg:col-span-6 lg:pt-8 text-base text-shark-600 leading-relaxed">We started in Ruiru, and most of our clients today are within a few hours of Nairobi. This is how we plan to grow from here: one region at a time, and only once the work we already do is holding up.</p>
        </div>

        {{-- Four stages --}}
        <ol class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-px bg-shark-200 border border-shark-200 rounded-xl overflow-hidden">
            @foreach ([
                ['2026 to 2028', 'Kenya first', 'Win and keep clients in Nairobi, Kiambu and the counties around them. Sign partnerships with the hardware and software vendors our clients already use, and earn the certifications that larger organisations ask for when they tender.'],
                ['2029 to 2032', 'East Africa', 'When a client opens in Kampala, Dar es Salaam or Kigali, support that office from Kenya with a local partner on the ground. Learn the tax, data protection and procurement rules of each country before we sell there.'],
                ['2033 to 2040', 'Across Africa', 'Take on work in Nigeria, Ghana and South Africa first, then add French-speaking staff to serve francophone countries. Build dedicated cloud, cybersecurity and data teams as the work calls for them.'],
                ['2041 to 2050', 'Global delivery', 'Serve clients in Europe and the Middle East from delivery centres in Africa, with engineering and support teams assigned to each client, and sell software products we have built ourselves.'],
            ] as $i => [$years, $title, $desc])
                <li class="bg-white p-6" data-animate data-delay="{{ $i + 1 }}">
                    <p class="font-mono text-xs font-bold uppercase tracking-[0.1em] text-gold-800 mb-3">{{ $years }}</p>
                    <h3 class="font-display font-bold text-xl text-shark-900 mb-3">{{ $title }}</h3>
                    <p class="text-sm text-shark-600 leading-relaxed">{{ $desc }}</p>
                </li>
            @endforeach
        </ol>

        {{-- How we will grow --}}
        <h3 class="font-display font-bold text-xl text-shark-900 mt-12 mb-6" data-animate>How we will grow</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-10 gap-y-7">
            @foreach ([
                ['Follow our clients', 'When a Kenyan client opens across the border, we go with them. Every new market then begins with someone who already trusts our work.'],
                ['Partner locally', 'In each new country we work with an established local firm that knows the regulations, the suppliers and the people.'],
                ['Deliver remotely where it makes sense', 'Monitoring, security, software and data work can be done from Kenya. That keeps the standard the same in every market and the price fair.'],
                ['Invest in people', 'We hire young African professionals, support the certifications their work needs and hand over responsibility as soon as they are ready for it.'],
            ] as $i => [$title, $desc])
                <div class="border-l-2 border-gold-500 pl-5" data-animate data-delay="{{ ($i % 2) + 1 }}">
                    <h4 class="font-display font-semibold text-base text-shark-900 mb-1.5">{{ $title }}</h4>
                    <p class="text-sm text-shark-600 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
