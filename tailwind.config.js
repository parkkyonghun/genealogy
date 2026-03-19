import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    presets: [
        require('./vendor/filament/support/tailwind.config.preset'),
        require('./vendor/tallstackui/tallstackui/tailwind.config.js')
    ],

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        // TallStackUI
        './vendor/tallstackui/tallstackui/src/**/*.php',
        './app/View/Components/**/*.php',
        './app/Providers/AppServiceProvider.php',
        // Filament Table Builder
        './app/Filament/**/*.php',
        './resources/views/filament/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                'primary': {
                    default: '#8B6914',
                    '50': '#FFF8E7',
                    '100': '#FFEFC4',
                    '200': '#FFE09D',
                    '300': '#FFD176',
                    '400': '#FFC14F',
                    '500': '#F5B323',
                    '600': '#D4A017',
                    '700': '#B3890F',
                    '800': '#926F0A',
                    '900': '#6E5308',
                    '950': '#3D2E0A',
                },
                'secondary': {
                    default: '#A67B5B',
                    '50': '#FBF6F1',
                    '100': '#F7EDE3',
                    '200': '#EFDBC7',
                    '300': '#E7C9AB',
                    '400': '#DFB78F',
                    '500': '#D7A573',
                    '600': '#C99161',
                    '700': '#BB7D4F',
                    '800': '#A06A42',
                    '900': '#7D5334',
                    '950': '#4D3320',
                },
                'accent': {
                    default: '#D4A017',
                    '50': '#FDF8EC',
                    '100': '#FBF0D4',
                    '200': '#F7E0A8',
                    '300': '#F3D07D',
                    '400': '#EFC051',
                    '500': '#E4AF2C',
                    '600': '#D4A017',
                    '700': '#B08413',
                    '800': '#8C6910',
                    '900': '#684E0C',
                    '950': '#3B2C07',
                },
                'success': {
                    default: '#14A44D',
                    '50': '#EAFCF2',
                    '100': '#D6FAE4',
                    '200': '#ACF5C9',
                    '300': '#83F0AE',
                    '400': '#59EA93',
                    '500': '#1CE26B',
                    '600': '#118C42',
                    '700': '#0E7537',
                    '800': '#0C5D2C',
                    '900': '#094621',
                    '950': '#14A44D',
                },
                'danger': {
                    default: '#DC4C64',
                    '50': '#FCF2F4',
                    '100': '#FAE5E9',
                    '200': '#F5CCD3',
                    '300': '#F0B2BD',
                    '400': '#EB99A6',
                    '500': '#E37285',
                    '600': '#D42A46',
                    '700': '#B0233A',
                    '800': '#8D1C2F',
                    '900': '#6A1523',
                    '950': '#DC4C64',
                },
                'warning': {
                    default: '#E4A11B',
                    '50': '#FDF8EF',
                    '100': '#FBF2DE',
                    '200': '#F7E4BE',
                    '300': '#F4D79D',
                    '400': '#F0C97D',
                    '500': '#EAB54C',
                    '600': '#C48A17',
                    '700': '#A37313',
                    '800': '#825C0F',
                    '900': '#62450B',
                    '950': '#E4A11B',
                },
                'info': {
                    default: '#54B4D3',
                    '50': '#F3FAFC',
                    '100': '#E7F4F9',
                    '200': '#CEE9F2',
                    '300': '#B6DFEC',
                    '400': '#9ED4E6',
                    '500': '#79C4DC',
                    '600': '#34A4CA',
                    '700': '#2B89A8',
                    '800': '#236D86',
                    '900': '#1A5265',
                    '950': '#54B4D3',
                },
            },

            width: {
                '100': '25rem',
                '128': '32rem',
                '192': '48rem',
            },
            minWidth: {
                '100': '25rem',
                '128': '32rem',
                '192': '48rem',
            },
            maxWidth: {
                '100': '25rem',
                '128': '32rem',
                '192': '48rem',
            },

            height: {
                '100': '25rem',
                '128': '32rem',
                '192': '48rem',
            },
            minHeight: {
                '100': '25rem',
                '128': '32rem',
                '192': '48rem',
            },
            maxHeight: {
                '100': '25rem',
                '128': '32rem',
                '192': '48rem',
            },

            fontFamily: {
                sans: ['Hanuman', ...defaultTheme.fontFamily.sans],
                koulen: ['Koulen', 'sans-serif'],
            },
        },
    },

    darkMode: 'class',

    plugins: [
        forms,
        typography,
    ],
};
