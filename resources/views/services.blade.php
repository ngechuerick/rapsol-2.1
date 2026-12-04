@extends ('layouts.app')
@section ('title', 'Our Services | Rapsoltech Integrated Solutions')
@section ('description', 'Managed IT, networks, cybersecurity, software, business systems, data and AI, consulting, training, procurement, logistics and corporate support in Kenya.')

@section ('content')
    {{-- HERO --}}
    <div class="relative px-7 py-20 overflow-hidden">
        <div
            class="absolute inset-0 -z-10 bg-[linear-gradient(rgba(161,161,170,0.14)_1px,transparent_1px),linear-gradient(90deg,rgba(161,161,170,0.14)_1px,transparent_1px)] bg-size-[40px_40px]"
        ></div>
        <div class="absolute -bottom-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>
        <div class="absolute -bottom-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300"></div>

        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-gold-800 dark:text-gold-400 mb-7" data-animate>What we do</p>

        <h1
            class="font-display text-5xl md:text-6xl font-black leading-[1.05] tracking-tight text-shark-900 mb-6 max-w-3xl"
            data-animate
            data-delay="1"
        >
            Five areas.<br />
            <span class="text-black-pearl-900">One accountable team.</span>
        </h1>

        <p class="text-lg text-shark-600 leading-relaxed max-w-2xl" data-animate data-delay="2">Use a single service or combine several. Either way you deal with one team that understands how the pieces fit together.</p>

        {{-- The profile's worked example of what "integrated" means in practice --}}
        <div
            class="mt-10 max-w-3xl rounded-xl border border-shark-200 bg-white p-6"
            data-animate
            data-delay="3"
        >
            <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-gold-800 mb-2">For example</p>
            <p class="text-base text-shark-700 leading-relaxed">A new office needs cabling, Wi-Fi, laptops and printers, Microsoft 365 accounts, security settings, furniture and delivery to site, all ready before staff arrive. We can plan and coordinate every part of that and hand over an office that works on the first day.</p>
        </div>
    </div>

    {{-- SERVICES, grouped by area --}}
    @foreach ($areas as $key => $area)
        @php $inArea = array_filter($services, fn (array $s) => $s['area'] === $key); @endphp

        <section class="relative border-t border-shark-200" id="{{ $key }}">
            <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>
            <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>

            <div class="px-7 py-14">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 mb-9" data-animate>
                    <div class="lg:col-span-5">
                        <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-gold-800 dark:text-gold-400 mb-3">Area {{ $loop->iteration }} of {{ count($areas) }}</p>
                        <h2 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 leading-tight">
                            {{ $area['title'] }}
                        </h2>
                    </div>
                    <p class="lg:col-span-7 lg:pt-8 text-base text-shark-600 leading-relaxed max-w-xl">{{ $area['desc'] }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach ($inArea as $service)
                        <a
                            href="{{ route('services.show', $service['slug']) }}"
                            class="group flex flex-col rounded-xl border border-shark-200 bg-white overflow-hidden hover:border-black-pearl-300 hover:-translate-y-1 hover:shadow-md hover:shadow-shark-900/5 transition-all duration-200"
                            data-animate
                            data-delay="{{ ($loop->index % 3) + 1 }}"
                        >
                            <img
                                src="{{ asset('images/photos/' . $service['photo']) }}"
                                alt="{{ $service['photo_alt'] }}"
                                width="1600"
                                height="528"
                                loading="lazy"
                                class="w-full aspect-[16/7] object-cover"
                            />
                            <div class="flex flex-col flex-1 p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-gold-100 group-hover:bg-gold-200 transition-colors duration-200">
                                        <svg class="w-5 h-5 text-gold-800" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                            {!! $service['icon'] !!}
                                        </svg>
                                    </div>
                                    <span class="font-mono text-xs font-bold text-shark-500">{{ $service['num'] }}</span>
                                </div>

                                <h3 class="font-display font-semibold text-lg text-shark-900 leading-snug mb-2">
                                    {{ $service['title'] }}
                                </h3>
                                <p class="text-sm text-shark-600 leading-relaxed mb-5">{{ $service['short'] }}</p>

                                <span class="mt-auto inline-flex items-center gap-1.5 text-sm font-semibold text-black-pearl-800">
                                    What we provide
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12h14M12 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    {{-- WAYS TO WORK WITH US --}}
    <section class="relative border-t border-shark-200 bg-shark-50/50">
        <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>
        <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>

        <div class="px-7 py-14">
            <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-gold-800 dark:text-gold-400 mb-3" data-animate>Ways to work with us</p>
            <h2 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 leading-tight mb-9" data-animate>
                Choose the arrangement that fits.
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                @foreach ([
                    ['Projects', 'A fixed scope and price for a defined piece of work, such as a network installation, a website or a system rollout.'],
                    ['Managed services', 'A monthly agreement for support, monitoring and maintenance, with agreed response times and regular reports.'],
                    ['Supply agreements', 'One-off orders, framework agreements and scheduled deliveries of equipment and supplies.'],
                    ['Advisory and dedicated teams', 'Consultants, project managers or technical staff assigned to your organisation for as long as you need them.'],
                ] as $i => [$title, $desc])
                    <div class="rounded-xl border border-shark-200 bg-white p-6" data-animate data-delay="{{ $i + 1 }}">
                        <h3 class="font-display font-bold text-lg text-shark-900 leading-snug mb-2">{{ $title }}</h3>
                        <p class="text-sm text-shark-600 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="relative border-t border-shark-200 bg-shark-900 overflow-hidden">
        <div class="relative px-7 py-16 flex flex-col md:flex-row md:items-center md:justify-between gap-6" data-animate>
            <div>
                <h2 class="font-display text-2xl md:text-3xl font-black text-white leading-tight">
                    Not sure which service you need?
                </h2>
                <p class="text-base text-shark-300 mt-2 max-w-xl leading-relaxed">Tell us what you are working on or what is slowing you down. We will listen, ask questions and come back with clear options and costs.</p>
            </div>
            <a
                href="{{ route('contact') }}"
                class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl font-display font-semibold text-sm shrink-0 bg-gold-400 hover:bg-gold-300 text-shark-900 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-black/30"
            >
                Talk to us
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </section>

@endsection
