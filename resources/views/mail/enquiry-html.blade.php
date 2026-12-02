@extends('mail.layout', ['title' => 'New website enquiry', 'heading' => 'New enquiry from '.$enquiry->name, 'preheader' => $enquiry->areaLabel().' · '.($enquiry->phone ?: $enquiry->email)])

@section('content')
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:16px;line-height:1.5;color:#33423E;">
@foreach ([
    'Name' => e($enquiry->name),
    'Email' => '<a href="mailto:'.e($enquiry->email).'" style="color:#016356;">'.e($enquiry->email).'</a>',
    'Phone' => $enquiry->phone ? '<a href="tel:'.e(preg_replace('/[^0-9+]/', '', $enquiry->phone)).'" style="color:#016356;">'.e($enquiry->phone).'</a>' : 'Not given',
    'Area' => e($enquiry->areaLabel()),
    'Sent' => e($enquiry->created_at->timezone('Europe/London')->format('D j M Y, g:ia')),
    'Page' => $enquiry->source ? e($enquiry->source) : null,
] as $label => $value)
@continue($value === null)
<tr>
<td style="padding:9px 12px 9px 0;border-bottom:1px solid #E4E8E3;width:90px;font-weight:700;color:#0B3B34;vertical-align:top;">{{ $label }}</td>
<td style="padding:9px 0;border-bottom:1px solid #E4E8E3;vertical-align:top;word-break:break-word;">{!! $value !!}</td>
</tr>
@endforeach
</table>
<p style="margin:24px 0 8px;font-weight:700;color:#0B3B34;">Message</p>
<div style="background:#F1F5EF;border-left:4px solid #016356;border-radius:8px;padding:14px 16px;white-space:pre-line;word-break:break-word;">{{ $enquiry->message ?: 'No message.' }}</div>
<table role="presentation" cellpadding="0" cellspacing="0" style="margin-top:26px;"><tr>
<td style="background:#C6271E;border-radius:10px;"><a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Your driving lesson enquiry') }}" style="display:inline-block;padding:13px 22px;font-size:16px;font-weight:700;color:#ffffff;text-decoration:none;white-space:nowrap;">Reply to {{ \Illuminate\Support\Str::before($enquiry->name, ' ') }}</a></td>
</tr></table>
@endsection

@section('footnote')
Sent from the enquiry form on your website. Replying to this email goes straight to {{ $enquiry->name }}.
@endsection
