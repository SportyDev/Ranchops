@props(['titulo', 'valor', 'icono', 'color' => 'primary'])

@php
    $colores = [
        'primary' => 'bg-primary/10 text-primary dark:bg-primary/20',
        'emerald' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
        'amber'   => 'bg-amber-500/10 text-amber-600 dark:text-amber-400',
        'sky'     => 'bg-sky-500/10 text-sky-600 dark:text-sky-400',
    ];
    $estiloIcono = $colores[$color] ?? $colores['primary'];
@endphp

<div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm transition-all hover:shadow-md">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $titulo }}</p>
            <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $valor }}</p>
        </div>
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $estiloIcono }}">
            <span class="material-symbols-outlined text-2xl">{{ $icono }}</span>
        </div>
    </div>
</div>
