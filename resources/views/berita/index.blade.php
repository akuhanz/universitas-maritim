<x-layouts.public title="Berita — Universitas Maritim Samudra Khatulistiwa" active-menu="berita">
    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('beranda')],
                ['label' => 'Berita Kampus'],
            ]" />

            <x-page-header
                title="Berita & Liputan Maritim"
                description="Informasi terbaru kegiatan akademik, pelayaran praktik taruna, riset kelautan, dan kerja sama industri maritim."
                :meta="'Menampilkan ' . ($news->firstItem() ?? 0) . '–' . ($news->lastItem() ?? 0) . ' dari ' . $news->total() . ' berita'"
            />

            <div class="mt-gutter-xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($news as $article)
                    <x-card-berita :article="$article" />
                @endforeach
            </div>

            <x-pagination :paginator="$news" />
        </div>
    </section>
</x-layouts.public>
