<button {{ $attributes }}>
    {{ $slot }}
</button>

<style>
    button {
        @apply relative inline-flex items-center px-6 py-3 border-0 font-bold text-lg rounded-2xl uppercase tracking-wider transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 hover:scale-[1.02] overflow-hidden bg-gradient-to-r from-f1-red-600 to-f1-red-700 hover:from-f1-red-500 hover:to-f1-red-600 text-white before:absolute before:inset-0 before:bg-gradient-to-r before:from-transparent before:to-white/20 before:transition-all before:hover:scale-x-full before:origin-left;
    }

    button:hover {
        box-shadow: 0 15px 35px rgba(220, 38, 38, 0.4);
    }
</style>