import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Instrument Serif"', 'Georgia', 'serif'],
            },
            colors: {
                // Warna semantik mengikuti mode terang/gelap lewat CSS variables.
                paper: 'rgb(var(--c-paper) / <alpha-value>)',
                surface: 'rgb(var(--c-surface) / <alpha-value>)',
                'surface-alt': 'rgb(var(--c-surface-alt) / <alpha-value>)',
                ink: {
                    DEFAULT: 'rgb(var(--c-ink) / <alpha-value>)',
                    soft: 'rgb(var(--c-ink-soft) / <alpha-value>)',
                    faint: 'rgb(var(--c-ink-faint) / <alpha-value>)',
                },
                line: {
                    DEFAULT: 'rgb(var(--c-line) / <alpha-value>)',
                    strong: 'rgb(var(--c-line-strong) / <alpha-value>)',
                },
                accent: {
                    DEFAULT: 'rgb(var(--c-accent) / <alpha-value>)',
                    hover: 'rgb(var(--c-accent-hover) / <alpha-value>)',
                    soft: 'rgb(var(--c-accent-soft) / <alpha-value>)',
                    contrast: 'rgb(var(--c-accent-contrast) / <alpha-value>)',
                },
                gold: 'rgb(var(--c-gold) / <alpha-value>)',
                danger: {
                    DEFAULT: 'rgb(var(--c-danger) / <alpha-value>)',
                    soft: 'rgb(var(--c-danger-soft) / <alpha-value>)',
                },
                // Pemetaan ulang palet bawaan agar sisa kelas lama tetap senada.
                indigo: {
                    50: '#F1F5F2',
                    100: '#E2ECE5',
                    200: '#C7DACE',
                    300: '#A2C0AE',
                    400: '#7BA28C',
                    500: '#59856F',
                    600: '#3C6854',
                    700: '#2F5443',
                    800: '#284437',
                    900: '#22382E',
                    950: '#111F19',
                },
                gray: {
                    50: '#F8F6F1',
                    100: '#F1EDE5',
                    200: '#E5DFD3',
                    300: '#D1C8B8',
                    400: '#A59C8C',
                    500: '#7A7265',
                    600: '#5E584E',
                    700: '#48433B',
                    800: '#312E29',
                    900: '#211F1C',
                    950: '#151412',
                },
            },
            boxShadow: {
                card: '0 1px 2px rgba(28, 24, 18, 0.04), 0 12px 32px -24px rgba(28, 24, 18, 0.25)',
                float: '0 18px 45px -22px rgba(20, 18, 14, 0.35)',
            },
        },
    },

    plugins: [forms],
};
