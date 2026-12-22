<x-layouts.public title="Pelatihan Bahari — Universitas Maritim Samudra Khatulistiwa" active-menu="pelatihan-bahari">
    <section class="py-10 lg:py-section bg-surface-container-low">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('beranda')],
                ['label' => 'Pelatihan Bahari'],
            ]" />

            <x-page-header
                title="Katalog Pelatihan Bahari"
                description="Program pendidikan dan pelatihan kepelautan bersertifikat IMO STCW untuk calon perwira, awak kapal niaga, dan tenaga ahli maritim."
                badge="Terdaftar Ditjen Hubla"
                badge-icon="verified"
            />

            <div class="mt-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    @foreach ($categories as $key => $label)
                        @php $isSelected = $activeCategory === $key; @endphp
                        <a
                            href="{{ $key === '' ? route('pelatihan-bahari.index') : route('pelatihan-bahari.index', ['kategori' => $key]) }}"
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

                <p class="font-label text-label-md text-on-surface-variant tabular-nums shrink-0">
                    Menampilkan {{ $courses->firstItem() ?? 0 }}–{{ $courses->lastItem() ?? 0 }} dari {{ $courses->total() }} pelatihan
                </p>
            </div>

            @if ($courses->isEmpty())
                <div class="mt-gutter-xl bg-surface border border-outline-variant rounded-md p-gutter-xl text-center">
                    <p class="font-body text-body-lg text-on-surface-variant">Belum ada pelatihan pada kategori yang dipilih.</p>
                </div>
            @else
                <div class="mt-gutter-xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($courses as $course)
                        <x-card-pelatihan :course="$course" />
                    @endforeach
                </div>
            @endif

            <x-pagination :paginator="$courses" />
        </div>
    </section>
</x-layouts.public>
