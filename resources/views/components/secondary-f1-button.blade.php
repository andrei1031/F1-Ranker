@props(['href' => '#'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center px-6 py-3 bg-f1-panel/80 hover:bg-gray-800 border border-gray-600/50 text-gray-200 hover:text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 font-rajdhani text-sm uppercase tracking-wider']) }}>
    {{ $slot }}
</a>