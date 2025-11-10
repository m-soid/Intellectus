import defaultTheme from 'tailwindcss/defaultTheme'
import forms from '@tailwindcss/forms'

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
                primary: '#1A3D64',   // Warna utama (navbar, tombol utama, heading)
                secondary: '#1D546C', // Warna sekunder (hover, border, aksen)
                dark: '#0C2B4E',      // Background utama (tema gelap)
                light: '#F4F4F4',     // Teks utama atau background terang
            },
        },
    },

    plugins: [forms],
}
