@props(['mobileApp'])
{{-- Google Play and App Store links for an entry of config('products.apps'). Not named $app: Laravel shares that name with every view. --}}
<div {{ $attributes->merge(['class' => 'flex flex-wrap gap-3']) }}>
    @foreach (['play_store' => 'Google Play', 'app_store' => 'App Store'] as $key => $store)
        @if (!empty($mobileApp[$key]))
            <a href="{{ $mobileApp[$key] }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 rounded-xl border border-border bg-card px-4 py-2.5 text-sm font-semibold hover:border-primary/40 hover:text-primary transition-colors">
                <x-icons.mobile class="w-4 h-4 text-primary" />
                {{ $store }}<span class="sr-only">: {{ $mobileApp['name'] }}</span>
            </a>
        @endif
    @endforeach
</div>
