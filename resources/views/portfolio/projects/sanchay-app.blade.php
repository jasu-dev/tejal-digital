{{-- Case study shared by both Sanchay Card apps. The route passes $appKey: customer or staff. --}}
@php
    $app = config("products.apps.{$appKey}");
    $other = config('products.apps.' . ($appKey === 'customer' ? 'staff' : 'customer'));

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'MobileApplication',
        'name' => $app['name'],
        'description' => $app['summary'],
        'image' => \App\Support\SiteUrl::to($app['cover']),
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem' => 'Android, iOS',
        'installUrl' => [$app['play_store'], $app['app_store']],
        'creator' => ['@type' => 'Organization', 'name' => 'Tejal Digital', 'url' => \App\Support\SiteUrl::to('/')],
    ];
@endphp

@extends('layouts.app')

@section('head')
    <title>{{ $app['name'] }} | Mobile App Case Study</title>
    <meta name="description" content="{{ $app['seo_description'] }}">
    <link rel="canonical" href="@siteUrl">
    <meta property="og:title" content="{{ $app['name'] }} | Tejal Digital">
    <meta property="og:description" content="{{ $app['summary'] }}">
    <meta property="og:url" content="@siteUrl">
    <meta property="og:image" content="{{ asset($app['cover']) }}">
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
    {{-- Hero --}}
    <section class="border-b border-border bg-gradient-to-b from-primary-50/60 to-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-14 md:pt-14 md:pb-20">
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex flex-wrap items-center gap-1.5 text-sm text-muted-foreground">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a></li>
                    <li><x-icons.chevron-right class="w-3.5 h-3.5" /></li>
                    <li><a href="{{ route('portfolio') }}" class="hover:text-primary transition-colors">Portfolio</a></li>
                    <li><x-icons.chevron-right class="w-3.5 h-3.5" /></li>
                    <li class="text-foreground font-medium" aria-current="page">{{ $app['name'] }}</li>
                </ol>
            </nav>
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-center">
                <div>
                    <p class="inline-flex items-center gap-1.5 rounded-full bg-primary/10 text-primary-700 px-3 py-1 text-sm font-semibold mb-4">
                        <x-icons.mobile class="w-4 h-4" /> Mobile Application Development
                    </p>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight mb-5">
                        Sanchay Card <span class="text-gradient">{{ $app['short'] }}</span>
                    </h1>
                    <p class="text-lg text-foreground/80 leading-relaxed mb-6">{{ $app['summary'] }}</p>
                    <x-store-links :mobile-app="$app" class="mb-6" />
                    <ul class="flex flex-wrap gap-2" aria-label="Technology">
                        @foreach ($app['tags'] as $tag)
                            <li class="rounded-full bg-zinc-100 text-zinc-700 text-xs font-medium px-2.5 py-1">{{ $tag }}</li>
                        @endforeach
                    </ul>
                </div>
                <img src="{{ asset($app['cover']) }}" alt="{{ $app['name'] }} screens" width="1280" height="800"
                    class="w-full h-auto rounded-3xl shadow-xl">
            </div>
        </div>
    </section>

    {{-- Challenge and solution --}}
    <section class="py-14 sm:py-20 px-4 sm:px-6 lg:px-8 border-b border-outline-variant/30">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-6">
            <div class="rounded-2xl border border-border bg-card p-6 sm:p-8">
                <h2 class="text-2xl font-bold mb-3">The Challenge</h2>
                <p class="text-foreground/75 leading-relaxed">{{ $app['challenge'] }}</p>
            </div>
            <div class="rounded-2xl border border-primary/20 bg-primary-50/50 p-6 sm:p-8">
                <h2 class="text-2xl font-bold mb-3">What We Built</h2>
                <p class="text-foreground/75 leading-relaxed">{{ $app['solution'] }}</p>
            </div>
        </div>
    </section>

    {{-- Screens --}}
    <section class="py-14 sm:py-20 px-4 sm:px-6 lg:px-8 border-b border-outline-variant/30">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-3xl lg:text-4xl font-bold tracking-tight text-center mb-10">Inside the App</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-10">
                @foreach ($app['screens'] as $screen)
                    <img src="{{ asset($screen['image']) }}" alt="{{ $screen['alt'] }}" width="360" height="760" loading="lazy"
                        class="w-full max-w-[280px] h-auto mx-auto rounded-[2rem] border-[6px] border-zinc-900 bg-white shadow-xl {{ $loop->last ? 'max-md:col-span-2 max-md:max-w-[calc(50%-0.5rem)]' : '' }}">
                @endforeach
            </div>
            <p class="text-sm text-muted-foreground text-center mt-6">Sample data shown.</p>
        </div>
    </section>

    {{-- Features --}}
    <section class="py-14 sm:py-20 px-4 sm:px-6 lg:px-8 border-b border-outline-variant/30">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl lg:text-4xl font-bold tracking-tight text-center mb-10">Key Features</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($app['features'] as $feature)
                    <div class="rounded-2xl border border-border bg-card p-6">
                        <span class="w-11 h-11 mb-4 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                            <x-dynamic-component :component="'icons.' . $feature['icon']" class="w-5 h-5" />
                        </span>
                        <h3 class="font-bold text-lg mb-2">{{ $feature['title'] }}</h3>
                        <p class="text-sm text-foreground/75 leading-relaxed">{{ $feature['description'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="flex flex-col sm:flex-row flex-wrap justify-center gap-3 mt-10">
                <a href="{{ route('contact') }}">
                    <x-form.primary-button type="button" class="w-full sm:w-auto justify-center px-6 py-3 rounded-xl">
                        <span>Build an App Like This</span>
                        <x-icons.go class="w-4 h-4" />
                    </x-form.primary-button>
                </a>
                <x-whatsapp-button :topic="'an app like ' . $app['name']" class="px-6 py-3 rounded-xl" />
                <a href="{{ route($other['route']) }}"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl border border-border bg-card text-sm font-semibold hover:border-primary/40 transition-colors">
                    See the {{ $other['short'] }}
                </a>
                <a href="{{ route('products.sanchay-card') }}"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl border border-border bg-card text-sm font-semibold hover:border-primary/40 transition-colors">
                    About Sanchay Card
                </a>
            </div>
        </div>
    </section>

    @include('sections.contact')
@endsection
