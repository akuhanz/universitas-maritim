<x-layouts.public title="Program Studi — Universitas Maritim Samudra Khatulistiwa" active-menu="program-studi">
    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('beranda')],
                ['label' => 'Program Studi'],
            ]" />

            <x-page-header
                title="Program Studi & Pendidikan Vokasi Maritim"
                description="Pilihan program sarjana, sarjana terapan, dan diploma pelayaran terakreditasi dengan kurikulum berbasis standar internasional IMO STCW."
                :meta="'Menampilkan ' . count($programs) . ' program studi'"
            />

            <div class="mt-gutter-lg flex flex-wrap items-center gap-gutter-sm">
                @foreach ($degrees as $key => $label)
                    @php $isSelected = $activeDegree === $key; @endphp
                    <a
                        href="{{ $key === '' ? route('program-studi.index') : route('program-studi.index', ['jenjang' => $key]) }}"
                        @class([
                            'inline-flex items-center px-gutter-md py-2 rounded-full font-label text-label-md transition-colors duration-state-change whitespace-nowrap',
                            'bg-primary text-on-primary' => $isSelected,
                            'bg-surface border border-outline-variant text-on-surface hover:border-secondary hover:text-secondary' => ! $isSelected,
                        ])
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="mt-gutter-xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($programs as $program)
                    <x-card-program-studi :program="$program" variant="catalog" />
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
