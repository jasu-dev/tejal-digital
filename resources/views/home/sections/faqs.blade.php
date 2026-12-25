@php
    $faqs = [
        ['question' => 'What does Tejal Digital do?', 'answer' => 'We design and develop business websites, online stores, mobile apps and custom software such as CRM, ERP and SaaS platforms. We also have ready-made software for petrol pumps and for packers and movers.'],
        ['question' => 'How much does a website, app or software cost?', 'answer' => 'It depends on the pages, features and integrations you need. Tell us your requirement and we will send a free, itemised quote before any work starts.'],
        ['question' => 'How long does a project take?', 'answer' => 'Most business websites take four to eight weeks. Online stores, mobile apps and custom software take longer. The timeline is written in your quote.'],
        ['question' => 'How do payments work?', 'answer' => 'Most projects start with a 50% advance, and the balance is paid before launch or handover. Larger projects can be split into milestones, as listed in your quote.'],
        ['question' => 'Who owns the website or app after it is built?', 'answer' => 'You do. Once all payments are cleared, you own the custom design and code we created for you. Domains, hosting and app store accounts stay in your name.'],
        ['question' => 'Do you work with clients outside Rajasthan?', 'answer' => 'Yes. We are based in Churu, Rajasthan, and work with clients across India over phone, WhatsApp and video calls. You can review the progress online before launch.'],
        ['question' => 'Do you provide support after launch?', 'answer' => 'Yes. You can choose a maintenance plan for updates, backups and changes, or contact us when you need a fix. You deal directly with the developer who built it.'],
    ];

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
        ], $faqs),
    ];
@endphp
@include('sections.faqs', [
    'faqHeading' => 'Questions?',
    'faqHighlight' => 'Clear Answers',
    'faqIntro' => 'What most clients ask us before starting a project.',
    'faqSpacing' => 'py-10 sm:py-14',
])
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
