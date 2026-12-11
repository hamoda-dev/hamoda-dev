<?php

// Page copy, one file per language.
$i18n = [
    'en' => require __DIR__.'/content/en.php',
    'ar' => require __DIR__.'/content/ar.php',
];

// Project details, one file per project (both languages), keyed by slug.
$projects = [];
foreach (glob(__DIR__.'/content/projects/*.php') as $file) {
    $projects[basename($file, '.php')] = require $file;
}

// One details page per entry in the language's "work" list.
$projectPages = fn (string $lang, string $palette): array => array_map(fn (array $work): array => [
    'filename' => $work['slug'],
    'slug' => $work['slug'],
    'lang' => $lang,
    'palette' => $palette,
    'view' => 'project',
], $i18n[$lang]['work']);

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

    'i18n' => $i18n,
    'projects' => $projects,

    'collections' => [
        'work_en' => ['extends' => '_layouts.main', 'path' => 'work/{slug}', 'items' => $projectPages('en', 'saudi-green')],
        'work_ar' => ['extends' => '_layouts.main', 'path' => 'ar/work/{slug}', 'items' => $projectPages('ar', 'portrait')],
    ],

    // Width and height of an image in source/, e.g. $page->imageSize('/assets/images/hamoda.webp').
    'imageSize' => fn ($page, string $path): array => array_slice(getimagesize(__DIR__.'/source'.$path), 0, 2),
];
