@extends ('layouts.app')
@section ('title', 'Rapsoltech Integrated Solutions | IT, Consulting & Supply')
@section ('description', 'Dependable IT, practical advice and the supplies, logistics and support services that keep organisations working. Based in Ruiru, Kenya.')
@section ('og_image', asset('images/photos/hero-nairobi.jpg'))

@section ('content')
    {{-- HERO SECTION
         The Nairobi skyline at night, from the cover of the company profile.
         It is a dark photograph, so everything on it is white or gold, and a
         navy gradient sits between the photo and the text: solid on the left
         where the words are, clear on the right where the skyline shows. --}}
    <div class="relative overflow-hidden bg-black-pearl-950" style="min-height: 38rem">
        <img
            src="{{ asset('images/photos/hero-nairobi.jpg') }}"
            alt="The Nairobi skyline at night, reflected in water"
            width="1600"
            height="1560"
            fetchpriority="high"
            class="absolute inset-0 w-full h-full object-cover object-[center_82%]"
        />

        {{-- Legibility gradient --}}
        <div
            class="absolute inset-0"
            style="
                background: linear-gradient(
                    90deg,
                    rgba(10, 22, 40, 0.94) 0%,
                    rgba(10, 22, 40, 0.86) 38%,
                    rgba(10, 22, 40, 0.45) 70%,
                    rgba(10, 22, 40, 0.2) 100%
                );
            "
            aria-hidden="true"
        ></div>
        <div
            class="absolute inset-x-0 bottom-0 h-32"
            style="background: linear-gradient(0deg, rgba(10, 22, 40, 0.75) 0%, transparent 100%)"
            aria-hidden="true"
        ></div>

        {{-- Ghost word --}}
        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 font-display font-black leading-none whitespace-nowrap select-none pointer-events-none z-[1] text-transparent [-webkit-text-stroke:1px_rgba(255,255,255,0.07)]"
            style="font-size: clamp(6.25rem, 16vw, 12.5rem)"
            aria-hidden="true"
        >
            RAPSOLTECH
        </div>

        {{-- Content --}}
        <div
            class="relative z-3 px-6 md:pl-16 md:pr-8 flex flex-col justify-center"
            style="min-height: 38rem; padding-top: 5rem; padding-bottom: 5.5rem"
        >
            {{-- Eyebrow: the company tagline --}}
            <div class="flex items-center gap-3 mb-7" data-animate>
                {{-- <div class="w-8 h-0.5 rounded-full bg-gold-400 shrink-0"></div> --}}
                <span class="text-sm font-semibold uppercase tracking-[0.2em] text-gold-300">
                    Integrated Solutions. Reliable Results.
                </span>
            </div>

            {{-- Headline, the page's only <h1> --}}
            <h1 class="mb-6" data-animate data-delay="1">
                <span
                    class="block font-display font-normal leading-none tracking-tight text-shark-100"
                    style="font-size: clamp(2.5rem, 6.6vw, 5rem)"
                >
                    Where strategy
                </span>
                <span
                    class="block font-display font-black leading-none tracking-tight text-white"
                    style="font-size: clamp(2.5rem, 6.6vw, 5rem)"
                >
                    meets <span class="text-gold-400">execution.</span>
                </span>
            </h1>

            {{-- Sub: the opening line of the company profile --}}
            <p class="text-lg leading-relaxed max-w-xl mb-10 text-shark-100" data-animate data-delay="2">Dependable IT, practical advice and the supplies, logistics and support services that keep organisations working.</p>

            {{-- CTAs --}}
            <div class="flex flex-wrap items-center gap-4" data-animate data-delay="3">
                <a
                    href="{{ route('services') }}"
                    class="inline-flex items-center gap-2 px-6 py-3.5 rounded-lg font-display font-semibold text-sm bg-gold-400 text-shark-900 hover:bg-gold-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-black/30 transition-all duration-200"
                >
                    Explore our services
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </a>
                <a
                    href="{{ route('contact') }}"
                    class="inline-flex items-center gap-2 px-6 py-3.5 rounded-lg font-display font-semibold text-sm border border-white/40 text-white hover:bg-white/10 hover:border-white/70 transition-all duration-200"
                >
                    Talk to us
                </a>
                <a
                    href="#case-studies"
                    class="px-2 py-3.5 text-sm font-semibold text-shark-100 underline underline-offset-4 decoration-white/40 hover:decoration-white transition-colors duration-200"
                >
                    See our work
                </a>
            </div>

            {{-- Official contact details, straight from the company profile --}}
            <dl
                class="mt-12 pt-6 border-t border-white/20 flex flex-wrap gap-x-10 gap-y-4 text-sm"
                data-animate
                data-delay="4"
            >
                <div>
                    <dt class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-gold-300 mb-1">
                        Email
                    </dt>
                    <dd>
                        <a
                            href="mailto:info@rapsoltechconsulting.co.ke"
                            class="font-semibold text-white hover:text-gold-300 transition-colors"
                        >
                            info@rapsoltechconsulting.co.ke
                        </a>
                    </dd>
                </div>
                <div>
                    <dt class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-gold-300 mb-1">Call</dt>
                    <dd>
                        <a
                            href="tel:+254103184092"
                            class="font-semibold text-white hover:text-gold-300 transition-colors"
                            >+254 103 184 092</a
                        >
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- All the other sections --}}
    @include ('partials._services')
    @include ('partials._why-us')
    @include ('partials._how-we-work')
    @include ('partials._industries')
    @include ('partials._case-studies')
    @include ('partials._testimonials-partners-cta')

@endsection
