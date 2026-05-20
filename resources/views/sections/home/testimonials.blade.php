<section class="bg-white py-20 md:py-28">
    <div class="pml-container">
        <div class="mx-auto max-w-4xl text-center">
            <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                Testimonials
            </p>

            <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                Trusted by sponsors and partners
            </h2>

            <p class="mx-auto mt-6 max-w-3xl text-base leading-8 text-black/65">
                PML supports local and international pharmaceutical partners through responsive project
                coordination, reliable study execution, and regulatory-ready documentation.
            </p>
        </div>

        @php
            $testimonials = [
                [
                    'quote' => 'PML provides responsive support and clear communication throughout the study process, helping our team move from planning to reporting with confidence.',
                    'name' => 'Pharmaceutical Sponsor',
                    'role' => 'BA/BE Project Partner',
                ],
                [
                    'quote' => 'The team understands clinical and regulatory requirements, making coordination smoother across study preparation, execution, and documentation.',
                    'name' => 'Clinical Research Partner',
                    'role' => 'Clinical Trial Collaboration',
                ],
                [
                    'quote' => 'PML combines laboratory capability with practical project support, which is valuable for analytical testing and submission-related activities.',
                    'name' => 'Regulatory & Analysis Client',
                    'role' => 'Contract Analysis Project',
                ],
            ];
        @endphp

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ($testimonials as $testimonial)
                <article class="flex h-full flex-col rounded-[32px] border border-black/5 bg-white p-8 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                    <div class="mb-6 flex text-pml-green" aria-hidden="true">
                        @for ($i = 0; $i < 5; $i++)
                            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20">
                                <path d="M10 1.5l2.6 5.3 5.8.8-4.2 4.1 1 5.8L10 14.8l-5.2 2.7 1-5.8-4.2-4.1 5.8-.8L10 1.5z"/>
                            </svg>
                        @endfor
                    </div>

                    <p class="flex-1 text-base leading-8 text-black/65">
                        “{{ $testimonial['quote'] }}”
                    </p>

                    <div class="mt-auto flex items-center gap-4 pt-8">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-pml-green-soft text-sm font-black text-pml-green">
                            PML
                        </div>

                        <div>
                            <h3 class="text-sm font-black leading-tight text-black">
                                {{ $testimonial['name'] }}
                            </h3>
                            <p class="mt-1 text-xs font-bold leading-tight text-black/45">
                                {{ $testimonial['role'] }}
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
