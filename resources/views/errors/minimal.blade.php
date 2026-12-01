{{-- Shared page for every error except 404 (403, 419, 429, 500, 503 …).

     Deliberately standalone: no layout, no Vite bundle, no session. A 500 or
     a 503 can mean the app itself is unwell, so this page must be able to
     render when nothing else can. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex" />
    <title>@yield('title') | Rapsoltech Intergrated Solutions</title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico" />
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
            font-family: "Nunito Sans", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            background: #fafafa;
            color: #18181b;
            text-align: center;
        }
        main {
            max-width: 32rem;
        }
        img {
            height: 4rem;
            width: auto;
            margin-bottom: 2rem;
        }
        .code {
            font-size: 0.8125rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #174c8d;
            margin-bottom: 0.75rem;
        }
        h1 {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #0a1628;
            margin-bottom: 1rem;
        }
        p {
            font-size: 1rem;
            line-height: 1.65;
            color: #71717a;
            margin-bottom: 2rem;
        }
        .actions a {
            display: inline-block;
            margin: 0.25rem;
            padding: 0.8rem 1.5rem;
            border-radius: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
        }
        .primary {
            background: #0a1628;
            color: #fff;
        }
        .secondary {
            border: 1px solid #e4e4e7;
            color: #3f3f46;
            background: #fff;
        }
    </style>
</head>
<body>
    <main>
        <img src="/images/logo-dark.svg" alt="Rapsoltech Intergrated Solutions" width="64" height="64" />
        <div class="code">Error @yield('code')</div>
        <h1>@yield('message')</h1>
        <p>@yield('detail', 'Something went wrong on our side. Please try again in a moment, or get in touch if it keeps happening.')</p>
        <div class="actions">
            <a class="primary" href="/">Back to home</a>
            <a class="secondary" href="/contact">Contact us</a>
        </div>
    </main>
</body>
</html>
