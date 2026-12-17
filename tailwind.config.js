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
            colors: {
                canvas: '#110D0A',
                surface: '#1A1411',
                'surface-soft': '#15100D',
                phosphor: '#FFFFFF',
                'emerald-accent': '#E5E5E5',
                ember: '#E04F1F',
                'ember-soft': '#F47A38',
                ink: '#FFFFFF',
                'ink-muted': '#B5B0AC',
                line: '#FFFFFF',
            },
            fontFamily: {
                display: ['Inter', ...defaultTheme.fontFamily.sans],
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                ui: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
            borderRadius: {
                card: '8px',
                control: '5px',
            },
            maxWidth: {
                portfolio: '76rem',
            },
        },
    },

    plugins: [forms],
};
