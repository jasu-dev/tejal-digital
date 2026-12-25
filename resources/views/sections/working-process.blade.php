@php
    // Optional when including: 'processSteps', 'processBadge', 'processHeading', 'processHighlight', 'processIntro'
    $processSteps ??= [
        ['icon' => 'deep-search', 'title' => 'Discovery', 'description' => 'Deep dive into your business goals, target audience, and market competition.'],
        ['icon' => 'design', 'title' => 'Design', 'description' => "Crafting cinematic interfaces that resonate with your brand's core values."],
        ['icon' => 'code', 'title' => 'Development', 'description' => 'Clean, tested code using proven frameworks like Laravel and WordPress.'],
        ['icon' => 'launch', 'title' => 'Deployment', 'description' => 'Strategic roll-out with performance monitoring and continuous optimization.'],
    ];
@endphp
<section class="py-10 sm:py-14 px-3 sm:px-6 lg:px-8 border-b border-outline-variant/30">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 mb-6 rounded-full bg-primary/10 border border-primary/30 text-primary-500 backdrop-blur-xl">
                <span class="text-xs sm:text-sm font-semibold">{{ $processBadge ?? 'How We Work' }}</span>
            </div>
            <h2 class="text-3xl lg:text-5xl font-bold tracking-tight mb-5">
                {{ $processHeading ?? 'A Clear Process,' }} <span class="text-gradient">{{ $processHighlight ?? 'No Surprises' }}</span>
            </h2>
            <p class="text-md sm:text-lg text-muted-foreground max-w-2xl mx-auto">
                {{ $processIntro ?? "You always know what's being built, when it ships and what it costs." }}
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
            <!-- Connector Lines (Desktop Only) -->
            <div class="hidden md:block absolute top-10 left-0 w-full h-0.5 bg-outline-variant/30 z-0"></div>
            @foreach ($processSteps as $step)
                <div class="relative z-10 group" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}" data-aos-duration="800">
                    <div
                        class="w-20 h-20 border border-border bg-card rounded-full flex items-center justify-center mb-8 group-hover:border-primary transition-all duration-500 mx-auto">
                        <x-dynamic-component :component="'icons.' . $step['icon']" class="w-6 h-6 text-primary" />
                    </div>
                    <div class="text-center">
                        <div class="text-primary text-sm font-bold uppercase tracking-[0.2em] mb-3">
                            {{ sprintf('%02d', $loop->iteration) }}. {{ $step['title'] }}
                        </div>
                        <p class="text-muted-foreground text-sm leading-relaxed max-w-[240px] mx-auto">{{ $step['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
