<button {{ $attributes->merge(['type' => 'submit', 'class' => 'w-full inline-flex items-center justify-center px-6 py-3.5 bg-accent border border-transparent rounded-xl font-semibold text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-accent/10 transition-all duration-200 active:scale-[0.98]']) }}>
    {{ $slot }}
</button>
