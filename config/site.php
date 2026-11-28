<?php

return [
    'name' => 'Enigmatic Solutions',
    'tagline' => 'Web Application Development & System Integration',
    'domain' => env('SITE_DOMAIN', 'enigmaticsolutions.online'),
    'email' => env('CONTACT_EMAIL', 'admin@enigmaticsolutions.online'),
    'phone' => '+60 13-262 1525',
    'whatsapp' => '60132621525',
    'location' => 'Selangor, Malaysia',
    // Year we started maintaining enterprise systems; the "years" stat and FAQ count from this.
    'since' => 2023,
    'ssm' => '202603238746 (IP0632111-X)',

    // Digital business card at /card. Phone, e-mail and address fall back to the company details above.
    'card' => [
        'name' => env('CARD_NAME', 'Muhammad Hafiz'),
        'title' => env('CARD_TITLE', 'Founder & Lead Developer'),
        'linkedin' => env('CARD_LINKEDIN', 'https://www.linkedin.com/in/muhammad-h-469012129/'),
        'github' => env('CARD_GITHUB'),
    ],
];
