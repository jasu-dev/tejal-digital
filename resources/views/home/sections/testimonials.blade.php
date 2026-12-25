@php
    // Real client feedback only. Shown in two rows that scroll in opposite directions.
    // Optional per testimonial: 'photo' (path in public/) and 'linkedin' (profile URL) — shown when set
    $testimonials = [
        [
            'initials' => 'AT',
            'name' => 'Animesh Tripathi',
            'role' => 'Laravel Development',
            'quote' =>
                'Tejal Digital has been an outstanding development partner, delivering top-notch Laravel applications with reliability and precision. Highly recommended!',
        ],
        [
            'initials' => 'KK',
            'name' => 'Krishna Kant Soni',
            'role' => 'LMS Development',
            'quote' =>
                'Built a powerful and seamless LMS platform for us using Laravel. Their expertise, responsiveness, and attention to detail truly exceeded our expectations!',
        ],
        [
            'initials' => 'PF',
            'name' => 'Promofusion360',
            'role' => 'Web Application Development',
            'quote' =>
                'Delivered an excellent Laravel platform that lets users earn by watching videos. The system is smooth, secure, and perfectly tailored to our model!',
        ],
        [
            'initials' => 'RS',
            'name' => 'Rohit Sharma',
            'role' => 'Website Development',
            'quote' =>
                'Had a great experience working with the team. They understood our business requirements and developed a clean, professional website. Communication was smooth throughout the project, and they were always available for any changes.',
        ],
        [
            'initials' => 'AJ',
            'name' => 'Ankit Jain',
            'role' => 'Mobile App Development',
            'quote' =>
                'We wanted a simple and user-friendly mobile app for our business. The team understood our idea and implemented it very well. Really happy with the app performance and the support provided after development.',
        ],
        [
            'initials' => 'PA',
            'name' => 'Priya Agarwal',
            'role' => 'E-commerce Development',
            'quote' =>
                'They developed our online store exactly the way we wanted. The design looks professional, and managing products and orders is quite easy now. Overall, a very good experience working with them.',
        ],
        [
            'initials' => 'SC',
            'name' => 'Sandeep Choudhary',
            'role' => 'Custom Software Development',
            'quote' =>
                'Earlier, we were managing most of our business operations manually. They developed custom software according to our requirements, which has saved us a lot of time. Really appreciate their technical knowledge and ongoing support.',
        ],
        [
            'initials' => 'MP',
            'name' => 'Manish Patel',
            'role' => 'WordPress Development',
            'quote' =>
                'Very professional and supportive team. They developed a fast, mobile-friendly website for our business and completed everything within the agreed timeline. I also liked how patiently they handled our feedback and changes.',
        ],
    ];
    // Below 6 reviews, the second row repeats the first in a different order (hidden from screen readers)
    $repeatRow = count($testimonials) < 6;
    $rows = $repeatRow
        ? [$testimonials, [...array_slice($testimonials, 2), ...array_slice($testimonials, 0, 2)]]
        : array_chunk($testimonials, (int) ceil(count($testimonials) / 2));
@endphp
<section class="py-10 sm:py-14 px-3 overflow-hidden border-b border-outline-variant/30">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-10" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 mb-6 rounded-full bg-primary/10 border border-primary/30 text-primary-500 backdrop-blur-xl">
            <span class="text-xs sm:text-sm font-semibold">Testimonials</span>
            </div>
            <h2 class="text-3xl lg:text-5xl font-bold mb-5 tracking-tight">
                What Our Clients Say
            </h2>
            <p class="text-md sm:text-lg text-muted-foreground max-w-3xl mx-auto">
                Founders and agencies trust us to deliver reliable software - on time and built to last.
            </p>
            <div class="inline-flex items-center gap-3 mt-6 rounded-full border border-border bg-card px-4 py-2 text-sm">
                <span class="flex text-amber-500">
                    @for ($i = 0; $i < 5; $i++)
                        <x-icons.star class="w-4 h-4 fill-current" />
                    @endfor
                </span>
                <span><strong>{{ config('staticdata.satisfaction') }}%</strong> client satisfaction across
                    {{ config('staticdata.projects') }}+ projects</span>
            </div>
            @if (config('staticdata.google_reviews_url'))
                <div class="mt-3">
                    <a href="{{ config('staticdata.google_reviews_url') }}" target="_blank" rel="noopener"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline">
                        Read our reviews on Google
                        <x-icons.go class="w-3.5 h-3.5" />
                    </a>
                </div>
            @endif
        </div>

        {{-- Scrolling rows: each track holds two identical halves, so moving it by 50% loops without a jump --}}
        <div class="space-y-6" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
            @foreach ($rows as $row)
                @php
                    $copies = 2 * (int) ceil(6 / count($row));
                    $isRepeat = $repeatRow && $loop->iteration > 1;
                @endphp
                <div class="testimonial-row mask-edges overflow-hidden">
                    <div class="testimonial-track flex w-max {{ $loop->even ? 'testimonial-track-reverse' : '' }}">
                        @for ($copy = 0; $copy < $copies; $copy++)
                            @foreach ($row as $item)
                                <div @if ($isRepeat || $copy > 0) aria-hidden="true" @endif
                                    class="{{ $isRepeat || $copy > 0 ? 'testimonial-copy' : '' }} w-[300px] sm:w-[380px] shrink-0 mr-6 rounded-2xl border border-border bg-card p-6 flex flex-col transition-colors duration-300 hover:border-primary/40">
                                    <div class="flex gap-1 mb-4 text-amber-500">
                                        @for ($i = 0; $i < 5; $i++)
                                            <x-icons.star class="w-4 h-4 fill-current" />
                                        @endfor
                                    </div>
                                    <blockquote class="text-foreground/90 text-sm sm:text-base leading-relaxed mb-6">
                                        {{ $item['quote'] }}
                                    </blockquote>
                                    <div class="mt-auto flex items-center gap-3">
                                        @if (!empty($item['photo']))
                                            <img src="{{ asset($item['photo']) }}" alt="{{ $item['name'] }}" loading="lazy"
                                                class="w-11 h-11 shrink-0 rounded-full object-cover border border-border">
                                        @else
                                            <div class="w-11 h-11 shrink-0 rounded-full bg-primary text-white flex items-center justify-center">
                                                <span class="font-bold text-sm tracking-tighter">{{ $item['initials'] }}</span>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-semibold flex items-center gap-1.5">
                                                {{ $item['name'] }}
                                                @if (!empty($item['linkedin']))
                                                    <a href="{{ $item['linkedin'] }}" target="_blank" rel="noopener"
                                                        @if ($isRepeat || $copy > 0) tabindex="-1" @endif
                                                        class="text-[#0A66C2] hover:opacity-80" aria-label="{{ $item['name'] }} on LinkedIn">
                                                        <x-icons.linkedin class="w-4 h-4" />
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="text-sm text-muted-foreground">{{ $item['role'] }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
