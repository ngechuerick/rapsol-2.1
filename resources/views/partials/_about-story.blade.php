<section class="relative border-t border-zinc-200 dark:border-zinc-800">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-zinc-300 dark:bg-zinc-700"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-zinc-300 dark:bg-zinc-700"></div>

    <div class="px-7 py-16 grid grid-cols-1 lg:grid-cols-[1.1fr_1fr] gap-10 lg:gap-14 items-center">
        <div data-animate="left">
            <div class="flex items-center gap-3 mb-5">
                <span class="text-sm font-semibold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400"
                    >Our Story</span
                >
            </div>
            <h2
                class="font-display text-3xl md:text-4xl font-bold tracking-tight text-zinc-900 dark:text-white leading-tight mb-6"
            >
                Started in 2020, to close a gap we kept seeing.
            </h2>
            <div class="space-y-4 text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed max-w-lg">
                <p>Rapsoltech Intergrated Solutions was founded in 2020. The gap we saw was simple: organisations here were being sold software and advice that had been designed for somewhere else, then left to make it fit.</p>
                <p>We set out to work the other way round. We start with how an organisation actually operates, then build or recommend what suits it. That is why our work pairs technology with consulting: the right system is no use without the right plan behind it.</p>
                <p>Today we work with NGOs, property firms, service companies and growing businesses, on everything from a first website to the system that runs their daily operations.</p>
            </div>
            {{-- <div class="flex flex-wrap gap-8 mt-8 pt-8 border-t border-zinc-200 dark:border-zinc-800">
                @foreach ([['7+','Years'],['120+','Clients'],['6','Countries']] as $s)
                    <div>
                        <div class="font-display font-black text-2xl text-zinc-900 dark:text-white">{{ $s[0] }}</div>
                        <div
                            class="text-sm font-semibold uppercase tracking-[0.15em] text-zinc-500 dark:text-zinc-400 mt-1"
                        >
                            {{ $s[1] }}
                        </div>
                    </div>
                @endforeach
            </div> --}}
        </div>

        <div class="relative" data-animate data-delay="2">
            <div class="relative aspect-4/5 rounded-2xl overflow-hidden border border-zinc-200 dark:border-zinc-800">
                <div
                    class="absolute inset-0 bg-linear-to-br from-zinc-800 to-zinc-900 flex flex-col items-center justify-center gap-4"
                >
                    <img
                        src="{{ asset('images/rapsoltech.jpg') }}"
                        alt="The Rapsoltech Intergrated Solutions team at work in Nairobi"
                        width="2400"
                        height="1600"
                        class="absolute inset-0 w-full h-full object-cover"
                        loading="lazy"
                    />
                </div>
                <div
                    class="absolute bottom-4 left-4 right-4 z-10 bg-black/50 backdrop-blur-md border border-white/10 rounded-xl px-4 py-3"
                >
                    <div class="font-display font-bold text-sm text-white">RAPSOLTECH</div>
                    <div class="text-sm text-white/50 mt-0.5">Ruiru, Lelani</div>
                </div>
            </div>
            <div
                class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-black-pearl-900 dark:bg-gold-400 z-20"
            ></div>
            <div
                class="absolute -bottom-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-black-pearl-900 dark:bg-gold-400 z-20"
            ></div>
        </div>
    </div>
</section>
