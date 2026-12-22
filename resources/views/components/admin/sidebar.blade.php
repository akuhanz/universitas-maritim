@props([
    'active' => 'dashboard',
])

<aside class="hidden lg:flex w-64 shrink-0 bg-primary text-on-primary flex-col justify-between">
    <x-admin.sidebar-content :active="$active" />
</aside>

<div
    x-cloak
    x-show="sidebarOpen"
    x-on:keydown.escape.window="sidebarOpen = false"
    class="fixed inset-0 z-50 lg:hidden"
>
    <div x-show="sidebarOpen" x-on:click="sidebarOpen = false" class="absolute inset-0 bg-primary/60"></div>
    <aside
        x-show="sidebarOpen"
        x-transition:enter="transition duration-surface-enter ease-surface-enter"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition duration-state-change ease-state-change"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="relative w-64 max-w-[85vw] h-full bg-primary text-on-primary flex flex-col justify-between overflow-y-auto"
    >
        <button
            type="button"
            x-on:click="sidebarOpen = false"
            aria-label="Tutup navigasi admin"
            class="absolute top-4 right-4 z-10 w-8 h-8 rounded bg-primary-container/10 text-on-primary flex items-center justify-center"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
        <x-admin.sidebar-content :active="$active" />
    </aside>
</div>
