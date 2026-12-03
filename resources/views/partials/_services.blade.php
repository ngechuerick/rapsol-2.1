{{-- SERVICES SECTION (home page)

     Built from ServicesController: the five areas, with the services in
     each. Add or change a service there and this section, the services
     page, the navbar menu and the contact form all follow.

     The right-hand side adapts to how many services an area has, so it
     always fills its box:
       - 3 or more: a compact two-column list of titles
       - 1 or 2:    full cards, each with the service's description --}}
@php
    $areas = \App\Http\Controllers\ServicesController::areas();
    $services = \App\Http\Controllers\ServicesController::allServices();
@endphp

<section id="services" class="relative border-t border-shark-200">
    <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>
    <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>

    {{-- Section header --}}
    <div class="px-7 pt-16 pb-10" data-animate>
        <p class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-900 mb-3">What we do</p>
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <h2 class="font-display text-3xl md:text-4xl font-bold tracking-tight text-shark-900 leading-tight">
                Technology, advice, supply<br class="hidden md:block" />
                and logistics under one roof.
            </h2>
            <p class="text-base text-shark-600 max-w-sm leading-relaxed md:text-right">Use a single service or combine several. Either way you deal with one team that understands how the pieces fit together.</p>
        </div>
    </div>

    {{-- One block per area --}}
    <div class="px-7 pb-16 space-y-4">
        @foreach ($areas as $key => $area)
            @php
                $inArea = array_values(array_filter($services, fn (array $s) => $s['area'] === $key));
                $compact = count($inArea) >= 3;
            @endphp

            <div class="rounded-xl border border-shark-200 bg-white overflow-hidden" data-animate>
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    {{-- Photo --}}
                    <div class="lg:col-span-3 relative min-h-44 lg:min-h-0 border-b lg:border-b-0 lg:border-r border-shark-200 overflow-hidden">
                        <img
                            src="{{ asset('images/photos/' . $area['photo']) }}"
                            alt="{{ $area['photo_alt'] }}"
                            width="1600"
                            height="528"
                            loading="lazy"
                            class="absolute inset-0 w-full h-full object-cover"
                        />
                    </div>

                    {{-- Area --}}
                    <div class="lg:col-span-3 p-6 lg:p-7 bg-black-pearl-50/60 border-b lg:border-b-0 lg:border-r border-shark-200">
                        <p class="font-mono text-xs font-bold text-black-pearl-800 mb-3">0{{ $loop->iteration }}</p>
                        <h3 class="font-display font-bold text-xl text-shark-900 leading-snug mb-2">{{ $area['title'] }}</h3>
                        <p class="text-sm text-shark-600 leading-relaxed">{{ $area['desc'] }}</p>
                    </div>

                    {{-- Its services --}}
                    @if ($compact)
                        {{-- Many services: a two-column list of titles. Equal-height
                             rows stretch to fill the box; a filler cell keeps the
                             last gap white when the count is odd. --}}
                        <ul class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 auto-rows-fr gap-px bg-shark-200">
                            @foreach ($inArea as $service)
                                <li class="bg-white">
                                    <a
                                        href="{{ route('services.show', $service['slug']) }}"
                                        class="group flex items-center gap-3.5 h-full px-5 py-4 hover:bg-black-pearl-50/70 transition-colors duration-200"
                                    >
                                        <span class="w-9 h-9 rounded-lg flex items-center justify-center bg-black-pearl-50 group-hover:bg-black-pearl-100 shrink-0 transition-colors duration-200">
                                            <svg class="w-[1.125rem] h-[1.125rem] text-black-pearl-800" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                                {!! $service['icon'] !!}
                                            </svg>
                                        </span>
                                        <span class="font-display font-semibold text-base text-shark-900 leading-snug">{{ $service['title'] }}</span>
                                        <svg class="w-4 h-4 text-shark-400 ml-auto shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-black-pearl-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M5 12h14M12 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </li>
                            @endforeach
                            @if (count($inArea) % 2 === 1)
                                <li class="hidden sm:block bg-white" aria-hidden="true"></li>
                            @endif
                        </ul>
                    @else
                        {{-- One or two services: there is room, so say what each
                             one is instead of leaving the box half empty. --}}
                        <ul class="lg:col-span-6 grid grid-cols-1 {{ count($inArea) === 2 ? 'sm:grid-cols-2' : '' }} gap-px bg-shark-200">
                            @foreach ($inArea as $service)
                                <li class="bg-white">
                                    <a
                                        href="{{ route('services.show', $service['slug']) }}"
                                        class="group flex flex-col h-full p-6 lg:p-7 hover:bg-black-pearl-50/70 transition-colors duration-200"
                                    >
                                        <span class="flex items-center gap-3.5 mb-3">
                                            <span class="w-10 h-10 rounded-lg flex items-center justify-center bg-black-pearl-50 group-hover:bg-black-pearl-100 shrink-0 transition-colors duration-200">
                                                <svg class="w-5 h-5 text-black-pearl-800" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                                    {!! $service['icon'] !!}
                                                </svg>
                                            </span>
                                            <span class="font-display font-semibold text-lg text-shark-900 leading-snug">{{ $service['title'] }}</span>
                                        </span>

                                        <span class="block text-sm text-shark-600 leading-relaxed mb-4">{{ $service['short'] }}</span>

                                        {{-- With a single service the card is wide, so there is
                                             room for the first few things it includes. --}}
                                        @if (count($inArea) === 1)
                                            <span class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 mb-5">
                                                @foreach (array_slice($service['benefits'], 0, 4) as $benefit)
                                                    <span class="flex items-start gap-2.5 text-sm text-shark-700 leading-snug">
                                                        <svg class="w-4 h-4 text-gold-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path d="M4.5 12.75l6 6 9-13.5" />
                                                        </svg>
                                                        {{ $benefit }}
                                                    </span>
                                                @endforeach
                                            </span>
                                        @endif

                                        <span class="mt-auto inline-flex items-center gap-1.5 text-sm font-semibold text-black-pearl-800">
                                            What we provide
                                            <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M5 12h14M12 5l7 7-7 7" />
                                            </svg>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
