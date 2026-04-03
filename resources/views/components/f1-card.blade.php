<div {{ $attributes }}>
    <div class="f1-card-inner">
        {{ $slot }}
    </div>
</div>

<style>
    .f1-card {
        @apply relative bg-gradient-to-br from-f1-panel/95 to-f1-dark/95 border border-white/5 rounded-3xl p-6 md:p-8 overflow-hidden transform -skew-x-3 hover:-translate-y-2 transition-all duration-500 shadow-2xl hover:shadow-f1-card backdrop-blur-xl before:absolute before:inset-0 before:bg-gradient-to-b before:from-transparent before:to-white/5 before:opacity-0 hover:before:opacity-100;
    }

    .f1-card-inner {
        @apply transform skew-x-3 relative z-10;
    }
</style>