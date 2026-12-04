<?php

return [
    'meta' => [
        'title' => 'Hamoda — Senior Backend Developer (Laravel & PHP)',
        'description' => 'Senior backend developer working with Laravel and PHP. I build APIs, admin panels and SaaS platforms for the Saudi and Gulf market, Arabic-first.',
    ],

    'nav' => [
        ['label' => 'Home', 'href' => '#top'],
        ['label' => 'Projects', 'href' => '#work'],
        ['label' => 'About', 'href' => '#about'],
        ['label' => 'Experience', 'href' => '#experience'],
        ['label' => 'Toolkit', 'href' => '#stack'],
        ['label' => 'Contact', 'href' => '#contact'],
    ],
    'toggle' => 'عربي',
    'toggleAria' => 'التبديل إلى العربية',
    'menuOpen' => 'Open menu',
    'menuClose' => 'Close menu',
    'hire' => 'Hire me',

    'hi' => "Hi, I'm",
    'name' => 'Hamoda',
    // <span class="wave"> marks the underlined highlights.
    'lead' => 'Senior backend developer working with <span class="wave">Laravel and PHP</span>. I build <span class="wave">APIs, admin panels and SaaS platforms</span> for the Saudi and Gulf market, with Arabic and right-to-left as the starting point.',
    'cta1' => 'Email me',
    'cta2' => 'Download CV',
    'photoAlt' => 'Mohammed Hamoda',

    'workTitle' => "Platforms I've shipped.",
    'shot' => 'Screenshot',
    'visit' => 'Details',
    // size: bento column span (b4–b12). phone: show the phone mockup. url/image: optional.
    'work' => [
        ['num' => '_01.', 'name' => 'Adeed', 'alt' => 'عديد', 'size' => 'b7', 'phone' => true, 'url' => null, 'image' => null,
            'desc' => 'Two-sided marketplace connecting clients with engineering offices.',
            'tags' => ['Marketplace', 'Laravel']],
        ['num' => '_02.', 'name' => 'Industrial Marketplace', 'alt' => 'السوق الصناعي', 'size' => 'b5', 'phone' => false, 'url' => null, 'image' => null,
            'desc' => 'B2B request-for-quotation platform for industrial supply in Saudi Arabia.',
            'tags' => ['B2B', 'RFQ']],
        ['num' => '_03.', 'name' => 'Rawyah', 'alt' => 'راوية', 'size' => 'b4', 'phone' => false, 'url' => null, 'image' => null,
            'desc' => 'E-learning platform with course progress, promo codes, referrals and creator statistics.',
            'tags' => ['E-learning', 'SaaS']],
        ['num' => '_04.', 'name' => 'huzmh.sa', 'alt' => '', 'size' => 'b4', 'phone' => false, 'url' => null, 'image' => null,
            'desc' => 'One Laravel REST API behind a Vue web app, a mobile app and an activities sub-app, with shared sign-in.',
            'tags' => ['REST API', 'Vue 3']],
        ['num' => '_05.', 'name' => 'Multi-tenant commerce', 'alt' => '', 'size' => 'b4', 'phone' => false, 'url' => null, 'image' => null,
            'desc' => 'Store-builder SaaS where each merchant runs their own storefront on a shared core.',
            'tags' => ['Multi-tenant', 'E-commerce']],
        ['num' => '_06.', 'name' => 'WhatsApp Business', 'alt' => '', 'size' => 'b12', 'phone' => true, 'url' => null, 'image' => null,
            'desc' => 'Customer-messaging management for businesses, built on the WhatsApp Cloud API.',
            'tags' => ['Cloud API', 'Integrations']],
    ],

    'aboutTitle' => 'Who I am.',
    'aboutBioTitle' => 'Backend first. Product always.',
    'about' => [
        "I've been building with PHP since 2018, first as a freelancer integrating payment and shipping providers, and since 2022 as a backend developer at Morph, where I now work as senior backend developer.",
        "My work covers the whole backend: data models, APIs, Filament admin panels, queues and real-time features, automated tests, and deployment on servers I run myself. I've also led a remote team of 5+ developers and reviewed interns' pull requests.",
    ],
    'pills' => ['B.Sc. Information Technology', '7+ years with PHP & Laravel', 'Led 5+ remote developers', 'Search: 4.5 s → 300 ms'],
    'quote' => "Arabic-first isn't a feature. It's where every interface starts.",

    'expLabel' => 'Experience',
    'expTitle' => "Where I've worked.",
    'nowTag' => 'Current',
    'exp' => [
        ['when' => 'Nov 2025 — Apr 2026', 'role' => 'Senior Backend Developer', 'org' => 'Secret of Art · Riyadh, remote', 'current' => false,
            'desc' => 'Led the system\'s architecture, backend standards and deployment end to end. Cut search-suggestion response time from 4,500 ms to 300 ms and built a central auth service shared by several apps.'],
        ['when' => 'Aug 2024 — Present', 'role' => 'Senior Backend Developer', 'org' => 'Morph · morph.sa', 'current' => true,
            'desc' => "Backend for Morph's web platforms, SaaS systems and mobile apps, working remotely."],
        ['when' => 'Aug 2022 — Aug 2024', 'role' => 'Back End Developer', 'org' => 'Morph · morph.sa', 'current' => false,
            'desc' => "Built a reusable internal package, designed a scalable database, added automated tests and upgraded a Laravel project two major versions. Led 5+ remote developers and reviewed interns' pull requests."],
        ['when' => 'Jan 2022 — May 2022', 'role' => 'Full-stack Developer', 'org' => 'Quriyat Club · freelance', 'current' => false,
            'desc' => 'Requirements analysis, responsive UI, database design and server administration.'],
        ['when' => 'Apr 2019 — Aug 2019', 'role' => 'Laravel Developer', 'org' => 'DevGrafix · part-time', 'current' => false,
            'desc' => 'Optimised database queries and integrated payment and shipping providers.'],
        ['when' => 'Dec 2018 — Aug 2022', 'role' => 'Full Stack Developer', 'org' => 'Freelance', 'current' => false,
            'desc' => 'Client systems with faster database queries and third-party payment and shipping integrations.'],
    ],

    'stackLabel' => 'My toolkit',
    'stackTitle' => 'Tools I reach for.',
    'stack' => [
        ['group' => 'Backend', 'items' => ['PHP', 'Laravel', 'Filament', 'Livewire', 'Horizon', 'Reverb', 'REST APIs']],
        ['group' => 'Frontend', 'items' => ['Vue 3', 'Inertia.js', 'Tailwind CSS', 'shadcn-vue']],
        ['group' => 'Infrastructure', 'items' => ['Ubuntu', 'nginx', 'PHP-FPM', 'Alibaba Cloud', 'Laravel Forge', 'GitHub Actions', 'Cloudflare']],
        ['group' => 'Integrations', 'items' => ['Firebase Cloud Messaging', 'WhatsApp Cloud API', 'Resend', 'Payment gateways']],
    ],

    'contactTitle' => "Let's build your platform.",
    'contactSub' => 'Got a product in mind, or a backend that needs untangling? My inbox is open and I reply in Arabic or English.',
    'c1' => 'Email me',
    'c2' => 'WhatsApp',
    'c3' => 'LinkedIn',

    'footer' => '© 2026 Hamoda Dev · hamoda.dev',
];
