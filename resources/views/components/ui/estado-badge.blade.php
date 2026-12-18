@props(['estado'])

@php
    $estilos = match (strtolower($estado)) {
        'en ordeña', 'lactante' => 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 ring-emerald-500/30',
        'gestante'              => 'bg-violet-500/15 text-violet-700 dark:text-violet-400 ring-violet-500/30',
        'seca'                  => 'bg-amber-500/15 text-amber-700 dark:text-amber-400 ring-amber-500/30',
        'becerro/a', 'becerro'  => 'bg-sky-500/15 text-sky-700 dark:text-sky-400 ring-sky-500/30',
        'toro'                  => 'bg-rose-500/15 text-rose-700 dark:text-rose-400 ring-rose-500/30',
        default                 => 'bg-slate-500/15 text-slate-700 dark:text-slate-300 ring-slate-500/30',
    };
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $estilos }}">
    {{ $estado }}
</span>
