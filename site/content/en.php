<?php

return [
    'meta' => [
        'title' => 'Hamoda | Senior Backend Developer',
        'description' => 'Senior backend developer building software since 2018. I design and build scalable web applications and fast, well-tested APIs for product teams in Saudi Arabia.',
    ],

    'nav' => [
        ['label' => 'Home', 'href' => '#top'],
        ['label' => 'Projects', 'href' => '#work'],
        ['label' => 'About', 'href' => '#about'],
        ['label' => 'Experience', 'href' => '#experience'],
        ['label' => 'Skills', 'href' => '#stack'],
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
    'lead' => 'Senior backend developer. I design and build <span class="wave">scalable web applications</span> and <span class="wave">fast, well-tested APIs</span>, from the database schema to the deployment pipeline, for product teams in Saudi Arabia.',
    'cta1' => 'Email me',
    'cta2' => 'Download CV',
    'photoAlt' => 'Mohammed Hamoda',

    'workTitle' => "Platforms I've shipped.",
    'shot' => 'Screenshot',
    'visit' => 'Details',
    // size: bento column span (b4–b12). phone: show the phone mockup. url/image: optional.
    'work' => [
        ['num' => '_01.', 'name' => 'Adeed', 'alt' => 'عديد', 'size' => 'b7', 'phone' => true, 'url' => null, 'image' => null,
            'desc' => 'Marketplace that connects clients with engineering offices.',
            'tags' => ['Marketplace', 'Engineering services']],
        ['num' => '_02.', 'name' => 'Industrial Marketplace', 'alt' => 'السوق الصناعي', 'size' => 'b5', 'phone' => false, 'url' => null, 'image' => null,
            'desc' => 'B2B platform where buyers request quotes for industrial supplies in Saudi Arabia.',
            'tags' => ['B2B', 'Requests for quotation']],
        ['num' => '_03.', 'name' => 'Rawyah', 'alt' => 'راوية', 'size' => 'b4', 'phone' => false, 'url' => null, 'image' => null,
            'desc' => 'E-learning platform with course progress tracking, promo codes, referrals and statistics for course creators.',
            'tags' => ['E-learning', 'SaaS']],
        ['num' => '_04.', 'name' => 'huzmh.sa', 'alt' => '', 'size' => 'b4', 'phone' => false, 'url' => null, 'image' => null,
            'desc' => 'One API that serves a web app, a mobile app and an activities app, with a single sign-in across all three.',
            'tags' => ['API', 'Single sign-on']],
        ['num' => '_05.', 'name' => 'Store builder', 'alt' => '', 'size' => 'b4', 'phone' => false, 'url' => null, 'image' => null,
            'desc' => 'Every merchant runs their own storefront on one shared platform.',
            'tags' => ['Multi-tenant', 'E-commerce']],
        ['num' => '_06.', 'name' => 'WhatsApp Business', 'alt' => '', 'size' => 'b12', 'phone' => true, 'url' => null, 'image' => null,
            'desc' => 'Lets businesses manage their customer conversations on WhatsApp from one place.',
            'tags' => ['Messaging', 'Integrations']],
    ],

    'aboutTitle' => 'Who I am.',
    'aboutBioTitle' => 'Backend first. Product always.',
    'about' => [
        'I started in 2018 as a freelancer, building web applications for small businesses and startups and connecting them to payment gateways and shipping services. Since 2022 I have worked on the backend team at Morph in Saudi Arabia, where I am now a senior backend developer.',
        'My work covers the whole backend: database design, APIs, reusable components, queues and caching, automated tests, and the CI/CD pipelines that ship it all. I have led a remote team of more than five developers, reviewed and merged their pull requests, and mentored junior developers on writing clean code.',
    ],
    'pills' => ['B.Sc. Information Technology', 'Building software since 2018', 'Led 5+ remote developers', 'Search: 4.5 s → 300 ms'],
    'quote' => 'A good backend stays fast and easy to change long after launch.',

    'expLabel' => 'Experience',
    'expTitle' => "Where I've worked.",
    'nowTag' => 'Current',
    'exp' => [
        ['when' => 'Apr 2026 – Present', 'role' => 'Senior Backend Developer', 'org' => 'Morph, Saudi Arabia', 'current' => true,
            'desc' => 'Building and delivering a product end to end. I lead a remote team of more than five developers, guide the interns, and review, refactor and merge their pull requests.'],
        ['when' => 'Nov 2025 – Apr 2026', 'role' => 'Senior Backend Developer', 'org' => 'Secret of Art, Saudi Arabia', 'current' => false,
            'desc' => 'Led the design and development of a scalable system end to end, from the architecture and backend standards to the deployment strategy. Cut search-suggestion response time from 4,500 ms to 300 ms, a 93% improvement, and built a central authentication service shared by several apps.'],
        ['when' => 'Aug 2022 – Feb 2026', 'role' => 'Backend Developer', 'org' => 'Morph, Saudi Arabia', 'current' => false,
            'desc' => 'Built reusable components and packages that sped up development and made projects easier to maintain. Designed databases that kept up with fast growth, introduced automated testing, and set up CI/CD pipelines that made deployments faster and safer. Worked closely with product managers and guided junior developers.'],
        ['when' => 'Jan 2022 – May 2022', 'role' => 'Full Stack Developer', 'org' => 'Quriyat Club', 'current' => false,
            'desc' => "Turned the club's requirements into a responsive web platform that works on desktop and mobile, designed its database to grow, and ran the servers that keep it available."],
        ['when' => 'Apr 2019 – Aug 2019', 'role' => 'Backend Developer', 'org' => 'DevGrafix', 'current' => false,
            'desc' => 'Sped up the application by optimizing database queries and cleaning up backend code, integrated payment and shipping services, and modernized older code so it was easier to maintain.'],
        ['when' => 'Dec 2018 – Aug 2022', 'role' => 'Full Stack Developer', 'org' => 'Freelance', 'current' => false,
            'desc' => 'Delivered web applications for small businesses and startups, from gathering requirements to deployment, including payment gateways, third-party APIs and database design.'],
    ],

    'stackLabel' => 'Skills',
    'stackTitle' => 'What I bring to a team.',
    'stack' => [
        ['group' => 'Backend & APIs', 'items' => ['API design', 'Authentication & access control', 'Payment & shipping integrations', 'Third-party integrations', 'Queues & background jobs', 'Real-time features']],
        ['group' => 'Architecture & data', 'items' => ['System architecture', 'Database design', 'Multi-tenant systems', 'Caching', 'Performance tuning', 'Scalability']],
        ['group' => 'Quality & delivery', 'items' => ['Test-driven development', 'Unit & integration tests', 'End-to-end tests', 'Static analysis', 'CI/CD pipelines', 'Containers']],
        ['group' => 'Leadership', 'items' => ['Leading remote teams', 'Code review', 'Mentoring developers', 'Technical documentation', 'Working with product managers']],
    ],

    'contactTitle' => "Let's build your platform.",
    'contactSub' => 'Have a product in mind, or a backend that needs untangling? Send me a message. I reply in Arabic or English.',
    'c1' => 'Email me',
    'c2' => 'WhatsApp',
    'c3' => 'LinkedIn',

    'footer' => '© 2026 Hamoda Dev · hamoda.dev',
];
