<x-layouts.public :title="$facility->name . ' — Universitas Maritim Samudra Khatulistiwa'" active-menu="fasilitas">
    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb
                :items="[
                    ['label' => 'Beranda', 'url' => route('beranda')],
                    ['label' => 'Fasilitas', 'url' => route('fasilitas.index')],
                    ['label' => $facility->name],
                ]"
                :back-url="route('fasilitas.index')"
                back-label="Kembali ke Daftar Fasilitas"
            />

            <header class="pb-gutter-lg border-b border-outline-variant flex flex-col gap-gutter-md max-w-3xl">
                <h1 class="font-display text-display-lg-mobile sm:text-headline-lg text-on-surface text-balance">
                    {{ $facility->name }}
                </h1>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start mt-gutter-xl">
                <div class="lg:col-span-8 flex flex-col gap-gutter-xl min-w-0">
                    @if ($facility->image)
                        <div class="aspect-video w-full rounded-lg overflow-hidden bg-surface-container border border-outline-variant">
                            <img
                                src="{{ \App\Support\PortalMedia::url($facility->image) }}"
                                alt="{{ $facility->name }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    @endif

                    <section class="flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-on-surface">Deskripsi &amp; Fungsi Pelatihan</h2>
                        <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">
                            {{ $facility->description }}
                        </p>
                    </section>
                </div>

                <aside class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-lg lg:sticky lg:top-24">
                    <h2 class="font-headline text-headline-sm text-on-surface pb-gutter-sm border-b border-outline-variant">
                        Informasi Fasilitas
                    </h2>
                    <p class="font-body text-body-md text-on-surface-variant">
                        Fasilitas ini mendukung praktik pembelajaran dan pelatihan bahari di Universitas Maritim Samudra Khatulistiwa.
                    </p>

                    <div class="flex flex-col gap-gutter-sm">
                        <a
                            href="{{ route('pelatihan-bahari.index') }}"
                            class="inline-flex items-center justify-center gap-gutter-xs w-full px-gutter-md py-3 rounded-default bg-primary text-on-primary font-label text-label-lg hover:bg-on-primary-container transition-colors duration-state-change"
                        >
                            <span>Lihat Pelatihan Terkait</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a
                            href="{{ route('fasilitas.index') }}"
                            class="inline-flex items-center justify-center w-full px-gutter-md py-3 rounded-default border border-outline-variant bg-surface text-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change"
                        >
                            Kembali ke Daftar Fasilitas
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
