<x-layouts.admin :title="$title.' — Universitas Maritim Samudra Khatulistiwa'" active-menu="pengguna" :section="$title">
    <div class="bg-surface border border-outline-variant rounded-md p-gutter-xl flex flex-col items-center text-center gap-gutter-md max-w-2xl mx-auto w-full">
        <div class="w-14 h-14 rounded bg-primary-container text-on-primary-container flex items-center justify-center">
            <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">manage_accounts</span>
        </div>
        <h1 class="font-headline text-headline-md text-on-surface">{{ $title }}</h1>
        <p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $description }}</p>
        <a
            href="{{ route('admin.dashboard') }}"
            class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>
</x-layouts.admin>
