import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50: '#ECFDF5',
                    100: '#D1FAE5',
                    200: '#A7F3D0',
                    300: '#6EE7B7',
                    400: '#2DD4BF',
                    500: '#14B8A6',
                    600: '#0D9488',
                    700: '#0F766E',
                    800: '#115E59',
                    900: '#0B3B3C',
                    950: '#062627',
                },
                coastal: {
                    50: '#ECFEFF',
                    100: '#CFFAFE',
                    400: '#22D3EE',
                    500: '#06B6D4',
                    600: '#0891B2',
                    700: '#0E7490',
                },
                accent: {
                    50: '#FFFBEB',
                    100: '#FEF3C7',
                    200: '#FDE68A',
                    400: '#FBBF24',
                    500: '#F59E0B',
                    600: '#EA580C',
                    700: '#C2410C',
                },
                sand: {
                    50: '#FCFBF8',
                    100: '#F7F5EE',
                    200: '#EFECE1',
                },
            },
            boxShadow: {
                card: '0 2px 12px -2px rgba(11, 59, 60, 0.06), 0 1px 3px -1px rgba(15, 23, 42, 0.04)',
                'card-hover': '0 20px 35px -10px rgba(15, 118, 110, 0.16), 0 8px 16px -8px rgba(8, 145, 178, 0.12)',
                'glow-brand': '0 10px 28px -6px rgba(15, 118, 110, 0.38)',
                'glow-accent': '0 10px 28px -6px rgba(234, 88, 12, 0.38)',
            },
            keyframes: {
                'gradient-x': {
                    '0%, 100%': { 'background-position': '0% 50%' },
                    '50%': { 'background-position': '100% 50%' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0px) translateX(0px)' },
                    '50%': { transform: 'translateY(-14px) translateX(6px)' },
                },
                'float-delayed': {
                    '0%, 100%': { transform: 'translateY(0px) translateX(0px)' },
                    '50%': { transform: 'translateY(12px) translateX(-8px)' },
                },
                'pulse-soft': {
                    '0%, 100%': { opacity: '0.45', transform: 'scale(1)' },
                    '50%': { opacity: '0.75', transform: 'scale(1.06)' },
                },
                shimmer: {
                    '0%': { transform: 'translateX(-120%) skewX(-18deg)' },
                    '100%': { transform: 'translateX(220%) skewX(-18deg)' },
                },
            },
            animation: {
                'gradient-x': 'gradient-x 8s ease infinite',
                float: 'float 7s ease-in-out infinite',
                'float-delayed': 'float-delayed 9s ease-in-out infinite',
                'pulse-soft': 'pulse-soft 6s ease-in-out infinite',
                shimmer: 'shimmer 1.1s ease-in-out',
            },
        },
    },
    plugins: [forms, typography],
};
