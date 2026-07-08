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
                olive: {
                    50: '#f7f8ed',
                    100: '#eef1d0',
                    200: '#d7de9b',
                    300: '#c0ca6b',
                    400: '#9aa64a',
                    500: '#8a9a3a',
                    600: '#708238',
                    700: '#556b2f',
                    800: '#3f5227',
                    900: '#2f3d20',
                },
            },
        },
    },

    plugins: [forms],
};
