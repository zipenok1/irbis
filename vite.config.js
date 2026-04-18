import { defineConfig } from 'vite';

export default defineConfig({
  base: '/clients/irbis/',
  build: {
    rollupOptions: {
        outDir: 'irbis',
        input: {
            main: './index.html' 
        }
    }}
})