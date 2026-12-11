@php
    $t = $page->i18n[$page->lang];
    $rtl = $page->lang === 'ar';

    // Which page this is: home (default), projects (the list) or project (one project's details).
    $view = $page->view ?: 'home';
    $path = ['home' => '', 'projects' => 'work/', 'project' => 'work/' . $page->slug . '/'][$view];
    $enUrl = $page->baseUrl . '/' . $path;
    $arUrl = $page->baseUrl . '/ar/' . $path;
    $home = $page->baseUrl . ($rtl ? '/ar/' : '/');

    $title = $t->meta->title;
    $description = $t->meta->description;
    $ogImage = '/assets/images/hamoda.webp';
    if ($view === 'projects') {
        $title = $t->projects . ' | ' . $t->name;
        $description = $t->projectsDescription;
    }
    if ($view === 'project') {
        $work = $t->work->firstWhere('slug', $page->slug);
        $project = $page->projects[$page->slug];
        $title = $work->name . ' | ' . $t->name;
        $description = $work->desc;
        $ogImage = $project->images->first();
    }

    $contact = $page->contact;
    $mail = $contact->email ? 'mailto:' . $contact->email : '#contact';
    $whatsappNumber = preg_replace('/\D+/', '', (string) $contact->whatsapp);
    $whatsapp = $whatsappNumber ? 'https://wa.me/' . $whatsappNumber : '#contact';
    $linkedin = $contact->linkedin ?: '#contact';
    $cv = $contact->cv ?: '#contact';
@endphp
<!DOCTYPE html>
<html lang="{{ $page->lang }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}" class="pal-{{ $page->palette }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $rtl ? $arUrl : $enUrl }}">
    <link rel="alternate" hreflang="en" href="{{ $enUrl }}">
    <link rel="alternate" hreflang="ar" href="{{ $arUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $enUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ $page->baseUrl }}{{ $ogImage }}">
    <meta property="og:locale" content="{{ $rtl ? 'ar_SA' : 'en_US' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Readex+Pro:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans+Arabic:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">
    <script>document.documentElement.classList.add('js')</script>
    @viteRefresh()
    <link rel="stylesheet" href="{{ vite('source/_assets/css/main.css') }}">
    <script type="module" src="{{ vite('source/_assets/js/main.js') }}"></script>
</head>
<body class="site grid{{ $page->hero ? ' hero-' . $page->hero : '' }}">
    @include('_partials.header')

    <main id="top">
        @include('_partials.pages.' . $view)
        @include('_partials.contact')
    </main>

    @include('_partials.footer')
</body>
</html>
