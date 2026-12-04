@php
    /*
     | Add 'children' to any link to turn it into a dropdown. The Services
     | children come from the View composer in AppServiceProvider, which reads
     | ServicesController::allServices(), so adding a service there is all
     | that's needed for it to appear here.
     |
     | To add another dropdown later, copy the Services entry and point
     | 'children' at an array of ['label' => ..., 'url' => ..., 'short' => ...].
     */
    $links = [
        ['label' => 'Home',     'route' => '/'],
        ['label' => 'About',    'route' => '/about'],
        ['label' => 'Services', 'route' => '/services', 'children' => $navServices ?? [], 'match' => 'services*'],
        // ['label' => 'Gallery',  'route' => '/gallery'],
        // ['label' => 'Blog',  'route' => '/blog'],
        ['label' => 'Contact',  'route' => '/contact'],
    ];

    $isActive = function (array $link) {
        $pattern = $link['match'] ?? (ltrim($link['route'], '/') ?: '/');
        return request()->is($pattern);
    };
@endphp

{{-- ══════════════════════════════════════
     STICKY HEADER
     No wrapping div, sticky works directly
══════════════════════════════════════ --}}
<header
    class="sticky top-0 z-40 border-b border-zinc-200 dark:border-zinc-800 bg-white/90 dark:bg-zinc-950/90 backdrop-blur-md transition-colors duration-300"
>
    <div class="max-w-7xl mx-auto">
        <div
            class="border-x border-zinc-200 dark:border-zinc-800 px-5 h-13 flex items-center justify-between transition-colors duration-300"
        >
            {{-- Logo --}}
            <a href="/" class="flex items-center shrink-0">
                {{-- Light mode logo --}}
                <img
                    src="{{ asset('images/logo-dark.svg') }}"
                    alt="{{ config('app.name') }}"
                    width="1080"
                    height="1081"
                    class="h-12 w-auto dark:hidden"
                    loading="eager"
                />
                {{-- Dark mode logo --}}
                <img
                    src="{{ asset('images/logo-light.svg') }}"
                    alt="{{ config('app.name') }}"
                    width="1081"
                    height="1081"
                    class="h-12 w-auto hidden dark:block"
                    loading="eager"
                />
            </a>

            {{-- Desktop links --}}
            <nav class="hidden md:flex items-center gap-0.5" aria-label="Primary navigation">
                @foreach ($links as $link)
                    @if (!empty($link['children']))
                        {{-- ═══ DROPDOWN ═══ --}}
                        <div
                            class="relative"
                            x-data="{ open: false }"
                            @mouseenter="open = true"
                            @mouseleave="open = false"
                            @keydown.escape.window="open = false"
                            @focusin="open = true"
                            @focusout="if (!$el.contains($event.relatedTarget)) open = false;"
                        >
                            <a
                                href="{{ $link['route'] }}"
                                @click="open = !open"
                                aria-haspopup="true"
                                :aria-expanded="open ? 'true' : 'false'"
                                class="flex items-center gap-1.5 relative px-3.5 py-2 text-sm font-semibold transition-colors duration-200 after:absolute after:inset-x-3.5 after:bottom-0.5 after:h-0.5 after:rounded-full after:bg-gold-400 after:origin-left after:transition-transform after:duration-300
                                  {{ $isActive($link)
                                      ? 'text-black-pearl-950 after:scale-x-100'
                                      : 'text-zinc-600 hover:text-black-pearl-950 after:scale-x-0 hover:after:scale-x-100' }}"
                            >
                                {{ $link['label'] }}
                                <svg
                                    class="w-3 h-3 transition-transform duration-200 shrink-0"
                                    :class="open ? 'rotate-180' : ''"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                                    viewBox="0 0 24 24"
                                    aria-hidden="true"
                                >
                                    <path d="M6 9l6 6 6-6" />
                                </svg>
                            </a>

                            {{-- Panel --}}
                            <div
                                x-show="open"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-1"
                                class="absolute left-1/2 -translate-x-1/2 top-full pt-2 w-[36rem] z-50"
                                style="display: none"
                            >
                                <div
                                    class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 shadow-xl shadow-black/10 dark:shadow-black/50 p-2 grid grid-cols-2 gap-0.5"
                                >
                                    @foreach ($link['children'] as $child)
                                        <a
                                            href="{{ $child['url'] }}"
                                            class="group flex flex-col gap-0.5 px-3 py-2.5 rounded-lg transition-colors duration-200
                                              {{ request()->is('services/' . $child['slug'])
                                                  ? 'bg-black-pearl-50 ring-1 ring-black-pearl-200'
                                                  : 'hover:bg-black-pearl-50/70' }}"
                                        >
                                            <span
                                                class="text-sm font-semibold text-zinc-900 dark:text-white leading-snug"
                                            >
                                                {{ $child['label'] }}
                                            </span>
                                            @if (!empty($child['short']))
                                                <span
                                                    class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed line-clamp-2"
                                                >
                                                    {{ \Illuminate\Support\Str::limit($child['short'], 72) }}
                                                </span>
                                            @endif
                                        </a>
                                    @endforeach

                                    <a
                                        href="{{ $link['route'] }}"
                                        class="col-span-2 mt-1 flex items-center justify-between px-3 py-2.5 rounded-lg border-t border-zinc-100 dark:border-zinc-900 text-sm font-semibold text-zinc-700 dark:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-800/60 transition-colors duration-200"
                                    >
                                        View all services
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M5 12h14M12 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <a
                            href="{{ $link['route'] }}"
                            @if ($isActive($link)) aria-current="page" @endif
                            class="relative px-3.5 py-2 text-sm font-semibold transition-colors duration-200 after:absolute after:inset-x-3.5 after:bottom-0.5 after:h-0.5 after:rounded-full after:bg-gold-400 after:origin-left after:transition-transform after:duration-300
                              {{ $isActive($link)
                                  ? 'text-black-pearl-950 after:scale-x-100'
                                  : 'text-zinc-600 hover:text-black-pearl-950 after:scale-x-0 hover:after:scale-x-100' }}"
                        >
                            {{ $link['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>

            {{-- Desktop: the phone number (from large screens up) and the
                 quote button. --}}
            <div class="hidden md:flex items-center gap-4 shrink-0">
                <a
                    href="tel:+254103184092"
                    class="hidden lg:inline-flex items-center gap-2 text-sm font-semibold text-zinc-700 hover:text-black-pearl-950 transition-colors duration-200"
                >
                    <span class="w-8 h-8 rounded-lg bg-gold-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gold-800" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                    </span>
                    +254 103 184 092
                </a>
                <a
                    href="{{ route('contact') }}#contact-form"
                    class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold bg-gold-400 hover:bg-gold-300 text-black-pearl-950 transition-colors duration-200"
                >
                    Get a quote
                </a>
            </div>

            {{-- Mobile menu button. 40px square so it is easy to hit with a thumb. --}}
            <button
                @click="navOpen = true"
                class="md:hidden w-10 h-10 -mr-2 flex flex-col items-center justify-center gap-1.5 rounded-lg text-zinc-800 hover:bg-zinc-100 shrink-0 transition-colors duration-200"
                aria-label="Open navigation menu"
                :aria-expanded="navOpen ? 'true' : 'false'"
            >
                <span class="block w-5 h-0.5 rounded-full bg-current"></span>
                <span class="block w-5 h-0.5 rounded-full bg-current"></span>
                <span class="block w-5 h-0.5 rounded-full bg-current"></span>
            </button>
        </div>
    </div>
</header>

{{-- ══════════════════════════════════════
     MOBILE DRAWER, fixed, slides from left
     Uses navOpen from <html> x-data
══════════════════════════════════════ --}}

{{-- Backdrop --}}
<div
    x-show="navOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="navOpen = false"
    class="fixed inset-0 z-195 bg-black/50 backdrop-blur-sm md:hidden"
    style="display: none"
    aria-hidden="true"
></div>

{{-- Drawer --}}
<div
    x-show="navOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    @keydown.escape.window="navOpen = false"
    class="fixed inset-y-0 left-0 z-195 w-72 flex flex-col md:hidden bg-white dark:bg-zinc-950 border-r border-zinc-200 dark:border-zinc-800 shadow-2xl transition-colors duration-300"
    style="display: none"
>
    {{-- Drawer header --}}
    <div
        class="flex items-center justify-between px-5 h-13 shrink-0 border-b border-zinc-100 dark:border-zinc-900 transition-colors duration-300"
    >
        <a href="/" @click="navOpen = false" class="flex items-center shrink-0">
            <img
                src="{{ asset('images/logo-dark.svg') }}"
                alt="{{ config('app.name') }}"
                width="1080"
                height="1081"
                class="h-11 w-auto"
            />
        </a>

        {{-- Close X button --}}
        <button
            @click="navOpen = false"
            class="w-8 h-8 rounded-md border border-zinc-200 dark:border-zinc-800 flex items-center justify-center text-zinc-500 dark:text-zinc-400 hover:bg-zinc-50 dark:hover:bg-zinc-900 transition-all duration-200"
            aria-label="Close menu"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M18 6L6 18M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Drawer links --}}
    <nav class="flex-1 px-3 py-3 overflow-y-auto" aria-label="Mobile navigation">
        @foreach ($links as $link)
            @if (!empty($link['children']))
                {{-- ═══ ACCORDION ═══ --}}
                <div x-data="{ expanded: {{ $isActive($link) ? 'true' : 'false' }} }" class="mb-1">
                    <div
                        class="flex items-stretch rounded-lg overflow-hidden
                          {{ $isActive($link)
                              ? 'bg-zinc-100 dark:bg-zinc-800'
                              : 'hover:bg-zinc-50 dark:hover:bg-zinc-800/60' }}"
                    >
                        <a
                            href="{{ $link['route'] }}"
                            @click="navOpen = false"
                            class="flex-1 px-4 py-3 text-sm font-semibold transition-all duration-200
                              {{ $isActive($link)
                                  ? 'text-zinc-900 dark:text-white'
                                  : 'text-zinc-600 dark:text-zinc-300' }}"
                        >
                            {{ $link['label'] }}
                        </a>
                        <button
                            @click="expanded = !expanded"
                            :aria-expanded="expanded ? 'true' : 'false'"
                            aria-label="Toggle {{ $link['label'] }} submenu"
                            class="px-4 flex items-center justify-center text-zinc-500 dark:text-zinc-400"
                        >
                            <svg
                                class="w-4 h-4 transition-transform duration-200"
                                :class="expanded ? 'rotate-180' : ''"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.5"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path d="M6 9l6 6 6-6" />
                            </svg>
                        </button>
                    </div>

                    <div
                        x-show="expanded"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-1"
                        style="display: none"
                        class="mt-1 ml-3 pl-3 border-l border-zinc-200 dark:border-zinc-800"
                    >
                        @foreach ($link['children'] as $child)
                            <a
                                href="{{ $child['url'] }}"
                                @click="navOpen = false"
                                class="flex items-center justify-between px-3 py-2.5 rounded-lg mb-0.5
                                  text-sm font-medium transition-all duration-200
                                  {{ request()->is('services/' . $child['slug'])
                                      ? 'bg-black-pearl-50 ring-1 ring-black-pearl-200'
                                      : 'hover:bg-black-pearl-50/70' }}"
                            >
                                {{ $child['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <a
                    href="{{ $link['route'] }}"
                    @click="navOpen = false"
                    class="flex items-center justify-between px-4 py-3 rounded-lg mb-1
                      text-sm font-semibold transition-all duration-200
                      {{ $isActive($link)
                          ? 'text-zinc-900 dark:text-white bg-zinc-100 dark:bg-zinc-800'
                          : 'text-zinc-600 dark:text-zinc-300 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-50 dark:hover:bg-zinc-800/60' }}"
                >
                    {{ $link['label'] }}
                    <svg class="w-3.5 h-3.5 opacity-25" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 18l6-6-6-6" />
                    </svg>
                </a>
            @endif
        @endforeach
    </nav>

    {{-- Drawer footer --}}
    <div
        class="px-5 py-5 space-y-3 border-t border-zinc-100 dark:border-zinc-900 shrink-0 transition-colors duration-300"
    >
        {{-- CTA --}}
        <a
            href="{{ route('contact') }}#contact-form"
            @click="navOpen = false"
            class="flex items-center justify-center w-full py-3 rounded-lg text-sm font-semibold bg-gold-400 hover:bg-gold-300 text-black-pearl-950 transition-colors duration-200"
        >
            Get a quote
        </a>
        <a
            href="tel:+254103184092"
            class="flex items-center justify-center gap-2 w-full py-3 rounded-lg text-sm font-semibold border border-zinc-200 text-zinc-800 hover:bg-zinc-50 transition-colors duration-200"
        >
            <svg class="w-4 h-4 text-gold-800" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
            </svg>
            Call +254 103 184 092
        </a>
    </div>
</div>
