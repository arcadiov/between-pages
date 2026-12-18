import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                cream: '#F8F5EF',
                beige: '#E8DFD1',
                mocha: '#8B7355',
                sage: '#829B87',
                rose: '#B77D8B',
                espresso: '#3E352D',
                muted: '#746A60',
                border: '#E5DDD2',
            },

            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['Playfair Display', 'Georgia', 'serif'],
            },

            boxShadow: {
                soft: '0 4px 20px rgba(62, 53, 45, 0.06)',
                card: '0 8px 24px rgba(62, 53, 45, 0.08)',
            },

            borderRadius: {
                card: '1rem',
            },
        },
    },

    plugins: [forms],
};