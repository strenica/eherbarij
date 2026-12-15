import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css'],
            refresh: true,
            fonts: [
                bunny('Newsreader', {
                    weights: [400, 500],
                    styles: ['normal', 'italic'],
                    subsets: ['latin', 'latin-ext'],
                }),
                bunny('Karla', {
                    weights: [400, 500, 600],
                    styles: ['normal'],
                    subsets: ['latin', 'latin-ext'],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
