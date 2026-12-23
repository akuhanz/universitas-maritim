@php
    $isEdit = $user !== null;
    $isSelf = $isEdit && auth()->user()?->is($user);
    $role = (string) old('role', $user?->role ?? \App\Models\User::ROLE_EDITOR);
@endphp

<x-layouts.admin
    :title="($isEdit ? 'Ubah' : 'Tambah').' Pengguna — Admin UMSK'"
    active-menu="pengguna"
    :section="$isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna'"
>
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">
                {{ $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna Baru' }}
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Lengkapi nama, email, kata sandi, dan role akses ke panel admin.
            </p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-on-surface-variant hover:text-primary">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    @if (session('error'))
        <div x-data="{ tampil: true }" x-show="tampil" class="bg-error/5 text-error border border-error/30 rounded-md px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
            <span class="font-body text-body-md">{{ session('error') }}</span>
            <button type="button" x-on:click="tampil = false" class="font-label text-label-md hover:underline">Tutup</button>
        </div>
    @endif

    @if ($isSelf)
        <div class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-surface-container-low border border-outline-variant">
            <span class="material-symbols-outlined text-body-md text-secondary" aria-hidden="true">info</span>
            <p class="font-body text-body-md text-on-surface-variant">
                Anda mengubah akun sendiri. Role tidak dapat diturunkan dari Admin ke Editor.
            </p>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}"
        class="bg-surface border border-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-5xl"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <label for="name" class="font-label text-label-lg text-on-surface">Nama</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old('name', $user?->name ?? '') }}"
                    placeholder="Contoh: Capt. Budi Santoso"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                @error('name')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="email" class="font-label text-label-lg text-on-surface">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    maxlength="255"
                    required
                    value="{{ old('email', $user?->email ?? '') }}"
                    placeholder="nama@umsk.ac.id"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                @error('email')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="password" class="font-label text-label-lg text-on-surface">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    {{ $isEdit ? '' : 'required' }}
                    minlength="8"
                    value=""
                    placeholder="{{ $isEdit ? 'Kosongkan jika tidak ingin mengubah' : 'Minimal 8 karakter' }}"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                @error('password')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="password_confirmation" class="font-label text-label-lg text-on-surface">Konfirmasi Kata Sandi</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    {{ $isEdit ? '' : 'required' }}
                    minlength="8"
                    value=""
                    placeholder="{{ $isEdit ? 'Isi hanya jika kata sandi diubah' : 'Ulangi kata sandi' }}"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="role" class="font-label text-label-lg text-on-surface">Role</label>
                <select
                    id="role"
                    name="role"
                    required
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                    @foreach ($roles as $item)
                        <option value="{{ $item }}" @selected($role === $item)>
                            {{ $item === \App\Models\User::ROLE_ADMIN ? 'Admin' : 'Editor' }}
                        </option>
                    @endforeach
                </select>
                <p class="font-body text-label-sm text-on-surface-variant">Editor hanya dapat mengelola berita dan pengumuman.</p>
                @error('role')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-end gap-gutter-md">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-outline-variant bg-surface text-primary font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Pengguna</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
