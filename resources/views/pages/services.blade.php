<x-layouts.app
    title="Services | Pharma Metric Labs"
    description="Explore Pharma Metric Labs CRO services, including BA/BE studies, clinical trial services, contract analysis, and regulatory consultation."
>
    @include('components.header')

    @php
        $heroImage = file_exists(public_path('images/pml/services/contract-analysis-cta.png'))
            ? '/images/pml/services/contract-analysis-cta.png'
            : (file_exists(public_path('images/pml/hero-lab-hexagon.png'))
                ? '/images/pml/hero-lab-hexagon.png'
                : '/images/pml/services/babe-studies-hero.png');

        $services = [
            [
                'title' => 'BA/BE Studies',
                'desc' => 'End-to-end bioequivalence study support from clinical conduct and bioanalysis to regulatory-ready reporting.',
                'href' => '/services/babe-studies',
                'image' => file_exists(public_path('images/pml/services/babe-studies-hero.png'))
                    ? '/images/pml/services/babe-studies-hero.png'
                    : '/images/pml/hero-lab-hexagon.png',
                'icon' => 'babe',
            ],
            [
                'title' => 'Clinical Trial Services',
                'desc' => 'Clinical research support across study planning, regulatory coordination, site management, monitoring, and medical writing.',
                'href' => '/services/clinical-trial',
                'image' => file_exists(public_path('images/pml/services/clinical-trial-hero.png'))
                    ? '/images/pml/services/clinical-trial-hero.png'
                    : '/images/pml/hero-lab-hexagon.png',
                'icon' => 'clinical',
            ],
            [
                'title' => 'Contract Analysis',
                'desc' => 'Reliable analytical testing support for product quality, safety, compliance, and documentation needs.',
                'href' => '/services/contract-analysis',
                'image' => file_exists(public_path('images/pml/services/contract-analysis-hero.png'))
                    ? '/images/pml/services/contract-analysis-hero.png'
                    : '/images/pml/hero-lab-hexagon.png',
                'icon' => 'analysis',
            ],
            [
                'title' => 'Regulatory Consultation',
                'desc' => 'Regulatory affairs support for BPOM registration, ACTD documents, compliance, and submission readiness.',
                'href' => '/services/regulatory-consultation',
                'image' => file_exists(public_path('images/pml/services/regulatory-consultation-hero.png'))
                    ? '/images/pml/services/regulatory-consultation-hero.png'
                    : '/images/pml/services/clinical-trial-regulatory.png',
                'icon' => 'regulatory',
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

            <div class="absolute inset-0 bg-black/38" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-black/22 to-black/48" aria-hidden="true"></div>
            <div class="pml-hex-pattern-light absolute inset-0 opacity-[0.08]" aria-hidden="true"></div>

            <div class="pml-container relative py-24 md:py-32">
                <nav class="mb-10 flex flex-wrap items-center justify-center gap-2 text-sm font-bold text-white/60" aria-label="Breadcrumb">
                    <a href="/" class="transition hover:text-white">Home</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-white">Services</span>
                </nav>

                <div class="mx-auto max-w-4xl text-center">
                    <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-extrabold uppercase tracking-[0.16em] text-white shadow-sm backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-pml-green"></span>
                        CRO Services
                    </p>

                    <h1 class="mt-6 max-w-4xl text-4xl font-black leading-[1.04] tracking-tight text-white md:text-6xl lg:text-[68px]">
                        Integrated CRO services for pharmaceutical development
                    </h1>

                    <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-white/75 md:text-lg">
                        Explore PML services across bioequivalence studies, clinical research support,
                        analytical testing, and regulatory consultation.
                    </p>

                    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                        <a
                            href="#services-list"
                            class="inline-flex items-center justify-center rounded-full bg-white px-7 py-4 text-sm font-extrabold text-pml-green shadow-[0_18px_40px_rgba(0,0,0,0.22)]"
                        >
                            Explore Services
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

        <section id="services-list" class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="mx-auto max-w-4xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                        Service Overview
                    </p>

                    <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                        Choose the service that fits your project needs
                    </h2>

                    <p class="mx-auto mt-6 max-w-3xl text-base leading-7 text-black/65">
                        PML combines clinical, analytical, and regulatory capabilities to support study
                        planning, reliable execution, laboratory analysis, and submission readiness.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-2">
                    @foreach ($services as $service)
                        <a
                            href="{{ $service['href'] }}"
                            class="group overflow-hidden rounded-[34px] border border-black/5 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-[0_24px_70px_rgba(0,0,0,0.12)]"
                        >
                            <div class="relative aspect-[16/9] overflow-hidden bg-pml-soft">
                                <img
                                    src="{{ $service['image'] }}"
                                    alt="{{ $service['title'] }}"
                                    class="h-full w-full object-cover transition duration-700 group-hover:scale-110"
                                    loading="lazy"
                                >

                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>

                                <div class="absolute bottom-5 left-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/90 text-pml-green shadow-lg backdrop-blur transition group-hover:bg-pml-green group-hover:text-white">
                                    @if ($service['icon'] === 'babe')
                                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                            <circle cx="8" cy="7" r="2" stroke="currentColor" stroke-width="2"/>
                                            <circle cx="16" cy="7" r="2" stroke="currentColor" stroke-width="2"/>
                                            <circle cx="12" cy="16" r="2" stroke="currentColor" stroke-width="2"/>
                                            <path d="M9.5 8.5L11 14M14.5 8.5L13 14M10 16H8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @elseif ($service['icon'] === 'clinical')
                                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                            <rect x="7" y="4" width="10" height="16" rx="2" stroke="currentColor" stroke-width="2"/>
                                            <path d="M10 9H14M10 13H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M15 15L17 17L21 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @elseif ($service['icon'] === 'analysis')
                                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                            <path d="M9 3H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M10 3V8L5.8 17.2C5.1 18.8 6.2 20.5 8 20.5H16C17.8 20.5 18.9 18.8 18.2 17.2L14 8V3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8 16H16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @else
                                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                            <path d="M7 3H14L18 7V21H7V3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M14 3V7H18" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M10 12H15M10 16H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @endif
                                </div>
                            </div>

                            <div class="p-8">
                                <h3 class="text-2xl font-black leading-tight text-black transition group-hover:text-pml-green">
                                    {{ $service['title'] }}
                                </h3>

                                <p class="mt-4 text-sm leading-7 text-black/60">
                                    {{ $service['desc'] }}
                                </p>

                                <span class="mt-7 inline-flex items-center text-sm font-extrabold text-pml-green">
                                    Learn more
                                    <span class="ml-2 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-white pb-24 md:pb-32">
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
                            Start a Project
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight md:text-5xl">
                            Need support for your next project?
                        </h2>

                        <p class="mx-auto mt-5 max-w-2xl text-base leading-8 text-white/75">
                            Share your project needs with our team and we will help identify the right
                            service scope, required information, and next steps.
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
                                href="/#contact"
                                class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/10 px-8 py-4 text-sm font-extrabold text-white backdrop-blur transition hover:bg-white hover:text-pml-green"
                            >
                                Contact PML
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('components.footer')
</x-layouts.app>
