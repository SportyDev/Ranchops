<header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-white/80 dark:bg-slate-900/80 px-4 sm:px-6 lg:px-8 backdrop-blur-md">
    <div class="flex items-center gap-3 min-w-0">
        {{-- Botón hamburguesa móvil --}}
        <button
            type="button"
            @click="mobileOpen = true"
            class="lg:hidden flex items-center justify-center rounded-lg p-2 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
            aria-label="Abrir menú"
        >
            <span class="material-symbols-outlined">menu</span>
        </button>

        <div class="min-w-0">
            <h1 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white truncate">{{ $titulo }}</h1>
            @if (trim($subtitulo ?? '') !== '')
                <p class="hidden sm:block text-xs text-slate-500 dark:text-slate-400 truncate">{{ $subtitulo }}</p>
            @endif
        </div>
    </div>

    <div class="flex items-center gap-2 sm:gap-3">
        {{ $acciones ?? '' }}

        {{-- Switch Modo Día / Noche (estilo Filament) --}}
        <button
            type="button"
            @click="toggleTheme()"
            class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-amber-400 hover:border-primary/40 hover:text-primary dark:hover:text-amber-300 transition-colors"
            :title="darkMode ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro'"
        >
            <span class="material-symbols-outlined text-[20px]" x-text="darkMode ? 'light_mode' : 'dark_mode'">dark_mode</span>
        </button>
    </div>
</header>
