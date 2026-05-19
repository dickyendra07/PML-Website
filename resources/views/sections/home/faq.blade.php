<section id="faq" class="reveal-section relative overflow-hidden bg-pml-soft py-16 md:py-20">
    <div class="pml-container">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-pml-green">
                FAQ
            </p>

            <h2 class="mt-4 text-3xl font-black leading-tight text-black md:text-5xl">
                Frequently asked questions
            </h2>

            <p class="mt-5 text-base leading-7 text-black/65">
                General information about working with Pharma Metric Labs for CRO, clinical,
                analytical, and regulatory support services.
            </p>
        </div>

        <div class="mx-auto mt-8 grid max-w-4xl gap-4">
            @php
                $faqs = [
                    [
                        'question' => 'What services does Pharma Metric Labs provide?',
                        'answer' => 'PML provides CRO services including BA/BE studies, clinical trial services, contract analysis, and regulatory consultation for pharmaceutical and biotechnology partners.',
                    ],
                    [
                        'question' => 'Can PML support both local and international sponsors?',
                        'answer' => 'Yes. PML supports Indonesian and international sponsors through scientific, clinical, analytical, and regulatory-oriented project support.',
                    ],
                    [
                        'question' => 'What types of studies can be discussed with PML?',
                        'answer' => 'Sponsors can discuss bioequivalence studies, clinical research needs, laboratory analysis, product testing, and regulatory readiness requirements.',
                    ],
                    [
                        'question' => 'How do we start a project or request a proposal?',
                        'answer' => 'You can contact the PML team through the Request Proposal or Contact section. The team will review your study needs, timeline, and required service scope.',
                    ],
                    [
                        'question' => 'Does PML provide regulatory consultation?',
                        'answer' => 'Yes. PML can support regulatory consultation related to submission readiness, documentation, compliance expectations, and project planning.',
                    ],
                ];
            @endphp

            @foreach ($faqs as $index => $faq)
                <details class="faq-item reveal-item group rounded-[28px] border border-black/5 bg-white p-6 shadow-sm transition hover:shadow-lg" style="--reveal-delay: {{ $index * 80 }}ms">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-6">
                        <span class="text-lg font-black leading-tight text-black">
                            {{ $faq['question'] }}
                        </span>

                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-pml-green-soft text-xl font-black text-pml-green transition group-open:rotate-45 group-open:bg-pml-green group-open:text-white">
                            +
                        </span>
                    </summary>

                    <p class="mt-5 max-w-3xl text-base leading-7 text-black/65">
                        {{ $faq['answer'] }}
                    </p>
                </details>
            @endforeach
        </div>
    </div>
</section>
