@php
    $product = config('products.items.shift-setu');
    $pageUrl = \App\Support\SiteUrl::to('products/shift-setu');

    $modules = [
        ['icon' => 'activity', 'title' => 'Quick booking', 'description' => 'Customer, two cities and a price are enough to create an order. Add the rest after the call.'],
        ['icon' => 'map-pin', 'title' => 'Customer tracking page', 'description' => 'Every order gets a tracking link. Customers see the status and history without logging in.'],
        ['icon' => 'planning', 'title' => 'Your own statuses', 'description' => 'Rename, reorder or add shipment statuses to match the way your team works.'],
        ['icon' => 'check', 'title' => 'Packing checklist', 'description' => 'List each item with its condition and mark it packed, loaded and delivered.'],
        ['icon' => 'truck', 'title' => 'Vehicles and team', 'description' => 'See which vehicles are free, and assign a vehicle, driver and crew to each order.'],
        ['icon' => 'briefcase', 'title' => 'Payments and invoices', 'description' => 'Record advances, payments and refunds, then print the GST invoice or download the PDF.'],
        ['icon' => 'dashboard', 'title' => 'Reports', 'description' => 'Orders, revenue, collections and outstanding amounts for any date range.'],
        ['icon' => 'security', 'title' => 'Roles and permissions', 'description' => 'Give owners, managers and staff their own logins and decide what each one can see.'],
    ];

    $steps = [
        ['icon' => 'activity', 'title' => 'Book', 'description' => 'Take the booking on the call. The order and tracking number are created for you.'],
        ['icon' => 'check', 'title' => 'Pack', 'description' => 'Tick off every item on the checklist as it is packed and loaded.'],
        ['icon' => 'map-pin', 'title' => 'Track', 'description' => 'Update the status and share one link, so the customer can follow the move.'],
        ['icon' => 'truck', 'title' => 'Deliver', 'description' => 'Record the delivery with a signature and photo, then the final payment and invoice.'],
    ];

    $faqs = [
        ['question' => 'How do customers track their shipment?', 'answer' => 'Every order gets a tracking number and a link. The customer opens the link and sees the current status and history. No account is needed.'],
        ['question' => 'Can I use my own shipment statuses?', 'answer' => 'Yes. You can rename, reorder, disable or add statuses to match the way your team works.'],
        ['question' => 'Do I need to install anything?', 'answer' => 'No. ShiftSetu runs in the browser on a computer, tablet or phone. Your team signs in with their own email and password.'],
        ['question' => 'Can I control what my staff can see?', 'answer' => 'Yes. Owners, managers and staff have different permissions, and you can change them or create your own roles.'],
        ['question' => 'Can customers see prices or internal notes?', 'answer' => 'No. The tracking page never shows prices, payments or internal notes. You also choose whether names and full addresses are shown.'],
        ['question' => 'How much does ShiftSetu cost?', 'answer' => 'It depends on the plan, as some features are part of certain plans. Request a demo and we will suggest the right one for you.'],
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
                'operatingSystem' => 'Web',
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
    <title>ShiftSetu | Packers and Movers Software</title>
    <meta name="description"
        content="ShiftSetu is packers and movers software for bookings, packing, vehicles, staff, payments and GST invoices, with a tracking page for customers. Request a demo.">
    <link rel="canonical" href="@siteUrl">
    <meta property="og:title" content="ShiftSetu | Packers and Movers Software">
    <meta property="og:description" content="{{ $product['summary'] }}">
    <meta property="og:url" content="@siteUrl">
    <meta property="og:image" content="{{ asset($product['image']) }}">
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
    @include('products.partials.hero', [
        'logo' => ['assets/products/shift-setu/logo.svg', 300, 60],
        'heading' => 'Packers and Movers',
        'highlight' => 'Management Software',
        'tags' => [
            ['map-pin', 'Customer Tracking', 'No Login Needed'],
            ['check', 'Billing', 'GST Invoices'],
        ],
    ])

    @include('products.partials.modules', ['modulesIntro' => 'From the first call to the final payment, every step of a move stays on one order.'])

    @include('products.partials.screens', ['screens' => [
        ['assets/products/shift-setu/order.webp', 'ShiftSetu order page with customer, shipment, pickup, delivery and payment details', 'One page for the whole move', 'Customer, route, team and payments, all on the same order.'],
        ['assets/products/shift-setu/packing.webp', 'ShiftSetu packing checklist with items, condition and status', 'Packing checklist', 'Follow every item, so nothing gets left behind.'],
        ['assets/products/shift-setu/invoice.webp', 'ShiftSetu invoice with charges, GST and balance due', 'Invoices with GST', 'Charges, amount paid and the balance due, ready to print or download.'],
        ['assets/products/shift-setu/reports.webp', 'ShiftSetu reports with order counts and monthly revenue', 'Reports', 'Orders, collections and outstanding payments for any date range.'],
    ]])

    {{-- Who it is for --}}
    <section class="py-24 border-b border-outline-variant/30">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-foreground mb-6">
                    Made for <span class="text-gradient">Every Kind of Move</span>
                </h2>
                <p class="text-xl max-w-3xl mx-auto">One system for the different jobs a moving company handles.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ([
                    'House Shifting' => 'Local and intercity moves, from one room to a full home.',
                    'Office Relocation' => 'Many items, several vehicles and a fixed deadline.',
                    'Vehicle Transport' => 'Cars and bikes, on their own or with a household move.',
                    'Storage' => 'Goods kept between pickup and final delivery.',
                ] as $title => $description)
                    <div class="relative p-8 rounded-2xl border border-border bg-card overflow-hidden">
                        <span class="text-xs font-bold uppercase tracking-wider block mb-2">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <h3 class="text-xl font-bold mb-3">{{ $title }}</h3>
                        <p class="text-sm leading-relaxed">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('sections.working-process', [
        'processSteps' => $steps,
        'processBadge' => 'How It Works',
        'processHeading' => 'From Booking',
        'processHighlight' => 'to Delivery',
        'processIntro' => 'Four steps, and everyone in your team works from the same order.',
    ])

    @include('products.partials.closing')

    @include('sections.contact')
@endsection
