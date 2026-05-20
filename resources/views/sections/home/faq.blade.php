<section class="relative overflow-hidden bg-black py-20 md:py-28">
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/images/pml/cta-lab-background.png');" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-black/88 via-black/70 to-pml-green/55" aria-hidden="true"></div>
    <div class="pml-hex-pattern absolute inset-0 opacity-[0.10]" aria-hidden="true"></div>

    <div class="pml-container relative z-10">
        <div class="mx-auto max-w-4xl text-center">
            <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-white/80">
                FAQ
            </p>

            <h2 class="mt-4 text-3xl font-black leading-tight text-white md:text-5xl">
                Frequently asked questions
            </h2>

            <p class="mx-auto mt-6 max-w-3xl text-base leading-8 text-white/70">
                General information about working with Pharma Metric Labs for CRO, clinical,
                analytical, and regulatory support services.
            </p>
        </div>

        @php
            $faqs = [
                [
                    'question' => 'What services does Pharma Metric Labs provide?',
                    'answer' => 'PML provides integrated CRO services including BA/BE studies, clinical trial services, contract analysis, and regulatory consultation for pharmaceutical and related industries.',
                ],
                [
                    'question' => 'Can PML support both local and international sponsors?',
                    'answer' => 'Yes. PML supports both local and overseas sponsors, including companies that require clinical, analytical, regulatory, and documentation support in Indonesia.',
                ],
                [
                    'question' => 'What types of studies can be discussed with PML?',
                    'answer' => 'Sponsors can discuss BA/BE studies, clinical research projects, analytical testing needs, regulatory strategy, product registration support, and related project requirements.',
                ],
                [
                    'question' => 'How do we start a project or request a proposal?',
                    'answer' => 'You can submit a request through the proposal form and share your study, testing, registration, or consultation needs. The PML team will review the requirements and recommend the next steps.',
                ],
                [
                    'question' => 'Does PML provide regulatory consultation?',
                    'answer' => 'Yes. PML provides regulatory consultation support including BPOM-focused guidance, document review, dossier gap analysis, ACTD preparation, and submission readiness support.',
                ],
            ];
        @endphp

        <div class="mx-auto mt-12 max-w-4xl space-y-4">
            @foreach ($faqs as $index => $faq)
                <details class="group rounded-[28px] border border-white/15 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-xl">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-6">
                        <h3 class="text-base font-black leading-6 text-black md:text-lg">
                            {{ $faq['question'] }}
                        </h3>

                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-pml-green-soft text-xl font-black text-pml-green transition group-open:rotate-45">
                            +
                        </span>
                    </summary>

                    <p class="mt-5 max-w-3xl text-sm leading-7 text-black/65 md:text-base">
                        {{ $faq['answer'] }}
                    </p>
                </details>
            @endforeach
        </div>
    </div>
</section>
