@extends ('layouts.app')
@section ('title', $service['title'] . ' | Rapsoltech')
@section ('description', \Illuminate\Support\Str::limit($service['short'], 155))
@section ('og_image', asset('images/photos/' . $service['photo']))

{{-- Structured data: what this service is and where the page sits in the
     site, so search results can show a breadcrumb trail. --}}
@push ('schema')
    @php
        $site = \App\Support\Site::class;
        $pageUrl = $site::url('services/' . $service['slug']);
        $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG;
    @endphp
    <script type="application/ld+json">{!! json_encode([
        '@context'    => 'https://schema.org',
        '@type'       => 'Service',
        'name'        => $service['title'],
        'description' => $service['short'],
        'url'         => $pageUrl,
        'serviceType' => $area['title'],
        'provider'    => ['@id' => $site::url() . '/#organization'],
        'areaServed'  => ['Kenya', 'East Africa'],
    ], $flags) !!}</script>
    <script type="application/ld+json">{!! json_encode([
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site::url()],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => $site::url('services')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $service['title'], 'item' => $pageUrl],
        ],
    ], $flags) !!}</script>
@endpush

@section ('content')
    {{-- HERO --}}
    <div class="relative px-7 pt-10 pb-14">
        {{-- Breadcrumb --}}
        <nav class="flex flex-wrap items-center gap-2 text-sm text-shark-600 mb-10" aria-label="Breadcrumb" data-animate>
            <a href="/" class="hover:text-shark-900 transition-colors">Home</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('services') }}" class="hover:text-shark-900 transition-colors">Services</a>
            <span aria-hidden="true">/</span>
            <span class="text-shark-900 font-medium">{{ $service['title'] }}</span>
        </nav>

        <div class="flex items-center gap-3 mb-6" data-animate>
            <div class="w-11 h-11 rounded-lg flex items-center justify-center bg-black-pearl-50">
                <svg class="w-5 h-5 text-black-pearl-800" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    {!! $service['icon'] !!}
                </svg>
            </div>
            <span class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-800">{{ $area['title'] }}</span>
        </div>

        <h1
            class="font-display text-4xl md:text-5xl font-black leading-[1.08] tracking-tight text-shark-900 mb-6 max-w-3xl"
            data-animate
            data-delay="1"
        >
            {{ $service['title'] }}
        </h1>

        <p class="text-lg text-shark-600 leading-relaxed max-w-2xl" data-animate data-delay="2">{{ $service['short'] }}</p>
    </div>

    {{-- PHOTO --}}
    <div class="px-7 pb-14" data-animate>
        <img
            src="{{ asset('images/photos/' . $service['photo']) }}"
            alt="{{ $service['photo_alt'] }}"
            width="1600"
            height="528"
            fetchpriority="high"
            class="w-full aspect-[16/7] md:aspect-[1600/528] object-cover rounded-2xl border border-shark-200"
        />
    </div>

    {{-- THE PROBLEM AND WHAT WE DO ABOUT IT --}}
    <section class="relative border-t border-shark-200">
        <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>
        <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>

        <div class="px-7 py-14 grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div data-animate>
                <h2 class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-shark-600 mb-4">The situation</h2>
                <p class="font-display text-xl md:text-2xl font-medium text-shark-900 leading-snug">{{ $service['problem'] }}</p>
            </div>
            <div data-animate data-delay="1">
                <h2 class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-800 mb-4">What we do about it</h2>
                <p class="text-base text-shark-700 leading-relaxed">{{ $service['approach'] }}</p>
            </div>
        </div>
    </section>

    {{-- WHAT WE PROVIDE / WHAT IT MEANS FOR YOU --}}
    <section class="relative border-t border-shark-200 bg-shark-50/50">
        <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>
        <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>

        <div class="px-7 py-14 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7" data-animate>
                <h2 class="font-display text-2xl md:text-3xl font-bold tracking-tight text-shark-900 mb-7">What we provide</h2>
                <ul class="space-y-4">
                    @foreach ($service['provide'] as $item)
                        <li class="flex items-start gap-3 text-base text-shark-700 leading-relaxed">
                            <svg class="w-5 h-5 text-gold-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-5 space-y-4" data-animate data-delay="1">
                <div class="rounded-xl bg-black-pearl-950 p-7">
                    <h2 class="font-display text-xl font-bold text-white mb-5">What it means for you</h2>
                    <ul class="space-y-3.5">
                        @foreach ($service['benefits'] as $benefit)
                            <li class="flex items-start gap-3 text-base text-shark-100 leading-snug">
                                <span class="w-1.5 h-1.5 rounded-full bg-gold-400 shrink-0 mt-2" aria-hidden="true"></span>
                                {{ $benefit }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-xl border border-shark-200 bg-white p-7">
                    <h2 class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-black-pearl-800 mb-3">Suited to</h2>
                    <p class="text-base text-shark-700 leading-relaxed">{{ $service['suited'] }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- OTHER SERVICES --}}
    <section class="relative border-t border-shark-200">
        <div class="absolute -top-1.25 -left-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>
        <div class="absolute -top-1.25 -right-1.25 w-2.5 h-2.5 rotate-45 bg-shark-300 z-10"></div>

        <div class="px-7 py-14">
            <div class="flex items-end justify-between gap-4 mb-8" data-animate>
                <h2 class="font-display text-2xl md:text-3xl font-bold tracking-tight text-shark-900">Often combined with</h2>
                <a href="{{ route('services') }}" class="text-sm font-semibold text-black-pearl-800 hover:text-black-pearl-950 transition-colors shrink-0">All services</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($related as $i => $rel)
                    <a
                        href="{{ route('services.show', $rel['slug']) }}"
                        class="group flex flex-col rounded-xl border border-shark-200 bg-white p-6 hover:border-black-pearl-300 hover:-translate-y-1 hover:shadow-md hover:shadow-shark-900/5 transition-all duration-200"
                        data-animate
                        data-delay="{{ $i + 1 }}"
                    >
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-black-pearl-50 group-hover:bg-black-pearl-100 transition-colors duration-200">
                                <svg class="w-5 h-5 text-black-pearl-800" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    {!! $rel['icon'] !!}
                                </svg>
                            </div>
                            <span class="font-mono text-xs font-bold text-shark-500">{{ $rel['num'] }}</span>
                        </div>
                        <h3 class="font-display font-semibold text-lg text-shark-900 leading-snug mb-2">{{ $rel['title'] }}</h3>
                        <p class="text-sm text-shark-600 leading-relaxed">{{ $rel['short'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="relative border-t border-shark-200 bg-shark-900 overflow-hidden">
        <div class="relative px-7 py-16 flex flex-col md:flex-row md:items-center md:justify-between gap-6" data-animate>
            <div>
                <h2 class="font-display text-2xl md:text-3xl font-black text-white leading-tight">
                    Tell us what you are working on.
                </h2>
                <p class="text-base text-shark-300 mt-2 max-w-xl leading-relaxed">We will listen, ask questions and come back with clear options and costs.</p>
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
