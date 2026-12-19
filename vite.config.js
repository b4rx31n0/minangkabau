import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/games/lengkapi-pepatah.js',
                'resources/js/games/memory-card.js',
                'resources/js/games/tebak-kato.js',
                'resources/js/games/urutkan.js',
                'resources/js/games/pasang-peta.js',
                'resources/js/games/talempong-rhythm.js',
                'resources/js/games/cerita-interaktif.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
