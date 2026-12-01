{{-- FIRST-VISIT PAGE LOADER

     The logo and an iPhone-style spinner on a sheet of frosted glass, shown
     while the site loads on a visitor's first page of a browsing session.
     When the page is ready the glass clears: the blur and the tint fade out
     together, so the website sharpens into view behind the logo rather than
     being uncovered. Moving to other pages afterwards does not show it again.

     How it stays safe:
     - It is hidden by default and only appears when <html> carries
       data-loading, which the small script in the layout's <head> sets
       before the first paint. With JavaScript off, or if that script fails,
       the attribute is never set and the visitor simply sees the page.
     - It never waits longer than MAX_MS, even if an image or font is slow.
     - It stays up for at least MIN_MS so it does not flash by on a fast
       connection.

     The styles are inline on purpose: they must apply before the main
     stylesheet has downloaded, since covering that wait is the whole job. --}}
<style>
    #site-loader {
        display: none;
    }

    html[data-loading] #site-loader {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;

        /* Frosted glass: a light tint with the page blurred behind it. */
        background: rgba(250, 250, 250, 0.72);
        -webkit-backdrop-filter: blur(26px) saturate(160%);
        backdrop-filter: blur(26px) saturate(160%);

        /* The exit animates these two, which is what makes the page come
           into focus instead of being revealed by a moving edge. */
        transition:
            background-color 0.7s cubic-bezier(0.4, 0, 0.2, 1),
            -webkit-backdrop-filter 0.7s cubic-bezier(0.4, 0, 0.2, 1),
            backdrop-filter 0.7s cubic-bezier(0.4, 0, 0.2, 1),
            visibility 0s linear 0.7s;
    }

    /* Browsers that cannot blur what is behind get a near-solid sheet, so
       unfinished page content never shows through sharply. */
    @supports not ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))) {
        html[data-loading] #site-loader {
            background: rgba(250, 250, 250, 0.97);
        }
    }

    /* The page behind must not scroll while it is covered. */
    html[data-loading="on"] body {
        overflow: hidden;
    }

    /* Exit: the glass clears. */
    html[data-loading="off"] #site-loader {
        background: rgba(250, 250, 250, 0);
        -webkit-backdrop-filter: blur(0) saturate(100%);
        backdrop-filter: blur(0) saturate(100%);
        visibility: hidden;
        pointer-events: none;
    }

    #site-loader .sl-inner {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1.6rem;
        opacity: 0;
        transform: scale(0.94);
        animation: sl-in 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.05s forwards;
    }

    /* On the way out the logo eases forward and dissolves, a beat ahead of
       the glass, so it seems to melt into the page. */
    html[data-loading="off"] #site-loader .sl-inner {
        animation: sl-out 0.45s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    #site-loader .sl-logo {
        width: 6rem;
        height: 6rem;
    }

    /* ── iPhone-style spinner ──
       Twelve short rounded bars arranged like clock marks. Each one fades
       from dark to light on the same loop, started a twelfth of a turn after
       the one before it, which reads as a single bright bar going round. */
    #site-loader .sl-spinner {
        position: relative;
        width: 1.75rem;
        height: 1.75rem;
    }

    #site-loader .sl-spinner i {
        position: absolute;
        left: 50%;
        top: 0;
        width: 0.16rem;
        height: 0.5rem;
        margin-left: -0.08rem;
        border-radius: 0.1rem;
        background: #0a1628;
        opacity: 0.14;
        transform-origin: 50% 0.875rem; /* the centre of the spinner */
        transform: rotate(calc(var(--n) * 30deg));
        animation: sl-spoke 1s linear infinite;
        animation-delay: calc(var(--n) * (1s / 12) - 1s);
    }

    @keyframes sl-spoke {
        0% {
            opacity: 0.9;
        }
        100% {
            opacity: 0.14;
        }
    }

    @keyframes sl-in {
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes sl-out {
        from {
            opacity: 1;
            transform: scale(1);
        }
        to {
            opacity: 0;
            transform: scale(1.06);
        }
    }

    /* Visitors who ask for less motion: no scaling and no spinning bars. */
    @media (prefers-reduced-motion: reduce) {
        #site-loader .sl-inner,
        html[data-loading="off"] #site-loader .sl-inner {
            animation: none;
            opacity: 1;
            transform: none;
            transition: opacity 0.3s ease;
        }

        html[data-loading="off"] #site-loader .sl-inner {
            opacity: 0;
        }

        #site-loader .sl-spinner i {
            animation: none;
            opacity: 0.45;
        }
    }
</style>

<div id="site-loader" role="status" aria-live="polite" aria-label="Loading {{ config('app.name') }}">
    <div class="sl-inner">
        <img class="sl-logo" src="{{ asset('images/logo-dark.svg') }}" alt="" width="96" height="96" />
        <div class="sl-spinner" aria-hidden="true">
            @for ($n = 0; $n < 12; $n++)
                <i style="--n: {{ $n }}"></i>
            @endfor
        </div>
    </div>
</div>

<script>
    (function () {
        var root = document.documentElement;
        if (root.getAttribute("data-loading") !== "on") return;

        var MIN_MS = 900; // long enough for the entrance to be seen
        var MAX_MS = 4000; // never hold the visitor longer than this
        var EXIT_MS = 750; // matches the glass-clearing transition above

        var started = Date.now();
        var done = false;

        function clear() {
            if (done) return;
            done = true;

            var wait = Math.max(0, MIN_MS - (Date.now() - started));
            setTimeout(function () {
                root.setAttribute("data-loading", "off");
                // Once it has cleared, drop it entirely so it can never sit
                // invisibly on top of the page.
                setTimeout(function () {
                    root.removeAttribute("data-loading");
                    var el = document.getElementById("site-loader");
                    if (el && el.parentNode) el.parentNode.removeChild(el);
                }, EXIT_MS);
            }, wait);
        }

        if (document.readyState === "complete") {
            clear();
        } else {
            window.addEventListener("load", clear);
        }

        setTimeout(clear, MAX_MS);

        // Coming back with the browser's Back button restores the page from
        // memory; make sure the loader is not restored along with it.
        window.addEventListener("pageshow", function (e) {
            if (e.persisted) clear();
        });
    })();
</script>
