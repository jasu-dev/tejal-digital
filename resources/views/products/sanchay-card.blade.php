@php
    $product = config('products.items.sanchay-card');
    $apps = config('products.apps');
    $pageUrl = \App\Support\SiteUrl::to('products/sanchay-card');

    $modules = [
        ['icon' => 'time', 'title' => 'Shifts and nozzles', 'description' => 'Assign staff to nozzles and record opening and closing meter readings for each shift.'],
        ['icon' => 'activity', 'title' => 'Sales and day closing', 'description' => 'Match fuel sales with cash, card and UPI collections, then close the day.'],
        ['icon' => 'factory', 'title' => 'Tanks and fuel stock', 'description' => 'Track dip readings and tanker deliveries, and compare book stock with actual stock.'],
        ['icon' => 'users', 'title' => 'Staff and salary', 'description' => 'Location-based attendance, overtime and salary in one place.'],
        ['icon' => 'truck', 'title' => 'Credit and fleet customers', 'description' => 'Keep account balances, vehicle-wise fuel records and overdue payments under control.'],
        ['icon' => 'star', 'title' => 'Loyalty and rewards', 'description' => 'Give points on every fill and let customers redeem them for the gifts you choose.'],
        ['icon' => 'security', 'title' => 'Fraud detection', 'description' => 'Flags unusual point entries, such as repeated points to the same number, for you to review.'],
        ['icon' => 'dashboard', 'title' => 'Reports and audit trail', 'description' => 'See sales, stock and staff reports, with a record of who changed what.'],
    ];

    $steps = [
        ['icon' => 'users', 'title' => 'Start the shift', 'description' => 'Assign staff to nozzles and record the opening meter readings.'],
        ['icon' => 'activity', 'title' => 'Record sales', 'description' => 'Match fuel sales with cash, card, UPI and credit collections.'],
        ['icon' => 'star', 'title' => 'Reward customers', 'description' => 'Staff scan the QR card and add points for the fill.'],
        ['icon' => 'dashboard', 'title' => 'Close the day', 'description' => 'Review readings, stock and collections, then close the day.'],
    ];

    $faqs = [
        ['question' => 'Is there a mobile app?', 'answer' => 'Yes. There are two apps, one for customers and one for pump staff. Both are available for Android and iOS.'],
        ['question' => 'Can staff add points if a customer does not have the QR card with them?', 'answer' => 'Yes. Staff can also find the customer by phone number.'],
        ['question' => 'How are wrong or fake point entries caught?', 'answer' => 'Staff take a meter photo when adding points, and the software flags unusual entries, such as repeated points to the same number, for you to review.'],
        ['question' => 'How does staff attendance work?', 'answer' => 'Staff mark attendance from the app. It checks their distance from the pump and includes a selfie.'],
        ['question' => 'Can I manage credit and fleet customers?', 'answer' => 'Yes. You can keep account balances, vehicle-wise fuel records and overdue payments in one place.'],
        ['question' => 'How much does Sanchay Card cost?', 'answer' => 'Request a demo and tell us about your pump. We will show you the software and share the pricing.'],
    ];

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'SoftwareApplication',
                'name' => $product['name'],
                'url' => $pageUrl,
                'sameAs' => $product['website'],
                'description' => $product['summary'],
                'image' => \App\Support\SiteUrl::to($product['image']),
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web, Android, iOS',
                'creator' => ['@type' => 'Organization', 'name' => 'Tejal Digital', 'url' => \App\Support\SiteUrl::to('/')],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => \App\Support\SiteUrl::to('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => \App\Support\SiteUrl::to('products')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $product['name'], 'item' => $pageUrl],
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
    <title>Sanchay Card | Petrol Pump Management & Loyalty Software</title>
    <meta name="description"
        content="Sanchay Card is petrol pump software for sales, shifts, stock, staff and credit customers, with a loyalty program and Android and iOS apps. Request a demo.">
    <link rel="canonical" href="@siteUrl">
    <meta property="og:title" content="Sanchay Card | Petrol Pump Management & Loyalty Software">
    <meta property="og:description" content="{{ $product['summary'] }}">
    <meta property="og:url" content="@siteUrl">
    <meta property="og:image" content="{{ asset($product['image']) }}">
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
    @include('products.partials.hero', [
        'logo' => ['assets/products/sanchay-card/logo.webp', 351, 126],
        'heading' => 'Petrol Pump Management',
        'highlight' => 'and Loyalty Software',
        'tags' => [
            ['mobile', 'Platforms', 'Web, Android & iOS'],
            ['star', 'Loyalty', 'QR Card & Points'],
        ],
    ])

    @include('products.partials.modules', ['modulesIntro' => 'Daily pump work, staff, stock and customer loyalty, together in one system.'])

    @include('products.partials.screens', ['screens' => [
        ['assets/products/sanchay-card/dashboard.webp', 'Sanchay Card dashboard with fuel sales, customers and points', 'The whole day at a glance', 'Fuel sales, customers and points on one dashboard.'],
        ['assets/products/sanchay-card/shift-review.webp', 'Sanchay Card shift review with nozzle meter readings and collections', 'Shift review', 'Nozzle readings and collections side by side.'],
    ]])

    {{-- Apps --}}
    <section class="py-24 border-b border-outline-variant/30">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-foreground mb-6">
                    Two Apps, <span class="text-gradient">One System</span>
                </h2>
                <p class="text-xl max-w-3xl mx-auto">Both apps work with the same Sanchay Card software and are available for Android and iOS.</p>
            </div>
            <div class="grid md:grid-cols-2 gap-8">
                @foreach ($apps as $app)
                    <article class="group rounded-2xl border border-border bg-card overflow-hidden flex flex-col transition-all hover:border-primary/30">
                        <div class="overflow-hidden">
                            <img src="{{ asset($app['cover']) }}" alt="{{ $app['name'] }} screens" width="1280" height="800" loading="lazy"
                                class="w-full h-auto group-hover:scale-105 transition-all duration-700">
                        </div>
                        <div class="p-8 flex flex-col flex-1">
                            <h3 class="text-xl font-bold mb-2">{{ $app['name'] }}</h3>
                            <p class="text-sm leading-relaxed mb-5">{{ $app['summary'] }}</p>
                            <x-store-links :mobile-app="$app" class="mb-5" />
                            <a href="{{ route($app['route']) }}" class="mt-auto inline-flex items-center gap-1 text-sm font-semibold text-primary">
                                How we built it<span class="sr-only">: {{ $app['name'] }}</span> <x-icons.chevron-right class="w-4 h-4" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @include('sections.working-process', [
        'processSteps' => $steps,
        'processBadge' => 'How It Works',
        'processHeading' => 'A Day at the Pump,',
        'processHighlight' => 'Made Simple',
        'processIntro' => 'From the first shift to the day closing, each step has its place.',
    ])

    @include('products.partials.closing')

    @include('sections.contact')
@endsection
