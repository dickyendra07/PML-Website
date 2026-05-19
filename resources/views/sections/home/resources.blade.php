<section id="insight" class="reveal-section relative overflow-hidden bg-white py-16 md:py-20">
    @php
        $insights = [
            [
                'category' => 'Article',
                'title' => 'Understanding Bioequivalence Studies for Generic Drug Development',
                'image' => '/images/pml/hero/hero-babe-studies.png',
            ],
            [
                'category' => 'News',
                'title' => 'PML Supports Pharmaceutical Quality Assurance in Indonesia',
                'image' => '/images/pml/facilities-lab-main.png',
            ],
            [
                'category' => 'Publication',
                'title' => 'Scientific Documentation and Regulatory Readiness for CRO Projects',
                'image' => '/images/pml/hero/hero-clinical-trials.png',
            ],
        ];
    @endphp

    <div class="pml-hex-pattern pml-hex-fade-top absolute left-0 top-0 h-72 w-full opacity-[0.08]" aria-hidden="true"></div>

    <div class="pml-container relative">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                    Insight
                </p>

                <h2 class="mt-5 max-w-3xl text-3xl font-black leading-tight text-black md:text-5xl">
                    Latest insights from Pharma Metric Labs
                </h2>

                <p class="mt-6 max-w-2xl text-base leading-7 text-black/60">
                    Explore educational content, news, publications, and service-related updates from Pharma Metric Labs.
                </p>
            </div>

            <a href="#insight" class="btn-pml-outline inline-flex w-fit items-center justify-center rounded-full border border-pml-green px-7 py-3.5 text-sm font-extrabold text-pml-green">
                View Insight
            </a>
        </div>

        <div class="mt-8 flex items-center justify-between md:hidden">
            <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-pml-green">
                Swipe to explore
            </p>

            <div class="flex items-center gap-2" aria-hidden="true">
                <span class="h-2 w-6 rounded-full bg-pml-green"></span>
                <span class="h-2 w-2 rounded-full bg-pml-green/25"></span>
                <span class="h-2 w-2 rounded-full bg-pml-green/25"></span>
            </div>
        </div>

        <div class="insight-mobile-slider mt-8 flex gap-5 overflow-x-auto px-1 pb-4 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible md:px-0 md:pb-0">
            @foreach ($insights as $index => $item)
                <article style="--reveal-delay: {{ $index * 100 }}ms" class="reveal-item group overflow-hidden rounded-[28px] border border-black/5 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_70px_rgba(0,0,0,0.10)]">
                    <div class="relative overflow-hidden rounded-[22px] bg-pml-green-soft">
                        <img
                            src="{{ $item['image'] }}"
                            alt="{{ $item['title'] }}"
                            class="h-44 w-full object-cover transition duration-700 group-hover:scale-105"
                            loading="lazy"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-black/5 to-transparent"></div>
                    </div>

                    <div class="px-1 pb-2 pt-7">
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            {{ $item['category'] }}
                        </p>

                        <h3 class="mt-4 text-xl font-black leading-tight text-black">
                            {{ $item['title'] }}
                        </h3>

                        <a href="#insight" class="mt-7 inline-flex items-center gap-2 text-sm font-extrabold text-pml-red transition hover:gap-3">
                            Read more
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
