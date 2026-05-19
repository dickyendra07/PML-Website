<section id="services" class="reveal-section relative overflow-hidden bg-pml-green-soft pt-40 pb-32 md:pt-56 md:pb-40">
    <div class="pml-hex-pattern pml-hex-fade-top absolute left-0 top-0 h-52 w-full opacity-[0.18]" aria-hidden="true"></div>

    <div class="pml-container relative">
        <div class="mx-auto max-w-4xl text-center">
            <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                Services
            </p>

            <h2 class="mt-4 text-3xl font-black leading-tight text-pml-green md:text-5xl">
                Integrated CRO Services for Pharmaceutical Development
            </h2>

            <p class="mx-auto mt-5 max-w-3xl text-base leading-7 text-black/65">
                From BA/BE studies and clinical trials to contract analysis and regulatory consultation,
                PML provides integrated CRO support for pharmaceutical, biotechnology, healthcare,
                food, beverage, cosmetic, and medical device companies.
            </p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @php
                $services = [
                    [
                        'title' => 'BA/BE Studies',
                        'href' => '/services/babe-studies',
                        'summary' => 'End-to-end BA/BE study support, from clinical conduct and bioanalysis to regulatory-ready reporting.',
                        'detail' => 'PML provides end-to-end BA/BE study support all in one place. Trusted by both local and international clients, our BE study reports have supported submissions to multiple global regulatory authorities, reflecting our commitment to quality, compliance, and reliable study execution.',
                        'icon' => '/images/pml/icons/icon-babe.svg',
                    ],
                    [
                        'title' => 'Clinical Trial Services',
                        'href' => '/services/clinical-trial',
                        'summary' => 'End-to-end clinical trial support with local expertise, hospital partnerships, and global study experience.',
                        'detail' => 'PML provides end-to-end clinical trial support all in one place. With experience across multiple therapeutic areas and partnerships with hospitals throughout Indonesia, PML has also contributed to global and multi-country clinical trials in compliance with local and international standards.',
                        'icon' => '/images/pml/icons/icon-clinical-trial.svg',
                    ],
                    [
                        'title' => 'Contract Analysis',
                        'href' => '/services/contract-analysis',
                        'summary' => 'Reliable analytical testing for product quality, safety, and regulatory compliance across multiple industries.',
                        'detail' => 'PML provides analytical testing services to support product quality, safety, and regulatory compliance for pharmaceutical, cosmetic, food, beverage, and medical device industries. Supported by experienced analysts and modern laboratory instruments, we offer reliable testing solutions for local and international clients across a wide range of analytical needs.',
                        'icon' => '/images/pml/icons/icon-contract-analysis.svg',
                    ],
                    [
                        'title' => 'Regulatory Consultation',
                        'href' => '/services/regulatory-consultation',
                        'summary' => 'Strategic regulatory support for registration, compliance, documentation, and submission readiness.',
                        'detail' => 'PML provides regulatory consultation services to support product registration, compliance, and regulatory strategy across pharmaceutical, healthcare, cosmetic, food, and beverage industries. Backed by experienced regulatory professionals and knowledge of local requirements, we help clients navigate the regulatory process more efficiently and confidently.',
                        'icon' => '/images/pml/icons/icon-regulatory-consultation.svg',
                    ],
                ];
            @endphp

            @foreach ($services as $index => $service)
                <article style="--reveal-delay: {{ $index * 90 }}ms" class="reveal-item group flex min-h-[340px] flex-col rounded-[32px] border border-black/5 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                    <div class="mb-7 flex h-14 w-14 items-center justify-center service-icon-box rounded-2xl bg-pml-green-soft transition group-hover:bg-pml-green md:h-16 md:w-16">
                        <span
                            class="block h-9 w-9 bg-pml-green transition group-hover:bg-white"
                            style="
                                -webkit-mask-image: url('{{ $service['icon'] }}');
                                mask-image: url('{{ $service['icon'] }}');
                                -webkit-mask-repeat: no-repeat;
                                mask-repeat: no-repeat;
                                -webkit-mask-position: center;
                                mask-position: center;
                                -webkit-mask-size: contain;
                                mask-size: contain;
                            "
                            aria-hidden="true"
                        ></span>
                    </div>

                    <h3 class="text-xl font-black leading-tight text-black">
                        {{ $service['title'] }}
                    </h3>

                    <details class="mt-6 rounded-2xl border border-pml-green/10 bg-pml-green-soft/50 p-4">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-xs font-extrabold uppercase tracking-[0.12em] text-pml-green">
                            Service details
                            <span class="text-base leading-none transition details-arrow" aria-hidden="true">+</span>
                        </summary>

                        <p class="mt-3 text-sm leading-6 text-black/60">
                            {{ $service['detail'] }}
                        </p>
                    </details>

                    <a href="{{ $service['href'] ?? '#contact' }}" class="btn-pml-link mt-auto pt-6 inline-flex text-sm font-extrabold text-pml-green">
                        Learn more →
                    </a>
                </article>
            @endforeach
        </div>

        <div class="h-20 md:h-28" aria-hidden="true"></div>
    </div>
</section>
