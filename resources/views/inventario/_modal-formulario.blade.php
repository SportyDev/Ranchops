<div
    x-data="{
        abierto: {{ $errors->any() ? 'true' : 'false' }},
        modo: 'crear',
        enviando: false,
        previewUrl: null,
        form: {
            id: null,
            arete: @js(old('arete', '')),
            nombre: @js(old('nombre', '')),
            raza: @js(old('raza', '')),
            sexo: @js(old('sexo', 'hembra')),
            fecha_nacimiento: @js(old('fecha_nacimiento', '')),
            estado: @js(old('estado', 'En Ordeña'))
        },
        get actionUrl() {
            return this.modo === 'editar' ? `/inventario/${this.form.id}` : '{{ route('inventario.store') }}';
        },
        abrir(detalle) {
            this.enviando = false;
            this.modo = detalle.modo;
            if (detalle.modo === 'editar' && detalle.animal) {
                this.form = { ...detalle.animal };
                this.previewUrl = detalle.animal.foto_url;
            } else {
                this.form = { id: null, arete: '', nombre: '', raza: '', sexo: 'hembra', fecha_nacimiento: '', estado: 'En Ordeña' };
                this.previewUrl = null;
            }
            if (this.$refs.inputFoto) this.$refs.inputFoto.value = '';
            this.abierto = true;
        },
        seleccionarFoto(e) {
            const archivo = e.target.files[0];
            if (archivo) this.previewUrl = URL.createObjectURL(archivo);
        }
    }"
    @abrir-modal-animal.window="abrir($event.detail)"
    @keydown.escape.window="if (!enviando) abierto = false"
    x-show="abierto"
    x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center p-6 sm:p-10"
    style="display: none;"
>
    <div @click="if (!enviando) abierto = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    <div class="relative z-10 w-full max-w-2xl overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xl">
        {{-- Cabecera --}}
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 px-6 py-4">
            <div class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-[20px]" x-text="modo === 'editar' ? 'edit' : 'add_circle'"></span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white" x-text="modo === 'editar' ? 'Editar Animal' : 'Registrar Nuevo Animal'"></h3>
            </div>
            <button type="button" @click="if (!enviando) abierto = false" class="rounded-lg p-1 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        {{-- Formulario --}}
        <form
            method="POST"
            :action="actionUrl"
            enctype="multipart/form-data"
            @submit="if (enviando) { $event.preventDefault(); return; } enviando = true;"
            class="p-6 space-y-5 max-h-[80vh] overflow-y-auto"
        >
            @csrf
            <template x-if="modo === 'editar'">
                <input type="hidden" name="_method" value="PUT">
            </template>

            {{-- Errores de validación --}}
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-950/40 p-3 text-xs text-red-700 dark:text-red-300">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Foto con vista previa --}}
            <div class="flex items-center gap-4 rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/40 p-4">
                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-slate-200 dark:bg-slate-800 flex items-center justify-center">
                    <template x-if="previewUrl">
                        <img :src="previewUrl" class="h-full w-full object-cover" alt="Vista previa">
                    </template>
                    <template x-if="!previewUrl">
                        <span class="material-symbols-outlined text-2xl text-slate-400">photo_camera</span>
                    </template>
                </div>
                <div class="flex-1 min-w-0">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1">Foto del animal (opcional)</label>
                    <input
                        x-ref="inputFoto"
                        type="file"
                        name="foto"
                        accept="image/*"
                        @change="seleccionarFoto($event)"
                        class="block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-primary/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary hover:file:bg-primary/20"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">ID Arete (Oficial) *</label>
                    <input type="text" name="arete" x-model="form.arete" required placeholder="Ej. SF-2026-001"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Nombre o Alias</label>
                    <input type="text" name="nombre" x-model="form.nombre" placeholder="Ej. Canela"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Raza *</label>
                    <select name="raza" x-model="form.raza" required
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                        <option value="">Selecciona una raza...</option>
                        @foreach ($razasDisponibles as $rz)
                            <option value="{{ $rz }}">{{ $rz }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Estado *</label>
                    <select name="estado" x-model="form.estado" required
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                        @foreach ($estadosDisponibles as $est)
                            <option value="{{ $est }}">{{ $est }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Sexo *</label>
                    <div class="flex gap-4 pt-2">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="radio" name="sexo" value="hembra" x-model="form.sexo" class="text-primary focus:ring-primary">
                            Hembra
                        </label>
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="radio" name="sexo" value="macho" x-model="form.sexo" class="text-primary focus:ring-primary">
                            Macho
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Fecha de Nacimiento</label>
                    <input type="date" name="fecha_nacimiento" x-model="form.fecha_nacimiento"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>
            </div>

            {{-- Botones --}}
            <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-slate-800 pt-4">
                <button
                    type="button"
                    @click="abierto = false"
                    :disabled="enviando"
                    class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-50 px-5 py-2.5 whitespace-nowrap"
                >
                    Cancelar
                </button>
                <button
                    type="submit"
                    :disabled="enviando"
                    class="inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-2 text-sm font-semibold text-white shadow-sm hover:opacity-95 disabled:opacity-60 disabled:cursor-wait transition-all px-5 py-2.5 whitespace-nowrap"
                >
                    <span x-show="enviando" class="material-symbols-outlined animate-spin text-[18px]">sync</span>
                    <span x-text="enviando ? 'Guardando...' : (modo === 'editar' ? 'Actualizar' : 'Guardar Registro')"></span>
                </button>
            </div>
        </form>
    </div>
</div>
