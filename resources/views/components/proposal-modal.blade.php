<div
    class="js-proposal-modal fixed inset-0 z-[100] hidden"
    aria-labelledby="proposal-modal-title"
    role="dialog"
    aria-modal="true"
>
    <div class="js-proposal-overlay absolute inset-0 bg-black/55 backdrop-blur-sm"></div>

    <div class="relative z-10 flex min-h-full items-center justify-center px-4 py-6 md:py-10">
        <div class="js-proposal-panel relative max-h-[92vh] w-full max-w-5xl overflow-y-auto rounded-[32px] bg-white shadow-[0_30px_100px_rgba(0,0,0,0.28)]">
            <button
                type="button"
                class="js-proposal-close absolute right-5 top-5 z-20 flex h-11 w-11 items-center justify-center rounded-full border border-black/10 bg-white text-black/60 shadow-sm transition hover:bg-pml-green hover:text-white"
                aria-label="Close request proposal form"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                </svg>
            </button>

            <div class="grid lg:grid-cols-[0.78fr_1.22fr]">
                <div class="relative overflow-hidden bg-pml-green p-8 text-white md:p-10 lg:p-9">
                    <div class="pml-hex-pattern-light absolute inset-0 opacity-[0.10]" aria-hidden="true"></div>
                    <div class="absolute -bottom-20 -right-16 h-56 w-56 rounded-full bg-black/15 blur-3xl" aria-hidden="true"></div>

                    <div class="relative">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl border border-white/20 bg-white/95 shadow-lg">
                            <img
                                src="/images/LOGO-PML.png"
                                alt="PML"
                                class="h-8 w-auto"
                            >
                        </div>

                        <p class="mt-8 text-xs font-extrabold uppercase tracking-[0.18em] text-white/70">
                            Request a Proposal
                        </p>

                        <h2 id="proposal-modal-title" class="mt-3 text-3xl font-black leading-tight md:text-4xl">
                            Tell us about your project needs
                        </h2>

                        <p class="mt-5 text-sm leading-7 text-white/75">
                            Share your study or testing requirements with Pharma Metric Labs. Our team will help identify
                            the right service, required information, and recommended next steps.
                        </p>

                        <div class="mt-8 grid gap-4 text-sm font-bold text-white/85">
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/15">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 12L10 17L20 7" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                BA/BE studies and clinical trial support
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/15">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 12L10 17L20 7" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                Contract analysis and regulatory consultation
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/15">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 12L10 17L20 7" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                Responsive team follow-up
                            </div>
                        </div>
                    </div>
                </div>

                <form class="p-8 md:p-10 lg:p-12" action="#contact" method="POST">
                    @csrf

                    <div class="grid gap-5 md:grid-cols-2">
                        <label class="block">
                            <span class="text-xs font-extrabold uppercase tracking-[0.12em] text-black/55">Name *</span>
                            <input
                                type="text"
                                name="name"
                                required
                                class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-5 py-4 text-sm outline-none transition focus:border-pml-green focus:ring-4 focus:ring-pml-green/10"
                                placeholder="Your name"
                            >
                        </label>

                        <label class="block">
                            <span class="text-xs font-extrabold uppercase tracking-[0.12em] text-black/55">Company *</span>
                            <input
                                type="text"
                                name="company"
                                required
                                class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-5 py-4 text-sm outline-none transition focus:border-pml-green focus:ring-4 focus:ring-pml-green/10"
                                placeholder="Company name"
                            >
                        </label>

                        <label class="block">
                            <span class="text-xs font-extrabold uppercase tracking-[0.12em] text-black/55">Country *</span>
                            <input
                                type="text"
                                name="country"
                                required
                                class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-5 py-4 text-sm outline-none transition focus:border-pml-green focus:ring-4 focus:ring-pml-green/10"
                                placeholder="Country"
                            >
                        </label>

                        <label class="block">
                            <span class="text-xs font-extrabold uppercase tracking-[0.12em] text-black/55">Email *</span>
                            <input
                                type="email"
                                name="email"
                                required
                                class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-5 py-4 text-sm outline-none transition focus:border-pml-green focus:ring-4 focus:ring-pml-green/10"
                                placeholder="name@company.com"
                            >
                        </label>

                        <label class="block">
                            <span class="text-xs font-extrabold uppercase tracking-[0.12em] text-black/55">Phone</span>
                            <input
                                type="tel"
                                name="phone"
                                class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-5 py-4 text-sm outline-none transition focus:border-pml-green focus:ring-4 focus:ring-pml-green/10"
                                placeholder="+62..."
                            >
                        </label>

                        <label class="block">
                            <span class="text-xs font-extrabold uppercase tracking-[0.12em] text-black/55">Service Type *</span>
                            <select
                                name="service_type"
                                required
                                class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-5 py-4 text-sm outline-none transition focus:border-pml-green focus:ring-4 focus:ring-pml-green/10"
                            >
                                <option value="">Select service</option>
                                <option>BA/BE Study</option>
                                <option>Preclinical and Clinical Trial</option>
                                <option>Contract Analysis</option>
                                <option>Regulatory Consultation</option>
                                <option>Other</option>
                            </select>
                        </label>

                        <label class="block md:col-span-2">
                            <span class="text-xs font-extrabold uppercase tracking-[0.12em] text-black/55">Project Needs *</span>
                            <textarea
                                name="project_needs"
                                required
                                rows="6"
                                class="mt-2 w-full resize-none rounded-2xl border border-black/10 bg-white px-5 py-4 text-sm outline-none transition focus:border-pml-green focus:ring-4 focus:ring-pml-green/10"
                                placeholder="Tell us about your study, testing, registration, or consultation needs..."
                            ></textarea>
                        </label>
                    </div>

                    <p class="mt-4 text-xs leading-5 text-black/45">
                        By submitting this form, you agree that PML may contact you regarding your inquiry.
                    </p>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                        <button
                            type="submit"
                            class="inline-flex flex-1 items-center justify-center rounded-full bg-pml-green px-6 py-4 text-sm font-extrabold text-white shadow-[0_18px_40px_rgba(3,145,71,0.22)] transition hover:-translate-y-0.5"
                        >
                            Submit Request
                        </button>

                        <button
                            type="button"
                            class="js-proposal-close inline-flex items-center justify-center rounded-full border border-black/10 px-6 py-4 text-sm font-extrabold text-black/65 transition hover:border-pml-green hover:text-pml-green"
                        >
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
