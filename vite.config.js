import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/admin.css',
                'resources/js/admin.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks(id) {
                    if (
                        id.includes('node_modules/three/src/renderers/shaders/ShaderChunk/') ||
                        id.includes('node_modules/three/src/constants.js')
                    ) {
                        return 'three-glsl';
                    }
                    if (id.includes('node_modules/three/')) {
                        return 'three-engine';
                    }
                    if (id.includes('node_modules/gsap/')) {
                        return 'gsap-vendor';
                    }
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
