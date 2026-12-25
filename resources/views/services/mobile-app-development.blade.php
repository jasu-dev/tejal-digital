@php
    $pageUrl = \App\Support\SiteUrl::to('services/mobile-app-development');

    $benefits = [
        ['icon' => 'mobile', 'title' => 'Android and iOS', 'description' => 'Reach customers on both platforms. We recommend a shared codebase or separate native apps based on your features and budget.'],
        ['icon' => 'dashboard', 'title' => 'App, Backend and Admin', 'description' => 'One team builds the app, the APIs behind it and the admin panel you use to manage users, orders and content.'],
        ['icon' => 'users', 'title' => 'Direct Developer Access', 'description' => 'You talk to the person building your app, not an account manager, and see progress on test builds.'],
        ['icon' => 'tools', 'title' => 'Support After Launch', 'description' => 'New Android and iOS versions arrive every year. We can keep your app updated, compatible and improving.'],
    ];

    $offerings = [
        ['title' => 'Business and Customer Apps', 'description' => 'Give customers a simple way to browse services, book, send enquiries and receive updates from your business.'],
        ['title' => 'eCommerce Apps', 'description' => 'Product catalogue, cart, online payments and order tracking, connected to the same inventory as your website.'],
        ['title' => 'Learning and Coaching Apps', 'description' => 'Video lessons, quizzes, notes and fee payments for coaching institutes, schools and course creators.'],
        ['title' => 'Staff and Field Team Apps', 'description' => 'Attendance, tasks, location check-ins and reports for teams working away from the office.'],
        ['title' => 'Apps for Existing Software', 'description' => 'Already have a website, CRM or SaaS product? We build the APIs and a mobile app on top of it.'],
        ['title' => 'App MVPs for Startups', 'description' => 'Launch a focused first version with the core features, collect feedback from real users and grow from there.'],
    ];

    $process = [
        ['icon' => 'deep-search', 'title' => 'Plan', 'description' => 'We define the users, screens and must-have features, then send an itemised quote and timeline.'],
        ['icon' => 'design', 'title' => 'Design', 'description' => 'You review the app screens and flow before any code is written.'],
        ['icon' => 'code', 'title' => 'Build and Test', 'description' => 'We develop the app and backend, and share test builds you can try on your own phone.'],
        ['icon' => 'launch', 'title' => 'Launch', 'description' => 'We prepare the store listings and submit your app to Google Play and the App Store.'],
    ];

    $techs = [
        ['name' => 'Flutter', 'icon' => 'flutter.svg'],
        ['name' => 'React Native', 'icon' => 'react.svg'],
        ['name' => 'Laravel', 'icon' => 'laravel.svg'],
        ['name' => 'PHP', 'icon' => 'php.svg'],
        ['name' => 'Node.js', 'icon' => 'nodejs.svg'],
        ['name' => 'Express', 'icon' => 'express.svg'],
        ['name' => 'MySQL', 'icon' => 'mysql.svg'],
        ['name' => 'MongoDB', 'icon' => 'mongodb.svg'],
    ];

    $stores = [
        [
            'icon' => 'android',
            'store_icon' => 'google-play',
            'title' => 'Android App on Google Play',
            'description' => 'We build and test your app for Android phones, then publish it on the Google Play Store.',
            'points' => ['Help setting up your Google Play developer account', 'Store listing with title, description and screenshots', 'Release build, submission and review replies'],
        ],
        [
            'icon' => 'apple',
            'store_icon' => 'app-store',
            'title' => 'iOS App on the App Store',
            'description' => 'We build and test your app for iPhone, then publish it on the Apple App Store.',
            'points' => ['Help setting up your Apple developer account', 'Store listing with title, description and screenshots', 'Release build, submission and review replies'],
        ],
    ];

    $faqs = [
        ['question' => 'How much does it cost to develop a mobile app?', 'answer' => 'It depends on the number of screens, the features, whether you need Android, iOS or both, and whether a backend or admin panel already exists. Share your idea and we will send a free, itemised quote.'],
        ['question' => 'How long does it take to build an app?', 'answer' => 'It depends on scope. A focused first version is quicker, while apps with payments, live tracking or several user roles take longer. Your quote includes a clear timeline.'],
        ['question' => 'Can you build one app for both Android and iOS?', 'answer' => 'Yes. We use Flutter or React Native, so the app shares most of its code between Android and iOS, which usually saves time and cost. If your app needs heavy use of device-specific features, we will tell you when native development makes more sense.'],
        ['question' => 'Will you publish the app on Google Play and the App Store?', 'answer' => 'Yes. We prepare the listings and handle the submission under your own developer accounts, so the app stays in your name. Google and Apple charge their own account fees and make the final approval decision.'],
        ['question' => 'Can you turn my existing website into a mobile app?', 'answer' => 'Yes. We can connect a mobile app to your current website or software through APIs, so both use the same data. We first check whether an app is worth it for you or if a better mobile website would do the job.'],
        ['question' => 'Who owns the app and its source code?', 'answer' => 'You do. Once all payments for the project are cleared, you own the custom design and code we created for you.'],
    ];

    $projects = config('products.apps');

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Service',
                'name' => 'Mobile App Development',
                'serviceType' => 'Mobile Application Development',
                'url' => $pageUrl,
                'description' => 'Android and iOS mobile app development with backend APIs, admin panel, store submission and ongoing support.',
                'areaServed' => ['@type' => 'Country', 'name' => 'India'],
                'provider' => [
                    '@type' => 'Organization',
                    'name' => 'Tejal Digital',
                    'url' => \App\Support\SiteUrl::to('/'),
                    'logo' => \App\Support\SiteUrl::to('assets/images/logo.svg'),
                    'telephone' => config('staticdata.phone'),
                    'email' => config('staticdata.email'),
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => \App\Support\SiteUrl::to('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => \App\Support\SiteUrl::to('services')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Mobile App Development', 'item' => $pageUrl],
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
    <title>Mobile App Development Services | Android & iOS | Tejal Digital</title>
    <meta name="description"
        content="Mobile app development for Android and iOS, with backend, admin panel and store launch handled by one team. Talk directly to the developer. Get a free quote.">
    <link rel="canonical" href="@siteUrl">

    <!-- Open Graph -->
    <meta property="og:title" content="Mobile App Development Services | Tejal Digital">
    <meta property="og:description"
        content="Android and iOS apps with backend, admin panel and store launch handled by one team.">
    <meta property="og:url" content="@siteUrl">
    <meta property="og:image" content="{{ asset('assets/images/og-image.png') }}">

    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
    {{-- Service Hero --}}
    <section class="relative pb-24 -mt-20 pt-35 overflow-hidden border-b border-border bg-cover"
        style="background-image: url('{{ asset('assets/images/background/doted.svg') }}')">
        <div class="relative max-w-7xl mx-auto px-6 lg:px-8">
            <nav class="flex mb-8" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm ">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a></li>
                    <li><x-icons.chevron-right class="w-4 h-4" /></li>
                    <li><a href="{{ route('services.index') }}" class="hover:text-primary transition-colors">Services</a></li>
                    <li><x-icons.chevron-right class="w-4 h-4" /></li>
                    <li class=" font-medium">Mobile App Development</li>
                </ol>
            </nav>

            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 mb-4 rounded-full bg-primary/10 border border-primary/30 text-primary-500 backdrop-blur-xl">
                        <span class="text-xs font-semibold">Android &amp; iOS Apps</span>
                    </div>
                    <h1 class="text-3xl lg:text-5xl font-bold text-foreground mb-5">
                        <span class="text-gradient">Mobile App</span> Development <br>
                        for Your Business
                    </h1>
                    <p class="text-xl  leading-relaxed mb-8">
                        Put your business on your customers' phones. We design and build Android and iOS apps along with
                        the backend and admin panel that run them, then help you launch on the app stores.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('contact') }}">
                            <x-form.primary-button type="button" class="rounded-full">
                                Get a Free App Quote
                                <span class="w-7 h-7 rounded-full bg-white flex items-center justify-center">
                                    <x-icons.go class="w-4 h-4 text-foreground" />
                                </span>
                            </x-form.primary-button>
                        </a>
                        <x-whatsapp-button topic="mobile app development" class="rounded-full px-5 py-2.5" />
                    </div>
                </div>
                <div class="relative">
                    <div
                        class="max-w-md h-80 mx-auto border border-border/50 bg-background backdrop-blur-xl rounded-2xl p-12 flex items-center justify-center relative overflow-hidden group">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-primary/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        </div>
                        <x-icons.android class="w-36 h-36 text-[#34A853] relative z-10" />
                    </div>
                    {{-- Floating Tags --}}
                    <div
                        class="absolute -top-7 right-10 flex items-center gap-2 rounded-xl border border-border bg-background/95 backdrop-blur-xl px-4 py-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-500/15 text-green-500">
                            <x-icons.check class="w-4 h-4" />
                        </span>
                        <div class="text-xs">
                            <div class="text-muted-foreground">Platforms</div>
                            <div class="font-semibold text-foreground">Android &amp; iOS</div>
                        </div>
                    </div>
                    <div
                        class="absolute -bottom-7 left-10 flex items-center gap-2 rounded-xl px-4 py-3 border border-border bg-background/95 backdrop-blur-xl">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-500/15 text-green-500">
                            <x-icons.launch class="w-4 h-4" />
                        </span>
                        <div class="text-xs">
                            <div class="text-muted-foreground">Launch</div>
                            <div class="font-semibold text-foreground">Store Submission Included</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Why choose us --}}
    <section class="py-24 border-b border-outline-variant/30">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-foreground mb-6">
                    Why Build Your <span class="text-gradient">App With Us</span>?
                </h2>
                <p class="text-xl max-w-3xl mx-auto">
                    An app is only as good as the system behind it. We build both, so everything works together.
                </p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($benefits as $benefit)
                    <div class="relative p-8 rounded-2xl border border-border bg-card overflow-hidden">
                        <div class="w-14 h-14 bg-primary/10 text-primary rounded-full mb-6 flex items-center justify-center">
                            <x-dynamic-component :component="'icons.' . $benefit['icon']" class="w-6 h-6" />
                        </div>
                        <h3 class="text-xl font-bold mb-3">{{ $benefit['title'] }}</h3>
                        <p class="text-sm leading-relaxed">{{ $benefit['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- What we build --}}
    <section class="py-24 border-b border-outline-variant/30">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-foreground mb-6">
                    Mobile Apps <span class="text-gradient">We Can Build for You</span>
                </h2>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-14">
                @foreach ($offerings as $offering)
                    <div class="relative p-8 rounded-2xl border border-border bg-card overflow-hidden">
                        <span class="text-xs font-bold uppercase tracking-wider block mb-2">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <h3 class="text-xl font-bold mb-3">{{ $offering['title'] }}</h3>
                        <p class="text-sm leading-relaxed">{{ $offering['description'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('contact') }}">
                    <x-form.primary-button type="button" class="w-full sm:w-auto justify-center px-7 py-3 rounded-2xl">
                        <span>Discuss Your App Idea</span>
                        <x-icons.go class="w-4 h-4" />
                    </x-form.primary-button>
                </a>
                <x-whatsapp-button topic="mobile app development" class="px-7 py-3 rounded-2xl" />
            </div>
        </div>
    </section>

    {{-- Technologies --}}
    @include('sections.technologies-we-use', [
        'techs' => $techs,
        'techHeading' => 'Technologies We Use for App Development',
        'techIntro' => 'We choose the right mix for your app, from the screens to the database.',
    ])

    {{-- Process --}}
    @include('sections.working-process', [
        'processSteps' => $process,
        'processHeading' => 'From Idea to',
        'processHighlight' => 'App Store',
        'processIntro' => 'Four clear steps, and you can try the app on your own phone before it goes live.',
    ])

    {{-- Android and iOS publishing --}}
    <section class="py-24 border-b border-outline-variant/30">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-foreground mb-6">
                    We Develop and Publish for <span class="text-gradient">Android and iOS</span>
                </h2>
                <p class="text-xl max-w-3xl mx-auto">
                    From the first screen to the store listing, we handle both platforms for you.
                </p>
            </div>
            <div class="grid md:grid-cols-2 gap-8">
                @foreach ($stores as $store)
                    <div class="p-8 rounded-2xl border border-border bg-card">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-14 h-14 rounded-2xl bg-primary/10 text-primary flex items-center justify-center">
                                <x-dynamic-component :component="'icons.' . $store['icon']" class="w-7 h-7" />
                            </span>
                            <x-icons.chevron-right class="w-5 h-5 text-muted-foreground" />
                            <span class="w-14 h-14 rounded-2xl bg-primary/10 text-primary flex items-center justify-center">
                                <x-dynamic-component :component="'icons.' . $store['store_icon']" class="w-7 h-7" />
                            </span>
                        </div>
                        <h3 class="text-2xl font-bold mb-3">{{ $store['title'] }}</h3>
                        <p class="leading-relaxed mb-6">{{ $store['description'] }}</p>
                        <ul class="space-y-3 text-sm">
                            @foreach ($store['points'] as $point)
                                <li class="flex items-start gap-2">
                                    <x-icons.check class="w-5 h-5 shrink-0 text-primary" /> {{ $point }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
            <p class="text-center text-sm text-muted-foreground mt-8">
                Your app is published under your own developer accounts. Google and Apple charge their own account fees
                and make the final approval decision.
            </p>
        </div>
    </section>

    {{-- FAQs --}}
    @include('sections.faqs')

    {{-- Apps we have built --}}
    <section class="py-24 border-b border-outline-variant/30">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-end gap-4 mb-12">
                <div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-foreground mb-4">Mobile Apps We Have Built</h2>
                    <p>Both are live on Google Play and the App Store.</p>
                </div>
                <a href="{{ route('portfolio') }}" class="shrink-0 text-primary font-bold hover:underline">View All Projects</a>
            </div>
            <div class="grid md:grid-cols-2 gap-8">
                @foreach ($projects as $project)
                    <a href="{{ route($project['route']) }}"
                        class="group rounded-2xl border border-border bg-card overflow-hidden transition-all hover:border-primary/30">
                        <div class="aspect-[16/10] overflow-hidden">
                            <img src="{{ asset($project['cover']) }}" alt="{{ $project['name'] }} screens" loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition-all duration-700">
                        </div>
                        <div class="p-8">
                            <h3 class="text-xl font-bold text-foreground mb-2 group-hover:text-primary transition-colors">{{ $project['name'] }}</h3>
                            <p class="text-sm">{{ $project['summary'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Footer Contact --}}
    @include('sections.contact')
@endsection
