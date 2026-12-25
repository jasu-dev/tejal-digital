{{-- FAQs and the other products. Needs $product and $faqs --}}
@include('sections.faqs')

<section class="py-24 border-b border-outline-variant/30">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between items-end gap-4 mb-12">
            <div>
                <h2 class="text-3xl lg:text-4xl font-bold text-foreground mb-4">More From Our Products</h2>
                <p>Ready-made software for other industries.</p>
            </div>
            <a href="{{ route('products.index') }}" class="shrink-0 text-primary font-bold hover:underline">View All Products</a>
        </div>
        <div class="grid gap-8">
            @foreach (collect(config('products.items'))->where('name', '!=', $product['name']) as $slug => $other)
                <a href="{{ route('products.' . $slug) }}"
                    class="group grid md:grid-cols-2 items-center rounded-2xl border border-border bg-card overflow-hidden transition-all hover:border-primary/30">
                    <div class="overflow-hidden">
                        <img src="{{ asset($other['image']) }}" alt="{{ $other['alt'] }}" width="1280" height="800" loading="lazy"
                            class="w-full h-auto group-hover:scale-105 transition-all duration-700">
                    </div>
                    <div class="p-8 lg:p-12">
                        <span class="text-xs font-bold uppercase tracking-wider text-primary block mb-2">{{ $other['category'] }}</span>
                        <h3 class="text-2xl font-bold text-foreground mb-3 group-hover:text-primary transition-colors">{{ $other['name'] }}</h3>
                        <p class="leading-relaxed mb-5">{{ $other['summary'] }}</p>
                        <span class="inline-flex items-center gap-2 text-sm font-semibold text-primary">Explore {{ $other['name'] }} <x-icons.go class="w-4 h-4" /></span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
