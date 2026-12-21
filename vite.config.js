import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/css/navbar.css',
                'resources/css/catalog.css',
                'resources/css/specimen.css',
                'resources/css/mushroomdle.css',
                'resources/js/app.js',
                'resources/js/mushroomdle.js',
            ],
            refresh: true,
        }),
    ],
});
