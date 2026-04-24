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
            },
            colors: {
                // Ajout de tes couleurs Malachite/Or
                malachite: {
                    DEFAULT: '#0a5242', 
                    dark: '#062e24',
                },
                gold: {
                    DEFAULT: '#d4af37',
                    light: '#fde68a',
                }
            },
        },
    },

    plugins: [forms],
};