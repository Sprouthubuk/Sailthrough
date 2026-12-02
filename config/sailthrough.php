<?php

return [
    // Where website enquiries are emailed.
    // Shown in the footer of emails the site sends.
    'phone' => '07725 611 476',
    'phone_href' => 'tel:+447725611476',
    'whatsapp' => 'https://wa.me/447725611476',

    'enquiry_to' => env('ENQUIRY_TO', 'info@sailthroughdriving.com'),

    // Areas offered in the enquiry form. Keep in step with frontend/src/data/site.ts.
    'areas' => [
        'Lymington', 'New Milton', 'Bashley', 'Brockenhurst', 'Sway', 'Bransgore',
        'Southampton', 'Totton', 'Romsey', 'Highcliffe', 'Christchurch', 'Bournemouth',
        'Other',
    ],
];
