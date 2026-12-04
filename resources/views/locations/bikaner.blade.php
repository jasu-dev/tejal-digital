@php
    $pageUrl = \App\Support\SiteUrl::to('website-development-company-in-bikaner');
    $founder = config('staticdata.founder');

    $services = [
        [
            'icon' => 'window',
            'title' => 'Business and corporate website development',
            'description' => 'A clean, fast website for your company, shop, clinic, school or firm, with service pages, Google Maps, enquiry forms, a WhatsApp button and an admin panel so your staff can update content themselves.',
            'link' => route('services.index'),
        ],
        [
            'icon' => 'design',
            'title' => 'Custom website design and development',
            'description' => 'When a template cannot represent your brand, we design from scratch and hand-code it. Custom websites load faster, look like no one else\'s, and can grow later with features such as dealer logins or quote calculators.',
        ],
        [
            'icon' => 'wordpress',
            'title' => 'WordPress website development',
            'description' => 'WordPress themes built from scratch rather than plugins stacked on a heavy theme, so the site stays easy to edit and does not slow down after a year of updates.',
            'link' => route('services.wordpress-development'),
        ],
        [
            'icon' => 'cart',
            'title' => 'eCommerce website development',
            'description' => 'Online stores with product catalogues, inventory, Razorpay or other Indian payment gateways, shipping rules, GST invoices and order management, on WooCommerce or a custom Laravel storefront.',
            'link' => route('services.ecommerce-development'),
        ],
        [
            'icon' => 'laravel',
            'title' => 'Laravel web application development',
            'description' => 'For anything with logins, roles, workflows or reports, we build on Laravel with MySQL. The attendance systems, learning platforms and loyalty programmes in our portfolio all run on it.',
            'link' => route('services.laravel-development'),
        ],
        [
            'icon' => 'users',
            'title' => 'Custom CRM and ERP development',
            'description' => 'Software built around how your business works: dealer and order management, student and fee records, or lead tracking. You pay once for the build, with no per-user monthly fees.',
            'link' => route('services.crm-development'),
        ],
        [
            'icon' => 'dashboard',
            'title' => 'SaaS application development',
            'description' => 'Multi-tenant architecture, plans and billing, user roles and admin dashboards for products sold as a subscription. Growix Smart QR and PromoFusion360 are examples.',
            'link' => route('services.saas-development'),
        ],
        [
            'icon' => 'launch',
            'title' => 'Website redesign',
            'description' => 'Slow, outdated or not mobile-friendly? We redesign while protecting your Google rankings: old URLs are redirected, content is migrated and everything is tested before switching over.',
        ],
        [
            'icon' => 'security',
            'title' => 'Website speed and performance optimisation',
            'description' => 'Caching, image compression, code clean-up and server tuning to pass Google\'s Core Web Vitals. A faster site helps rankings and keeps visitors long enough to enquire.',
        ],
        [
            'icon' => 'plugin',
            'title' => 'Third-party API integration',
            'description' => 'Payment gateways, SMS and WhatsApp APIs, shipping partners, Google Maps and accounting software. Our Jixicloud project pulls live domain pricing through third-party APIs.',
            'link' => route('services.api-development'),
        ],
        [
            'icon' => 'tools',
            'title' => 'Website maintenance and technical support',
            'description' => 'Security patches, daily cloud backups, uptime monitoring and content changes after launch. Details are further down this page.',
            'link' => '#maintenance',
        ],
    ];

    $needs = [
        ['title' => 'Customers search before they visit', 'description' => 'Tourists compare hotels near Junagarh Fort weeks before arriving. Parents read about coaching faculty and results. Patients look up a doctor\'s qualifications. A half-filled directory listing loses that enquiry.'],
        ['title' => 'Your products sell far outside Rajasthan', 'description' => 'Bikaneri bhujia, papad, woollen products and camel-leather handicrafts have buyers across India and abroad. A catalogue with a dealer or export enquiry form lets them reach you directly, without a middleman\'s commission.'],
        ['title' => 'You own it', 'description' => 'A social media page can lose reach overnight. Your domain, content and customer enquiries belong to you.'],
        ['title' => 'It saves staff time', 'description' => 'Online appointment booking, admission forms and price lists mean fewer repeated phone calls.'],
    ];

    $industries = [
        ['icon' => 'factory', 'title' => 'Bhujia, papad and sweet manufacturers', 'description' => 'For units in Bichhwal and Karni Industrial Areas: product catalogues with pack sizes, dealer enquiry forms, B2B ordering portals and GI-tag storytelling for brands selling outside Rajasthan.'],
        ['icon' => 'shopping-bag', 'title' => 'Handicrafts, wool and leather exporters', 'description' => 'Bilingual catalogues, export enquiry workflows, multi-currency pricing and product galleries that load fast on slow overseas connections.'],
        ['icon' => 'landmark', 'title' => 'Hotels, heritage havelis and tour operators', 'description' => 'Room and package pages, direct booking enquiries with WhatsApp follow-up, reviews and itinerary pages for camel safaris, Gajner and Karni Mata Temple. Direct bookings mean fewer OTA commissions.'],
        ['icon' => 'cart', 'title' => 'Retailers', 'description' => 'For shops around Kote Gate, KEM Road, Station Road and Rani Bazar: catalogue sites with WhatsApp ordering, online stores, and loyalty systems like the one we built for Kifayat Card.'],
        ['icon' => 'graduation-cap', 'title' => 'Coaching institutes, schools and colleges', 'description' => 'Admission forms, faculty and result pages, Razorpay fee payment, and full learning management systems like Krishna Academy\'s.'],
        ['icon' => 'activity', 'title' => 'Hospitals, clinics and diagnostic labs', 'description' => 'Doctor profiles, appointment requests, department pages and secure report downloads.'],
        ['icon' => 'truck', 'title' => 'Transporters, packers and movers, and traders', 'description' => 'Quote forms, fleet and route listings, GST-ready invoicing and simple admin panels for dispatch staff.'],
    ];

    $reasons = [
        ['title' => 'You talk to the developer', 'description' => 'No account managers relaying messages. Questions get answered by the person who wrote the code.'],
        ['title' => 'You own everything', 'description' => 'Domain, hosting, source code and admin logins are registered in your name from day one. If you ever leave us, you take the whole site with you.'],
        ['title' => 'Itemised quotes, no surprises', 'description' => 'We share a line-by-line quote before work begins. Anything outside the quote is agreed in writing before we do it.'],
        ['title' => 'Built for speed and security', 'description' => 'Hand-coded themes, SSL, firewall and malware scanning on every site, and Core Web Vitals checked before launch.'],
        ['title' => 'MSME-registered Rajasthan business', 'description' => 'A registered Indian business you can invoice and verify, serving clients across the state and the country.'],
        ['title' => 'We stay after launch', 'description' => 'Jixicloud has been on our maintenance plan since the day it went live.'],
    ];

    $process = [
        ['title' => 'Discovery and quote', 'description' => 'A call to understand your business, customers and goals. You receive an itemised quote and timeline, usually within two working days.'],
        ['title' => 'Design', 'description' => 'Page layouts and a visual design shared as a link. You review on your own phone and laptop and we revise until you approve.'],
        ['title' => 'Development', 'description' => 'We build on a private staging URL so you can watch progress and test features as they are completed.'],
        ['title' => 'Testing', 'description' => 'Mobile and desktop testing, form and payment testing, speed checks and a security scan.'],
        ['title' => 'Launch and handover', 'description' => 'We set up hosting, SSL and Google Search Console, point your domain, and hand over all credentials with a short training session.'],
    ];

    $projects = [
        [
            'title' => 'Krishna Academy LMS',
            'alt' => 'Krishna Academy learning management system built with Laravel by Tejal Digital',
            'link' => route('portfolio.krishna-academy'),
            'category' => 'Learning Platform',
            'image' => 'assets/images/krishna-academy.png',
            'desc' => 'Video courses, quizzes, PDF notes, role-based access and Razorpay fee payments. Relevant to any coaching institute teaching beyond the classroom.',
        ],
        [
            'title' => 'Kifayat Card',
            'alt' => 'Kifayat Card QR-based B2B loyalty points system developed by Tejal Digital',
            'link' => route('portfolio.kifayat-card'),
            'category' => 'B2B Loyalty System',
            'image' => 'assets/projects/kifayatcard.webp',
            'desc' => 'A QR-code loyalty points platform for shop owners. A model for retailer groups in Bikaner\'s markets.',
        ],
        [
            'title' => 'Attendance Manager',
            'alt' => 'Laravel attendance manager with geo-location and selfie verification',
            'link' => route('portfolio.attendance-manager'),
            'category' => 'Attendance System',
            'image' => 'assets/images/attendance.png',
            'desc' => 'Geo-restricted attendance with selfie verification and leave applications, for field or multi-location staff.',
        ],
        [
            'title' => 'Growix Smart QR',
            'alt' => 'Growix Smart QR SaaS review management platform with Razorpay subscriptions',
            'link' => route('portfolio.growix-smart-qr'),
            'category' => 'SaaS',
            'image' => 'assets/images/growix.png',
            'desc' => 'Routes customer feedback through QR codes, with subscription plans on Razorpay.',
        ],
        [
            'title' => 'Gujjutak News',
            'alt' => 'Gujjutak Gujarati news portal with custom admin panel',
            'link' => route('portfolio.gujjutak-news'),
            'category' => 'News Portal',
            'image' => 'assets/images/gujjutak.png',
            'desc' => 'A Gujarati news portal with admin panel, SEO tools and ad placements, built for content-heavy, high-traffic use.',
        ],
        [
            'title' => 'TechUpkar',
            'alt' => 'TechUpkar custom WordPress theme built for high PageSpeed scores',
            'link' => route('portfolio.tech-upkar'),
            'category' => 'WordPress Theme',
            'image' => 'assets/images/techupkar.png',
            'desc' => 'A custom WordPress theme built from scratch for speed, with live search and clean code.',
        ],
    ];

    $costFactors = [
        ['title' => 'Pages and content', 'description' => 'Five pages with your content versus thirty pages with copywriting and photography.'],
        ['title' => 'Design', 'description' => 'A clean standard layout versus a fully custom design with animations.'],
        ['title' => 'Features', 'description' => 'Enquiry forms and WhatsApp are standard. Payments, bookings, user logins, multi-language support and dashboards add development time.'],
        ['title' => 'Platform', 'description' => 'WordPress is quicker to build. Laravel suits custom logic and scale, and costs more upfront.'],
        ['title' => 'Integrations', 'description' => 'Payment gateways, SMS, shipping partners and accounting software each need setup and testing.'],
        ['title' => 'Hosting and maintenance', 'description' => 'Yearly domain, hosting and SSL costs, and whether you want us to maintain the site.'],
    ];

    $maintenance = ['Updates and security patches', 'Daily cloud backups', 'Uptime monitoring', 'Security scanning', 'Periodic database tune-ups', 'Monthly content changes'];

    $trustStats = [
        ['value' => config('staticdata.experience_years') . '+', 'label' => 'Years of experience'],
        ['value' => config('staticdata.projects') . '+', 'label' => 'Projects delivered'],
        ['value' => config('staticdata.clients') . '+', 'label' => 'Clients'],
        ['value' => '2 hrs', 'label' => 'Typical reply time'],
    ];

    $testimonials = [
        ['initials' => 'AT', 'name' => 'Animesh Tripathi', 'role' => 'Founder, Truly Digitally', 'quote' => 'Tejal Digital has been an outstanding development partner, delivering top-notch Laravel applications with reliability and precision.'],
        ['initials' => 'KK', 'name' => 'Krishna Kant Soni', 'role' => 'Founder, Krishna Academy', 'quote' => 'Built a powerful and seamless LMS platform for us using Laravel. Their expertise, responsiveness, and attention to detail truly exceeded our expectations!'],
    ];

    $areas = ['Kote Gate', 'KEM Road', 'Station Road', 'Rani Bazar', 'Gangashahar', 'Jai Narayan Vyas Colony', 'Sadul Ganj', 'Pawanpuri', 'Bichhwal Industrial Area', 'Karni Industrial Area'];
    $nearby = ['Nokha', 'Sri Dungargarh', 'Lunkaransar', 'Khajuwala', 'Kolayat', 'Deshnok'];

    $faqs = [
        ['question' => 'Do you have an office in Bikaner?', 'answer' => 'No. Tejal Digital is based in Nagaur, Rajasthan, the district next to Bikaner. We serve Bikaner clients through phone, WhatsApp, video calls and shared staging links. Most of our clients across India have never needed an in-person meeting.'],
        ['question' => 'How long does it take to build a website?', 'answer' => 'Most business websites take four to eight weeks from the first call to launch. A landing page can be faster. eCommerce stores and custom Laravel applications take longer, and the timeline is written into your quote.'],
        ['question' => 'Who owns the website after it is built?', 'answer' => 'You do. The domain, hosting account, source code, content and all admin logins are registered in your name. There is no lock-in and no licence fee to keep using your own site.'],
        ['question' => 'Will I be able to update the website myself?', 'answer' => 'Yes. Every site we build comes with an admin panel, either WordPress or a custom Laravel dashboard, and a handover session so your staff can change text, images, prices and offers without a developer.'],
        ['question' => 'Do you build eCommerce websites for Bikaner businesses?', 'answer' => 'Yes. We build online stores with Razorpay and other Indian payment gateways, GST-ready invoices, shipping rules and inventory management, on WooCommerce or a custom Laravel storefront depending on your needs.'],
        ['question' => 'Can you redesign my existing website without losing Google rankings?', 'answer' => 'Yes. We audit your current pages, keep or redirect every URL, migrate content and test the new site on a staging link before switching. Rankings depend on many factors, so we cannot guarantee a position, but we follow the steps that protect what you already have.'],
        ['question' => 'Is the website mobile-friendly and fast?', 'answer' => 'Every site is designed mobile-first, since most visitors in Bikaner browse on a phone. We test against Google\'s Core Web Vitals before launch and our hand-coded WordPress themes have reached top PageSpeed scores.'],
        ['question' => 'How is the website secured?', 'answer' => 'SSL encryption, firewall and malware scanning, regular software updates and daily backups are standard. For applications with user logins we add role-based access control and secure password handling.'],
        ['question' => 'Do you provide hosting and domain registration?', 'answer' => 'We set up hosting, domain and SSL for you, always in your name, and recommend providers based on your traffic and budget. If you already have hosting, we can work with it.'],
        ['question' => 'What support do I get after launch?', 'answer' => 'You can choose a monthly maintenance plan covering updates, backups, monitoring and content changes, or contact us for one-off fixes as needed. Either way you deal directly with the developers who built your site.'],
    ];

    $orgId = \App\Support\SiteUrl::to('/') . '#organization';
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $orgId,
                'name' => 'Tejal Digital',
                'url' => \App\Support\SiteUrl::to('/'),
                'logo' => \App\Support\SiteUrl::to('assets/images/logo.svg'),
                'description' => 'MSME-registered website and custom software development company based in Nagaur, Rajasthan, serving businesses across India including Bikaner.',
                'telephone' => config('staticdata.phone'),
                'email' => config('staticdata.email'),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Shiv Colony',
                    'addressLocality' => 'Nagaur',
                    'addressRegion' => 'Rajasthan',
                    'postalCode' => '341001',
                    'addressCountry' => 'IN',
                ],
                'founder' => [
                    '@type' => 'Person',
                    'name' => $founder['name'],
                    'jobTitle' => $founder['role'],
                    'sameAs' => array_values($founder['socials'] ?? []),
                ],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'telephone' => config('staticdata.phone'),
                    'contactType' => 'sales',
                    'availableLanguage' => ['English', 'Hindi'],
                    'areaServed' => 'IN',
                ],
            ],
            [
                '@type' => 'Service',
                '@id' => $pageUrl . '#service',
                'name' => 'Website Development Services in Bikaner',
                'serviceType' => 'Website Development',
                'url' => $pageUrl,
                'description' => 'Business website, WordPress, eCommerce, custom Laravel web application, CRM/ERP and SaaS development for businesses in Bikaner, Rajasthan, delivered remotely by Tejal Digital with ongoing maintenance and support.',
                'provider' => ['@id' => $orgId],
                'areaServed' => [
                    ['@type' => 'City', 'name' => 'Bikaner', 'containedInPlace' => ['@type' => 'State', 'name' => 'Rajasthan']],
                    ...array_map(fn($place) => ['@type' => 'Place', 'name' => $place], $nearby),
                ],
                'availableChannel' => [
                    '@type' => 'ServiceChannel',
                    'serviceUrl' => \App\Support\SiteUrl::to('contact'),
                    'servicePhone' => ['@type' => 'ContactPoint', 'telephone' => config('staticdata.phone'), 'contactType' => 'sales'],
                ],
                'hasOfferCatalog' => [
                    '@type' => 'OfferCatalog',
                    'name' => 'Website Development Services in Bikaner',
                    'itemListElement' => array_map(fn($service) => [
                        '@type' => 'Offer',
                        'itemOffered' => array_filter([
                            '@type' => 'Service',
                            'name' => $service['title'],
                            'url' => isset($service['link']) && !str_starts_with($service['link'], '#') ? \App\Support\SiteUrl::to(parse_url($service['link'], PHP_URL_PATH)) : null,
                        ]),
                    ], $services),
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => \App\Support\SiteUrl::to('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Website Development Company in Bikaner', 'item' => $pageUrl],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
                ], $faqs),
            ],
        ],
    ];
@endphp

@extends('layouts.app')

@section('head')
    <title>Website Development Company in Bikaner | Tejal Digital</title>
    <meta name="description"
        content="Tejal Digital builds business, WordPress, eCommerce and Laravel websites for Bikaner businesses. 6+ years, 150+ projects, MSME registered. Get a free quote.">
    <link rel="canonical" href="@siteUrl">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Website Development Company in Bikaner | Tejal Digital">
    <meta property="og:description"
        content="Business, WordPress, eCommerce and Laravel websites for Bikaner businesses, built by the developers you talk to. Get a free quote.">
    <meta property="og:url" content="@siteUrl">
    <meta property="og:image" content="{{ asset('assets/images/og-image.png') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Website Development Company in Bikaner | Tejal Digital">
    <meta name="twitter:description"
        content="Websites, online stores and web applications for Bikaner businesses. Free, no-obligation quote.">
    <meta name="twitter:image" content="{{ asset('assets/images/og-image.png') }}">

    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
    {{-- Hero --}}
    <section class="border-b border-border bg-gradient-to-b from-primary-50/60 to-background">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-10 pb-12 md:pt-14 md:pb-16">
            <nav aria-label="Breadcrumb" class="mb-6">
                <ol class="flex items-center gap-1.5 text-sm text-muted-foreground">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a></li>
                    <li><x-icons.chevron-right class="w-3.5 h-3.5" /></li>
                    <li class="text-foreground font-medium" aria-current="page">Website Development in Bikaner</li>
                </ol>
            </nav>

            <div class="max-w-3xl">
                <p class="inline-flex items-center gap-1.5 rounded-full bg-primary/10 text-primary-700 px-3 py-1 text-sm font-semibold mb-4">
                    <x-icons.map-pin class="w-4 h-4" /> Serving businesses across Bikaner
                </p>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight leading-tight mb-4">
                    Website Development Company in Bikaner
                </h1>
                <p class="text-xl font-semibold text-foreground/90 leading-snug mb-4">
                    A professional website for your Bikaner business, built by the developers you actually talk to.
                </p>
                <p class="text-lg text-foreground/80 leading-relaxed mb-8">
                    Tejal Digital is a Rajasthan-based website and software development company serving businesses in
                    Bikaner. We design and build business websites, WordPress sites, online stores and custom Laravel
                    applications, and we stay on after launch to keep them running.
                </p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('contact') }}">
                        <x-form.primary-button type="button" class="w-full sm:w-auto justify-center px-6 py-3 rounded-xl text-base">
                            <span>Get a Free Quote</span>
                            <x-icons.go class="w-4 h-4" />
                        </x-form.primary-button>
                    </a>
                    <a href="{{ config('staticdata.whatsapp_url') }}" target="_blank" rel="noopener">
                        <x-form.secondary-button type="button" class="w-full sm:w-auto justify-center px-6 py-3 rounded-xl text-base border-border bg-card hover:border-primary/40">
                            <x-icons.whatsapp class="w-5 h-5 text-[#25D366]" />
                            <span>Chat on WhatsApp</span>
                        </x-form.secondary-button>
                    </a>
                </div>
            </div>

            <dl class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-10">
                @foreach ($trustStats as $stat)
                    <div class="rounded-2xl border border-border bg-card px-5 py-4">
                        <dt class="text-sm text-muted-foreground">{{ $stat['label'] }}</dt>
                        <dd class="text-2xl font-bold tracking-tight mt-1">{{ $stat['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Content + sticky quote card --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 md:py-16 lg:grid lg:grid-cols-[minmax(0,1fr)_300px] lg:gap-12">
        <article class="space-y-16 min-w-0">

            {{-- Who we are --}}
            <section>
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-4">A website development partner for Bikaner, based next door in Nagaur</h2>
                <div class="space-y-4 text-foreground/80 leading-relaxed">
                    <p>
                        We will be upfront about one thing first. Tejal Digital does not have an office in Bikaner. We
                        are based in Nagaur, the neighbouring district, about two hours away by road. Our clients in
                        Bikaner work with us over phone, WhatsApp and video calls, the same way our clients in
                        <a href="{{ route('locations.lucknow') }}" class="text-primary font-medium hover:underline">Lucknow</a>,
                        Gujarat and other parts of India do.
                    </p>
                    <p>
                        In practice this changes very little. You see design previews on a shared link, test the site on a
                        staging URL before it goes live, and every change request is tracked in writing. What you gain is
                        direct access to the people doing the work. When you call {{ config('staticdata.phone') }}, you
                        speak to a developer, not a sales executive. Projects are led by our
                        <a href="{{ route('about') }}" class="text-primary font-medium hover:underline">founder and lead developer, {{ $founder['name'] }}</a>.
                    </p>
                    <p>
                        Over {{ config('staticdata.experience_years') }} years we have delivered
                        {{ config('staticdata.projects') }}+ projects for {{ config('staticdata.clients') }}+ clients:
                        coaching institutes, retailers, news publishers, hosting companies and SaaS start-ups. That range
                        matters in a city where a bhujia manufacturer, a heritage hotel and a coaching centre need three
                        very different websites.
                    </p>
                </div>
            </section>

            {{-- Services --}}
            <section>
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-3">Website development services we offer in Bikaner</h2>
                <p class="text-foreground/75 leading-relaxed mb-6">
                    Everything below is built to order. We do not resell page-builder templates with your logo swapped in.
                </p>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach ($services as $service)
                        <div class="rounded-2xl border border-border bg-card p-5 flex flex-col">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="w-10 h-10 shrink-0 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                                    <x-dynamic-component :component="'icons.' . $service['icon']" class="w-5 h-5" />
                                </span>
                                <h3 class="font-bold leading-snug">{{ $service['title'] }}</h3>
                            </div>
                            <p class="text-sm text-foreground/75 leading-relaxed">{{ $service['description'] }}</p>
                            @isset($service['link'])
                                <a href="{{ $service['link'] }}"
                                    class="group mt-auto pt-4 inline-flex items-center gap-1 text-sm font-semibold text-primary">
                                    Learn more<span class="sr-only"> about {{ $service['title'] }}</span>
                                    <x-icons.chevron-right class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" />
                                </a>
                            @endisset
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('contact') }}" class="inline-block mt-6">
                    <x-form.primary-button type="button" class="px-6 py-3 rounded-xl">
                        <span>Discuss Your Website Requirements</span>
                        <x-icons.go class="w-4 h-4" />
                    </x-form.primary-button>
                </a>
            </section>

            {{-- Why a website --}}
            <section>
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-3">Why businesses in Bikaner need a professional website</h2>
                <p class="text-foreground/75 leading-relaxed mb-6">
                    Bikaner's biggest brands grew from Station Road shops into national names. Most local businesses still
                    depend on walk-ins, a directory listing and an Instagram page. Those work until a customer searches on
                    Google and finds a competitor instead. A professional website fixes a few specific problems:
                </p>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach ($needs as $need)
                        <div class="rounded-2xl border border-border bg-card p-5">
                            <div class="flex items-center gap-2 mb-2">
                                <x-icons.check class="w-5 h-5 shrink-0 text-primary" />
                                <h3 class="font-bold">{{ $need['title'] }}</h3>
                            </div>
                            <p class="text-sm text-foreground/75 leading-relaxed">{{ $need['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Industries --}}
            <section>
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-3">Industries we serve in Bikaner</h2>
                <p class="text-foreground/75 leading-relaxed mb-6">
                    We have not built a website for every industry in Bikaner, and will not pretend otherwise. What we
                    have built, repeatedly, are the components these industries need.
                </p>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach ($industries as $industry)
                        <div class="flex gap-4 rounded-2xl border border-border bg-card p-5">
                            <span class="w-10 h-10 shrink-0 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                                <x-dynamic-component :component="'icons.' . $industry['icon']" class="w-5 h-5" />
                            </span>
                            <div>
                                <h3 class="font-bold mb-1">{{ $industry['title'] }}</h3>
                                <p class="text-sm text-foreground/75 leading-relaxed">{{ $industry['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Why choose us --}}
            <section>
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-6">Why choose Tejal Digital for website development in Bikaner?</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach ($reasons as $reason)
                        <div class="rounded-2xl border border-border bg-card p-5">
                            <div class="flex items-center gap-2 mb-2">
                                <x-icons.check class="w-5 h-5 shrink-0 text-primary" />
                                <h3 class="font-bold">{{ $reason['title'] }}</h3>
                            </div>
                            <p class="text-sm text-foreground/75 leading-relaxed">{{ $reason['description'] }}</p>
                        </div>
                    @endforeach
                </div>
                <a href="{{ config('staticdata.whatsapp_url') }}" target="_blank" rel="noopener" class="inline-block mt-6">
                    <x-form.secondary-button type="button" class="px-6 py-3 rounded-xl border-border bg-card hover:border-primary/40">
                        <x-icons.whatsapp class="w-5 h-5 text-[#25D366]" />
                        <span>Talk Directly to Our Developers</span>
                    </x-form.secondary-button>
                </a>
            </section>

            {{-- Process --}}
            <section>
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-6">Our website development process</h2>
                <ol class="grid sm:grid-cols-2 gap-4">
                    @foreach ($process as $step)
                        <li class="rounded-2xl border border-border bg-card p-5 {{ $loop->last ? 'sm:col-span-2' : '' }}">
                            <span class="inline-flex w-8 h-8 rounded-full bg-primary text-white text-sm font-bold items-center justify-center mb-3">{{ $loop->iteration }}</span>
                            <h3 class="font-bold mb-1">{{ $step['title'] }}</h3>
                            <p class="text-sm text-foreground/75 leading-relaxed">{{ $step['description'] }}</p>
                        </li>
                    @endforeach
                </ol>
                <p class="text-foreground/75 leading-relaxed mt-5">
                    Most business websites go live in four to eight weeks. Custom applications take longer, and the quote
                    states the timeline.
                </p>
            </section>

            {{-- Recent work --}}
            <section>
                <div class="flex items-end justify-between gap-4 mb-3">
                    <h2 class="text-2xl md:text-3xl font-bold tracking-tight">Recent projects</h2>
                    <a href="{{ route('portfolio') }}" class="group shrink-0 inline-flex items-center gap-1 text-sm font-semibold text-primary">
                        View our portfolio
                        <x-icons.chevron-right class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" />
                    </a>
                </div>
                <p class="text-foreground/75 leading-relaxed mb-6">
                    A few projects that show the kind of work Bikaner businesses ask us about.
                </p>
                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach ($projects as $project)
                        <a href="{{ $project['link'] }}"
                            class="group rounded-2xl border border-border bg-card overflow-hidden hover:border-primary/40 transition-colors flex flex-col">
                            <div class="aspect-[16/10] bg-zinc-100 overflow-hidden border-b border-border">
                                <img src="{{ asset($project['image']) }}" alt="{{ $project['alt'] }}" loading="lazy"
                                    class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-4 flex flex-col flex-1">
                                <p class="text-xs font-semibold uppercase tracking-wider text-primary mb-1">{{ $project['category'] }}</p>
                                <h3 class="font-bold mb-1 group-hover:text-primary transition-colors">{{ $project['title'] }}</h3>
                                <p class="text-sm text-foreground/75 leading-relaxed">{{ $project['desc'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>

            {{-- Testimonials --}}
            <section>
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-6">What our clients say</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach ($testimonials as $testimonial)
                        <figure class="rounded-2xl border border-border bg-card p-6 flex flex-col">
                            <div class="flex gap-0.5 text-amber-500 mb-3" aria-label="5 out of 5 stars">
                                @for ($i = 0; $i < 5; $i++)
                                    <x-icons.star class="w-4 h-4 fill-current" />
                                @endfor
                            </div>
                            <blockquote class="text-foreground/85 leading-relaxed mb-5">“{{ $testimonial['quote'] }}”</blockquote>
                            <figcaption class="mt-auto flex items-center gap-3 pt-4 border-t border-border">
                                <span class="w-10 h-10 rounded-full bg-primary text-white text-sm font-bold flex items-center justify-center">{{ $testimonial['initials'] }}</span>
                                <span>
                                    <span class="block font-semibold">{{ $testimonial['name'] }}</span>
                                    <span class="block text-sm text-muted-foreground">{{ $testimonial['role'] }}</span>
                                </span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </section>

            {{-- Cost --}}
            <section class="rounded-2xl border border-primary/20 bg-primary-50/50 p-6 md:p-8">
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-3">How much does website development cost in Bikaner?</h2>
                <p class="text-foreground/80 leading-relaxed mb-6">
                    It depends on the number of pages, design complexity, the features you need, who writes the content,
                    and whether hosting and maintenance are included. A five-page business website costs far less than an
                    online store or a custom application, so we quote each project individually after a short call.
                </p>
                <div class="grid sm:grid-cols-2 gap-3 mb-6">
                    @foreach ($costFactors as $factor)
                        <div class="rounded-xl bg-card border border-border p-4">
                            <h3 class="font-bold text-sm mb-1">{{ $factor['title'] }}</h3>
                            <p class="text-sm text-foreground/75 leading-relaxed">{{ $factor['description'] }}</p>
                        </div>
                    @endforeach
                </div>
                <p class="text-foreground/80 leading-relaxed mb-6">
                    You will see website offers in Bikaner starting at a few thousand rupees. Before choosing one, ask who
                    owns the domain and hosting, whether the design is a shared template, what happens when a plugin
                    breaks, and what year two costs. We are happy to review any quote you have received, with no obligation.
                </p>
                <a href="{{ route('contact') }}">
                    <x-form.primary-button type="button" class="px-6 py-3 rounded-xl">
                        <span>Get Your Quote</span>
                        <x-icons.go class="w-4 h-4" />
                    </x-form.primary-button>
                </a>
            </section>

            {{-- Maintenance --}}
            <section id="maintenance" class="scroll-mt-24">
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-3">Website maintenance and support after launch</h2>
                <p class="text-foreground/75 leading-relaxed mb-6">
                    A website is not finished when it goes live. Updates, security patches, expiring SSL certificates and
                    hosting renewals all need attention, and a neglected site is the most common reason businesses come to
                    us for a rebuild. Our maintenance plans cover:
                </p>
                <ul class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-4">
                    @foreach ($maintenance as $item)
                        <li class="flex items-center gap-2 rounded-xl border border-border bg-card px-4 py-3 text-sm font-medium">
                            <x-icons.check class="w-4 h-4 shrink-0 text-primary" /> {{ $item }}
                        </li>
                    @endforeach
                </ul>
                <p class="text-foreground/75 leading-relaxed">One-off fixes without a plan are also fine.</p>
            </section>

            {{-- Areas served --}}
            <section>
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-3">Areas we serve in Bikaner</h2>
                <p class="text-foreground/75 leading-relaxed mb-5">
                    We work with businesses across Bikaner city and across the district. Since all work happens online,
                    your location makes no difference to cost or timeline.
                </p>
                <ul class="flex flex-wrap gap-2">
                    @foreach (array_merge($areas, $nearby) as $area)
                        <li class="inline-flex items-center gap-1.5 rounded-full border border-border bg-card px-3 py-1.5 text-sm">
                            <x-icons.map-pin class="w-3.5 h-3.5 text-primary" />
                            {{ $area }}
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- FAQ --}}
            <section>
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-6">Frequently asked questions</h2>
                <div class="space-y-3">
                    @foreach ($faqs as $faq)
                        <details class="group rounded-2xl border border-border bg-card px-5 py-4 open:border-primary/40" @if ($loop->first) open @endif>
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold [&::-webkit-details-marker]:hidden">
                                <h3>{{ $faq['question'] }}</h3>
                                <x-icons.chevron-right class="w-5 h-5 shrink-0 text-primary transition-transform group-open:rotate-90" />
                            </summary>
                            <p class="mt-3 text-foreground/75 leading-relaxed">{{ $faq['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
            </section>
        </article>

        {{-- Sidebar quote card (desktop) --}}
        <aside class="hidden lg:block">
            <div class="sticky top-24 rounded-2xl border border-border bg-card p-6 shadow-sm">
                <h2 class="text-lg font-bold mb-2">Get a free quote</h2>
                <p class="text-sm text-foreground/75 leading-relaxed mb-5">
                    Tell us what you want to build. We reply within 2 hours with honest advice and a no-obligation estimate.
                </p>
                <a href="{{ route('contact') }}" class="block mb-3">
                    <x-form.primary-button type="button" class="w-full justify-center py-3 rounded-xl">
                        <span>Get Your Quote</span>
                        <x-icons.go class="w-4 h-4" />
                    </x-form.primary-button>
                </a>
                <a href="{{ config('staticdata.whatsapp_url') }}" target="_blank" rel="noopener"
                    class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl border border-border text-sm font-semibold hover:border-primary/40 transition-colors">
                    <x-icons.whatsapp class="w-4 h-4 text-[#25D366]" /> Chat on WhatsApp
                </a>
                <a href="tel:{{ config('staticdata.phone') }}"
                    class="mt-2 flex items-center justify-center gap-2 w-full py-2.5 rounded-xl border border-border text-sm font-semibold hover:border-primary/40 transition-colors">
                    <x-icons.call class="w-4 h-4 text-primary" /> {{ config('staticdata.phone') }}
                </a>
                <ul class="mt-5 pt-5 border-t border-border space-y-2 text-sm text-foreground/75">
                    <li class="flex items-center gap-2"><x-icons.check class="w-4 h-4 text-primary shrink-0" /> Free, itemised quote</li>
                    <li class="flex items-center gap-2"><x-icons.check class="w-4 h-4 text-primary shrink-0" /> Direct access to developers</li>
                    <li class="flex items-center gap-2"><x-icons.check class="w-4 h-4 text-primary shrink-0" /> You own domain &amp; code</li>
                    <li class="flex items-center gap-2"><x-icons.check class="w-4 h-4 text-primary shrink-0" /> MSME registered</li>
                </ul>
            </div>
        </aside>
    </div>

    {{-- Final CTA --}}
    <section class="px-4 sm:px-6 pb-16">
        <div class="max-w-6xl mx-auto rounded-3xl bg-zinc-900 text-white px-6 py-10 md:px-12 md:py-12 md:flex md:items-center md:justify-between gap-8">
            <div class="max-w-xl mb-6 md:mb-0">
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-2">Get a free quote for your Bikaner business</h2>
                <p class="text-white/75 leading-relaxed">
                    Tell us what you sell, who your customers are and what you want the website to do. We reply within two
                    hours during working hours with the next steps, and send an itemised quote after a short call. No
                    obligation, no pressure.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row md:flex-col lg:flex-row gap-3 shrink-0">
                <a href="{{ route('contact') }}">
                    <x-form.primary-button type="button" class="w-full justify-center px-6 py-3 rounded-xl">
                        <span>Book a Free Consultation</span>
                        <x-icons.go class="w-4 h-4" />
                    </x-form.primary-button>
                </a>
                <a href="{{ config('staticdata.whatsapp_url') }}" target="_blank" rel="noopener"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl border border-white/20 font-medium hover:bg-white/10 transition-colors">
                    <x-icons.whatsapp class="w-4 h-4" /> WhatsApp Us
                </a>
            </div>
        </div>
    </section>
@endsection
