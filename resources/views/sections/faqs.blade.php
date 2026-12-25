{{-- Needs $faqs. Optional: 'faqHeading', 'faqHighlight', 'faqIntro', 'faqSpacing' --}}
<section class="{{ $faqSpacing ?? 'py-24' }} px-3 sm:px-6 lg:px-8 border-b border-outline-variant/30">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-10" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 mb-6 rounded-full bg-primary/10 border border-primary/30 text-primary-500 backdrop-blur-xl">
                <span class="text-xs sm:text-sm font-semibold">FAQs</span>
            </div>
            <h2 class="text-3xl lg:text-5xl font-bold tracking-tight">
                {{ $faqHeading ?? 'Frequently Asked' }} <span class="text-gradient">{{ $faqHighlight ?? 'Questions' }}</span>
            </h2>
            @isset($faqIntro)
                <p class="text-md sm:text-lg text-muted-foreground max-w-2xl mx-auto mt-5">{{ $faqIntro }}</p>
            @endisset
        </div>
        <x-faq-list :faqs="$faqs" data-aos="fade-up" data-aos-duration="800" />
    </div>
</section>
