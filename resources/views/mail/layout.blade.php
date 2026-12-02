<!doctype html>
<html lang="en-GB">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<title>{{ $title ?? config('app.name') }}</title>
</head>
<body style="margin:0;padding:0;background:#F1F5EF;font-family:Arial,Helvetica,sans-serif;color:#1B2B27;-webkit-text-size-adjust:100%;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;">{{ $preheader ?? '' }}</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F1F5EF;">
<tr><td align="center" style="padding:28px 12px;">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #DDE3DE;">
<tr><td align="center" style="padding:26px 24px 20px;background:#ffffff;">
<a href="{{ config('app.url') }}" style="text-decoration:none;"><img src="{{ rtrim(config('app.url'), '/') }}/images/sail-through-logo.png" width="190" alt="Sail Through Driving School" style="display:block;border:0;width:190px;max-width:60%;height:auto;"></a>
</td></tr>
<tr><td style="background:#016356;padding:22px 32px;">
<h1 style="margin:0;font-family:Arial,Helvetica,sans-serif;font-size:22px;line-height:1.3;font-weight:700;color:#ffffff;">{{ $heading }}</h1>
</td></tr>
<tr><td style="padding:28px 32px 30px;font-size:16px;line-height:1.6;color:#33423E;">
@yield('content')
</td></tr>
<tr><td style="background:#0B3B34;padding:22px 32px;font-size:14px;line-height:1.6;color:#D5E5E0;">
<strong style="color:#ffffff;">Sail Through Driving School</strong><br>
Lymington, Hampshire<br>
<a href="{{ config('sailthrough.phone_href') }}" style="color:#FFD05A;text-decoration:none;">{{ config('sailthrough.phone') }}</a> &nbsp;·&nbsp;
<a href="mailto:{{ config('sailthrough.enquiry_to') }}" style="color:#FFD05A;text-decoration:none;">{{ config('sailthrough.enquiry_to') }}</a><br>
<a href="{{ config('app.url') }}" style="color:#D5E5E0;">{{ preg_replace('#^https?://#', '', rtrim(config('app.url'), '/')) }}</a>
</td></tr>
</table>
@hasSection('footnote')
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;"><tr><td style="padding:14px 32px 0;font-size:12px;line-height:1.5;color:#6B7772;text-align:center;">@yield('footnote')</td></tr></table>
@endif
</td></tr>
</table>
</body>
</html>
