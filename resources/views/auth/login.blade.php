<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Universitas Maritim Samudra Khatulistiwa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12 bg-surface">

        <aside class="hidden lg:flex lg:col-span-5 bg-primary text-on-primary p-section flex-col justify-between gap-gutter-xl">
            <div class="flex items-center gap-gutter-md">
                <div class="w-11 h-11 rounded bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-headline-sm text-accent" aria-hidden="true">anchor</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-title text-title-md text-on-primary leading-tight">Samudra Khatulistiwa</span>
                    <span class="font-label text-label-sm text-accent">Panel Administrasi Portal</span>
                </div>
            </div>

            <div class="flex flex-col gap-gutter-lg">
                <div class="aspect-video w-full rounded-md overflow-hidden border border-primary-container/20 bg-primary">
                    <img
                        src="{{ asset('images/hero_kapal_latih.jpg') }}"
                        alt="Kapal latih Universitas Maritim Samudra Khatulistiwa"
                        class="w-full h-full object-cover"
                    >
                </div>
                <div class="flex flex-col gap-gutter-sm">
                    <h1 class="font-headline text-headline-md text-on-primary text-balance">
                        Sistem Manajemen Akademik &amp; Diklat Bahari
                    </h1>
                    <p class="font-body text-body-md text-primary-container text-pretty">
                        Kelola data pelatihan bahari, jadwal pelayaran kapal latih, publikasi berita, pengumuman resmi, program studi, serta fasilitas kampus dalam satu portal terpadu.
                    </p>
                </div>
            </div>

            <p class="font-body text-body-md text-primary-container">
                © 2026 Universitas Maritim Samudra Khatulistiwa
            </p>
        </aside>

        <main class="lg:col-span-7 bg-surface-container-low flex items-center justify-center p-gutter-lg lg:p-gutter-xl" x-data="{ showPassword: false }">
            <div class="w-full max-w-md bg-surface border border-outline-variant rounded-md p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">

                <div class="lg:hidden flex items-center gap-gutter-md pb-gutter-sm border-b border-outline-variant">
                    <div class="w-10 h-10 rounded bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg text-accent" aria-hidden="true">anchor</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-title text-title-md text-on-surface leading-tight">UMSK Admin</span>
                        <span class="font-label text-label-sm text-secondary">Panel Administrasi Portal</span>
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-secondary">Otentikasi Staf &amp; Administrator</span>
                    <h2 class="font-headline text-headline-sm text-on-surface">Masuk ke Panel Admin</h2>
                    <p class="font-body text-body-md text-on-surface-variant">
                        Masukkan email institusi dan kata sandi resmi Anda untuk melanjutkan.
                    </p>
                </div>

                @if (session('status'))
                    <div role="status" class="flex items-center gap-gutter-sm p-gutter-md rounded border border-secondary/30 bg-secondary-container text-on-secondary-container font-body text-body-md">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-gutter-md" novalidate>
                    @csrf

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="admin-email" class="font-label text-label-lg text-on-surface">Email Institusi / NIP</label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">mail</span>
                            <input
                                id="admin-email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                required
                                autofocus
                                placeholder="admin@umsk.ac.id"
                                class="w-full pl-10 pr-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20 @error('email') border-error @enderror"
                            >
                        </div>
                        @error('email')
                            <p role="alert" class="font-body text-body-md text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <label for="admin-password" class="font-label text-label-lg text-on-surface">Kata Sandi</label>
                            <a href="#lupa-sandi" class="font-label text-label-md text-secondary hover:text-primary">Lupa kata sandi?</a>
                        </div>
                        <div class="relative">
                            <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">lock</span>
                            <input
                                id="admin-password"
                                name="password"
                                x-bind:type="showPassword ? 'text' : 'password'"
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan kata sandi"
                                class="w-full pl-10 pr-12 py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20 @error('password') border-error @enderror"
                            >
                            <button
                                type="button"
                                x-on:click="showPassword = ! showPassword"
                                x-bind:aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary"
                            >
                                <span class="material-symbols-outlined text-title-md" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p role="alert" class="font-body text-body-md text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
                        <input type="checkbox" name="remember" value="1" checked class="rounded border-outline-variant text-secondary focus:ring-secondary">
                        <span class="font-body text-body-md text-on-surface-variant">Pertahankan sesi masuk di perangkat ini</span>
                    </label>

                    <button
                        type="submit"
                        class="w-full mt-gutter-xs inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
                    >
                        <span>Masuk ke Dashboard</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </button>
                </form>

                <div class="pt-gutter-md border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
                    <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1 font-label text-label-md text-on-surface-variant hover:text-primary">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Portal Publik</span>
                    </a>
                    <span class="font-label text-label-sm text-on-surface-variant">v2.4 UMSK</span>
                </div>

            </div>
        </main>

    </div>
</body>
</html>
