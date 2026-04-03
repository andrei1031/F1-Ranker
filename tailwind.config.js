import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                teko: ['Teko', 'sans-serif'],
                rajdhani: ['Rajdhani', 'sans-serif'],
            },
            colors: {
                'f1-dark': '#050505',
                'f1-panel': '#0a0a0a',
                'f1-red': {
                    50: '#fef2f2',
                    500: '#ef4444',
                    600: '#dc2626',
                    700: '#b91c1c',
                },
                'f1-orange': '#FF8000',
                'mclaren': '#FF8000',
                'ferrari': '#E2001A',
                'redbull': '#3671C6',
                'mercedes': '#00D2BE',
                'aston': '#2C9C70',
            },
            boxShadow: {
                'neon-glow': '0 0 20px rgba(220, 38, 38, 0.5)',
                'neon-red': '0 0 30px rgba(226, 0, 26, 0.8)',
                'f1-card': '0 10px 30px rgba(0,0,0,0.5), 0 0 20px rgba(255,255,255,0.1)',
            },
            animation: {
                'race-start': 'raceStart 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94)',
                'tire-spin': 'spin 1s linear infinite',
            },
            keyframes: {
                raceStart: {
                    '0%': { transform: 'translateY(20px) scale(0.95)', opacity: '0' },
                    '100%': { transform: 'translateY(0) scale(1)', opacity: '1' },
                },
                spin: {
                    '0%': { transform: 'rotate(0deg)' },
                    '100%': { transform: 'rotate(360deg)' },
                },
            },
        },
    },

    plugins: [forms],
};

