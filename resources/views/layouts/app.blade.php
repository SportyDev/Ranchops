<!DOCTYPE html>
<html lang="es" data-sidebar="open">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Panel') - RanchOps</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    {{-- Anti-parpadeo: restaura tema y sidebar antes de renderizar --}}
    <script>
        (function () {
            const sidebar = localStorage.getItem('ranchops_sidebar') || 'open';
            document.documentElement.setAttribute('data-sidebar', sidebar);

            const tema = localStorage.getItem('ranchops_tema');
            const prefiereOscuro = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (tema === 'dark' || (!tema && prefiereOscuro)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    x-data="{
        mobileOpen: false,
        modalLogout: false,
        darkMode: document.documentElement.classList.contains('dark'),
        sidebarClosed: document.documentElement.getAttribute('data-sidebar') === 'closed',

        toggleTheme() {
            this.darkMode = !this.darkMode;
            document.documentElement.classList.toggle('dark', this.darkMode);
            localStorage.setItem('ranchops_tema', this.darkMode ? 'dark' : 'light');
        },

        toggleSidebar() {
            this.sidebarClosed = !this.sidebarClosed;
            const estado = this.sidebarClosed ? 'closed' : 'open';
            document.documentElement.setAttribute('data-sidebar', estado);
            localStorage.setItem('ranchops_sidebar', estado);
        }
    }"
    x-init="setTimeout(() => document.body.classList.remove('preload'), 50)"
    class="preload bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-primary selection:text-white overflow-hidden"
>
    {{-- Overlay oscuro en móvil --}}
    <div
        x-show="mobileOpen"
        x-transition.opacity
        @click="mobileOpen = false"
        class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden"
        style="display: none;"
    ></div>

    <div class="flex h-screen w-full overflow-hidden">
        {{-- Sidebar dinámico --}}
        <x-layout.sidebar />

        {{-- Contenedor principal --}}
        <div class="flex flex-1 flex-col min-w-0 h-screen overflow-hidden">
            {{-- Cabecera superior con switch Día/Noche --}}
            <x-layout.topbar>
                <x-slot:titulo>@yield('titulo_pagina', 'Panel de Control')</x-slot:titulo>
                <x-slot:subtitulo>@yield('subtitulo_pagina')</x-slot:subtitulo>
                <x-slot:acciones>@yield('acciones_cabecera')</x-slot:acciones>
            </x-layout.topbar>

            {{-- Área de contenido --}}
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                @yield('contenido')
            </main>
        </div>
    </div>

    {{-- Modal de cierre de sesión --}}
    <x-layout.logout-modal />

    @yield('modales')
    @yield('scripts')
</body>
</html>
