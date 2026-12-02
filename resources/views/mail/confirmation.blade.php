Thanks, {!! \Illuminate\Support\Str::before($enquiry->name, ' ') !!}. We've got your enquiry.

Thank you for getting in touch with Sail Through Driving School.

Your enquiry has reached us and we'll get back to you as soon as we can to arrange your first lesson. Lessons are often in progress during the day, so replies may come in the evening.

What you sent us
Area: {!! $enquiry->areaLabel() !!}
@if ($enquiry->phone)
Phone: {!! $enquiry->phone !!}
@endif
@if ($enquiry->message)
Message:
{!! $enquiry->message !!}
@endif

Need to reach us sooner?
Call {{ config('sailthrough.phone') }}
WhatsApp {{ config('sailthrough.whatsapp') }}

Mike
Sail Through Driving School
{{ config('app.url') }}

You're receiving this because this email address was entered in the enquiry form on our website. If that wasn't you, you can ignore this email.
