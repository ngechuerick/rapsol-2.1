<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>New newsletter sign-up | {{ config('app.name') }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f4f4f5;
            color: #18181b;
        }
        .wrap {
            max-width: 580px;
            margin: 32px auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e4e4e7;
        }
        .header {
            background: #0a1628;
            padding: 28px 32px;
        }
        .logo-text {
            color: #fff;
            font-weight: 700;
            font-size: 16px;
        }
        .badge {
            display: inline-block;
            margin-top: 16px;
            padding: 4px 10px;
            border-radius: 6px;
            background: rgba(254, 192, 15, 0.15);
            border: 1px solid rgba(254, 192, 15, 0.4);
            color: #fec00f;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        .body {
            padding: 32px;
        }
        .title {
            font-size: 20px;
            font-weight: 700;
            color: #09090b;
            margin-bottom: 6px;
        }
        .subtitle {
            font-size: 13px;
            color: #71717a;
            margin-bottom: 28px;
        }
        .field {
            margin-bottom: 20px;
        }
        .field-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #a1a1aa;
            margin-bottom: 5px;
        }
        .field-value {
            font-size: 14px;
            color: #18181b;
            font-weight: 500;
            word-break: break-all;
        }
        .field-value a {
            color: #174c8d;
            text-decoration: none;
        }
        .footer {
            padding: 20px 32px;
            background: #fafafa;
            border-top: 1px solid #f4f4f5;
        }
        .footer p {
            font-size: 11px;
            color: #a1a1aa;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="header">
            <div class="logo-text">{{ config('app.name') }}</div>
            <div class="badge">Newsletter</div>
        </div>

        <div class="body">
            <div class="title">Someone signed up for updates</div>
            <div class="subtitle">Add this address to your mailing list.</div>

            <div class="field">
                <div class="field-label">Email Address</div>
                <div class="field-value"><a href="mailto:{{ $email }}">{{ $email }}</a></div>
            </div>

            @if ($sourcePage !== '')
                <div class="field">
                    <div class="field-label">Signed up from</div>
                    <div class="field-value">{{ $sourcePage }}</div>
                </div>
            @endif
        </div>

        <div class="footer">
            <p>This email was sent from the newsletter form at {{ request()->getHost() }}.<br />
            Received: {{ now('Africa/Nairobi')->format('D, d M Y \a\t H:i') }} EAT</p>
        </div>
    </div>
</body>
</html>
