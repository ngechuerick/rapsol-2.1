@extends ('layouts.app')
@section ('title', 'About Us | Rapsoltech Integrated Solutions')
@section ('description', 'Rapsoltech is a Kenyan company that looks after the technology and day-to-day operations of businesses, NGOs and public institutions.')
@section ('og_image', asset('images/photos/about-nairobi.jpg'))

@section ('content')
    {{-- HEADER --}}
    <div class="relative px-7 pt-20 pb-14 overflow-hidden">
        <div
            class="absolute inset-0 -z-10 bg-[linear-gradient(rgba(161,161,170,0.14)_1px,transparent_1px),linear-gradient(90deg,rgba(161,161,170,0.14)_1px,transparent_1px)] bg-size-[40px_40px]"
        ></div>

        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-gold-800 dark:text-gold-400 mb-7" data-animate>About us</p>

        <h1
            class="font-display text-5xl md:text-6xl xl:text-7xl font-black leading-[1.05] tracking-tight text-shark-900 mb-7 max-w-4xl"
            data-animate
            data-delay="1"
        >
            Integrated solutions.<br />
            <span class="text-black-pearl-900">Reliable results.</span>
        </h1>

        <p class="text-lg text-shark-600 leading-relaxed max-w-2xl" data-animate data-delay="2">Rapsoltech Integrated Solutions Limited is a Kenyan company that looks after the technology and day-to-day operations of businesses, NGOs and public institutions.</p>
    </div>

    {{-- Photo band --}}
    <div class="px-7 pb-14" data-animate>
        <img
            src="{{ asset('images/photos/about-nairobi.jpg') }}"
            alt="Nairobi's city centre skyline"
            width="1600"
            height="416"
            fetchpriority="high"
            class="w-full aspect-[16/7] md:aspect-[1600/416] object-cover rounded-2xl border border-shark-200"
        />
    </div>

    @include ('partials._about-story')
    @include ('partials._about-values')
    @include ('partials._about-timeline')
    @include ('partials._about-quality')
    @include ('partials._about-team')
    @include ('partials._about-cta')

@endsection
