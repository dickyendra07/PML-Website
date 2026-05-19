<section class="relative min-h-[calc(100vh-80px)] overflow-hidden bg-black">
    @php
        $slides = [
            [
                'eyebrow' => 'CRO Services',
                'title' => 'Your Partner for End-to-End Clinical Research Success',
                'description' => 'Pharma Metric Labs supports pharmaceutical, biotechnology, medical device, food, beverage, and healthcare companies with integrated CRO services, from BA/BE studies and clinical trials to contract analysis and regulatory consultation.',
                'primary' => 'Request a Proposal',
                'primaryHref' => '#contact',
                'secondary' => 'Explore Our Services',
                'secondaryHref' => '#services',
                'image' => '/images/pml/hero-lab-hexagon.png',
            ],
            [
                'eyebrow' => 'BA/BE Studies',
                'title' => 'End-to-End BA/BE Study Support You Can Rely On',
                'description' => 'PML supports BA/BE studies from clinical conduct and bioanalysis to regulatory-ready reporting, helping sponsors move forward with quality, compliance, and confidence.',
                'primary' => 'Request a Proposal',
                'primaryHref' => '#contact',
                'secondary' => 'Explore BA/BE Services',
                'secondaryHref' => '#services',
                'image' => '/images/pml/hero/hero-babe-studies.png',
            ],
            [
                'eyebrow' => 'Clinical Trial Services',
                'title' => 'Clinical Trial Support Across the Entire Study Journey',
                'description' => 'From study planning and site coordination to monitoring, data management, and regulatory support, PML helps sponsors execute clinical research with reliable local expertise.',
                'primary' => 'Request a Proposal',
                'primaryHref' => '#contact',
                'secondary' => 'Explore Clinical Services',
                'secondaryHref' => '#services',
                'image' => '/images/pml/hero/hero-clinical-trials.png',
            ],
        ];
    @endphp

    <div class="js-hero-slider relative min-h-[calc(100vh-80px)]">
        @foreach ($slides as $index => $slide)
            <article
                class="hero-slide {{ $index === 0 ? 'is-active' : '' }} absolute inset-0 min-h-[calc(100vh-80px)] opacity-0 transition-opacity duration-700"
                data-hero-slide="{{ $index }}"
            >
                <div class="absolute inset-0" aria-hidden="true">
                    <img
                        src="{{ $slide['image'] }}"
                        alt=""
                        class="hero-kenburns h-full w-full object-cover opacity-60"
                    >

                    <div class="absolute inset-0 bg-gradient-to-r from-black/88 via-black/58 to-black/18"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-black/20"></div>
                    <div class="pml-hex-pattern-light absolute inset-0 opacity-[0.075]"></div>
                </div>

                <div class="pml-container relative flex min-h-[calc(100vh-80px)] items-center py-20">
                    <div class="hero-slide-content max-w-4xl">
                        <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-white backdrop-blur">
                            <span class="h-2 w-2 rounded-full bg-pml-green"></span>
                            {{ $slide['eyebrow'] }}
                        </div>

                        <h1 class="max-w-5xl text-4xl font-black leading-[1.04] tracking-tight text-white md:text-5xl lg:text-[54px] xl:text-[60px]">
                            {{ $slide['title'] }}
                        </h1>

                        <p class="mt-6 max-w-2xl text-base leading-7 text-white/75 md:text-lg">
                            {{ $slide['description'] }}
                        </p>

                        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                            <a href="#contact" class="btn-pml-primary inline-flex items-center justify-center rounded-full bg-white px-7 py-3.5 text-sm font-extrabold text-pml-green">
                                {{ $slide['primary'] }}
                            </a>

                            <a href="{{ $slide['secondaryHref'] }}" class="btn-pml-outline inline-flex items-center justify-center rounded-full border border-white/40 px-7 py-3.5 text-sm font-extrabold text-white">
                                {{ $slide['secondary'] }}
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach

        <button
            type="button"
            class="js-hero-prev absolute left-5 top-1/2 z-20 hidden h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-white/10 text-2xl font-light text-white backdrop-blur transition hover:bg-white hover:text-pml-green md:flex"
            aria-label="Previous hero slide"
        >
            ‹
        </button>

        <button
            type="button"
            class="js-hero-next absolute right-5 top-1/2 z-20 hidden h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-white/10 text-2xl font-light text-white backdrop-blur transition hover:bg-white hover:text-pml-green md:flex"
            aria-label="Next hero slide"
        >
            ›
        </button>

        <div class="absolute bottom-9 left-1/2 z-20 flex -translate-x-1/2 items-center gap-3">
            @foreach ($slides as $index => $slide)
                <button
                    type="button"
                    class="js-hero-dot h-2.5 w-2.5 rounded-full bg-white/50 transition data-[active=true]:w-8 data-[active=true]:bg-pml-green"
                    data-hero-dot="{{ $index }}"
                    data-active="{{ $index === 0 ? 'true' : 'false' }}"
                    aria-label="Go to hero slide {{ $index + 1 }}"
                ></button>
            @endforeach
        </div>
    </div>
</section>
