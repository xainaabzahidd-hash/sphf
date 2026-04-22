import '../app.js';
import { renderStackedBarChart } from '../charts/bar-chart.js'

let nwmcCharts = {};

function destroyNWMCChart(id) {
    if (nwmcCharts[id]) {
        nwmcCharts[id].destroy();
        delete nwmcCharts[id];
    }
    document.querySelector('#stackedBarChart_activit').innerHTML = '';
    document.querySelector('#stackedBarChart_year').innerHTML = '';

}


// Function to fetch and render NWMC charts with filters
export function fetchNWMCWithFilters(filters = {}, showLoader = true) {

    if (showLoader) {
        $('#loading-overlay').fadeIn('fast');
    }

   return $.ajax({
        url: '/api/nwmc/fetch',
        method: 'GET',
        data: filters,
        dataType: 'json',
        success: function (response) {

            if (!response.success) return;

            const totals = response.data;
            const years = response.years;
            const chartData = response.totalsByYear;
            const types = response.types;

            // -------------------------
            // DESTROY OLD CHARTS
            // -------------------------
            destroyNWMCChart('totals');
            destroyNWMCChart('yearly');

            // -------------------------
            // TOTALS CHART
            // -------------------------
            nwmcCharts.totals = renderStackedBarChart(
                "#stackedBarChart_activit",
                [
                    { name: 'Watercourse', data: [totals['Watercourse'] || 0, 0] },
                    { name: 'Water Storage Tank', data: [0, totals['Water Storage Tank'] || 0] }
                ],
                ['#1E5BBE', '#58B2F1'],
                ['Watercourse', 'Water Storage Tank'],
                320
            );

            // -------------------------
            // YEARLY CHART
            // -------------------------
            const series = types.map(type => ({
                name: type,
                data: chartData[type] || []
            }));

            nwmcCharts.yearly = renderStackedBarChart(
                "#stackedBarChart_year",
                series,
                ['#126c01', '#00acc1'],
                years,
                320
            );
        },
        error: function (xhr, status, error) {
            console.error('Failed to fetch water totals:', error);
        },
        complete: function () {
            if (showLoader) {
                $('#loading-overlay').fadeOut('slow');
            }
        }
    });
}


$(document).ready(function () {
    if(document.querySelector('[data-is-nwmc-dashboard="true"]')){
    fetchNWMCWithFilters({}, true);

    }
});