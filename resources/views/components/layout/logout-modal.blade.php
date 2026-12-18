<div
    x-show="modalLogout"
    x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
    style="display: none;"
    role="dialog"
    aria-modal="true"
>
    <div @click="modalLogout = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    <div class="relative z-10 w-full max-w-sm overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xl">
        <div class="p-6 text-center">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-100 dark:bg-red-500/15 text-red-600 dark:text-red-400">
                <span class="material-symbols-outlined text-2xl">logout</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">¿Cerrar sesión?</h3>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Tendrás que volver a ingresar tus credenciales para entrar a RanchOps.
            </p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-6 py-4">
            <button
                type="button"
                @click="modalLogout = false"
                class="w-full sm:w-auto rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
            >
                Cancelar
            </button>

            <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                @csrf
                <button
                    type="submit"
                    class="w-full rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition-colors"
                >
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>
</div>
