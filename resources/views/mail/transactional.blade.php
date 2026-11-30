<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>{{ $title }}</title>
    <style>
        @media (prefers-color-scheme: dark) {
            .canvas { background: #141414 !important; }
            .email-card { background: #202020 !important; border-color: #414141 !important; color: #ffffff !important; }
            .body-copy { color: #eeeeee !important; }
            .detail-panel { background: #292929 !important; color: #ffffff !important; }
            .email-footer { color: #cccccc !important; }
        }
    </style>
</head>
<body class="canvas" style="margin:0;background:#f2f2f2;font-family:Arial,sans-serif;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" class="canvas" style="background:#f2f2f2;">
    <tr>
        <td align="center" style="padding:24px 12px;">
            <!--[if mso]><table role="presentation" width="600"><tr><td><![endif]-->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" class="email-card" style="width:100%;max-width:600px;background:#ffffff;color:#141414;border:1px solid #dddddd;border-radius:16px;">
                <tr><td style="padding:20px 24px;background:#141414;color:#ffffff;border-bottom:4px solid #FFB5C5;border-radius:15px 15px 0 0;font-size:20px;font-weight:bold;overflow-wrap:anywhere;">{{ $brand }}</td></tr>
                <tr>
                    <td style="padding:24px;overflow-wrap:anywhere;">
                        <h1 style="margin:0 0 16px;font-size:24px;line-height:1.25;">{{ $title }}</h1>
                        <p class="body-copy" style="margin:0 0 20px;color:#292929;font-size:16px;line-height:1.55;">{{ $intro }}</p>
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" class="detail-panel" style="background:#f4f4f4;color:#141414;border-radius:10px;">
                            <tr><td style="padding:14px 16px;font-size:14px;line-height:1.6;">
                                <strong>Reference</strong> {{ $reference }}
                                @foreach ($details as $label => $value)
                                    <br><strong>{{ $label }}</strong> {{ $value }}
                                @endforeach
                            </td></tr>
                        </table>
                        @if ($url)
                            <p style="margin:22px 0 0;"><a href="{{ $url }}" style="display:inline-block;background:#FFB5C5;color:#141414;border-radius:9px;padding:12px 16px;font-size:15px;font-weight:bold;text-decoration:none;">{{ $linkLabel }}</a></p>
                        @endif
                    </td>
                </tr>
                <tr><td class="email-footer" style="padding:0 24px 22px;color:#555555;font-size:13px;line-height:1.5;overflow-wrap:anywhere;">{{ $tagline }}</td></tr>
            </table>
            <!--[if mso]></td></tr></table><![endif]-->
        </td>
    </tr>
</table>
</body>
</html>
