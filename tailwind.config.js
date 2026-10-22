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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['DM Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                ifg: {
                    50: '#f0faf4',
                    100: '#d9f2e3',
                    200: '#b3e6c9',
                    300: '#7dd3a9',
                    400: '#47ba84',
                    500: '#27a066',
                    600: '#1a7f50',
                    700: '#176643',
                    800: '#155237',
                    950: '#092318',
                },
                sidebar: {
                    DEFAULT: '#0f2e1e',
                    hover: '#1a4530',
                    active: '#1e5238',
                    text: '#a3c9b4',
                },
            },
            spacing: {
                4.5: '1.125rem',
                18: '4.5rem',
            },
        },
    },

    plugins: [forms],
};
