<?php

return [
    // Where website enquiries are emailed.
    'enquiry_to' => env('ENQUIRY_TO', 'info@sailthroughdriving.com'),

    // Areas offered in the enquiry form. Keep in step with frontend/src/data/site.ts.
    'areas' => [
        'Lymington', 'New Milton', 'Bashley', 'Brockenhurst', 'Sway', 'Bransgore',
        'Southampton', 'Totton', 'Romsey', 'Highcliffe', 'Christchurch', 'Bournemouth',
        'Other',
    ],
];
