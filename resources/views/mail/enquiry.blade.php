New enquiry from the Sail Through website

Name:    {!! $enquiry->name !!}
Email:   {!! $enquiry->email !!}
Phone:   {!! $enquiry->phone ?: 'Not given' !!}
Area:    {!! $enquiry->areaLabel() !!}
Sent:    {{ $enquiry->created_at->timezone('Europe/London')->format('D j M Y, g:ia') }}
@if ($enquiry->source)
Page:    {!! $enquiry->source !!}
@endif

Message:
{!! $enquiry->message ?: 'No message.' !!}

Reply to this email to answer {!! $enquiry->name !!} directly.
