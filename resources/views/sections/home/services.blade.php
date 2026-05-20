<section id="services" class="relative overflow-hidden bg-pml-soft py-20 md:py-28">
    <div class="pml-container">
        <div class="mx-auto max-w-4xl text-center">
            <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                Services
            </p>

            <h2 class="mt-4 text-4xl font-black leading-tight text-pml-green md:text-6xl">
                Integrated CRO Services for Pharmaceutical Development
            </h2>

            <p class="mx-auto mt-6 max-w-3xl text-base leading-8 text-black/65">
                From BA/BE studies and clinical trials to contract analysis and regulatory consultation,
                PML provides integrated CRO support for pharmaceutical, biotechnology, healthcare, food,
                beverage, cosmetic, and medical device companies.
            </p>
        </div>

        @php
            $services = [
                [
                    'title' => 'BA/BE Studies',
                    'href' => '/services/babe-studies',
                    'summary' => 'End-to-end bioequivalence study support from clinical conduct and bioanalysis to regulatory-ready reporting.',
                    'detail' => 'PML supports pharmaceutical companies and generic manufacturers with integrated BA/BE study services, including clinical conduct, sample handling, bioanalysis, documentation, and accepted regulatory submission support.',
                    'icon' => '/images/pml/icons/icon-babe.svg',
                ],
                [
                    'title' => 'Clinical Trial Services',
                    'href' => '/services/clinical-trial',
                    'summary' => 'Clinical research support across planning, regulatory coordination, site management, monitoring, and medical writing.',
                    'detail' => 'PML helps sponsors execute clinical research projects through study document development, EC and regulatory submission, site feasibility, monitoring, data management, safety coordination, and study close-out support.',
                    'icon' => '/images/pml/icons/icon-clinical-trial.svg',
                ],
                [
                    'title' => 'Contract Analysis',
                    'href' => '/services/contract-analysis',
                    'summary' => 'Reliable analytical testing support for product quality, safety, compliance, and documentation needs.',
                    'detail' => 'PML provides contract analysis services for pharmaceutical and related products, supporting sample testing, method-based analysis, urgent analysis needs, documentation, and laboratory reporting for client projects.',
                    'icon' => '/images/pml/icons/icon-contract-analysis.svg',
                ],
                [
                    'title' => 'Regulatory Consultation',
                    'href' => '/services/regulatory-consultation',
                    'summary' => 'Regulatory affairs support for BPOM registration, ACTD documents, compliance, and submission readiness.',
                    'detail' => 'PML supports local and overseas companies with regulatory strategy, product registration, dossier gap analysis, ACTD preparation, halal compliance support, importation and licensing guidance, and clinical or BE study consultation.',
                    'icon' => '/images/pml/icons/icon-regulatory-consultation.svg',
                ],
            ];
        @endphp

        <div class="mt-14 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($services as $service)
                <article class="group flex h-full flex-col rounded-[34px] border border-black/5 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_70px_rgba(0,0,0,0.12)]">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-pml-green-soft text-pml-green transition group-hover:bg-pml-green group-hover:text-white">
                        <img
                            src="{{ $service['icon'] }}"
                            alt=""
                            class="h-8 w-8"
                            loading="lazy"
                        >
                    </div>

                    <h3 class="mt-7 text-2xl font-black leading-tight text-black">
                        {{ $service['title'] }}
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-black/65">
                        {{ $service['summary'] }}
                    </p>

                    <a
                        href="{{ $service['href'] }}"
                        class="mt-auto inline-flex items-center pt-7 text-sm font-extrabold text-pml-green"
                    >
                        Learn more
                        <span class="ml-2 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
