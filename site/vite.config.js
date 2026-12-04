import jigsaw from '@tighten/jigsaw-vite-plugin';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        jigsaw({
            input: ['source/_assets/css/main.css', 'source/_assets/js/menu.js'],
            refresh: true,
        }),
    ],
    server: {
        // Allow the page to load the dev server from Valet domains (e.g. http://hamoda-dev.test).
        cors: { origin: /^https?:\/\/(?:(?:[^:]+\.)?localhost|127\.0\.0\.1|\[::1\]|[^:/]+\.test)(?::\d+)?$/ },
    },
});
