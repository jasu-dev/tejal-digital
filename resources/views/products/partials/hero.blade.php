{{-- Product hero, same design as the service pages. Needs $product, $logo [path, width, height], $heading, $highlight and $tags (two of [icon, label, value]) --}}
<section class="relative pb-24 -mt-20 pt-35 overflow-hidden border-b border-border bg-cover"
    style="background-image: url('{{ asset('assets/images/background/doted.svg') }}')">
    <div class="relative max-w-7xl mx-auto px-6 lg:px-8">
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-sm">
                <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a></li>
                <li><x-icons.chevron-right class="w-4 h-4" /></li>
                <li><a href="{{ route('products.index') }}" class="hover:text-primary transition-colors">Products</a></li>
                <li><x-icons.chevron-right class="w-4 h-4" /></li>
                <li class="font-medium" aria-current="page">{{ $product['name'] }}</li>
            </ol>
        </nav>

        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-3 mb-5">
                    <img src="{{ asset($logo[0]) }}" alt="{{ $product['name'] }} logo" width="{{ $logo[1] }}" height="{{ $logo[2] }}" class="h-11 w-auto">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/10 border border-primary/30 text-primary-500 backdrop-blur-xl">
                        <span class="text-xs font-semibold">{{ $product['category'] }}</span>
                    </div>
                </div>
                <h1 class="text-3xl lg:text-5xl font-bold text-foreground mb-5">
                    {{ $heading }} <br>
                    <span class="text-gradient">{{ $highlight }}</span>
                </h1>
                <p class="text-xl leading-relaxed mb-8">{{ $product['summary'] }}</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('contact') }}">
                        <x-form.primary-button type="button" class="rounded-full">
                            Request a Demo
                            <span class="w-7 h-7 rounded-full bg-white flex items-center justify-center">
                                <x-icons.go class="w-4 h-4 text-foreground" />
                            </span>
                        </x-form.primary-button>
                    </a>
                    <x-whatsapp-button :topic="$product['name']" class="rounded-full px-5 py-2.5" />
                </div>
                <p class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm mt-6">
                    <span class="text-muted-foreground">Designed and developed by Tejal Digital</span>
                    <a href="{{ $product['website'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold text-primary hover:underline">
                        <x-icons.globe class="w-4 h-4" /> {{ parse_url($product['website'], PHP_URL_HOST) }}
                    </a>
                </p>
            </div>
            <div class="relative">
                <img src="{{ asset($product['image']) }}" alt="{{ $product['alt'] }}" width="1280" height="800"
                    class="w-full h-auto rounded-2xl border border-border/50">
                @foreach ($tags as [$icon, $label, $value])
                    <div class="absolute {{ $loop->first ? '-top-7 right-4 sm:right-10' : '-bottom-7 left-4 sm:left-10' }} flex items-center gap-2 rounded-xl border border-border bg-background/95 backdrop-blur-xl px-4 py-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-500/15 text-green-500">
                            <x-dynamic-component :component="'icons.' . $icon" class="w-4 h-4" />
                        </span>
                        <div class="text-xs">
                            <div class="text-muted-foreground">{{ $label }}</div>
                            <div class="font-semibold text-foreground">{{ $value }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
