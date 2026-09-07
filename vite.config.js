import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/absence.js',
                'resources/js/absenceDec.js',
                'resources/js/demande.js',
                'resources/js/department.js',
                'resources/js/employee.js',
                'resources/js/login.js',
                'resources/js/profile.js',
                'resources/js/showDepart.js',
            ],
            refresh: true,
        }),
    ],
});
