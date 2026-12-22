<x-layouts.public title="Fasilitas — Universitas Maritim Samudra Khatulistiwa" active-menu="fasilitas">
    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('beranda')],
                ['label' => 'Fasilitas Kampus'],
            ]" />

            <x-page-header
                title="Fasilitas Pendidikan & Latihan Maritim"
                description="Sarana simulator berstandar IMO, laboratorium rekayasa mesin, kolam keselamatan bahari, hingga armada kapal latih operasional."
                :meta="'Menampilkan ' . count($facilities) . ' fasilitas'"
            />

            <div class="mt-gutter-xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    <x-card-fasilitas :facility="$facility" :show-link="true" />
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
