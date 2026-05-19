<x-layouts.app
    title="Clinical Trial Services | Pharma Metric Labs"
    description="End-to-end clinical trial support by Pharma Metric Labs, including study planning, regulatory coordination, clinical monitoring, data management, and medical writing."
>
    @include('components.header')

    @php
        $heroImage = file_exists(public_path('images/pml/services/clinical-trial-hero.png'))
            ? '/images/pml/services/clinical-trial-hero.png'
            : (file_exists(public_path('images/pml/hero-clinical-main.png'))
                ? '/images/pml/hero-clinical-main.png'
                : '/images/pml/hero-lab-hexagon.png');

        $monitoringImage = file_exists(public_path('images/pml/services/clinical-trial-monitoring.png'))
            ? '/images/pml/services/clinical-trial-monitoring.png'
            : $heroImage;

        $regulatoryImage = file_exists(public_path('images/pml/services/clinical-trial-regulatory.png'))
            ? '/images/pml/services/clinical-trial-regulatory.png'
            : $monitoringImage;

        $proofImage = file_exists(public_path('images/pml/services/clinical-trial-proof.png'))
            ? '/images/pml/services/clinical-trial-proof.png'
            : $regulatoryImage;

        $ctaImage = file_exists(public_path('images/pml/services/clinical-trial-cta.png'))
            ? '/images/pml/services/clinical-trial-cta.png'
            : $heroImage;

        $heroSlides = array_values(array_filter([
            $heroImage,
            $monitoringImage,
            $regulatoryImage,
        ]));

        $scopeGroups = [
            [
                'title' => 'Medical Writing',
                'icon' => 'document',
                'items' => [
                    'Study document development',
                    'Study report development',
                    'Scientific publication',
                    'Clinical evaluation report development',
                ],
            ],
            [
                'title' => 'Study Sites',
                'icon' => 'building',
                'items' => [
                    'Site feasibility and selection',
                    'Laboratory feasibility and selection',
                    'Budget negotiation and CTA',
                    'GCP training',
                    'Study site management and payment',
                ],
            ],
            [
                'title' => 'Regulatory',
                'icon' => 'shield',
                'items' => [
                    'EC and BPOM submission support',
                    'Import license support',
                    'Material transfer agreement support',
                    'Inspection and audit support',
                ],
            ],
            [
                'title' => 'Clinical and Safety Monitoring',
                'icon' => 'monitor',
                'items' => [
                    'Monitoring visit',
                    'Safety monitoring',
                    'ISF and TMF maintenance',
                    'Investigational product management',
                    'Pharmacovigilance support',
                    'Study close-out activities',
                ],
            ],
            [
                'title' => 'Data Management and Statistics',
                'icon' => 'chart',
                'items' => [
                    'Sample size calculation',
                    'Data management plan and statistical analysis plan development',
                    'Randomization',
                    'Data collection, validation, and cleaning',
                    'Statistical analysis',
                ],
            ],
            [
                'title' => 'Other Clinical Research Support',
                'icon' => 'network',
                'items' => [
                    'Preclinical studies support',
                    'Biocompatibility studies',
                    'Health technology assessment',
                    'Systematic review and meta-analysis',
                ],
            ],
        ];

        $clients = [
            'Pharmaceutical companies',
            'Medical device companies',
            'Biotechnology companies',
            'Food and beverage companies',
            'Cosmetic companies',
            'Contract Research Organizations from other regions or countries',
        ];

        $benefits = [
            [
                'title' => 'End-to-end clinical trial support',
                'text' => 'PML supports clinical research activities from planning and regulatory coordination to monitoring, data management, and study close-out.',
                'icon' => 'check',
            ],
            [
                'title' => 'Local CRO expertise in Indonesia',
                'text' => 'PML helps sponsors navigate local site coordination, regulatory requirements, and operational execution in Indonesia.',
                'icon' => 'map',
            ],
            [
                'title' => 'Hospital and investigator network',
                'text' => 'Clinical trial activities can be supported through hospital partnerships, site feasibility, and investigator coordination.',
                'icon' => 'network',
            ],
            [
                'title' => 'Regulatory and quality readiness',
                'text' => 'Support includes EC/BPOM submission, GCP alignment, inspection readiness, and documentation workflows.',
                'icon' => 'shield',
            ],
        ];

        $workflow = [
            'Initial consultation and clinical research requirement review',
            'Study planning, feasibility assessment, and site/laboratory selection',
            'Regulatory preparation, EC/BPOM submission, and document coordination',
            'Clinical monitoring, safety monitoring, and study site management',
            'Data management, statistics, medical writing, and study close-out support',
        ];

        $therapeuticAreas = [
            'Acne',
            'Oncology',
            'Nutrition',
            'Pediatrics',
            'Nephrology',
            'Orthopedics',
            'Medical devices',
            'Stem cells and derivatives',
        ];

        $requirements = [
            'Study objective and clinical research category',
            'Product type or investigational product information',
            'Target indication, therapeutic area, and intended population',
            'Study protocol or draft study design, if available',
            'Target timeline, study location preference, and site requirements',
            'Regulatory destination or submission requirement, if available',
        ];

        $faqs = [
            [
                'question' => 'Why conduct clinical trials in Indonesia?',
                'answer' => 'Indonesia offers access to a large and diverse patient population, experienced investigators, competitive operational costs, and growing regulatory support for clinical research.',
            ],
            [
                'question' => 'What services can PML provide in terms of clinical trials?',
                'answer' => 'PML provides end-to-end clinical research services throughout the clinical trial process, including study planning, regulatory strategy, ethics committee submission, site feasibility and selection, project management, clinical monitoring, data management, medical monitoring, pharmacovigilance, and study close-out activities. PML also supports preclinical studies, medical writing, Clinical Evaluation Reports, Health Technology Assessment, systematic review, and meta-analysis.',
            ],
            [
                'question' => 'What therapeutic areas does PML have experience in for clinical trials?',
                'answer' => 'PML has experience supporting clinical trials across a wide range of therapeutic areas, including acne, oncology, nutrition, pediatrics, nephrology, orthopedics, medical devices, and stem cells and their derivatives.',
            ],
            [
                'question' => 'Does PML have experience handling multi-country clinical trials?',
                'answer' => 'Yes. PML has experience participating as the local CRO partner for Indonesia in multi-country clinical trials led by global sponsors or global CROs. In these studies, PML supports local study execution and coordination while ensuring compliance with Indonesian regulatory requirements and applicable international guidelines such as Good Clinical Practice standards.',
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
                    <span class="text-white">Clinical Trial Services</span>
                </nav>

                <div class="max-w-4xl text-right">
                    <p class="ml-auto inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-extrabold uppercase tracking-[0.16em] text-white shadow-sm backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-pml-green"></span>
                        Clinical Trial Services
                    </p>

                    <h1 class="ml-auto mt-6 max-w-4xl text-4xl font-black leading-[1.04] tracking-tight text-white md:text-6xl lg:text-[68px]">
                        End-to-end clinical trial support with local expertise
                    </h1>

                    <p class="ml-auto mt-6 max-w-2xl text-base leading-8 text-white/75 md:text-lg">
                        PML supports sponsors with clinical research services across study planning,
                        regulatory coordination, site management, monitoring, data management, and
                        medical writing.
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
                            href="#clinical-overview"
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
                                aria-label="Go to Clinical Trial hero slide {{ $index + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section id="clinical-overview" class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="grid gap-12 lg:grid-cols-[0.85fr_1.15fr]">
                    <div>
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            Service Overview
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                            Clinical research support from planning to close-out
                        </h2>
                    </div>

                    <div class="space-y-5 text-base leading-8 text-black/65">
                        <p>
                            PML provides clinical trial services for sponsors that need reliable local
                            execution, regulatory coordination, and study management support in Indonesia.
                            The service covers study preparation, site feasibility, ethics and regulatory
                            coordination, monitoring, safety support, data management, and medical writing.
                        </p>

                        <p>
                            With experience across multiple therapeutic areas and multi-country study
                            participation, PML can act as a local CRO partner for sponsors and global CROs
                            that require strong operational support and compliance with Indonesian
                            requirements and international Good Clinical Practice standards.
                        </p>
                    </div>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                    @foreach ($benefits as $benefit)
                        <article class="rounded-[28px] border border-black/5 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-pml-green-soft text-pml-green">
                                @if ($benefit['icon'] === 'map')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M9 18L3 21V6L9 3L15 6L21 3V18L15 21L9 18Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 3V18M15 6V21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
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
                                @elseif ($benefit['icon'] === 'shield')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 3L19 6V11C19 15.8 16 19.2 12 21C8 19.2 5 15.8 5 11V6L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 12L11 14L15.5 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                @else
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 12L10 17L20 7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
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
                        Complete clinical trial service coverage
                    </h2>

                    <p class="mt-6 text-base leading-7 text-black/65">
                        PML supports multiple areas of clinical research execution, from medical writing
                        and site readiness to monitoring, regulatory coordination, data management, and
                        statistical analysis.
                    </p>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($scopeGroups as $group)
                        <article class="rounded-[30px] border border-black/5 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-pml-green-soft text-pml-green">
                                @if ($group['icon'] === 'building')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 20H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M6 20V7L12 4L18 7V20" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 10H10.5M13.5 10H15M9 14H10.5M13.5 14H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @elseif ($group['icon'] === 'shield')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 3L19 6V11C19 15.8 16 19.2 12 21C8 19.2 5 15.8 5 11V6L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 12L11 14L15.5 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                @elseif ($group['icon'] === 'monitor')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 5H20V16H4V5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M8 20H16M12 16V20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M8 11L10.5 13.5L16 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                @elseif ($group['icon'] === 'chart')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 19V5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M5 19H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M9 16V11M13 16V8M17 16V13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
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
                                        <path d="M7 3H14L18 7V21H7V3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M14 3V7H18" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M10 12H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M10 16H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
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
                        Built for sponsors that need reliable clinical research execution
                    </h2>

                    <p class="mx-auto mt-6 max-w-3xl text-base leading-7 text-black/65">
                        PML supports clinical research needs for pharmaceutical companies, medical device
                        companies, biotechnology companies, food and beverage companies, cosmetic companies,
                        and CRO partners from other regions or countries.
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
                                        <rect x="5" y="4" width="14" height="16" rx="3" stroke="currentColor" stroke-width="2"/>
                                        <path d="M9 8H15M9 12H15M10 16H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @elseif ($index === 2)
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <path d="M9 3H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M10 3V8L5.8 17.2C5.1 18.8 6.2 20.5 8 20.5H16C17.8 20.5 18.9 18.8 18.2 17.2L14 8V3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8 16H16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @elseif ($index === 3)
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <path d="M7 11H17V20H7V11Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 11V8C9 6.3 10.3 5 12 5C13.7 5 15 6.3 15 8V11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M10 15H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @elseif ($index === 4)
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <path d="M7 4H17L19 9C19 12.9 15.9 16 12 16C8.1 16 5 12.9 5 9L7 4Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M9 20H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M12 16V20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @else
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                                        <circle cx="5" cy="6" r="2" stroke="currentColor" stroke-width="2"/>
                                        <circle cx="19" cy="6" r="2" stroke="currentColor" stroke-width="2"/>
                                        <circle cx="19" cy="18" r="2" stroke="currentColor" stroke-width="2"/>
                                        <circle cx="5" cy="18" r="2" stroke="currentColor" stroke-width="2"/>
                                        <path d="M7 7.5L9.5 10M16.5 10L18 7.5M16.5 14L18 16.5M7 16.5L9.5 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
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
                            A structured workflow from study preparation to close-out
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
                            src="{{ $monitoringImage }}"
                            alt="Clinical trial monitoring and coordination"
                            class="aspect-[4/3] w-full rounded-[26px] object-cover"
                            loading="lazy"
                        >
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                        Therapeutic Areas
                    </p>

                    <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                        Experience across multiple clinical research areas
                    </h2>

                    <p class="mt-6 text-base leading-7 text-black/65">
                        PML has experience supporting clinical trials and related clinical research
                        activities across a wide range of therapeutic and product areas.
                    </p>
                </div>

                <div class="mx-auto mt-10 flex max-w-5xl flex-wrap justify-center gap-3">
                    @foreach ($therapeuticAreas as $area)
                        <span class="rounded-full border border-pml-green/15 bg-pml-green-soft px-5 py-2.5 text-sm font-extrabold text-pml-green">
                            {{ $area }}
                        </span>
                    @endforeach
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
                        Local CRO support for Indonesia and multi-country clinical trials
                    </h2>

                    <p class="mt-6 text-base leading-8 text-white/75">
                        PML has experience participating as the local CRO partner for Indonesia in
                        multi-country clinical trials led by global sponsors or global CROs, supporting
                        local execution while maintaining regulatory and GCP alignment.
                    </p>
                </div>

                <div class="mx-auto mt-12 grid max-w-5xl gap-5 md:grid-cols-3">
                    <div class="rounded-[30px] border border-white/15 bg-white/10 p-7 backdrop-blur">
                        <p class="text-4xl font-black">Local CRO</p>
                        <p class="mt-3 text-sm font-bold leading-6 text-white/75">
                            Indonesia-based coordination for clinical research execution.
                        </p>
                    </div>

                    <div class="rounded-[30px] border border-white/15 bg-white/10 p-7 backdrop-blur">
                        <p class="text-4xl font-black">GCP</p>
                        <p class="mt-3 text-sm font-bold leading-6 text-white/75">
                            Study support aligned with Good Clinical Practice standards.
                        </p>
                    </div>

                    <div class="rounded-[30px] border border-white/15 bg-white/10 p-7 backdrop-blur">
                        <p class="text-4xl font-black">Multi-country</p>
                        <p class="mt-3 text-sm font-bold leading-6 text-white/75">
                            Experience supporting studies led by global sponsors and CROs.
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
                            What we need to start clinical trial discussion
                        </h2>

                        <p class="mt-6 text-base leading-7 text-black/65">
                            To prepare a relevant proposal or consultation, sponsors can share available
                            study, product, regulatory, timeline, and site-related information.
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

        <section id="clinical-faq" class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                        Clinical Trial FAQ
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
                            Need clinical trial support in Indonesia?
                        </h2>

                        <p class="mx-auto mt-5 max-w-2xl text-base leading-8 text-white/75">
                            Share your clinical research requirements with our team and we will help identify
                            the right service scope, required information, and next steps.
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
                                href="#clinical-overview"
                                class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/10 px-8 py-4 text-sm font-extrabold text-white backdrop-blur transition hover:bg-white hover:text-pml-green"
                            >
                                Review Clinical Trial Service
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @include('components.services.other-services', ['current' => 'clinical-trial'])

    </main>

    @include('components.footer')
</x-layouts.app>
