@php
    $t = $page->i18n[$page->lang];
    $rtl = $page->lang === 'ar';
    $other = $rtl ? '/' : '/ar/';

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
    <title>{{ $t->meta->title }}</title>
    <meta name="description" content="{{ $t->meta->description }}">
    <link rel="canonical" href="{{ $page->baseUrl }}{{ $rtl ? '/ar/' : '/' }}">
    <link rel="alternate" hreflang="en" href="{{ $page->baseUrl }}/">
    <link rel="alternate" hreflang="ar" href="{{ $page->baseUrl }}/ar/">
    <link rel="alternate" hreflang="x-default" href="{{ $page->baseUrl }}/">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $t->meta->title }}">
    <meta property="og:description" content="{{ $t->meta->description }}">
    <meta property="og:image" content="{{ $page->baseUrl }}/assets/images/hamoda.webp">
    <meta property="og:locale" content="{{ $rtl ? 'ar_SA' : 'en_US' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Readex+Pro:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans+Arabic:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">
    <script>document.documentElement.classList.add('js')</script>
    @viteRefresh()
    <link rel="stylesheet" href="{{ vite('source/_assets/css/main.css') }}">
    <script type="module" src="{{ vite('source/_assets/js/main.js') }}"></script>
</head>
<body class="site grid hero-{{ $page->hero }}">
    @include('_partials.header')

    <main id="top">
        @include('_partials.hero')
        @include('_partials.work')
        @include('_partials.about')
        @include('_partials.experience')
        @include('_partials.toolkit')
        @include('_partials.contact')
    </main>

    @include('_partials.footer')
</body>
</html>
