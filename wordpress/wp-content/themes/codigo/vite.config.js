// Based on the Sage 11 config, adapted for codigo: Tailwind 3 (through PostCSS), Sass, Vue
// and codigo's folder names. Entries, aliases and Vue settings come from the old bud.config.js.
import path from 'node:path';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';

const themeName = path.basename(process.cwd());
const env = {
  appUrl:   process.env.APP_URL   || 'http://example.test',
  appHost:  process.env.APP_HOST  || 'example.test',
  appPort:  Number(process.env.APP_PORT  || 8080),
  nodePort: Number(process.env.NODE_PORT || 5173),
  base:     process.env.VITE_PATH || `/wp-content/themes/${themeName}/public/build/`,
};
process.env.APP_URL = env.appUrl;

export default defineConfig({
  base: env.base,
  server: {
    host: '0.0.0.0', port: env.nodePort, strictPort: true, origin: env.appUrl,
    hmr: { protocol: 'wss', host: env.appHost, clientPort: env.appPort },
  },
  plugins: [
    laravel({
      input: [
        'resources/styles/app.scss',
        'resources/scripts/app.js',
        'resources/styles/editor.scss',
        'resources/scripts/editor.js',
      ],
      refresh: true,
      assets: ['resources/images/**', 'resources/fonts/**'],
    }),
    vue(),
    // `import $ from 'jquery'` uses WordPress's jQuery. setup.php must enqueue 'jquery'.
    wordpressPlugin({
      externalMappings: { jquery: { global: ['jQuery'], handle: 'jquery' } },
    }),
    // Builds public/build/assets/theme.json from theme.json + tailwind.config.cjs
    wordpressThemeJson({
      tailwindConfig: './tailwind.config.cjs',
      disableTailwindBorderRadius: true,
    }),
  ],
  // Same Vue flags as app.define() in bud.config.js
  define: {
    __VUE_OPTIONS_API__: true,
    __VUE_PROD_DEVTOOLS__: false,
    __VUE_PROD_HYDRATION_MISMATCH_DETAILS__: false,
  },
  resolve: {
    alias: [
      // Replaces app.vue.setRuntimeOnly(false): the full build, which compiles
      // templates written in Blade/HTML. Without it, mounted content disappears.
      { find: /^vue$/, replacement: 'vue/dist/vue.esm-bundler.js' },
      { find: '@scripts', replacement: '/resources/scripts' },
      { find: '@styles',  replacement: '/resources/styles' },
      { find: '@fonts',   replacement: '/resources/fonts' },
      { find: '@images',  replacement: '/resources/images' },
    ],
  },
});
