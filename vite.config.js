import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
           input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/pages/dashboard.js',
                'resources/js/pages/gis-dashboard.js',
                'resources/js/pages/gis-wst-dashboard.js',
                'resources/js/pages/watercourses.js',
                'resources/js/pages/watercourses_stuckups.js',
                'resources/js/pages/watercourses_dataset.js',
                'resources/js/pages/wst_dataset.js',
                'resources/js/pages/meie-dataset.js',
                'resources/js/pages/wst.js',
                'resources/js/pages/pll.js',
                'resources/js/pages/meie.js',
                'resources/js/pages/nwmc.js',
                'resources/js/admin-forms/zone.js',
                'resources/js/admin-forms/district.js',
                'resources/js/admin-forms/division.js',
                'resources/js/admin-forms/irrigation-source.js',
                'resources/js/admin-forms/lining.js',
                'resources/js/admin-forms/tehsil.js',
                'resources/js/admin-forms/watercourses.js',
                'resources/js/admin-forms/admin-pll.js',
                'resources/js/generic-filter.js',
                'resources/js/admin-forms/admin-wst.js',
                'resources/js/admin-forms/importFile.js',
                'resources/js/admin-forms/user.js',
                'resources/js/admin-forms/role.js',
                'resources/js/charts/gauge-chart.js',
                'resources/js/charts/donut-chart.js',
                'resources/js/charts/bar-chart.js',
                'resources/js/charts/pie-chart.js',
                'resources/js/delayLoader.js',
                'resources/js/pages/report.js',
                'resources/js/admin-forms/report.js',
                'resources/js/pages/financial-dashboard.js',
                'resources/js/pages/pll-dataset.js',
                'resources/js/pages/meie-filter.js'

            ],

            refresh: true,
        }),
    ],
});
