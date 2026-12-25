{{-- Our products: used on the home page and /products. Items come from config/products.php --}}
<section id="products" class="py-14 sm:py-20 px-3 sm:px-6 lg:px-8 border-b border-outline-variant/30 scroll-mt-20">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12" data-aos="fade-up" data-aos-duration="800">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 mb-5 rounded-full bg-primary/10 border border-primary/30 text-primary-500 backdrop-blur-xl">
                <span class="text-xs sm:text-sm font-semibold">Our Products</span>
            </div>
            <h2 class="text-3xl lg:text-5xl font-bold tracking-tight mb-5">
                Ready-Made Software <span class="text-gradient">for Your Business</span>
            </h2>
            <p class="text-md sm:text-lg text-muted-foreground max-w-3xl mx-auto">
                Not every business needs custom software. These products are built and ready to set up.
            </p>
        </div>

        <div class="space-y-8">
            @foreach (config('products.items') as $key => $product)
                <article class="rounded-3xl border border-border bg-card overflow-hidden grid lg:grid-cols-2" data-aos="fade-up" data-aos-duration="800">
                    <a href="{{ route('products.' . $key) }}" class="flex items-center bg-[#dceaff] overflow-hidden" tabindex="-1" aria-hidden="true">
                        <img src="{{ asset($product['image']) }}" alt="{{ $product['alt'] }}" width="1280" height="800" loading="lazy"
                            class="w-full h-auto">
                    </a>
                    <div class="p-6 sm:p-10 flex flex-col justify-center">
                        <p class="text-xs font-semibold uppercase tracking-wider text-primary mb-2">{{ $product['category'] }}</p>
                        <h3 class="text-2xl sm:text-3xl font-bold tracking-tight mb-3">{{ $product['name'] }}</h3>
                        <p class="text-muted-foreground leading-relaxed mb-5">{{ $product['summary'] }}</p>
                        <ul class="space-y-2.5 mb-7 text-sm">
                            @foreach ($product['highlights'] as $highlight)
                                <li class="flex items-start gap-2">
                                    <x-icons.check class="w-4 h-4 mt-0.5 shrink-0 text-primary" />
                                    <span>{{ $highlight }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('products.' . $key) }}">
                                <x-form.primary-button type="button" class="w-full sm:w-auto justify-center px-6 py-3 rounded-xl">
                                    <span>Explore {{ $product['name'] }}</span>
                                    <x-icons.go class="w-4 h-4" />
                                </x-form.primary-button>
                            </a>
                            @if (!empty($product['website']))
                                <a href="{{ $product['website'] }}" target="_blank" rel="noopener"
                                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl border border-border text-sm font-semibold hover:border-primary/40 transition-colors">
                                    <x-icons.globe class="w-4 h-4 text-primary" /> Visit website
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
