{{-- Needs $product and $screens: [image path, alt, title, caption] --}}
<section class="py-24 border-b border-outline-variant/30">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold text-foreground mb-6">
                See {{ $product['name'] }} <span class="text-gradient">in Action</span>
            </h2>
            <p class="text-xl max-w-3xl mx-auto">Real screens from the software, shown with sample data.</p>
        </div>
        <div class="grid md:grid-cols-2 gap-8 mb-14">
            @foreach ($screens as [$file, $alt, $title, $caption])
                <figure class="group rounded-2xl border border-border bg-card overflow-hidden transition-all hover:border-primary/30">
                    <div class="overflow-hidden border-b border-border">
                        <img src="{{ asset($file) }}" alt="{{ $alt }}" loading="lazy"
                            class="w-full h-auto group-hover:scale-105 transition-all duration-700">
                    </div>
                    <figcaption class="p-8">
                        <h3 class="text-xl font-bold text-foreground mb-2">{{ $title }}</h3>
                        <p class="text-sm">{{ $caption }}</p>
                    </figcaption>
                </figure>
            @endforeach
        </div>
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="{{ route('contact') }}">
                <x-form.primary-button type="button" class="w-full sm:w-auto justify-center px-7 py-3 rounded-2xl">
                    <span>Request a Demo</span>
                    <x-icons.go class="w-4 h-4" />
                </x-form.primary-button>
            </a>
            <x-whatsapp-button :topic="$product['name']" class="px-7 py-3 rounded-2xl" />
        </div>
    </div>
</section>
