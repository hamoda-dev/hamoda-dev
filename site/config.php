<?php

return [
    'production' => false,
    'baseUrl' => '',
    'siteName' => 'hamoda.dev',

    // Contact links. Empty values fall back to the #contact section.
    'contact' => [
        'email' => '',          // e.g. you@example.com
        'whatsapp' => '',       // international number, digits only, e.g. 9665XXXXXXXX
        'linkedin' => 'https://www.linkedin.com/in/hamoda-dev',
        'cv' => '',             // URL or path to your CV PDF
    ],

    // Page copy, one file per language.
    'i18n' => [
        'en' => require __DIR__ . '/content/en.php',
        'ar' => require __DIR__ . '/content/ar.php',
    ],

    'collections' => [],
];
