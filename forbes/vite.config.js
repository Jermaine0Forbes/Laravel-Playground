import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/style/style.scss',
                'resources/sass/admin.scss',
                'resources/js/app.js',
                'resources/typescript/admin.ts'
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),

        tailwindcss(),
    ],
    build: {
        rollupOptions: {
            output: {
                assetFileNames: (assetInfo) => {
                    // Check if the compiled asset is a CSS file
                    if (assetInfo.names?.[0]?.endsWith('.css') || assetInfo.name?.endsWith('.css')) {
                        return 'css/[name][extname]';
                    } else if (assetInfo.names?.[0]?.endsWith('.js') || assetInfo.name?.endsWith('.js')) {
                        return 'js/[name][extname]';
                    }
                    // Keep other assets (images, fonts) in the default folder
                    return 'assets/[name][extname]';
                },
            },
        },
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
