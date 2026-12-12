import { defineConfig } from 'vite';

// Output paths must match what includes/try-enqueue.php enqueues:
// dist/scripts/app.js and dist/styles/app.css
export default defineConfig({
  build: {
    outDir: 'dist',
    // Filenames are fixed, so builds overwrite in place; files here carry a deny-delete ACL
    emptyOutDir: false,
    cssCodeSplit: false, // emit one CSS file instead of injecting it into the iife bundle
    rollupOptions: {
      input: { app: 'scripts/app.js' }, // imports src/app.less
      output: {
        format: 'iife', // WordPress loads it as a classic script, not type=module
        entryFileNames: 'scripts/[name].js',
        assetFileNames: 'styles/app.[ext]',
      },
    },
  },
  css: {
    preprocessorOptions: {
      // Bootstrap 3 LESS relies on pre-Less-4 division semantics
      less: { math: 'always' },
    },
  },
});
