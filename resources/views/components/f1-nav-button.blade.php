@props(['active' => false])

<a {{ $attributes->merge([
    'class' => $active
        ? 'inline-flex items-center px-4 py-2 border-b-2 border-f1-red-400 text-f1-red-100 bg-f1-red-900/20 font-bold rounded-t-lg shadow-neon-glow font-teko text-sm tracking-wider uppercase hover:bg-f1-red-800/30 focus:outline-none focus:border-f1-red-500 transition-all duration-300'
        : 'inline-flex items-center px-4 py-2 border-b-2 border-transparent text-gray-200 hover:text-f1-red-300 hover:border-f1-red-400 hover:bg-f1-panel/50 font-bold rounded-t-lg font-teko text-sm tracking-wider uppercase focus:outline-none focus:border-f1-red-400 transition-all duration-300 shadow-lg hover:shadow-neon-glow'
]) }}>
    {{ $slot }}
</a>