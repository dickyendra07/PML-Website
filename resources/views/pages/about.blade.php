<x-layouts.app
    title="About Us | Pharma Metric Labs"
    description="Learn about Pharma Metric Labs, an Indonesia-based CRO supporting pharmaceutical development through BA/BE studies, clinical trials, contract analysis, and regulatory consultation."
>
    @include('components.header')

    @php
        $heroImage = file_exists(public_path('images/pml/about-hero.png'))
            ? '/images/pml/about-hero.png'
            : (file_exists(public_path('images/pml/services/clinical-trial-cta.png'))
                ? '/images/pml/services/clinical-trial-cta.png'
                : '/images/pml/hero-lab-hexagon.png');

        $companyImage = file_exists(public_path('images/pml/about-company.png'))
            ? '/images/pml/about-company.png'
            : (file_exists(public_path('images/pml/services/contract-analysis-cta.png'))
                ? '/images/pml/services/contract-analysis-cta.png'
                : $heroImage);

        $timeline = [
            [
                'year' => '2005',
                'title' => 'PML established',
                'text' => 'Pharma Metric Labs was established with a clear purpose: to become a reliable scientific partner for pharmaceutical development in Indonesia. From the beginning, PML focused on building a disciplined CRO foundation supported by clinical, analytical, and documentation capabilities.',
            ],
            [
                'year' => '2007',
                'title' => 'First 15 local BE projects completed',
                'text' => 'PML completed its first 15 bioequivalence projects for local sponsors, marking an important early achievement in the company’s CRO journey. This milestone strengthened PML’s experience in supporting local pharmaceutical companies with study execution, bioanalysis, and regulatory-ready reporting.',
            ],
            [
                'year' => '2010',
                'title' => 'First international sponsor project',
                'text' => 'PML expanded its project experience by supporting its first international sponsor. This milestone reflected growing trust from overseas partners and positioned PML as an Indonesia-based CRO capable of supporting both local and international pharmaceutical development needs.',
            ],
            [
                'year' => '2013',
                'title' => 'Foreign BE Centre accreditation from NPRA Malaysia',
                'text' => 'PML received Foreign Bioequivalence Centre accreditation from the National Pharmaceutical Regulatory Agency Malaysia. This accreditation became an important trust signal for international sponsors and demonstrated PML’s commitment to accepted standards, reliable study conduct, and credible bioequivalence reporting.',
            ],
            [
                'year' => '20xx',
                'title' => 'Analytical laboratory expansion to East Jakarta',
                'text' => 'PML expanded its analytical laboratory operations to East Jakarta as part of its capability development. This transition supported a clearer separation between analytical and bioanalytical laboratory activities, creating a more focused and efficient operational structure for laboratory testing and bioanalysis workflows.',
            ],
            [
                'year' => '2024',
                'title' => 'Plenary accreditation from the Ministry of Health',
                'text' => 'PML received Plenary Accreditation from the Ministry of Health of the Republic of Indonesia. This recognition strengthened PML’s credibility as a clinical and laboratory service provider and reinforced the company’s commitment to quality standards, accountable processes, and reliable study operations.',
            ],
            [
                'year' => '2026',
                'title' => 'New facility relocation and BA/BE capacity expansion',
                'text' => 'PML relocated to a new facility to support larger and more efficient study operations. The move includes the expansion of BA/BE clinical site capacity from 40 beds to 70 beds, enabling PML to support bigger study requirements while improving operational flow, facility readiness, and project delivery capacity.',
            ],
        ];

        $values = [
            [
                'title' => 'Scientific excellence',
                'text' => 'Delivering services through strong experience, scientific discipline, and continuous innovation.',
                'icon' => 'science',
            ],
            [
                'title' => 'Quality and compliance',
                'text' => 'Maintaining rigorous standards to support reliable outcomes and accountable documentation.',
                'icon' => 'shield',
            ],
            [
                'title' => 'Customer-oriented collaboration',
                'text' => 'Working closely with sponsors to understand goals, timelines, and project requirements.',
                'icon' => 'network',
            ],
            [
                'title' => 'Global readiness',
                'text' => 'Supporting local and international clients with credible CRO services and accepted study outputs.',
                'icon' => 'global',
            ],
        ];

        $certifications = [
            [
                'title' => 'SNI ISO/IEC 17025:2017',
                'image' => file_exists(public_path('images/pml/certificates/iso-17025.png'))
                    ? '/images/pml/certificates/iso-17025.png'
                    : null,
            ],
            [
                'title' => 'Plenary Accreditation from the Ministry of Health of the Republic of Indonesia',
                'image' => file_exists(public_path('images/pml/certificates/akreditasi-paripurna.png'))
                    ? '/images/pml/certificates/akreditasi-paripurna.png'
                    : null,
            ],
            [
                'title' => 'Foreign Bioequivalence Centre Accreditation from the National Pharmaceutical Regulatory Agency Malaysia',
                'image' => file_exists(public_path('images/pml/certificates/npra.jpeg'))
                    ? '/images/pml/certificates/npra.jpeg'
                    : null,
            ],
        ];

        $facts = [
            [
                'number' => '20+',
                'count' => 20,
                'label' => 'years experience',
            ],
            [
                'number' => '1,500+',
                'count' => 1500,
                'label' => 'completed projects',
            ],
            [
                'number' => '3,500+',
                'count' => 3500,
                'label' => 'healthy volunteers database',
            ],
            [
                'number' => '190+',
                'count' => 190,
                'label' => 'validated bioanalytical methods',
            ],
        ];
    @endphp

    <main>
        <section class="relative overflow-hidden bg-black text-white">
            <div
                class="absolute inset-0 bg-cover bg-center opacity-90"
                style="background-image: url('{{ $heroImage }}');"
                aria-hidden="true"
            ></div>

            <div class="absolute inset-0 bg-black/50" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/88 via-black/58 to-black/20" aria-hidden="true"></div>
            <div class="pml-hex-pattern-light absolute inset-0 opacity-[0.08]" aria-hidden="true"></div>

            <div class="pml-container relative py-24 md:py-32">
                <nav class="mb-10 flex flex-wrap items-center gap-2 text-sm font-bold text-white/60" aria-label="Breadcrumb">
                    <a href="/" class="transition hover:text-white">Home</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-white">About Us</span>
                </nav>

                <div class="max-w-4xl">
                    <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-extrabold uppercase tracking-[0.16em] text-white shadow-sm backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-pml-green"></span>
                        About Pharma Metric Labs
                    </p>

                    <h1 class="mt-6 max-w-4xl text-4xl font-black leading-[1.04] tracking-tight text-white md:text-6xl lg:text-[68px]">
                        Indonesia-based CRO partner built for scientific excellence
                    </h1>

                    <p class="mt-6 max-w-2xl text-base leading-8 text-white/75 md:text-lg">
                        Pharma Metric Labs supports pharmaceutical and healthcare companies with BA/BE studies,
                        clinical trial services, contract analysis, and regulatory consultation.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a
                            href="#about-overview"
                            class="inline-flex items-center justify-center rounded-full bg-white px-7 py-4 text-sm font-extrabold text-pml-green shadow-[0_18px_40px_rgba(0,0,0,0.22)]"
                        >
                            Learn About PML
                        </a>

                        <a
                            href="#request-proposal"
                            data-proposal-modal
                            class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/5 px-7 py-4 text-sm font-extrabold text-white backdrop-blur transition hover:bg-white hover:text-pml-green"
                        >
                            Request a Proposal
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="about-overview" class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                    <div class="overflow-hidden rounded-[34px] bg-white p-3 shadow-[0_24px_70px_rgba(0,0,0,0.10)]">
                        <img
                            src="{{ $companyImage }}"
                            alt="Pharma Metric Labs scientific team and laboratory"
                            class="aspect-[4/3] w-full rounded-[26px] object-cover"
                            loading="lazy"
                        >
                    </div>

                    <div>
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            Company Overview
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                            Scientific CRO support for reliable pharmaceutical development
                        </h2>

                        <div class="mt-6 space-y-5 text-base leading-8 text-black/65">
                            <p>
                                Pharma Metric Labs is an Indonesia-based Contract Research Organization
                                supporting sponsors through integrated clinical, analytical, and regulatory
                                services. PML helps companies move from study planning to reliable execution,
                                accountable documentation, and regulatory-ready outcomes.
                            </p>

                            <p>
                                With experience across bioequivalence studies, clinical trial services,
                                contract analysis, and regulatory consultation, PML combines scientific
                                discipline, quality standards, multidisciplinary expertise, and responsive
                                project collaboration.
                            </p>
                        </div>

                        <div class="mt-8 rounded-[28px] bg-pml-green p-7 text-white shadow-[0_24px_60px_rgba(3,145,71,0.22)]">
                            <h3 class="text-2xl font-black">
                                Innovation, powered by scientific excellence.
                            </h3>
                            <p class="mt-3 text-sm leading-7 text-white/75">
                                The brand essence behind Pharma Metric Labs’ renewed identity and digital direction.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-14 grid gap-5 md:grid-cols-4">
                    @foreach ($facts as $fact)
                        <div class="rounded-[28px] border border-black/5 bg-white p-7 text-center shadow-sm">
                            <p
                                class="js-count-up text-4xl font-black text-pml-green md:text-5xl"
                                data-count="{{ $fact['count'] }}"
                                data-suffix="+"
                            >
                                0+
                            </p>
                            <p class="mt-2 text-sm font-extrabold leading-6 text-pml-green">{{ $fact['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="overflow-hidden bg-pml-soft py-20 md:py-28">
            <div class="pml-container">
                <div class="mx-auto max-w-4xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                        History / Milestones
                    </p>

                    <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                        A growing CRO journey built through experience and accreditation
                    </h2>

                    <p class="mx-auto mt-6 max-w-3xl text-base leading-7 text-black/65">
                        From early bioequivalence projects to expanded facilities and national accreditation,
                        PML continues to strengthen its capability for local and international sponsors.
                    </p>
                </div>

                <div class="js-about-timeline mx-auto mt-14 max-w-6xl" data-active-index="0">
                    <div class="relative">
                        <div class="absolute left-0 right-0 top-[35px] hidden h-px bg-black/10 lg:block"></div>

                        <div class="grid auto-cols-[150px] grid-flow-col gap-4 overflow-x-auto pb-4 md:auto-cols-[170px] lg:auto-cols-fr lg:grid-flow-row lg:grid-cols-7 lg:overflow-visible lg:pb-0">
                            @foreach ($timeline as $index => $item)
                                <button
                                    type="button"
                                    class="js-about-timeline-tab group relative flex min-h-[118px] flex-col items-center justify-center rounded-[22px] border border-black/5 bg-white px-4 py-4 text-center shadow-sm transition hover:-translate-y-1 hover:shadow-lg {{ $index === 0 ? 'is-active border-pml-green/25 bg-pml-green-soft' : '' }}"
                                    data-timeline-index="{{ $index }}"
                                    aria-label="Show milestone {{ $item['year'] }}"
                                >
                                    <span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-4 border-pml-soft bg-black/15 transition group-[.is-active]:bg-pml-green group-[.is-active]:shadow-[0_0_0_8px_rgba(3,145,71,0.10)]"></span>

                                    <span class="mt-4 text-lg font-black text-black/45 transition group-[.is-active]:text-pml-green">
                                        {{ $item['year'] }}
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-12 grid gap-10 lg:grid-cols-[1fr_0.75fr] lg:items-center">
                        <div class="relative min-h-[300px]">
                            @foreach ($timeline as $index => $item)
                                <article
                                    class="js-about-timeline-panel {{ $index === 0 ? 'block' : 'hidden' }}"
                                    data-timeline-panel="{{ $index }}"
                                >
                                    <div class="rounded-[34px] border border-black/5 bg-white p-8 shadow-sm md:p-10">
                                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                                            {{ $item['year'] }}
                                        </p>

                                        <h3 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                                            {{ $item['title'] }}
                                        </h3>

                                        <p class="mt-6 text-base leading-8 text-black/65">
                                            {{ $item['text'] }}
                                        </p>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="relative overflow-hidden rounded-[34px] bg-white p-8 text-center shadow-sm md:p-12">
                            <div class="pml-hex-pattern absolute inset-0 opacity-[0.06]" aria-hidden="true"></div>

                            @foreach ($timeline as $index => $item)
                                <div
                                    class="js-about-timeline-year relative {{ $index === 0 ? 'block' : 'hidden' }}"
                                    data-timeline-year="{{ $index }}"
                                >
                                    <p class="text-[76px] font-black leading-none text-pml-green md:text-[110px]">
                                        {{ $item['year'] }}
                                    </p>

                                    <p class="mt-4 text-sm font-extrabold uppercase tracking-[0.18em] text-black/40">
                                        PML Milestone
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-8 flex justify-center gap-3">
                        <button
                            type="button"
                            class="js-about-timeline-prev inline-flex h-12 w-12 items-center justify-center rounded-full border border-black/10 bg-white text-lg font-black text-black/45 transition hover:border-pml-green hover:text-pml-green"
                            aria-label="Previous milestone"
                        >
                            ←
                        </button>

                        <button
                            type="button"
                            class="js-about-timeline-next inline-flex h-12 w-12 items-center justify-center rounded-full border border-black/10 bg-white text-lg font-black text-pml-green transition hover:bg-pml-green hover:text-white"
                            aria-label="Next milestone"
                        >
                            →
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="grid gap-8 lg:grid-cols-2">
                    <article class="rounded-[34px] border border-black/5 bg-white p-8 shadow-sm md:p-10">
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            Vision
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight text-black">
                            To become a world-class Contract Research Organization
                        </h2>

                        <p class="mt-5 text-base leading-8 text-black/65">
                            PML aims to be recognized by local and international customers as a reliable
                            CRO partner for pharmaceutical and healthcare development.
                        </p>
                    </article>

                    <article class="rounded-[34px] border border-black/5 bg-pml-green p-8 text-white shadow-[0_24px_70px_rgba(3,145,71,0.20)] md:p-10">
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-white/70">
                            Mission
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight">
                            To ensure good quality healthcare products for the community
                        </h2>

                        <p class="mt-5 text-base leading-8 text-white/75">
                            PML supports this mission through scientific services, reliable data,
                            quality-focused workflows, and collaborative project execution.
                        </p>
                    </article>
                </div>

                <div class="mt-12">
                    <div class="mx-auto max-w-4xl text-center">
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            Core Values
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                            Built on quality, collaboration, and scientific rigor
                        </h2>
                    </div>

                    <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                        @foreach ($values as $value)
                            <article class="group rounded-[28px] border border-black/5 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-pml-green-soft text-pml-green transition group-hover:bg-pml-green group-hover:text-white">
                                    @if ($value['icon'] === 'science')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M9 3H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M10 3V8L5.8 17.2C5.1 18.8 6.2 20.5 8 20.5H16C17.8 20.5 18.9 18.8 18.2 17.2L14 8V3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8 16H16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @elseif ($value['icon'] === 'shield')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M12 3L19 6V11C19 15.8 16 19.2 12 21C8 19.2 5 15.8 5 11V6L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M9 12L11 14L15.5 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @elseif ($value['icon'] === 'network')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                                            <circle cx="5" cy="6" r="2" stroke="currentColor" stroke-width="2"/>
                                            <circle cx="19" cy="6" r="2" stroke="currentColor" stroke-width="2"/>
                                            <circle cx="19" cy="18" r="2" stroke="currentColor" stroke-width="2"/>
                                            <circle cx="5" cy="18" r="2" stroke="currentColor" stroke-width="2"/>
                                            <path d="M7 7.5L9.5 10M16.5 10L18 7.5M16.5 14L18 16.5M7 16.5L9.5 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @else
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="2"/>
                                            <path d="M4 12H20M12 4C14 6.2 15 8.8 15 12C15 15.2 14 17.8 12 20M12 4C10 6.2 9 8.8 9 12C9 15.2 10 17.8 12 20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @endif
                                </div>

                                <h3 class="text-lg font-black leading-tight text-black">
                                    {{ $value['title'] }}
                                </h3>

                                <p class="mt-3 text-sm leading-6 text-black/60">
                                    {{ $value['text'] }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="relative overflow-hidden bg-pml-green py-20 text-white md:py-28">
            <div
                class="absolute inset-0 bg-cover bg-center opacity-80"
                style="background-image: url('{{ $companyImage }}');"
                aria-hidden="true"
            ></div>
            <div class="absolute inset-0 bg-black/60" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/45 to-pml-green/35" aria-hidden="true"></div>
            <div class="pml-hex-pattern-light absolute inset-0 opacity-[0.10]" aria-hidden="true"></div>

            <div class="pml-container relative">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-white/70">
                        Certifications / Compliance
                    </p>

                    <h2 class="mt-4 text-3xl font-black leading-tight md:text-5xl">
                        Accredited support for reliable study and laboratory services
                    </h2>

                    <p class="mt-6 text-base leading-8 text-white/75">
                        PML’s certification and accreditation records strengthen trust in its scientific,
                        clinical, and laboratory service delivery.
                    </p>
                </div>

                <div class="mx-auto mt-12 grid max-w-6xl gap-5 md:grid-cols-3">
                    @foreach ($certifications as $certification)
                        <article class="group overflow-hidden rounded-[30px] border border-white/15 bg-white/10 p-4 backdrop-blur transition hover:-translate-y-1 hover:bg-white/15">
                            @if ($certification['image'])
                                <div class="overflow-hidden rounded-[22px] bg-white p-3">
                                    <img
                                        src="{{ $certification['image'] }}"
                                        alt="{{ $certification['title'] }}"
                                        class="aspect-[4/3] w-full rounded-[16px] object-contain"
                                        loading="lazy"
                                    >
                                </div>
                            @else
                                <div class="flex aspect-[4/3] items-center justify-center rounded-[22px] bg-white/15 text-white">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 3L19 6V11C19 15.8 16 19.2 12 21C8 19.2 5 15.8 5 11V6L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 12L11 14L15.5 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="p-4">
                                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-white/15 text-white">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 3L19 6V11C19 15.8 16 19.2 12 21C8 19.2 5 15.8 5 11V6L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 12L11 14L15.5 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>

                                <h3 class="text-lg font-black leading-tight text-white">
                                    {{ $certification['title'] }}
                                </h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        @include('components.services.other-services', ['current' => null, 'variant' => 'four'])

        <section class="bg-white pb-24 pt-20 md:pb-32 md:pt-28">
            <div class="pml-container">
                <div class="relative overflow-hidden rounded-[36px] bg-black px-8 py-16 text-center text-white shadow-[0_28px_90px_rgba(0,0,0,0.18)] md:px-14 md:py-20">
                    <div
                        class="absolute inset-0 bg-cover bg-center opacity-80"
                        style="background-image: url('{{ $heroImage }}');"
                        aria-hidden="true"
                    ></div>

                    <div class="absolute inset-0 bg-black/62" aria-hidden="true"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/45 to-pml-green/35" aria-hidden="true"></div>
                    <div class="pml-hex-pattern-light absolute inset-0 opacity-[0.10]" aria-hidden="true"></div>

                    <div class="relative mx-auto max-w-3xl">
                        <div class="mx-auto mb-7 flex h-16 w-16 items-center justify-center rounded-2xl border border-white/25 bg-white/90 shadow-lg backdrop-blur">
                            <img
                                src="/images/LOGO-PML.png"
                                alt="PML"
                                class="h-8 w-auto"
                                loading="lazy"
                            >
                        </div>

                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-white/70">
                            Work With PML
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight md:text-5xl">
                            Ready to discuss your next project?
                        </h2>

                        <p class="mx-auto mt-5 max-w-2xl text-base leading-8 text-white/75">
                            Share your study, testing, or regulatory needs with our team and we will help
                            identify the right service scope, required information, and next steps.
                        </p>

                        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                            <a
                                href="#request-proposal"
                                data-proposal-modal
                                class="inline-flex items-center justify-center rounded-full bg-white px-8 py-4 text-sm font-extrabold text-pml-green shadow-xl transition hover:-translate-y-0.5"
                            >
                                Request a Proposal
                            </a>

                            <a
                                href="/services"
                                class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/10 px-8 py-4 text-sm font-extrabold text-white backdrop-blur transition hover:bg-white hover:text-pml-green"
                            >
                                Explore Services
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    @include('components.footer')
</x-layouts.app>
