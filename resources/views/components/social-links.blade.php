{{-- Social icons, used in the footer and on the contact page.

     The addresses live in config/site.php. An icon is only drawn when its
     address is filled in, and the whole block (heading included) disappears
     when none are.

     tone="dark"   for dark backgrounds (footer)
     tone="light"  for light backgrounds (contact page): brand colours
     heading="..." optional small heading above the icons --}}
@props (['tone' => 'dark', 'heading' => null])

@php
    $icons = [
        'twitter' => [
            'label' => 'X (Twitter)',
            'brand' => 'border-black/20 text-black hover:bg-black hover:border-black hover:text-white',
            'path'  => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
        ],
        'facebook' => [
            'label' => 'Facebook',
            'brand' => 'border-[#1877F2]/35 text-[#1877F2] hover:bg-[#1877F2] hover:border-[#1877F2] hover:text-white',
            'path'  => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
        ],
        'linkedin' => [
            'label' => 'LinkedIn',
            'brand' => 'border-[#0A66C2]/35 text-[#0A66C2] hover:bg-[#0A66C2] hover:border-[#0A66C2] hover:text-white',
            'path'  => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
        ],
    ];

    $links = collect($icons)
        ->map(fn (array $icon, string $key) => $icon + ['url' => trim((string) config("site.socials.$key"))])
        ->filter(fn (array $icon) => $icon['url'] !== '');

    /* On light backgrounds each icon wears its own brand colour. The footer
       (tone="dark") keeps one quiet style for all three. */
    $footerClass = 'border-white/10 text-zinc-500 hover:text-white hover:border-white/25 hover:bg-white/5';
@endphp

@if ($links->isNotEmpty())
    <div {{ $attributes }}>
        @if ($heading)
            <div
                class="text-sm font-semibold uppercase tracking-[0.15em] mb-3 {{ $tone === 'light' ? 'text-shark-500' : 'text-zinc-600' }}"
            >
                {{ $heading }}
            </div>
        @endif
        <ul class="flex items-center gap-2.5">
            @foreach ($links as $link)
                <li>
                    <a
                        href="{{ $link['url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="{{ config('app.name') }} on {{ $link['label'] }}"
                        class="w-9 h-9 rounded-lg border flex items-center justify-center transition-all duration-200 {{ $tone === 'light' ? 'bg-white ' . $link['brand'] : $footerClass }}"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="{{ $link['path'] }}" />
                        </svg>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif
