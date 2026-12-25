@props([
    'topic' => null, // e.g. "mobile app development": opens WhatsApp with a message about it
    'icon' => 'w-5 h-5',
])
@php
    $url = $topic
        ? strtok(config('staticdata.whatsapp_url'), '?') . '?text=' . rawurlencode("Hi, I'm interested in {$topic}. Can we discuss?")
        : config('staticdata.whatsapp_url');
@endphp
<a href="{{ $url }}" target="_blank" rel="noopener"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 bg-[#118545] text-white font-medium hover:bg-[#0d6b38] transition-colors duration-300']) }}>
    <x-icons.whatsapp class="{{ $icon }} shrink-0" />
    {{ $slot->isEmpty() ? 'Chat on WhatsApp' : $slot }}
</a>
