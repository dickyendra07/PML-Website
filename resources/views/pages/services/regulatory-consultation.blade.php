<x-layouts.app
    title="Regulatory Consultation | Pharma Metric Labs"
    description="Strategic regulatory consultation by Pharma Metric Labs for product registration, compliance, documentation, and submission readiness."
>
    @include('components.header')

    @php
        $heroImage = file_exists(public_path('images/pml/services/regulatory-consultation-hero.png'))
            ? '/images/pml/services/regulatory-consultation-hero.png'
            : (file_exists(public_path('images/pml/services/clinical-trial-regulatory.png'))
                ? '/images/pml/services/clinical-trial-regulatory.png'
                : '/images/pml/hero-lab-hexagon.png');

        $documentationImage = file_exists(public_path('images/pml/services/regulatory-consultation-documentation.png'))
            ? '/images/pml/services/regulatory-consultation-documentation.png'
            : $heroImage;

        $submissionImage = file_exists(public_path('images/pml/services/regulatory-consultation-submission.png'))
            ? '/images/pml/services/regulatory-consultation-submission.png'
            : $documentationImage;

        $proofImage = file_exists(public_path('images/pml/services/regulatory-consultation-proof.png'))
            ? '/images/pml/services/regulatory-consultation-proof.png'
            : $submissionImage;

        $ctaImage = file_exists(public_path('images/pml/services/regulatory-consultation-cta.png'))
            ? '/images/pml/services/regulatory-consultation-cta.png'
            : $heroImage;

        $heroSlides = array_values(array_filter([
            $heroImage,
            $documentationImage,
            $submissionImage,
        ]));

        $scopeGroups = [
            [
                'title' => 'Product Registration',
                'icon' => 'approval',
                'items' => [
                    'New product registration support',
                    'BPOM requirement review',
                    'Registration pathway consultation',
                    'Registration timeline and readiness discussion',
                ],
            ],
            [
                'title' => 'Post-approval Changes',
                'icon' => 'strategy',
                'items' => [
                    'Variations and post-approval change support',
                    'Change impact discussion',
                    'Supporting document review',
                    'Regulatory follow-up planning',
                ],
            ],
            [
                'title' => 'Dossier & ACTD Support',
                'icon' => 'document',
                'items' => [
                    'Dossier gap analysis',
                    'Preparation support for ACTD documents',
                    'Technical document completeness review',
                    'Clinical and non-clinical document review',
                ],
            ],
            [
                'title' => 'Regulatory Strategy Consultation',
                'icon' => 'checklist',
                'items' => [
                    'Regulatory strategy consultation',
                    'Assessment of local study requirements',
                    'Bridging consideration review',
                    'Waiver opportunity discussion based on current BPOM regulations',
                ],
            ],
            [
                'title' => 'Compliance & Licensing Support',
                'icon' => 'shield',
                'items' => [
                    'Halal compliance support',
                    'Importation and licensing support',
                    'BPOM compliance requirement guidance',
                    'Local agent or registration holder discussion',
                ],
            ],
            [
                'title' => 'Study-related Regulatory Review',
                'icon' => 'network',
                'items' => [
                    'BE study consultation',
                    'Clinical trial consultation',
                    'Review of existing clinical evidence',
                    'Alignment of study data with registration needs',
                ],
            ],
        ];

        $clients = [
            'Pharmaceutical companies',
            'Biologics and advanced therapy product companies',
            'Traditional and quasi-drug companies',
            'Medical device companies',
            'Overseas principals and manufacturers',
            'Companies preparing BPOM registration in Indonesia',
        ];

        $benefits = [
            [
                'title' => 'One-stop regulatory support',
                'text' => 'Support for regulatory consultation, documentation, and submission-related activities in one coordinated workflow.',
                'icon' => 'strategy',
            ],
            [
                'title' => 'BPOM requirement understanding',
                'text' => 'Guidance based on Indonesian regulatory requirements, submission processes, and product category considerations.',
                'icon' => 'shield',
            ],
            [
                'title' => 'Stakeholder coordination',
                'text' => 'Strong coordination with relevant stakeholders, local agents, and regulatory bodies to support registration communication.',
                'icon' => 'network',
            ],
            [
                'title' => 'Current regulatory awareness',
                'text' => 'Up-to-date knowledge of current regulations, regulatory trends, and practical considerations for registration planning.',
                'icon' => 'document',
            ],
        ];

        $workflow = [
            'Initial consultation and product category review',
            'BPOM pathway, local agent, and registration requirement discussion',
            'Dossier gap analysis and ACTD documentation review',
            'Assessment of clinical, BE, non-clinical, or bridging data needs',
            'Regulatory strategy, compliance action plan, and submission readiness recommendations',
        ];

        $requirements = [
            'Product category and dosage form or device type',
            'Target registration objective in Indonesia',
            'Available dossier, ACTD, technical, clinical, or non-clinical documents',
            'Previous approvals from other regulatory authorities, if available',
            'Current product registration status and intended timeline',
            'Questions about BPOM pathway, local agent, BE study, clinical trial, or waiver needs',
        ];

        $faqs = [
            [
                'question' => 'Do you only support companies based in Indonesia?',
                'answer' => 'No. PML also works with overseas principals and manufacturers to support product registration in Indonesia, including coordination with local agents and compliance with BPOM requirements.',
            ],
            [
                'question' => 'Do overseas companies need a local agent or local registration holder in Indonesia?',
                'answer' => 'Yes. Foreign manufacturers are required to appoint a local company in Indonesia to act as the Marketing Authorization Holder or local agent for BPOM registration and communication.',
            ],
            [
                'question' => 'Can products already approved in other countries be directly registered in Indonesia?',
                'answer' => 'Previous approvals from other regulatory authorities may support the registration process, especially approvals from SRA countries such as the UK, EU, US, Canada, Switzerland, Japan, and Australia. However, the product must still comply with BPOM requirements and local regulatory standards before it can be registered in Indonesia.',
            ],
            [
                'question' => 'Is a local clinical trial or BE study required in Indonesia?',
                'answer' => 'The requirement for local clinical trials or Bioequivalence studies in Indonesia depends on several factors, including product category, regulatory pathway, existing clinical evidence, and country of origin. In some cases, BPOM may accept overseas clinical or BE data if the studies meet applicable regulatory standards and are considered representative for the Indonesian population. However, certain products may still require local studies or additional justification to support registration.',
            ],
            [
                'question' => 'Can PML help assess the best regulatory strategy?',
                'answer' => 'Yes. PML can help evaluate the product and existing data package to determine an appropriate regulatory strategy, including assessment of local study requirements, bridging considerations, and potential waiver opportunities in line with current BPOM regulations.',
            ],
        ];
    @endphp

    <main>
        <section class="js-service-hero-slider relative min-h-[calc(100vh-80px)] overflow-hidden bg-black text-white">
            <div class="absolute inset-0">
                @foreach ($heroSlides as $index => $slideImage)
                    <div
                        class="js-service-hero-slide absolute inset-0 bg-cover bg-center transition-opacity duration-1000 {{ $index === 0 ? 'opacity-100 is-kenburns-in' : 'opacity-0' }}"
                        style="background-image: url('{{ $slideImage }}');"
                        aria-hidden="true"
                    ></div>
                @endforeach
            </div>

            <div class="absolute inset-0 bg-black/62" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-l from-black/92 via-black/62 to-black/20" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-black/10" aria-hidden="true"></div>
            <div class="pml-hex-pattern-light absolute inset-0 opacity-[0.08]" aria-hidden="true"></div>

            <div class="pml-container relative flex min-h-[calc(100vh-80px)] flex-col items-end justify-center py-16 md:py-24">
                <nav class="mb-10 flex flex-wrap items-center justify-end gap-2 text-sm font-bold text-white/60" aria-label="Breadcrumb">
                    <a href="/" class="transition hover:text-white">Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="/#services" class="transition hover:text-white">Services</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-white">Regulatory Consultation</span>
                </nav>

                <div class="max-w-4xl text-right">
                    <p class="ml-auto inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-extrabold uppercase tracking-[0.16em] text-white shadow-sm backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-pml-green"></span>
                        Regulatory Consultation
                    </p>

                    <h1 class="ml-auto mt-6 max-w-4xl text-4xl font-black leading-[1.04] tracking-tight text-white md:text-6xl lg:text-[68px]">
                        Regulatory affairs support for BPOM registration and compliance
                    </h1>

                    <p class="ml-auto mt-6 max-w-2xl text-base leading-8 text-white/75 md:text-lg">
                        PML supports pharmaceutical, biologics, advanced therapy, traditional and quasi-drug,
                        and medical device registration through practical regulatory strategy,
                        documentation review, and BPOM-focused compliance guidance.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-end">
                        <a
                            href="#request-proposal"
                            data-proposal-modal
                            class="btn-pml-primary inline-flex items-center justify-center rounded-full bg-white px-7 py-4 text-sm font-extrabold text-pml-green shadow-[0_18px_40px_rgba(0,0,0,0.22)]"
                        >
                            Request a Proposal
                        </a>

                        <a
                            href="#regulatory-overview"
                            class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/5 px-7 py-4 text-sm font-extrabold text-white backdrop-blur transition hover:bg-white hover:text-pml-green"
                        >
                            Explore Service
                        </a>
                    </div>
                </div>

                @if (count($heroSlides) > 1)
                    <div class="absolute bottom-8 left-1/2 flex -translate-x-1/2 items-center gap-2">
                        @foreach ($heroSlides as $index => $slideImage)
                            <button
                                type="button"
                                class="js-service-hero-dot h-2.5 rounded-full transition-all {{ $index === 0 ? 'w-8 bg-pml-green' : 'w-2.5 bg-white/45' }}"
                                data-slide-index="{{ $index }}"
                                aria-label="Go to Regulatory Consultation hero slide {{ $index + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section id="regulatory-overview" class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="grid gap-12 lg:grid-cols-[0.85fr_1.15fr]">
                    <div>
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            Service Overview
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                            Regulatory affairs expertise across multiple product categories
                        </h2>
                    </div>

                    <div class="space-y-5 text-base leading-8 text-black/65">
                        <p>
                            PML’s Regulatory Affairs team supports companies with experience across
                            pharmaceutical products, biologics, advanced therapy products, traditional and
                            quasi drugs, and medical device registration. The service helps companies navigate
                            BPOM requirements through practical and strategic regulatory solutions aligned
                            with business timelines.
                        </p>

                        <p>
                            Support includes new product registration, post-approval variations, dossier gap
                            analysis, ACTD document preparation, regulatory strategy consultation, halal
                            compliance, importation and licensing support, and review of clinical or
                            non-clinical documents.
                        </p>
                    </div>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                    @foreach ($benefits as $benefit)
                        <article class="rounded-[28px] border border-black/5 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-pml-green-soft text-pml-green">
                                @if ($benefit['icon'] === 'strategy')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 19L9 14L13 17L20 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M15 8H20V13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                @elseif ($benefit['icon'] === 'document')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M7 3H14L18 7V21H7V3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M14 3V7H18" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M10 12H15M10 16H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @elseif ($benefit['icon'] === 'network')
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
                                        <path d="M12 3L19 6V11C19 15.8 16 19.2 12 21C8 19.2 5 15.8 5 11V6L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 12L11 14L15.5 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                @endif
                            </div>

                            <h3 class="text-lg font-black leading-tight text-black">{{ $benefit['title'] }}</h3>
                            <p class="mt-3 text-sm leading-6 text-black/60">{{ $benefit['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-pml-soft py-20 md:py-28">
            <div class="pml-container">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                        Scope of Service
                    </p>

                    <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                        Support for BPOM registration, ACTD documents, and regulatory strategy
                    </h2>

                    <p class="mt-6 text-base leading-7 text-black/65">
                        PML helps clients review registration pathways, identify dossier gaps, prepare
                        ACTD-related documentation, assess study requirements, and align compliance needs
                        with BPOM expectations.
                    </p>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($scopeGroups as $group)
                        <article class="rounded-[30px] border border-black/5 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-pml-green-soft text-pml-green">
                                @if ($group['icon'] === 'strategy')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 19L9 14L13 17L20 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M15 8H20V13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                @elseif ($group['icon'] === 'document')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M7 3H14L18 7V21H7V3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M14 3V7H18" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M10 12H15M10 16H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @elseif ($group['icon'] === 'shield')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 3L19 6V11C19 15.8 16 19.2 12 21C8 19.2 5 15.8 5 11V6L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 12L11 14L15.5 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                @elseif ($group['icon'] === 'approval')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="2"/>
                                        <path d="M8.5 12L11 14.5L16 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                @elseif ($group['icon'] === 'network')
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
                                        <path d="M8 6H20M8 12H20M8 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M4 6H4.01M4 12H4.01M4 18H4.01" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                                    </svg>
                                @endif
                            </div>

                            <h3 class="text-xl font-black leading-tight text-black">{{ $group['title'] }}</h3>

                            <ul class="mt-5 space-y-3">
                                @foreach ($group['items'] as $item)
                                    <li class="flex gap-3 text-sm font-bold leading-6 text-black/65">
                                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-pml-green"></span>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="mx-auto max-w-4xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                        Target Client
                    </p>

                    <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                        Built for local and overseas companies preparing Indonesian registration
                    </h2>

                    <p class="mx-auto mt-6 max-w-3xl text-base leading-7 text-black/65">
                        Regulatory Consultation supports local companies, overseas principals, manufacturers,
                        and product teams that need clarity on BPOM requirements, local agent needs,
                        registration pathways, documentation gaps, and compliance planning.
                    </p>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($clients as $index => $client)
                        <article class="group rounded-[28px] border border-black/5 bg-white p-7 text-center shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-pml-green-soft text-pml-green transition group-hover:bg-pml-green group-hover:text-white">
                                @if ($index === 0)
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <path d="M8 21V7L12 3L16 7V21" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M5 21H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M10 10H14M10 14H14M10 18H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @elseif ($index === 1)
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <path d="M9 3H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M10 3V8L5.8 17.2C5.1 18.8 6.2 20.5 8 20.5H16C17.8 20.5 18.9 18.8 18.2 17.2L14 8V3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8 16H16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @elseif ($index === 2)
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <rect x="5" y="4" width="14" height="16" rx="3" stroke="currentColor" stroke-width="2"/>
                                        <path d="M9 8H15M9 12H15M10 16H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @elseif ($index === 3)
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <path d="M6 20V10L12 6L18 10V20" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 14H15M9 17H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @elseif ($index === 4)
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <path d="M7 4H17L19 9C19 12.9 15.9 16 12 16C8.1 16 5 12.9 5 9L7 4Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 20H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M12 16V20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @else
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <path d="M7 3H14L18 7V21H7V3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M14 3V7H18" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M10 12H15M10 16H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @endif
                            </div>

                            <h3 class="text-base font-black leading-tight text-black">
                                {{ $client }}
                            </h3>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-pml-soft py-20 md:py-28">
            <div class="pml-container">
                <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
                    <div>
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            Process / Workflow
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                            From regulatory question to submission readiness plan
                        </h2>

                        <div class="mt-8 space-y-4">
                            @foreach ($workflow as $index => $step)
                                <div class="flex gap-4 rounded-[24px] border border-black/5 bg-white p-5 shadow-sm">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-pml-green text-sm font-black text-white">
                                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <p class="pt-2 text-sm font-bold leading-6 text-black/70">{{ $step }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-[34px] bg-white p-3 shadow-[0_24px_70px_rgba(0,0,0,0.10)]">
                        <img
                            src="{{ $documentationImage }}"
                            alt="Regulatory consultation documentation workflow"
                            class="aspect-[4/3] w-full rounded-[26px] object-cover"
                            loading="lazy"
                        >
                    </div>
                </div>
            </div>
        </section>

        <section class="relative overflow-hidden bg-pml-green py-20 text-white md:py-28">
            <div class="absolute inset-0 bg-cover bg-center opacity-80" style="background-image: url('{{ $proofImage }}');" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-black/60" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/45 to-pml-green/35" aria-hidden="true"></div>
            <div class="pml-hex-pattern-light absolute inset-0 opacity-[0.10]" aria-hidden="true"></div>

            <div class="pml-container relative">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-white/70">
                        Proof & Trust Signals
                    </p>

                    <h2 class="mt-4 text-3xl font-black leading-tight md:text-5xl">
                        Regulatory affairs support backed by BPOM-focused execution
                    </h2>

                    <p class="mt-6 text-base leading-8 text-white/75">
                        PML combines regulatory affairs experience, BPOM requirement understanding,
                        documentation support, and coordination with scientific CRO services to help
                        clients prepare stronger registration strategies.
                    </p>
                </div>

                <div class="mx-auto mt-12 grid max-w-5xl gap-5 md:grid-cols-3">
                    <div class="rounded-[30px] border border-white/15 bg-white/10 p-7 backdrop-blur">
                        <p class="text-4xl font-black">Strategy</p>
                        <p class="mt-3 text-sm font-bold leading-6 text-white/75">
                            Practical strategy for registration, bridging, BE, clinical trial, and waiver considerations.
                        </p>
                    </div>

                    <div class="rounded-[30px] border border-white/15 bg-white/10 p-7 backdrop-blur">
                        <p class="text-4xl font-black">Documents</p>
                        <p class="mt-3 text-sm font-bold leading-6 text-white/75">
                            Dossier gap analysis and ACTD-related document preparation support.
                        </p>
                    </div>

                    <div class="rounded-[30px] border border-white/15 bg-white/10 p-7 backdrop-blur">
                        <p class="text-4xl font-black">Compliance</p>
                        <p class="mt-3 text-sm font-bold leading-6 text-white/75">
                            Guidance for BPOM requirements, halal compliance, importation, and licensing support.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-pml-soft py-20 md:py-28">
            <div class="pml-container">
                <div class="grid gap-12 lg:grid-cols-[0.85fr_1.15fr]">
                    <div>
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            Required Information
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                            What we need to start BPOM registration discussion
                        </h2>

                        <p class="mt-6 text-base leading-7 text-black/65">
                            To provide relevant regulatory direction, clients can share product category,
                            registration objective, available dossier or technical documents, previous
                            approvals, and questions about BPOM pathway, local agent, or study requirements.
                        </p>

                        <a
                            href="#request-proposal"
                            data-proposal-modal
                            class="mt-8 inline-flex items-center justify-center rounded-full bg-pml-green px-7 py-4 text-sm font-extrabold text-white shadow-[0_18px_40px_rgba(3,145,71,0.22)]"
                        >
                            Discuss This Service
                        </a>
                    </div>

                    <div class="grid gap-4">
                        @foreach ($requirements as $item)
                            <div class="flex items-start gap-3 rounded-[22px] border border-black/5 bg-white p-5 shadow-sm">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-pml-green-soft text-pml-green">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 12L10 17L20 7" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <p class="text-sm font-bold leading-6 text-black/70">{{ $item }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="regulatory-faq" class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                        Regulatory FAQ
                    </p>

                    <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                        Frequently asked questions
                    </h2>
                </div>

                <div class="mx-auto mt-10 max-w-4xl space-y-4">
                    @foreach ($faqs as $faq)
                        <details class="group rounded-[24px] border border-black/5 bg-white p-6 shadow-sm">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-6 text-lg font-black text-black">
                                {{ $faq['question'] }}
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-pml-green-soft text-pml-green transition group-open:rotate-45">
                                    +
                                </span>
                            </summary>
                            <p class="mt-4 text-sm leading-7 text-black/60">
                                {{ $faq['answer'] }}
                            </p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-white pb-24 md:pb-32">
            <div class="pml-container">
                <div class="relative overflow-hidden rounded-[36px] bg-black px-8 py-16 text-center text-white shadow-[0_28px_90px_rgba(0,0,0,0.18)] md:px-14 md:py-20">
                    <div
                        class="absolute inset-0 bg-cover bg-center opacity-80"
                        style="background-image: url('{{ $ctaImage }}');"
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
                            Start a Project
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight md:text-5xl">
                            Need BPOM regulatory consultation?
                        </h2>

                        <p class="mx-auto mt-5 max-w-2xl text-base leading-8 text-white/75">
                            Share your product registration, documentation, local agent, or study requirement
                            questions with our team and we will help identify the right regulatory next steps.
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
                                href="#regulatory-overview"
                                class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/10 px-8 py-4 text-sm font-extrabold text-white backdrop-blur transition hover:bg-white hover:text-pml-green"
                            >
                                Review Regulatory Service
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @include('components.services.other-services', ['current' => 'regulatory-consultation'])

    </main>

    @include('components.footer')
</x-layouts.app>
