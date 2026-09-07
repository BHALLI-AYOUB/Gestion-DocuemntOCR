import { defineConfig } from '@playwright/test';

export default defineConfig({
    testDir: './tests/browser',
    timeout: 60000,
    workers: 1,
    use: {
        baseURL: 'http://127.0.0.1:8000', headless: true, trace: 'retain-on-failure',
        launchOptions: process.env.BROWSER_PATH ? { executablePath: process.env.BROWSER_PATH } : {},
    },
    reporter: 'list',
});
