<?php

return [
    'production' => false,
    'baseUrl' => '',
    'siteName' => 'hamoda.dev',

    // Contact links. Empty values fall back to the #contact section.
    'contact' => [
        'email' => 'contact@hamoda.dev',
        'whatsapp' => '+249126944363', // international format; spaces, dashes and + are stripped
        'linkedin' => 'https://www.linkedin.com/in/hamoda-dev',
        'cv' => '/assets/cv/mohammed-hamoda-cv.pdf', // URL or path to your CV PDF
    ],

    // Page copy, one file per language.
    'i18n' => [
        'en' => require __DIR__ . '/content/en.php',
        'ar' => require __DIR__ . '/content/ar.php',
    ],

    'collections' => [],
];
