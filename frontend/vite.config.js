import { resolve } from 'path';
import fs from 'fs';
import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';
import handlebars from 'vite-plugin-handlebars';

function htmlFiles() {
  const result = {};
  const htmlDir = resolve(__dirname, 'src');
  const files = fs.readdirSync(htmlDir);

  files.forEach((file) => {
    if (file.endsWith('.html')) {
      const fileName = file.replace(/\.[^/.]+$/, '');
      result[fileName] = resolve(htmlDir, file);
    }
  });

  return result;
}

export default defineConfig({
  root: './src',
  plugins: [
    tailwindcss(),
    handlebars({
      partialDirectory: resolve(__dirname, 'src/partials'),
    }),
  ],
  build: {
    manifest: true,
    outDir: '../dist',
    emptyOutDir: true,
    assetsInlineLimit: 0,
    rollupOptions: {
      input: {
        ...htmlFiles(),
      },
      output: {
        manualChunks(id) {
          if (id.includes('node_modules')) {
            return 'vendor';
          }
        },
      },
    },
  },
});
