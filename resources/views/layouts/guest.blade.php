<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Iniciar Sesión - RanchOps</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    {{-- Anti-parpadeo sincronizado con app.blade.php --}}
    <script>
        (function () {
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
        darkMode: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.darkMode = !this.darkMode;
            document.documentElement.classList.toggle('dark', this.darkMode);
            localStorage.setItem('ranchops_tema', this.darkMode ? 'dark' : 'light');
        }
    }"
    class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-primary selection:text-white flex flex-col justify-center items-center p-4 sm:p-6 relative"
>
    {{-- Botón flotante Modo Día / Noche --}}
    <button
        type="button"
        @click="toggleTheme()"
        class="fixed top-4 right-4 flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-amber-400 shadow-sm hover:border-primary/40 hover:text-primary transition-colors"
        :title="darkMode ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro'"
    >
        <span class="material-symbols-outlined text-[20px]" x-text="darkMode ? 'light_mode' : 'dark_mode'">dark_mode</span>
    </button>

    <div class="w-full max-w-md">
        {{-- Encabezado / Marca --}}
        <div class="flex flex-col items-center text-center mb-8">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-primary text-white shadow-lg shadow-primary/30 mb-4">
                <span class="material-symbols-outlined text-3xl">agriculture</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">RanchOps</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Sistema de Gestión Ganadera</p>
        </div>

        {{-- Tarjeta del formulario --}}
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-8 shadow-xl shadow-slate-200/50 dark:shadow-none">
            {{ $slot }}
        </div>

        <p class="mt-6 text-center text-xs text-slate-400 dark:text-slate-500">
            Acceso exclusivo para personal autorizado.
        </p>
    </div>
</body>
</html>
