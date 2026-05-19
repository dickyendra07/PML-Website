@props([
    'current' => null,
    'variant' => 'three',
])

@php
    $services = [
        [
            'key' => 'babe',
            'title' => 'BA/BE Studies',
            'desc' => 'End-to-end bioequivalence study support from clinical conduct and bioanalysis to regulatory-ready reporting.',
            'href' => '/services/babe-studies',
            'image' => file_exists(public_path('images/pml/services/babe-studies-hero.png'))
                ? '/images/pml/services/babe-studies-hero.png'
                : '/images/pml/hero-lab-hexagon.png',
            'icon' => 'babe',
        ],
        [
            'key' => 'clinical-trial',
            'title' => 'Clinical Trial Services',
            'desc' => 'Clinical research support across study planning, regulatory coordination, site management, monitoring, and medical writing.',
            'href' => '/services/clinical-trial',
            'image' => file_exists(public_path('images/pml/services/clinical-trial-hero.png'))
                ? '/images/pml/services/clinical-trial-hero.png'
                : '/images/pml/hero-lab-hexagon.png',
            'icon' => 'clinical',
        ],
        [
            'key' => 'contract-analysis',
            'title' => 'Contract Analysis',
            'desc' => 'Reliable analytical testing support for product quality, safety, compliance, and documentation needs.',
            'href' => '/services/contract-analysis',
            'image' => file_exists(public_path('images/pml/services/contract-analysis-hero.png'))
                ? '/images/pml/services/contract-analysis-hero.png'
                : '/images/pml/hero-lab-hexagon.png',
            'icon' => 'analysis',
        ],
        [
            'key' => 'regulatory-consultation',
            'title' => 'Regulatory Consultation',
            'desc' => 'Regulatory affairs support for BPOM registration, ACTD documents, compliance, and submission readiness.',
            'href' => '/services/regulatory-consultation',
            'image' => file_exists(public_path('images/pml/services/regulatory-consultation-hero.png'))
                ? '/images/pml/services/regulatory-consultation-hero.png'
                : '/images/pml/services/clinical-trial-regulatory.png',
            'icon' => 'regulatory',
        ],
    ];

    $otherServices = array_values(array_filter($services, fn ($service) => $service['key'] !== $current));

    $gridClass = $variant === 'four'
        ? 'md:grid-cols-2 xl:grid-cols-4'
        : 'md:grid-cols-3';

@endphp

<section class="bg-white py-20 md:py-28">
    <div class="pml-container">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-3xl">
                <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                    Other Services
                </p>

                <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                    Explore related CRO services
                </h2>

                <p class="mt-5 text-base leading-7 text-black/60">
                    Continue exploring PML’s integrated services across clinical research, analytical testing,
                    bioequivalence studies, and regulatory consultation.
                </p>
            </div>

            <a
                href="/#services"
                class="inline-flex w-fit items-center justify-center rounded-full border border-pml-green/25 px-6 py-3 text-sm font-extrabold text-pml-green transition hover:bg-pml-green hover:text-white"
            >
                View all services
                <span class="ml-2" aria-hidden="true">→</span>
            </a>
        </div>

        <div class="mt-12 grid gap-6 {{ $gridClass }}">
            @foreach ($otherServices as $service)
                <a
                    href="{{ $service['href'] }}"
                    class="group overflow-hidden rounded-[32px] border border-black/5 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-[0_24px_70px_rgba(0,0,0,0.12)]"
                >
                    <div class="relative aspect-[16/10] overflow-hidden bg-pml-soft">
                        <img
                            src="{{ $service['image'] }}"
                            alt="{{ $service['title'] }}"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-110"
                            loading="lazy"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/10 to-transparent"></div>

                        <div class="absolute bottom-5 left-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-white/90 text-pml-green shadow-lg backdrop-blur transition group-hover:bg-pml-green group-hover:text-white">
                            @if ($service['icon'] === 'babe')
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <circle cx="8" cy="7" r="2" stroke="currentColor" stroke-width="2"/>
                                    <circle cx="16" cy="7" r="2" stroke="currentColor" stroke-width="2"/>
                                    <circle cx="12" cy="16" r="2" stroke="currentColor" stroke-width="2"/>
                                    <path d="M9.5 8.5L11 14M14.5 8.5L13 14M10 16H8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            @elseif ($service['icon'] === 'clinical')
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect x="7" y="4" width="10" height="16" rx="2" stroke="currentColor" stroke-width="2"/>
                                    <path d="M10 9H14M10 13H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M15 15L17 17L21 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            @elseif ($service['icon'] === 'analysis')
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M9 3H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M10 3V8L5.8 17.2C5.1 18.8 6.2 20.5 8 20.5H16C17.8 20.5 18.9 18.8 18.2 17.2L14 8V3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8 16H16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            @else
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M7 3H14L18 7V21H7V3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                    <path d="M14 3V7H18" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                    <path d="M10 12H15M10 16H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            @endif
                        </div>
                    </div>

                    <div class="p-7">
                        <h3 class="text-xl font-black leading-tight text-black transition group-hover:text-pml-green">
                            {{ $service['title'] }}
                        </h3>

                        <p class="mt-3 text-sm leading-6 text-black/60">
                            {{ $service['desc'] }}
                        </p>

                        <span class="mt-6 inline-flex items-center text-sm font-extrabold text-pml-green">
                            Learn more
                            <span class="ml-2 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
