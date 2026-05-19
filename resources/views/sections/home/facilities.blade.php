<section id="facilities" class="reveal-section relative overflow-hidden bg-pml-soft pt-24 pb-20 md:pt-32 md:pb-24">
    @php
        $facilityImage = '/images/pml/hero-lab-hexagon.png';

        $items = [
            [
                'title' => 'Clinical facilities',
                'desc' => '70-bed clinical facility with ambulance support for controlled clinical study activities.',
                'icon' => 'bed',
            ],
            [
                'title' => 'Analytical facilities',
                'desc' => 'Equipped with LC-MS/MS, GC-FID, GC-MS, ICP-OES, HPLC, and other analytical instruments.',
                'icon' => 'lab',
            ],
            [
                'title' => 'Supporting facilities',
                'desc' => 'Drug storage room, archive room, ambulance support, and study operation infrastructure.',
                'icon' => 'document',
            ],
            [
                'title' => 'Regulatory-ready documentation',
                'desc' => 'Structured reporting and documentation to support submission readiness.',
                'icon' => 'shield',
            ],
        ];
    @endphp

    <div class="pml-container">
        <div class="grid items-center gap-14 lg:grid-cols-2">
            <div class="relative min-h-[560px]">
                <div class="absolute -left-10 top-20 h-80 w-80 rounded-full bg-pml-green/10 blur-3xl"></div>
                <div class="absolute right-6 bottom-10 h-80 w-80 rounded-full bg-pml-red/10 blur-3xl"></div>

                <div class="absolute left-10 top-12 hidden h-[430px] w-[560px] rounded-[44px] border border-pml-green/30 md:block"></div>
                <div class="absolute left-24 top-28 hidden h-[430px] w-[560px] rounded-[44px] border border-pml-red/25 md:block"></div>

                <div class="relative z-10 mx-auto flex min-h-[560px] items-center justify-center">
                    <img
                        src="{{ $facilityImage }}"
                        alt="Pharma Metric Labs laboratory facility"
                        class="h-auto w-[620px] max-w-full drop-shadow-[0_28px_80px_rgba(0,0,0,0.16)]"
                        loading="lazy"
                    >
                </div>
            </div>

            <div>
                <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                    Facilities & Capability
                </p>

                <h2 class="mt-4 max-w-3xl text-3xl font-black leading-tight text-black md:text-5xl">
                    Facilities designed to support clinical, analytical, and operational needs
                </h2>

                <p class="mt-6 max-w-3xl text-base leading-7 text-black/65">
                    PML provides integrated facilities to support reliable CRO project delivery, including clinical facilities with 70 beds and ambulance support, analytical instruments such as LC-MS/MS, GC-FID, GC-MS, ICP-OES, and HPLC, as well as supporting facilities for drug storage, archiving, and study operations.
                </p>

                <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-1">
                    @foreach ($items as $index => $item)
                        <div style="--reveal-delay: {{ $index * 80 }}ms" class="reveal-item group rounded-[20px] border border-black/5 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-xl md:rounded-[24px] md:p-5">
                            <div class="flex flex-col gap-3 md:flex-row md:items-start md:gap-4">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-pml-green-soft text-pml-green transition group-hover:bg-pml-green group-hover:text-white md:h-12 md:w-12">
                                    @if ($item['icon'] === 'lab')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M9 3H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M10 3V8L5.8 17.2C5.1 18.8 6.2 20.5 8 20.5H16C17.8 20.5 18.9 18.8 18.2 17.2L14 8V3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8 16H16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @elseif ($item['icon'] === 'bed')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M4 7V19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M20 12V19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M4 13H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M6 10H10.5C12 10 13 11 13 12.5V13H6V10Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M4 19H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @elseif ($item['icon'] === 'document')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M7 3H14L18 7V21H7V3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M14 3V7H18" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M10 12H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M10 16H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @else
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M12 3L19 6V11C19 15.8 16 19.2 12 21C8 19.2 5 15.8 5 11V6L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M9 12L11 14L15.5 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @endif
                                </div>

                                <div>
                                    <h3 class="text-xs font-black leading-tight text-black md:text-base">
                                        {{ $item['title'] }}
                                    </h3>

                                    <p class="mt-2 text-xs leading-5 text-black/55 md:mt-1 md:text-sm md:leading-6">
                                        {{ $item['desc'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="#contact" class="btn-pml-primary mt-8 inline-flex items-center justify-center rounded-full bg-pml-green px-7 py-3.5 text-sm font-extrabold text-white">
                    Explore Facilities
                </a>
            </div>
        </div>
    </div>
</section>
