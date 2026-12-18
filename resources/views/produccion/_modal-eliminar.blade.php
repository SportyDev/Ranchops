<div
    x-data="{ abierto: false, id: null, arete: '', litros: '', enviando: false }"
    @abrir-modal-eliminar-produccion.window="id = $event.detail.id; arete = $event.detail.arete; litros = $event.detail.litros; enviando = false; abierto = true;"
    @keydown.escape.window="if (!enviando) abierto = false"
    x-show="abierto"
    x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
    style="display: none;"
>
    <div @click="if (!enviando) abierto = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    <div class="relative z-10 w-full max-w-sm overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xl">
        <div class="p-6 text-center">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-100 dark:bg-red-500/15 text-red-600 dark:text-red-400">
                <span class="material-symbols-outlined text-2xl">warning</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">¿Eliminar registro?</h3>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Se eliminará la ordeña de <strong class="text-slate-800 dark:text-white" x-text="litros + ' L'"></strong> del animal <strong class="text-slate-800 dark:text-white" x-text="arete"></strong>.
            </p>
        </div>

        <form
            method="POST"
            :action="`/produccion/${id}`"
            @submit="if (enviando) { $event.preventDefault(); return; } enviando = true;"
            class="flex justify-end gap-2 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-6 py-4"
        >
            @csrf
            @method('DELETE')
            <button type="button" @click="abierto = false" :disabled="enviando"
                class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 disabled:opacity-50">
                Cancelar
            </button>
            <button type="submit" :disabled="enviando"
                class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 disabled:opacity-60 disabled:cursor-wait">
                <span x-show="enviando" class="material-symbols-outlined animate-spin text-[18px]">sync</span>
                <span x-text="enviando ? 'Eliminando...' : 'Sí, eliminar'"></span>
            </button>
        </form>
    </div>
</div>
