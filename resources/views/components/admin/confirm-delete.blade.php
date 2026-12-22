@props([
    'action',
    'name',
])

<div x-data="{ open: false }" class="inline-flex">
    <button
        type="button"
        x-on:click="open = true"
        class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-outline-variant text-error hover:bg-error/5 font-label text-label-md"
    >
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">delete</span>
        <span>Hapus</span>
    </button>

    <div x-cloak x-show="open" x-on:keydown.escape.window="open = false" class="fixed inset-0 z-40 flex items-center justify-center p-gutter-md">
        <div x-show="open" x-on:click="open = false" class="absolute inset-0 bg-primary/60"></div>
        <div
            x-show="open"
            x-transition
            role="dialog"
            aria-modal="true"
            aria-labelledby="confirm-delete-title"
            class="relative w-full max-w-md bg-surface border border-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-lg"
        >
            <div class="flex items-start gap-gutter-md">
                <span class="material-symbols-outlined text-headline-sm text-error shrink-0" aria-hidden="true">warning</span>
                <div class="flex flex-col gap-gutter-xs">
                    <h3 id="confirm-delete-title" class="font-title text-title-lg text-on-surface">Konfirmasi Hapus</h3>
                    <p class="font-body text-body-md text-on-surface-variant">
                        Apakah Anda yakin ingin menghapus pelatihan <strong class="font-semibold text-on-surface">{{ $name }}</strong>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-gutter-md">
                <button
                    type="button"
                    x-on:click="open = false"
                    class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-outline-variant bg-surface text-primary font-label text-label-lg hover:bg-surface-container-low"
                >
                    Batal
                </button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-error text-on-error font-label text-label-lg hover:bg-error/90"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                        <span>Ya, Hapus</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
