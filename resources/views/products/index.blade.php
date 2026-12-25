@extends('layouts.app')

@section('head')
    <title>Our Software Products | Tejal Digital</title>
    <meta name="description"
        content="Ready-made software built by Tejal Digital: Sanchay Card for petrol pumps and ShiftSetu for packers and movers. Request a demo.">
    <link rel="canonical" href="@siteUrl">
    <meta property="og:title" content="Our Software Products | Tejal Digital">
    <meta property="og:description" content="Ready-made software built by Tejal Digital, with web dashboards and mobile apps.">
    <meta property="og:url" content="@siteUrl">
    <meta property="og:image" content="{{ asset('assets/images/og-image.png') }}">
@endsection

@section('content')
    <section
        class="relative -mt-20 pt-36 md:pt-44 pb-16 px-4 text-center bg-cover bg-center bg-no-repeat border-b border-outline-variant/30"
        style="background-image: url('{{ asset('assets/images/hero-gradient-bg.png') }}')">
        <h1 class="text-4xl md:text-6xl font-bold tracking-tight leading-[1.05] max-w-4xl mx-auto mb-5">
            Software Products by Tejal Digital
        </h1>
        <p class="text-foreground/80 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
            Software we designed and developed for specific industries, with web dashboards and mobile apps.
        </p>
    </section>

    @include('sections.products')
    @include('sections.contact')
@endsection
