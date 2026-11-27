import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/**/*.php',
        './config/shelter.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                navy: {
                    50: '#eef2f7',
                    100: '#dce3ec',
                    200: '#b8c6d8',
                    300: '#8ea3bd',
                    400: '#62799a',
                    500: '#46607f',
                    600: '#344b67',
                    700: '#2a3e57',
                    800: '#21334b',
                    900: '#182b44',
                    950: '#0f1d30',
                },
                brick: {
                    50: '#fbf2f2',
                    100: '#f6e1e1',
                    200: '#ecc1c1',
                    300: '#de9797',
                    400: '#cd6d6d',
                    500: '#bc4e4e',
                    600: '#a33f3f',
                    700: '#873434',
                    800: '#6f2d2d',
                    900: '#5c2929',
                },
                gold: {
                    50: '#fcf8ef',
                    100: '#f8eed7',
                    200: '#f0dcae',
                    300: '#e7c784',
                    400: '#d9ae5a',
                    500: '#cf9a3f',
                    600: '#b57e32',
                    700: '#94622b',
                    800: '#794f29',
                    900: '#644225',
                },
                sage: {
                    50: '#f0f7f4',
                    100: '#dbede6',
                    200: '#b9dacd',
                    300: '#8ec0ae',
                    400: '#62a18c',
                    500: '#458773',
                    600: '#356b5b',
                    700: '#2c574b',
                    800: '#26463d',
                    900: '#213b34',
                },
                cream: {
                    50: '#fbfaf7',
                    100: '#f6f3ee',
                    200: '#ece6db',
                    300: '#ddd4c4',
                },
            },
            boxShadow: {
                soft: '0 1px 2px rgba(24, 43, 68, 0.04), 0 8px 24px -12px rgba(24, 43, 68, 0.12)',
                lift: '0 2px 4px rgba(24, 43, 68, 0.05), 0 20px 40px -16px rgba(24, 43, 68, 0.25)',
            },
        },
    },

    plugins: [forms],
};
