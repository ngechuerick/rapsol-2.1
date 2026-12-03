{{-- WHERE WE ARE GOING (about page). Text from section 03 of the 2026 company profile. --}}
<section class="relative border-t border-shark-200">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>

    <div class="px-7 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 mb-10" data-animate>
            <div class="lg:col-span-6">
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-800 mb-4">2026 to 2050</p>
                <h2 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 leading-tight">Where we are going</h2>
            </div>
            <p class="lg:col-span-6 lg:pt-8 text-base text-shark-600 leading-relaxed">Kenya is our base. Our ambition is the continent and, in time, the world. We will grow in stages, and we intend to earn each stage by doing good work for the clients we already serve.</p>
        </div>

        {{-- Four stages --}}
        <ol class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-px bg-shark-200 border border-shark-200 rounded-xl overflow-hidden">
            @foreach ([
                ['2026 to 2028', 'Kenya first', 'Build a strong client base across Nairobi and neighbouring counties. Strengthen our core services, partner with established technology vendors and put in place the processes and certifications that larger clients expect.'],
                ['2029 to 2032', 'East Africa', 'Follow our clients into Uganda, Tanzania and Rwanda through local partners, supporting regional offices from Kenya. Add the tax, data protection and procurement knowledge that each market requires.'],
                ['2033 to 2040', 'Across Africa', 'Extend into West and Southern Africa, starting with markets such as Nigeria, Ghana and South Africa, and add French-speaking teams for francophone clients. Grow specialists in cloud, cybersecurity and data.'],
                ['2041 to 2050', 'Global delivery', 'Serve clients in Europe, the Middle East and beyond from African delivery centres, offering dedicated engineering and support teams alongside our own software products.'],
            ] as $i => [$years, $title, $desc])
                <li class="bg-white p-6" data-animate data-delay="{{ $i + 1 }}">
                    <p class="font-mono text-xs font-bold uppercase tracking-[0.1em] text-black-pearl-800 mb-3">{{ $years }}</p>
                    <h3 class="font-display font-bold text-xl text-shark-900 mb-3">{{ $title }}</h3>
                    <p class="text-sm text-shark-600 leading-relaxed">{{ $desc }}</p>
                </li>
            @endforeach
        </ol>

        {{-- How we will grow --}}
        <h3 class="font-display font-bold text-xl text-shark-900 mt-12 mb-6" data-animate>How we will grow</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-10 gap-y-7">
            @foreach ([
                ['Follow our clients', 'As our Kenyan clients expand across borders, we will go with them, so each new market starts with relationships rather than cold calls.'],
                ['Partner locally', 'In each new country we will work with established local firms that know the market, rather than trying to do everything alone.'],
                ['Deliver remotely where it makes sense', 'Monitoring, security, software and data services can be delivered from Kenya, which keeps quality consistent and costs fair across markets.'],
                ['Invest in people', 'Our growth depends on skilled African professionals. We will hire and train young talent, help them gain industry certifications and give them room to lead.'],
            ] as $i => [$title, $desc])
                <div class="border-l-2 border-gold-500 pl-5" data-animate data-delay="{{ ($i % 2) + 1 }}">
                    <h4 class="font-display font-semibold text-base text-shark-900 mb-1.5">{{ $title }}</h4>
                    <p class="text-sm text-shark-600 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
