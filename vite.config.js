import { defineConfig } from 'vite'

export default defineConfig({
    root: '.', // корень проекта
    server: {
        host: 'localhost',
        strictPort: true,
        cors: true,
        port: 5174,
        hmr: {
            host: 'localhost',

        },
    },
    build: {
        manifest: true,
        outDir: 'public/assets',
        emptyOutDir: true,
        copyPublicDir: false, // static files are served directly from public/
        rollupOptions: {
            input: {
                app: 'src/js/app.js',
                appStyles: 'src/css/app.css',
                calculations: 'src/css/calculations.css',
            },
        },
    },
})
