<section class="reveal-section relative z-20 -mt-10 px-4 md:-mt-14">
    <div class="pml-container">
        <div class="rounded-[32px] border border-black/5 bg-white px-6 py-12 shadow-[0_24px_80px_rgba(0,0,0,0.10)] md:rounded-[40px] md:px-12 md:py-14">
            @php
                $stats = [
                    [
                        'value' => 20,
                        'suffix' => '+',
                        'label' => 'years experience.',
                        'icon' => '/images/pml/stats-icons/icon-clinical-trials.svg',
                    ],
                    [
                        'value' => 1500,
                        'suffix' => '+',
                        'label' => 'completed projects.',
                        'icon' => '/images/pml/stats-icons/icon-contract-analysis.svg',
                    ],
                    [
                        'value' => 3500,
                        'suffix' => '+',
                        'label' => 'healthy volunteers database.',
                        'icon' => '/images/pml/stats-icons/icon-volunteer-database.svg',
                    ],
                    [
                        'value' => 190,
                        'suffix' => '+',
                        'label' => 'validated bioanalytical methods.',
                        'icon' => '/images/pml/stats-icons/icon-babe-studies.svg',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-2 gap-x-6 gap-y-10 md:grid-cols-4 md:gap-x-10">
                @foreach ($stats as $index => $stat)
                    <div style="--reveal-delay: {{ $index * 90 }}ms" class="reveal-item flex min-h-[160px] flex-col items-center justify-center text-center md:min-h-[180px]">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-pml-green/10 bg-pml-green-soft text-pml-green md:h-16 md:w-16">
                            <span
                                class="block h-8 w-8 bg-pml-green"
                                style="
                                    -webkit-mask-image: url('{{ $stat['icon'] }}');
                                    mask-image: url('{{ $stat['icon'] }}');
                                    -webkit-mask-repeat: no-repeat;
                                    mask-repeat: no-repeat;
                                    -webkit-mask-position: center;
                                    mask-position: center;
                                    -webkit-mask-size: contain;
                                    mask-size: contain;
                                "
                                aria-hidden="true"
                            ></span>
                        </div>

                        <div
                            class="js-count-up mt-6 text-4xl font-black tracking-tight text-pml-green md:text-5xl"
                            data-target="{{ $stat['value'] }}"
                            data-suffix="{{ $stat['suffix'] }}"
                            data-duration="1400"
                        >
                            0{{ $stat['suffix'] }}
                        </div>

                        <p class="mt-3 max-w-[190px] text-xs font-bold leading-5 text-pml-green md:text-sm">
                            {{ $stat['label'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
