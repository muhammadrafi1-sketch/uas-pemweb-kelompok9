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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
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
                success: {
                    DEFAULT: 'rgb(var(--c-success) / <alpha-value>)',
                    soft: 'rgb(var(--c-success-soft) / <alpha-value>)',
                },
                gold: 'rgb(var(--c-gold) / <alpha-value>)',
                danger: {
                    DEFAULT: 'rgb(var(--c-danger) / <alpha-value>)',
                    soft: 'rgb(var(--c-danger-soft) / <alpha-value>)',
                },
            },
            boxShadow: {
                card: '0 1px 2px rgba(23, 23, 26, 0.04)',
                float: '0 18px 40px -24px rgba(23, 23, 26, 0.28)',
            },
            letterSpacing: {
                tightest: '-0.03em',
            },
        },
    },

    plugins: [forms],
};
