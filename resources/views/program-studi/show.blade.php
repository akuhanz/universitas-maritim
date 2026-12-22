<x-layouts.public :title="$program->name . ' — Universitas Maritim Samudra Khatulistiwa'" active-menu="program-studi">
    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb
                :items="[
                    ['label' => 'Beranda', 'url' => route('beranda')],
                    ['label' => 'Program Studi', 'url' => route('program-studi.index')],
                    ['label' => $program->name],
                ]"
                :back-url="route('program-studi.index')"
                back-label="Kembali ke Program Studi"
            />

            <header class="pb-gutter-lg border-b border-outline-variant flex flex-col gap-gutter-md max-w-3xl">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">
                        {{ $program->degree }}
                    </span>
                </div>
                <h1 class="font-display text-display-lg-mobile sm:text-headline-lg text-on-surface text-balance">
                    {{ $program->name }}
                </h1>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start mt-gutter-xl">
                <div class="lg:col-span-8 flex flex-col gap-gutter-xl min-w-0">
                    <section class="flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-on-surface">Gambaran Umum Program</h2>
                        <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">
                            {{ $program->description }}
                        </p>
                    </section>
                </div>

                <aside class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-lg lg:sticky lg:top-24">
                    <h2 class="font-headline text-headline-sm text-on-surface pb-gutter-sm border-b border-outline-variant">
                        Ringkasan Akademik
                    </h2>
                    <dl class="flex flex-col divide-y divide-outline-variant">
                        <div class="py-gutter-sm first:pt-0 flex items-start justify-between gap-gutter-md">
                            <dt class="font-body text-body-md text-on-surface-variant">Jenjang</dt>
                            <dd class="font-label text-label-md text-on-surface text-right">{{ $program->degree }}</dd>
                        </div>
                    </dl>

                    <div class="flex flex-col gap-gutter-sm">
                        <a
                            href="{{ route('pengumuman.index') }}"
                            class="inline-flex items-center justify-center gap-gutter-xs w-full px-gutter-md py-3 rounded-default bg-primary text-on-primary font-label text-label-lg hover:bg-on-primary-container transition-colors duration-state-change"
                        >
                            <span>Jadwal Seleksi Taruna</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a
                            href="{{ route('pelatihan-bahari.index') }}"
                            class="inline-flex items-center justify-center w-full px-gutter-md py-3 rounded-default border border-outline-variant bg-surface text-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change"
                        >
                            Pelatihan Sertifikasi STCW
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
