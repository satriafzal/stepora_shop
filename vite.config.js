import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import zlib from 'node:zlib';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

/**
 * Serves pre-bundled Vite deps directly with stripped inline sourcemap references
 * and gzip compression to avoid multi-second dev reload stalls on large deps.
 */
function fastDevDeps() {
    const cache = new Map();

    return {
        name: 'fast-dev-deps',
        configureServer(server) {
            server.middlewares.use((req, res, next) => {
                if (req.method !== 'GET' || !req.url) {
                    return next();
                }

                const urlPath = req.url.split('?')[0];
                const match = urlPath.match(/^\/node_modules\/\.vite\/deps\/([A-Za-z0-9_.-]+\.js)$/);
                if (!match) {
                    return next();
                }

                const filePath = path.resolve(__dirname, 'node_modules/.vite/deps', match[1]);
                if (!fs.existsSync(filePath)) {
                    return next();
                }

                let entry = cache.get(req.url);
                if (!entry) {
                    const raw = fs.readFileSync(filePath, 'utf8');
                    const stripped = raw.replace(/\r?\n\/\/# sourceMappingURL=.*$/m, '');
                    const plain = Buffer.from(stripped, 'utf8');
                    const gzip = zlib.gzipSync(plain);
                    entry = { plain, gzip };
                    cache.set(req.url, entry);
                }

                const acceptEncoding = String(req.headers['accept-encoding'] || '');
                const useGzip = acceptEncoding.includes('gzip');

                res.statusCode = 200;
                res.setHeader('Access-Control-Allow-Origin', '*');
                res.setHeader('Vary', 'Accept-Encoding');
                res.setHeader('Content-Type', 'text/javascript; charset=utf-8');
                res.setHeader('Cache-Control', 'public, max-age=31536000, immutable');
                if (useGzip) {
                    res.setHeader('Content-Encoding', 'gzip');
                    res.end(entry.gzip);
                } else {
                    res.end(entry.plain);
                }
            });
        },
    };
}

export default defineConfig({
    plugins: [
        fastDevDeps(),
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        tailwindcss(),
    ],
    resolve: {
        alias: [
            { find: /^lucide-vue-next$/, replacement: path.resolve(__dirname, 'resources/js/icons.js') },
            { find: 'vue', replacement: 'vue/dist/vue.esm-bundler.js' },
            { find: '@', replacement: path.resolve(__dirname, 'resources/js') },
        ],
    },
    optimizeDeps: {
        exclude: ['lucide-vue-next'],
        include: [
            'vue',
            'vue-router',
            'pinia',
            'axios',
            'gsap',
            'gsap/ScrollTrigger',
            'lenis',
            'motion-v',
        ],
        rolldownOptions: {
            output: {
                sourcemap: false,
            },
        },
    },
    server: {
        host: '127.0.0.1',
        port: 5173,
        cors: true,
        watch: {
            ignored: [
                '**/vendor/**',
                '**/storage/**',
                '**/database/**',
                '**/public/build/**',
                '**/.git/**',
            ],
        },
    },
});
