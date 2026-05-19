<x-layouts.app
    title="Pharma Metric Labs | CRO Services for BA/BE, Clinical Trials & Pharmaceutical Analysis"
    description="Pharma Metric Labs supports pharmaceutical and biotechnology companies with BA/BE studies, clinical services, contract analysis, and regulatory consultation."
>
    @include('components.header')

    <main>
        @include('sections.home.hero')
        @include('sections.home.stats')
        @include('sections.home.services')
        @include('sections.home.why-pml')
        @include('sections.home.facilities')
        @include('sections.home.final-cta')
        @include('sections.home.testimonials')
        @include('sections.home.faq')
        @include('sections.home.resources')
    </main>

    @include('components.footer')
</x-layouts.app>
