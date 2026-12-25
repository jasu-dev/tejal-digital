<section class="relative -mt-20 pt-20 pb-12 px-4 flex flex-col items-center text-sm bg-cover bg-center bg-no-repeat border-b border-outline-variant/30"
    style="background-image: url('{{ asset('assets/images/hero-gradient-bg.png') }}')">

    <a href="{{ route('portfolio') }}"
        class="group inline-flex items-center gap-2 px-4 py-2 mt-10 md:mt-24 bg-white/60 backdrop-blur-xl border border-white/40 rounded-full shadow-sm font-medium text-foreground hover:text-primary transition-colors">
        <x-icons.check class="w-4 h-4 text-primary" />
        {{ config('staticdata.projects') }}+ projects for {{ config('staticdata.clients') }}+ clients
        <x-icons.chevron-right class="w-4 h-4 text-primary group-hover:translate-x-0.5 transition-transform" />
    </a>

    <h1 class="text-4xl md:text-5xl lg:text-6xl text-center font-bold tracking-tight leading-[1.05] max-w-4xl mt-6 mb-5">
        Your Website, App & Software Development Partner
    </h1>
    <p class="text-foreground/80 text-base md:text-lg text-center max-w-2xl leading-relaxed">
        Tejal Digital is a founder-led studio from Rajasthan. You work directly with the developer, get a clear
        quote before we start, and have our support after launch.
    </p>

    <div class="flex flex-col justify-center sm:flex-row gap-3 mt-8 w-full sm:w-auto">
        <a href="{{ route('contact') }}" class="w-full sm:w-auto">
            <x-form.primary-button type="button"
                class="w-full justify-center px-7 py-3.5 rounded-2xl text-base shadow-lg shadow-primary-500/25">
                <span>Get a Free Project Quote</span>
                <x-icons.go class="w-4 h-4" />
            </x-form.primary-button>
        </a>
        <x-whatsapp-button class="px-7 py-3.5 rounded-2xl text-base" />
        <a href="{{ route('portfolio') }}" class="w-full sm:w-auto">
            <x-form.secondary-button type="button" class="w-full justify-center px-7 py-3.5 rounded-2xl text-base">
                <x-icons.play class="w-4 h-4" />
                <span>View Our Work</span>
            </x-form.secondary-button>
        </a>
    </div>

    <ul class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 mt-6 text-foreground/70">
        <li class="flex items-center gap-1.5"><x-icons.check class="w-4 h-4 text-primary" /> Free consultation</li>
        <li class="flex items-center gap-1.5"><x-icons.check class="w-4 h-4 text-primary" /> Reply within 2 hours</li>
        <li class="flex items-center gap-1.5"><x-icons.check class="w-4 h-4 text-primary" /> {{ config('staticdata.experience_years') }}+ years experience</li>
        <li class="flex items-center gap-1.5"><x-icons.check class="w-4 h-4 text-primary" /> MSME registered</li>
    </ul>
</section>
