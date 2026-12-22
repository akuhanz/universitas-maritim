@props([
    'title' => 'Dashboard Admin — Universitas Maritim Samudra Khatulistiwa',
    'activeMenu' => 'dashboard',
    'section' => 'Dashboard Ringkasan',
])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-container-low text-on-surface font-body antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex bg-surface-container-low">
        <x-admin.sidebar :active="$activeMenu" />

        <div class="flex-1 min-w-0 flex flex-col">
            <x-admin.topbar :section="$section" />
            <main class="flex-1 p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-xl">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
