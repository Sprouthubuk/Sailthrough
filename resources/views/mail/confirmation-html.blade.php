@extends('mail.layout', ['title' => 'Thanks for your enquiry', 'heading' => 'Thanks, '.\Illuminate\Support\Str::before($enquiry->name, ' ').'. We\'ve got your enquiry.', 'preheader' => 'We\'ll be in touch shortly to arrange your first lesson.'])

@section('content')
<p style="margin:0 0 16px;">Thank you for getting in touch with Sail Through Driving School.</p>
<p style="margin:0 0 16px;">Your enquiry has reached us and we'll get back to you as soon as we can to arrange your first lesson. Lessons are often in progress during the day, so replies may come in the evening.</p>
<p style="margin:0 0 8px;font-weight:700;color:#0B3B34;">What you sent us</p>
<div style="background:#F1F5EF;border-left:4px solid #016356;border-radius:8px;padding:14px 16px;font-size:15px;line-height:1.6;word-break:break-word;">
<strong>Area:</strong> {{ $enquiry->areaLabel() }}<br>
@if ($enquiry->phone)<strong>Phone:</strong> {{ $enquiry->phone }}<br>@endif
@if ($enquiry->message)<strong>Message:</strong><br><span style="white-space:pre-line;">{{ $enquiry->message }}</span>@endif
</div>
<p style="margin:22px 0 14px;">Need to reach us sooner?</p>
<table role="presentation" cellpadding="0" cellspacing="0"><tr>
<td style="background:#C6271E;border-radius:10px;"><a href="{{ config('sailthrough.phone_href') }}" style="display:inline-block;padding:13px 22px;font-size:16px;font-weight:700;color:#ffffff;text-decoration:none;white-space:nowrap;">Call {{ config('sailthrough.phone') }}</a></td>
<td style="width:12px;"></td>
<td style="border:2px solid #016356;border-radius:10px;"><a href="{{ config('sailthrough.whatsapp') }}" style="display:inline-block;padding:11px 20px;font-size:16px;font-weight:700;color:#016356;text-decoration:none;">WhatsApp</a></td>
</tr></table>
<p style="margin:24px 0 0;">Mike<br><span style="color:#4D5B57;">Sail Through Driving School</span></p>
@endsection

@section('footnote')
You're receiving this because this email address was entered in the enquiry form at {{ preg_replace('#^https?://#', '', rtrim(config('app.url'), '/')) }}. If that wasn't you, you can ignore this email.
@endsection
