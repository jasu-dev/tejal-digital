@props([
    'faqs' => [], // list of ['question' => ..., 'answer' => ...]
])
{{-- Click-to-open questions used on every page. The shared "name" lets only one stay open at a time. --}}
<div {{ $attributes->merge(['class' => 'space-y-4']) }}>
    @foreach ($faqs as $faq)
        <details name="faqs" class="group rounded-2xl border border-border bg-card transition-colors hover:border-primary/40" @if ($loop->first) open @endif>
            <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 cursor-pointer list-none [&::-webkit-details-marker]:hidden rounded-2xl focus-visible:outline-2 focus-visible:outline-primary">
                <h3 class="text-base sm:text-lg font-bold">{{ $faq['question'] }}</h3>
                <span class="w-8 h-8 shrink-0 rounded-full bg-primary/10 text-primary flex items-center justify-center transition-transform duration-300 group-open:rotate-45">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                </span>
            </summary>
            <p class="px-5 sm:px-6 pb-5 sm:pb-6 text-sm sm:text-base text-foreground/80 leading-relaxed">{{ $faq['answer'] }}</p>
        </details>
    @endforeach
</div>
