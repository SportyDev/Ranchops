<div
    x-data="{
        abierto: {{ $errors->any() ? 'true' : 'false' }},
        modo: 'crear',
        enviando: false,
        verPassword: false,
        form: {
            id: null,
            name: @js(old('name', '')),
            email: @js(old('email', '')),
            role: @js(old('role', 'vaquero')),
            password: ''
        },
        get actionUrl() {
            return this.modo === 'editar' ? `/configuracion/${this.form.id}` : '{{ route('configuracion.store') }}';
        },
        abrir(detalle) {
            this.enviando = false;
            this.verPassword = false;
            this.modo = detalle.modo;
            if (detalle.modo === 'editar' && detalle.usuario) {
                this.form = { ...detalle.usuario, password: '' };
            } else {
                this.form = { id: null, name: '', email: '', role: 'vaquero', password: '' };
            }
            this.abierto = true;
        }
    }"
    @abrir-modal-usuario.window="abrir($event.detail)"
    @keydown.escape.window="if (!enviando) abierto = false"
    x-show="abierto"
    x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
    style="display: none;"
>
    <div @click="if (!enviando) abierto = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 px-6 py-4">
            <div class="flex items-center gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-[22px]" x-text="modo === 'editar' ? 'manage_accounts' : 'person_add'"></span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white" x-text="modo === 'editar' ? 'Editar Usuario' : 'Nuevo Usuario'"></h3>
            </div>
            <button type="button" @click="if (!enviando) abierto = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form
            method="POST"
            :action="actionUrl"
            @submit="if (enviando) { $event.preventDefault(); return; } enviando = true;"
            class="p-6 space-y-4 max-h-[82vh] overflow-y-auto"
        >
            @csrf
            <template x-if="modo === 'editar'">
                <input type="hidden" name="_method" value="PUT">
            </template>

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-950/40 p-3 text-xs text-red-700 dark:text-red-300">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Nombre Completo *</label>
                <input type="text" name="name" x-model="form.name" required placeholder="Ej. Dr. Carlos Torres"
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Correo Electrónico *</label>
                <input type="email" name="email" x-model="form.email" required placeholder="usuario@ranchops.com"
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Rol de Acceso *</label>
                <select name="role" x-model="form.role" required
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                    <option value="vaquero">Vaquero (Producción e inventario básico)</option>
                    <option value="veterinario">Veterinario (Salud, reproducción y reportes)</option>
                    <option value="admin">Administrador (Acceso total y finanzas)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5"
                    x-text="modo === 'editar' ? 'Nueva Contraseña (opcional)' : 'Contraseña *'"></label>
                <div class="relative">
                    <input
                        :type="verPassword ? 'text' : 'password'"
                        name="password"
                        x-model="form.password"
                        :required="modo === 'crear'"
                        minlength="8"
                        placeholder="Mínimo 8 caracteres"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 pr-10 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary"
                    >
                    <button type="button" @click="verPassword = !verPassword" tabindex="-1"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <span class="material-symbols-outlined text-[20px]" x-text="verPassword ? 'visibility_off' : 'visibility'"></span>
                    </button>
                </div>
                <p x-show="modo === 'editar'" class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                    Déjalo vacío si no deseas cambiar la contraseña actual.
                </p>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-slate-800 pt-5">
                <button type="button" @click="abierto = false" :disabled="enviando"
                    class="inline-flex min-w-[115px] items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 px-6 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-50 whitespace-nowrap transition-colors">
                    Cancelar
                </button>
                <button type="submit" :disabled="enviando"
                    class="inline-flex min-w-[115px] items-center justify-center gap-2 rounded-xl bg-primary px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-95 disabled:opacity-60 disabled:cursor-wait whitespace-nowrap transition-all">
                    <span x-show="enviando" class="material-symbols-outlined animate-spin text-[18px]">sync</span>
                    <span x-text="enviando ? 'Guardando...' : (modo === 'editar' ? 'Actualizar' : 'Guardar')"></span>
                </button>
            </div>
        </form>
    </div>
</div>
