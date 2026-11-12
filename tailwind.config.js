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
                sans: ['Plus Jakarta Sans', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'lms-bg': '#F4F6F5',
                'lms-surface': '#FFFFFF',
                'lms-border': '#DDE5E1',
                'lms-text': '#14231F',
                'lms-muted': '#52625C',
                'lms-accent': '#0F6B5E',
                'lms-accent-hover': '#0B5A4F',
                'lms-accent-soft': '#DDF1EC',
                'lms-accent-ink': '#0B5D51',
                'lms-warning-soft': '#FFE3B0',
                'lms-warning-ink': '#6B3A00',
                'lms-danger-soft': '#FFD9D2',
                'lms-danger-ink': '#7A1F10',
                'lms-warning-bar': '#B45309',
                'lms-neutral-soft': '#E8EFEC',
                'lms-advice-bg': '#FFF8EA',
                'lms-advice-border': '#F0C98A',
            },
            borderRadius: {
                card: '16px',
                control: '10px',
                chip: '999px',
            },
        },
    },

    plugins: [forms],
};
