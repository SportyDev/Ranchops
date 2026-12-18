<button {{ $attributes->merge(['class' => 'inline-flex justify-center items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary/90 transition-colors focus:ring-2 focus:ring-primary/50 outline-none']) }}>
    {{ $slot }}
</button>