@extends ('layouts.app')
@section ('title', 'Gallery | Rapsoltech Integrated Solutions')
@section ('description', 'The photos used across the Rapsoltech Integrated Solutions website, grouped by the services they illustrate. Open any photo to see it in full.')

@php
    /* The gallery shows only the photos this website already uses, all kept
       in public/images/photos. Nothing is loaded from another site.

       The two Nairobi photos are listed here. The rest come straight from
       the services list, so a service that gets a new photo shows it here
       too without this page being edited. */
    $groups = [
        'technology'  => 'Technology',
        'consulting'  => 'Consulting and Training',
        'procurement' => 'Supply, Logistics and Support',
        'logistics'   => 'Supply, Logistics and Support',
        'corporate'   => 'Supply, Logistics and Support',
    ];

    $items = [
        [
            'category' => 'Nairobi',
            'src'      => asset('images/photos/hero-nairobi.jpg'),
            'alt'      => 'The Nairobi skyline at night, reflected in water',
            'caption'  => 'Nairobi at night',
            'width'    => 1600,
            'height'   => 1560,
            'href'     => null,
        ],
        [
            'category' => 'Nairobi',
            'src'      => asset('images/photos/about-nairobi.jpg'),
            'alt'      => "Nairobi's city centre skyline",
            'caption'  => "Nairobi's city centre",
            'width'    => 1600,
            'height'   => 416,
            'href'     => null,
        ],
    ];

    foreach (\App\Http\Controllers\ServicesController::allServices() as $service) {
        $items[] = [
            'category' => $groups[$service['area']] ?? 'Technology',
            'src'      => asset('images/photos/' . $service['photo']),
            'alt'      => $service['photo_alt'],
            'caption'  => $service['title'],
            'width'    => 1600,
            'height'   => 528,
            'href'     => route('services.show', $service['slug']),
        ];
    }

    $tabs = array_merge(['All'], array_values(array_unique(array_column($items, 'category'))));
@endphp

@section ('content')
    {{-- HERO --}}
    <div class="relative px-7 py-20 overflow-hidden">
        <div
            class="absolute inset-0 -z-10 bg-[linear-gradient(rgba(161,161,170,0.14)_1px,transparent_1px),linear-gradient(90deg,rgba(161,161,170,0.14)_1px,transparent_1px)] bg-size-[40px_40px]"
        ></div>

        <div class="flex items-center gap-3 mb-7" data-animate>
            <span class="text-sm font-semibold uppercase tracking-[0.2em] text-gold-800 dark:text-gold-400">Gallery</span>
        </div>

        <h1
            class="font-display text-5xl md:text-6xl font-black leading-[1.05] tracking-tight text-zinc-900 mb-5 max-w-2xl"
            data-animate
            data-delay="1"
        >
            Our work, <span class="text-black-pearl-900">in pictures</span>
        </h1>

        <p class="text-lg text-zinc-600 leading-relaxed max-w-xl" data-animate data-delay="2">The photos from across this website, grouped by the services they illustrate. Select any photo to see it in full.</p>
    </div>

    {{-- GALLERY WITH FILTERS + LIGHTBOX --}}
    <div class="relative border-t border-zinc-200" x-data="gallery()">
        <div class="px-7 pt-10 pb-16">
            {{-- Filter tabs --}}
            <div class="flex flex-wrap gap-2 mb-10" data-animate>
                @foreach ($tabs as $tab)
                    <button
                        type="button"
                        @click="setFilter(@js($tab))"
                        :aria-pressed="filter === @js($tab) ? 'true' : 'false'"
                        class="px-4 py-2 rounded-lg cursor-pointer text-sm font-medium transition-all duration-200"
                        :class="filter === @js($tab)
                        ? 'bg-black-pearl-900 text-white'
                        : 'border border-zinc-200 text-zinc-600 hover:border-zinc-400 hover:text-zinc-900 bg-white'"
                    >
                        {{ $tab }}
                    </button>
                @endforeach
            </div>

            {{-- Photo grid. Every tile is cropped to the same wide shape;
                 the lightbox shows the whole photo. --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4" data-animate data-delay="1">
                @foreach ($items as $i => $item)
                    <button
                        type="button"
                        class="group relative block w-full overflow-hidden rounded-xl border border-zinc-200 cursor-pointer text-left transition-all duration-300 hover:-translate-y-1 hover:shadow-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-500
                            {{ $i === 0 ? 'md:col-span-2' : '' }}"
                        x-show="filter === 'All' || filter === @js($item['category'])"
                        @click="openLightbox({{ $i }})"
                        aria-label="View photo: {{ $item['caption'] }}"
                    >
                        <img
                            src="{{ $item['src'] }}"
                            alt="{{ $item['alt'] }}"
                            width="{{ $item['width'] }}"
                            height="{{ $item['height'] }}"
                            loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                            class="w-full object-cover transition-transform duration-500 group-hover:scale-105
                                {{ $i === 0 ? 'aspect-[100/33] md:aspect-[100/30]' : 'aspect-[100/33]' }}"
                        />

                        {{-- Caption, always shown so it also reads on touch screens --}}
                        <span
                            class="absolute inset-x-0 bottom-0 bg-linear-to-t from-black/85 via-black/50 to-transparent px-4 pt-10 pb-3 flex flex-col"
                        >
                            <span class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-gold-300 mb-0.5">
                                {{ $item['category'] }}
                            </span>
                            <span class="text-sm font-semibold text-white leading-tight">{{ $item['caption'] }}</span>
                        </span>

                        {{-- Zoom icon --}}
                        <span
                            class="absolute top-3 right-3 w-8 h-8 rounded-lg bg-black/50 backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100 transition-opacity duration-300"
                            aria-hidden="true"
                        >
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607ZM10.5 7.5v6m3-3h-6" />
                            </svg>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- LIGHTBOX --}}
        <div
            x-show="lightbox.open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-250 flex items-center justify-center p-4 md:p-8"
            style="display: none"
            role="dialog"
            aria-modal="true"
            aria-label="Photo viewer"
            @keydown.escape.window="closeLightbox()"
            @keydown.arrow-right.window="lightbox.open && next()"
            @keydown.arrow-left.window="lightbox.open && prev()"
        >
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/90 backdrop-blur-sm" @click="closeLightbox()"></div>

            {{-- Panel --}}
            <div class="relative z-10 w-full max-w-5xl" @click.stop>
                {{-- Close --}}
                <button
                    type="button"
                    @click="closeLightbox()"
                    class="absolute -top-12 right-0 w-9 h-9 rounded-lg border border-white/30 flex items-center justify-center text-white/80 hover:text-white hover:bg-white/10 transition-all duration-200 cursor-pointer"
                    aria-label="Close"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>

                {{-- Image --}}
                <div class="rounded-xl overflow-hidden border border-white/10">
                    <img
                        src="{{ $items[0]['src'] }}"
                        alt=""
                        width="1600"
                        height="528"
                        loading="lazy"
                        :src="currentItem().src"
                        :alt="currentItem().alt"
                        :width="currentItem().width"
                        :height="currentItem().height"
                        class="w-full h-auto max-h-[70vh] object-contain bg-zinc-950"
                    />
                </div>

                {{-- Caption + nav --}}
                <div class="flex items-center justify-between gap-4 mt-4 px-1">
                    <div>
                        <span
                            class="font-mono text-xs font-semibold uppercase tracking-[0.15em] text-gold-300 block mb-1"
                            x-text="currentItem().category"
                        ></span>
                        <p class="text-sm font-medium text-white" x-text="currentItem().caption"></p>
                        <a
                            x-show="currentItem().href"
                            :href="currentItem().href"
                            class="inline-flex items-center gap-1 mt-1 text-sm text-zinc-300 underline underline-offset-4 hover:text-white"
                        >
                            About this service
                        </a>
                    </div>

                    {{-- Prev / Next --}}
                    <div class="flex items-center gap-2 shrink-0">
                        <button
                            type="button"
                            @click="prev()"
                            class="w-9 h-9 rounded-lg border border-white/30 flex items-center justify-center text-white/80 hover:text-white hover:bg-white/10 transition-all duration-200 cursor-pointer"
                            aria-label="Previous photo"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>
                        <span
                            class="text-sm text-white/70 w-14 text-center"
                            x-text="lightbox.index + 1 + ' / ' + visibleItems().length"
                        ></span>
                        <button
                            type="button"
                            @click="next()"
                            class="w-9 h-9 rounded-lg border border-white/30 flex items-center justify-center text-white/80 hover:text-white hover:bg-white/10 transition-all duration-200 cursor-pointer"
                            aria-label="Next photo"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BOTTOM CTA --}}
    <div class="relative border-t border-zinc-200 overflow-hidden bg-black-pearl-950">
        <div class="relative px-7 py-16 flex flex-col md:flex-row items-center justify-between gap-6" data-animate>
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-gold-300">
                        Work with us
                    </span>
                </div>
                <h2 class="font-display text-2xl md:text-3xl font-black text-white leading-tight">
                    Have a project in mind?
                </h2>
                <p class="text-sm text-zinc-300 mt-2 max-w-md leading-relaxed">Tell us what you need and we will come back to you with a clear, practical way forward.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                <a
                    href="/contact"
                    class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl font-display font-semibold text-sm bg-gold-400 hover:bg-gold-300 text-black-pearl-950 transition-colors duration-200"
                >
                    Get in touch
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </a>
                <a
                    href="/services"
                    class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl font-display font-semibold text-sm border border-white/30 hover:border-white/60 text-white transition-colors duration-200"
                >
                    See our services
                </a>
            </div>
        </div>
    </div>
@endsection

@push ('scripts')
    <script>
        function gallery() {
            const allItems = @json ($items);

            return {
                filter: "All",
                lightbox: { open: false, index: 0 },

                setFilter(tab) {
                    this.filter = tab;
                },

                visibleItems() {
                    if (this.filter === "All") return allItems;
                    return allItems.filter((i) => i.category === this.filter);
                },

                openLightbox(globalIndex) {
                    const item = allItems[globalIndex];
                    const visIndex = this.visibleItems().findIndex((v) => v.src === item.src);
                    this.lightbox.index = visIndex >= 0 ? visIndex : 0;
                    this.lightbox.open = true;
                    document.body.style.overflow = "hidden";
                },

                closeLightbox() {
                    this.lightbox.open = false;
                    document.body.style.overflow = "";
                },

                currentItem() {
                    const visible = this.visibleItems();
                    return visible[this.lightbox.index] || visible[0] || allItems[0];
                },

                next() {
                    const len = this.visibleItems().length;
                    this.lightbox.index = (this.lightbox.index + 1) % len;
                },

                prev() {
                    const len = this.visibleItems().length;
                    this.lightbox.index = (this.lightbox.index - 1 + len) % len;
                },
            };
        }
    </script>
@endpush
