import { defineConfig } from 'vite';
import { resolve } from 'node:path';
import tailwindcss from '@tailwindcss/vite';

/**
 * BellBee Vite configuration.
 *
 * Builds the theme's frontend assets (CSS/JS) into `public/build`,
 * where they are enqueued by the PHP asset manager
 * (see `app/Assets`). No PHP/WordPress plugin is required — the
 * theme reads Vite's `manifest.json` directly at runtime.
 *
 * Tailwind v4 ships its own Vite plugin, which replaces the
 * PostCSS + `tailwind.config.js` pipeline used by v3. Design tokens
 * and plugin registration now live in `resources/css/app.css` itself
 * (see the `@theme`/`@plugin` at-rules there).
 */
export default defineConfig(({ mode }) => ({
    root: resolve(__dirname),
    base: '/wp-content/themes/bellbee/public/build/',
    publicDir: false,
    plugins: [tailwindcss()],

    build: {
        manifest: true,
        outDir: 'public/build',
        emptyOutDir: true,
        sourcemap: mode !== 'production',
        rollupOptions: {
            input: {
                app: resolve(__dirname, 'resources/js/app.js'),
                style: resolve(__dirname, 'resources/css/app.css'),
            },
        },
    },

    server: {
        origin: 'http://localhost:5173',
        cors: true,
        strictPort: true,
        port: 5173,
    },
}));
