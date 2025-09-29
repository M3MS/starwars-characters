import { defineConfig } from 'vite';

export default defineConfig({
    build: {
        outDir: 'dist', // Output directory for built assets
        rollupOptions: {
            input: {
                main: 'src/main.js', // Your main JavaScript entry point
                style: 'src/main.scss', // Your main CSS entry point
                // Add other entry points as needed
            },
            output: {
                entryFileNames: '[name].js',
                assetFileNames: '[name].[ext]',
            },
        },
    },
});