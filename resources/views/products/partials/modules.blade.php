{{-- Needs $modules and $modulesIntro --}}
<section class="py-24 border-b border-outline-variant/30">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold text-foreground mb-6">
                Everything You Can <span class="text-gradient">Manage</span>
            </h2>
            <p class="text-xl max-w-3xl mx-auto">{{ $modulesIntro }}</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach ($modules as $module)
                <div class="relative p-8 rounded-2xl border border-border bg-card overflow-hidden">
                    <div class="w-14 h-14 bg-primary/10 text-primary rounded-full mb-6 flex items-center justify-center">
                        <x-dynamic-component :component="'icons.' . $module['icon']" class="w-6 h-6" />
                    </div>
                    <h3 class="text-xl font-bold mb-3">{{ $module['title'] }}</h3>
                    <p class="text-sm leading-relaxed">{{ $module['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
