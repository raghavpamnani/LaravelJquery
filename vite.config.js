import { defineConfig } from 'vite';

// Builds a classic (non-module) bundle at fixed paths so the Blade layout can keep
// loading it with a plain <script src="{{ asset('js/app.js') }}"> tag, and the
// inline jQuery scripts in the views (which run right after it) can use the
// globals it sets up ($, jQuery, axios, _).
export default defineConfig(({ mode }) => ({
    base: './',
    publicDir: false,
    resolve: {
        // Sass/CSS imports written webpack-style, e.g. url("~bootstrap-sass/...").
        alias: [{ find: /^~(.+)$/, replacement: '$1' }],
    },
    css: {
        preprocessorOptions: {
            scss: {
                loadPaths: ['node_modules'],
                quietDeps: true,
                silenceDeprecations: ['import', 'global-builtin', 'color-functions', 'slash-div'],
            },
        },
    },
    build: {
        outDir: 'public',
        emptyOutDir: false,
        cssCodeSplit: false,
        minify: mode === 'production',
        sourcemap: mode !== 'production',
        rollupOptions: {
            input: 'resources/js/app.js',
            output: {
                format: 'iife',
                entryFileNames: 'js/app.js',
                assetFileNames: (asset) => {
                    const name = asset.names?.[0] ?? asset.name ?? '';
                    if (name.endsWith('.css')) return 'css/app.css';
                    if (/\.(woff2?|eot|ttf|otf)$/.test(name) || name.includes('glyphicons')) return 'fonts/[name][extname]';
                    return 'images/[name][extname]';
                },
            },
        },
    },
}));
