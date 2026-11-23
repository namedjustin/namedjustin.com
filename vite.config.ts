import { resolve } from 'path';
import { defineConfig } from 'vite';

export default defineConfig({
    root: 'public_html',
    resolve: {
        alias: {
            '/src': resolve(import.meta.dirname, 'src')
        }
    },
    build: {
        manifest: true,
        rollupOptions: {
            input: {
                main: resolve(import.meta.dirname, 'src/main.ts'),
                //admin: resolve(import.meta.dirname, 'src/admin.ts'),
                //games: resolve(import.meta.dirname, 'src/games.ts')
            }
        }
    }
});
