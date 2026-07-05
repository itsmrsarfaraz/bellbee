/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './templates/**/*.php',
        './template-parts/**/*.php',
        './patterns/**/*.php',
        './app/**/*.php',
        './resources/js/**/*.js',
        './*.php',
    ],
    darkMode: 'class',
    theme: {
        extend: {},
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
};
