<x-layouts.app
    title="BA/BE Studies | Pharma Metric Labs"
    description="End-to-end bioavailability and bioequivalence study support by Pharma Metric Labs, from clinical conduct and bioanalysis to regulatory-ready reporting."
>
    @include('components.header')

    @php
        $heroImage = file_exists(public_path('images/pml/services/babe-studies-hero.png'))
            ? '/images/pml/services/babe-studies-hero.png'
            : '/images/pml/hero-lab-hexagon.png';

        $labImage = file_exists(public_path('images/pml/services/babe-studies-lab-analysis.png'))
            ? '/images/pml/services/babe-studies-lab-analysis.png'
            : $heroImage;

        $sampleImage = file_exists(public_path('images/pml/services/babe-studies-sample-handling.png'))
            ? '/images/pml/services/babe-studies-sample-handling.png'
            : $labImage;

        $countries = [
            'Cambodia', 'Hong Kong', 'Indonesia', 'Malaysia', 'Maldives', 'Mauritius',
            'Mongolia', 'Myanmar', 'Nigeria', 'Philippines', 'Singapore', 'Sri Lanka',
            'Vietnam',
        ];

        $scope = [
            'Bioavailability and bioequivalence study planning support',
            'Clinical conduct coordination for BA/BE study activities',
            'Sample collection, handling, and study operation support',
            'Bioanalytical method support and laboratory analysis',
            'Study documentation and regulatory-ready reporting',
            'Project coordination with sponsors and relevant study stakeholders',
        ];

        $benefits = [
            [
                'title' => 'End-to-end study support',
                'text' => 'Integrated BA/BE support from clinical conduct and bioanalysis to final reporting.',
            ],
            [
                'title' => 'Regulatory-ready documentation',
                'text' => 'Study outputs are prepared to support product registration and submission readiness.',
            ],
            [
                'title' => 'Experienced bioanalytical capability',
                'text' => 'More than 190 validated bioanalytical methods across a wide range of pharmaceutical compounds.',
            ],
            [
                'title' => 'Accepted BE reports',
                'text' => 'PML BE reports have been accepted by global regulatory bodies in multiple countries.',
            ],
        ];

        $workflow = [
            'Initial discussion and project requirement review',
            'Study planning, protocol alignment, and operational preparation',
            'Clinical conduct, volunteer coordination, and sample collection',
            'Sample handling, bioanalysis, and method-related laboratory work',
            'Data review, documentation, and regulatory-ready report preparation',
        ];

        $requirements = [
            'Product or molecule information',
            'Study objective and intended market or submission destination',
            'Available protocol, reference product, or study design requirements',
            'Target timeline and expected project scope',
            'Specific regulatory or documentation requirements, if available',
        ];

        $faqs = [
            [
                'question' => 'Who needs BA/BE studies?',
                'answer' => 'BA/BE studies are commonly needed by pharmaceutical companies and generic manufacturers to support product registration, equivalence evaluation, and regulatory submission requirements.',
            ],
            [
                'question' => 'How many validated bioanalytical methods does PML have?',
                'answer' => 'PML has developed and validated more than 190 bioanalytical methods covering a wide range of pharmaceutical compounds. PML can also develop and validate new bioanalytical methods based on sponsor needs and project requirements.',
            ],
            [
                'question' => 'Can PML support end-to-end BA/BE studies?',
                'answer' => 'Yes. PML supports BA/BE study activities from clinical conduct and sample handling to bioanalysis, documentation, and regulatory-ready reporting.',
            ],
            [
                'question' => 'Have PML BE reports been accepted internationally?',
                'answer' => 'Yes. PML BE reports have been accepted by regulatory bodies in multiple countries including Cambodia, Hong Kong, Indonesia, Malaysia, Maldives, Mauritius, Mongolia, Myanmar, Nigeria, Philippines, Singapore, Sri Lanka, and Vietnam.',
            ],
        ];
    @endphp

    <main>
        <section class="js-service-hero-slider relative min-h-[calc(100vh-80px)] overflow-hidden bg-black text-white">
            @php
                $heroSlides = array_values(array_filter([
                    $heroImage,
                    file_exists(public_path('images/pml/services/babe-studies-lab-analysis.png')) ? '/images/pml/services/babe-studies-lab-analysis.png' : null,
                    file_exists(public_path('images/pml/services/babe-studies-sample-handling.png')) ? '/images/pml/services/babe-studies-sample-handling.png' : null,
                ]));
            @endphp

            <div class="absolute inset-0">
                @foreach ($heroSlides as $index => $slideImage)
                    <div
                        class="js-service-hero-slide absolute inset-0 bg-cover bg-center transition-opacity duration-1000 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                        style="background-image: url('{{ $slideImage }}');"
                        aria-hidden="true"
                    ></div>
                @endforeach
            </div>

            <div class="absolute inset-0 bg-black/62" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/92 via-black/62 to-black/20" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-black/10" aria-hidden="true"></div>
            <div class="pml-hex-pattern-light absolute inset-0 opacity-[0.08]" aria-hidden="true"></div>

            <div class="pml-container relative flex min-h-[calc(100vh-80px)] flex-col justify-center py-16 md:py-24">
                <nav class="mb-10 flex flex-wrap items-center gap-2 text-sm font-bold text-white/60" aria-label="Breadcrumb">
                    <a href="/" class="transition hover:text-white">Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="/#services" class="transition hover:text-white">Services</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-white">BA/BE Studies</span>
                </nav>

                <div class="max-w-4xl">
                    <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-extrabold uppercase tracking-[0.16em] text-white shadow-sm backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-pml-green"></span>
                        BA/BE Studies
                    </p>

                    <h1 class="mt-6 max-w-4xl text-4xl font-black leading-[1.04] tracking-tight text-white md:text-6xl lg:text-[68px]">
                        End-to-end bioequivalence study support for reliable regulatory submission
                    </h1>

                    <p class="mt-6 max-w-2xl text-base leading-8 text-white/75 md:text-lg">
                        PML supports pharmaceutical companies and generic manufacturers with integrated
                        BA/BE study services, from clinical conduct and bioanalysis to regulatory-ready
                        documentation and reporting.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a
                            href="#request-proposal"
                            data-proposal-modal
                            class="btn-pml-primary inline-flex items-center justify-center rounded-full bg-white px-7 py-4 text-sm font-extrabold text-pml-green shadow-[0_18px_40px_rgba(0,0,0,0.22)]"
                        >
                            Request a Proposal
                        </a>

                        <a
                            href="#babe-overview"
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
                                aria-label="Go to BA/BE hero slide {{ $index + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section id="babe-overview" class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="grid gap-12 lg:grid-cols-[0.85fr_1.15fr]">
                    <div>
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            Service Overview
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                            Integrated BA/BE study services in one place
                        </h2>
                    </div>

                    <div class="space-y-5 text-base leading-8 text-black/65">
                        <p>
                            PML provides end-to-end BA/BE study support for pharmaceutical companies and
                            generic manufacturers that need reliable study execution and regulatory-ready
                            documentation. The service covers key activities from clinical conduct and sample
                            handling to bioanalytical support and final reporting.
                        </p>

                        <p>
                            With accepted BE reports across multiple regulatory bodies and more than 190
                            validated bioanalytical methods, PML helps sponsors prepare better evidence for
                            product registration and market access requirements.
                        </p>
                    </div>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                    @foreach ($benefits as $benefit)
                        <article class="rounded-[28px] border border-black/5 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-pml-green-soft text-pml-green">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 3L19 6V11C19 15.8 16 19.2 12 21C8 19.2 5 15.8 5 11V6L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                    <path d="M9 12L11 14L15.5 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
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
                <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
                    <div class="relative">
                        <div class="overflow-hidden rounded-[34px] bg-white p-3 shadow-[0_24px_70px_rgba(0,0,0,0.10)]">
                            <img
                                src="{{ $labImage }}"
                                alt="Bioanalytical laboratory analysis"
                                class="aspect-[4/3] w-full rounded-[26px] object-cover"
                                loading="lazy"
                            >
                        </div>
                    </div>

                    <div>
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            Scope of Service
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                            From clinical conduct to bioanalytical reporting
                        </h2>

                        <p class="mt-6 text-base leading-7 text-black/65">
                            BA/BE studies require coordinated clinical activity, reliable sample handling,
                            robust bioanalysis, and complete documentation. PML supports these stages through
                            an integrated CRO workflow.
                        </p>

                        <div class="mt-8 grid gap-3">
                            @foreach ($scope as $item)
                                <div class="flex items-start gap-3 rounded-2xl border border-black/5 bg-white p-4 shadow-sm">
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
            </div>
        </section>

        <section class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="grid gap-12 lg:grid-cols-[0.8fr_1.2fr]">
                    <div>
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            Target Client
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                            Built for pharmaceutical sponsors and generic manufacturers
                        </h2>

                        <p class="mt-6 text-base leading-7 text-black/65">
                            BA/BE Studies are most relevant for companies preparing evidence for product
                            registration, generic drug development, regulatory submission, or equivalence
                            evaluation.
                        </p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <article class="rounded-[28px] border border-black/5 bg-white p-7 shadow-sm">
                            <h3 class="text-xl font-black text-black">Pharmaceutical companies</h3>
                            <p class="mt-3 text-sm leading-6 text-black/60">
                                Sponsors that require structured BA/BE study execution, bioanalysis, and
                                documentation support.
                            </p>
                        </article>

                        <article class="rounded-[28px] border border-black/5 bg-white p-7 shadow-sm">
                            <h3 class="text-xl font-black text-black">Generic manufacturers</h3>
                            <p class="mt-3 text-sm leading-6 text-black/60">
                                Manufacturers preparing equivalence evidence for generic drug development
                                and registration.
                            </p>
                        </article>

                        <article class="rounded-[28px] border border-black/5 bg-white p-7 shadow-sm md:col-span-2">
                            <h3 class="text-xl font-black text-black">Regulatory and product teams</h3>
                            <p class="mt-3 text-sm leading-6 text-black/60">
                                Teams that need reliable study outputs, accepted reports, and clear
                                documentation to support submission readiness.
                            </p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative overflow-hidden bg-pml-green py-20 text-white md:py-28">
            <div class="absolute inset-0 bg-cover bg-center opacity-100" style="background-image: url('/images/pml/services/babe-global-trust-bg.png');" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-black/25" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-black/15 via-pml-green/10 to-black/45" aria-hidden="true"></div>

            <div class="pml-container relative">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-white/70">
                        Proof & Trust Signals
                    </p>

                    <h2 class="mt-4 text-3xl font-black leading-tight md:text-5xl">
                        Accepted BE reports across global regulatory bodies
                    </h2>

                    <p class="mt-6 text-base leading-8 text-white/75">
                        PML’s BE reports have been accepted by regulatory bodies in multiple countries,
                        supporting client submissions across regional and international contexts.
                    </p>
                </div>

                <div class="mx-auto mt-10 flex max-w-5xl flex-wrap justify-center gap-3">
                    @foreach ($countries as $country)
                        <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-extrabold text-white backdrop-blur">
                            {{ $country }}
                        </span>
                    @endforeach
                </div>

                <div class="mx-auto mt-12 grid max-w-4xl gap-5 md:grid-cols-2">
                    <div class="rounded-[30px] border border-white/15 bg-white/10 p-7 backdrop-blur">
                        <p class="text-5xl font-black">190+</p>
                        <p class="mt-2 text-sm font-bold leading-6 text-white/75">
                            validated bioanalytical methods covering a wide range of pharmaceutical compounds.
                        </p>
                    </div>

                    <div class="rounded-[30px] border border-white/15 bg-white/10 p-7 backdrop-blur">
                        <p class="text-5xl font-black">13</p>
                        <p class="mt-2 text-sm font-bold leading-6 text-white/75">
                            countries listed where PML BE reports have been accepted by regulatory bodies.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
                    <div>
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                            Process / Workflow
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                            A clear workflow from discussion to report completion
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
                            src="{{ $sampleImage }}"
                            alt="BA/BE sample handling and laboratory workflow"
                            class="aspect-[4/3] w-full rounded-[26px] object-cover"
                            loading="lazy"
                        >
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
                            What we need to start the discussion
                        </h2>

                        <p class="mt-6 text-base leading-7 text-black/65">
                            To prepare a better proposal or consultation, sponsors can share available
                            product, study, timeline, and regulatory information.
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

        <section id="faq" class="bg-white py-20 md:py-28">
            <div class="pml-container">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                        BA/BE FAQ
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
            @php
                $ctaImage = file_exists(public_path('images/pml/cta-lab-bg.png'))
                    ? '/images/pml/cta-lab-bg.png'
                    : (file_exists(public_path('images/pml/facilities-lab-main.png'))
                        ? '/images/pml/facilities-lab-main.png'
                        : $heroImage);
            @endphp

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
                            Need BA/BE study support?
                        </h2>

                        <p class="mx-auto mt-5 max-w-2xl text-base leading-8 text-white/75">
                            Share your study requirements with our team and we will help identify the right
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
                                href="#babe-overview"
                                class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/10 px-8 py-4 text-sm font-extrabold text-white backdrop-blur transition hover:bg-white hover:text-pml-green"
                            >
                                Review BA/BE Service
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @include('components.services.other-services', ['current' => 'babe'])

    </main>
    @include('components.footer')
</x-layouts.app>
