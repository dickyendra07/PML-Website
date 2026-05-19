<section id="testimonials" class="reveal-section relative overflow-hidden bg-white py-16 md:py-20">
    <div class="pml-hex-pattern pml-hex-fade-top absolute left-0 top-0 h-64 w-full opacity-[0.08]" aria-hidden="true"></div>

    <div class="pml-container relative">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div class="max-w-3xl">
                <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                    Client Testimonials
                </p>

                <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                    Trusted by pharmaceutical and biotechnology partners
                </h2>

                <p class="mt-5 max-w-2xl text-base leading-7 text-black/65">
                    Hear from partners who work with PML across bioequivalence studies, clinical research,
                    contract analysis, and regulatory support.
                </p>
            </div>

            <div class="hidden gap-3 md:flex">
                <button type="button" class="js-testimonial-prev flex h-12 w-12 items-center justify-center rounded-full border border-pml-green/20 bg-white text-xl font-black text-pml-green transition hover:bg-pml-green hover:text-white" aria-label="Previous testimonial">
                    ←
                </button>
                <button type="button" class="js-testimonial-next flex h-12 w-12 items-center justify-center rounded-full border border-pml-green/20 bg-white text-xl font-black text-pml-green transition hover:bg-pml-green hover:text-white" aria-label="Next testimonial">
                    →
                </button>
            </div>
        </div>

        <div class="mt-8 overflow-hidden">
            <div class="js-testimonial-track flex gap-6 transition-transform duration-500 ease-out">
                @php
                    $testimonials = [
                        [
                            'quote' => 'PML supported our study planning with clear communication, strong documentation, and a scientific approach that helped us move forward with confidence.',
                            'name' => 'Client Representative',
                            'role' => 'Pharmaceutical Company',
                        ],
                        [
                            'quote' => 'The team showed strong understanding of clinical and analytical requirements. Their collaborative workflow made the project easier to manage.',
                            'name' => 'Research Partner',
                            'role' => 'Clinical Research Sponsor',
                        ],
                        [
                            'quote' => 'We appreciate PML’s attention to quality, compliance, and timeline clarity throughout the project.',
                            'name' => 'Regulatory Affairs Lead',
                            'role' => 'Healthcare Product Company',
                        ],
                        [
                            'quote' => 'PML provides a reliable CRO service experience with responsive coordination and solid scientific support.',
                            'name' => 'Project Manager',
                            'role' => 'Biotechnology Partner',
                        ],
                    ];
                @endphp

                @foreach ($testimonials as $index => $testimonial)
                    <article class="testimonial-slide reveal-item min-w-full rounded-[36px] border border-black/5 bg-white p-8 shadow-sm md:min-w-[calc(50%-12px)] lg:min-w-[calc(33.333%-16px)]" style="--reveal-delay: {{ $index * 100 }}ms">
                        <div class="mb-8 flex h-14 w-14 items-center justify-center rounded-2xl bg-pml-green-soft text-3xl font-black text-pml-green">
                            “
                        </div>

                        <p class="text-base font-medium leading-8 text-black/70">
                            {{ $testimonial['quote'] }}
                        </p>

                        <div class="mt-8 border-t border-black/10 pt-6">
                            <h3 class="text-base font-black text-black">
                                {{ $testimonial['name'] }}
                            </h3>
                            <p class="mt-1 text-sm font-semibold text-pml-green">
                                {{ $testimonial['role'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <div class="mt-6 flex justify-center gap-2 md:hidden">
            <button type="button" class="js-testimonial-prev flex h-11 w-11 items-center justify-center rounded-full border border-pml-green/20 bg-white text-lg font-black text-pml-green">
                ←
            </button>
            <button type="button" class="js-testimonial-next flex h-11 w-11 items-center justify-center rounded-full border border-pml-green/20 bg-white text-lg font-black text-pml-green">
                →
            </button>
        </div>
    </div>
</section>
