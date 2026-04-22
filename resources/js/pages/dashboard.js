import '../app.js';
import { renderBarChart } from '../charts/bar-chart.js';
import { renderGaugeChart } from '../charts/gauge-chart.js';
import { renderDonutChart } from '../charts/donut-chart.js';

// --- Chart registry ---
const dashboardCharts = {};

// Destroy a chart if exists
function destroyDashboardChart(id) {
    if (dashboardCharts[id]) {
        dashboardCharts[id].destroy();
        delete dashboardCharts[id];
    }
    // Also empty the container to avoid duplicates
    const container = document.querySelector(`#${id}`);
    if (container) container.innerHTML = '';
}


export function fetchDashboardData(filters = {}, showLoader = true) {
    if (showLoader) $('#loading-overlay').fadeIn('fast');

   return $.ajax({
        url: `api/dashboard`,
        type: 'GET',
        dataType: 'json',
        data: filters,
        success: function (response) {
            if (!response.success) return;

            const data = response.data;

            // --- Gauge Charts ---
            const gauges = [
                { id: "watercourseGauge_1", value: data.totalWatercourse || 0, target: data.PC1TargetWc || 0, label: "#watercourseTarget" },
                { id: "watercourseGauge_2", value: data.totalWST || 0, target: data.PC1TargetWST || 0, label: "#WSTTarget" },
                { id: "watercourseGauge_3", value: data.totalPLL || 0, target: data.targetPll || 0, label: "#pLLTarget" }
            ];

            gauges.forEach(g => {
                destroyDashboardChart(g.id);
                dashboardCharts[g.id] = renderGaugeChart(`#${g.id}`, g.value, g.target);
                $(g.label).text(g.target.toLocaleString());
            });

            // --- Donut Charts ---
            const donuts = [
                { id: "donutICR1", source: data.ICR || [], seriesKey: 'ICR1_count', labelKey: 'tunure', total: data.totalICR || 0, colors: ['#ffb300', '#ffca28', '#ffa000', '#ffd54f', '#ffc107'] },
                { id: "donutICR2", source: data.ICR2 || [], seriesKey: 'ICR2_count', labelKey: 'tunure', total: data.totalICR2 || 0, colors: ['#ffb300', '#ffca28', '#ffa000', '#ffd54f', '#ffc107'] },
                { id: "donutICR3", source: data.underProcessWST || [], seriesKey: 'underProcess_count', labelKey: 'tenure', total: data.totalunderProcess || 0, colors: ['#ffb300', '#ffca28', '#ffa000', '#ffd54f', '#ffc107'] },
                { id: "donutICR4", source: data.underProcessPLL || [], seriesKey: 'underProcessPLL_count', labelKey: 'tenure', total: data.totalUnderProcessPLL || 0, colors: ['#ffb300', '#ffca28', '#ffa000', '#ffd54f', '#ffc107'] }
            ];

            donuts.forEach(d => {
                if (document.querySelector(`#${d.id}`)) {
                    destroyDashboardChart(d.id);
                    const series = d.source.length ? d.source.map(item => item[d.seriesKey] || 0) : [0];
                    const labels = d.source.length ? d.source.map(item => item[d.labelKey] || '0') : ['0'];
                    dashboardCharts[d.id] = renderDonutChart(`#${d.id}`, series, labels, d.colors, d.total);
                }
            });

            // --- PLL Bar Chart ---
            if (document.querySelector("#watercourseChart_3")) {
                const targetsData = data.pllTargetAcheive.map(item => item.targets);
                const achievedData = data.pllTargetAcheive.map(item => item.achieved);

                // const labels = data.pllTargetAcheive.map(item => {
                //     const [start, end] = item.financial_year.split('-');
                //     return `${start}-${end}`;
                // });
                const labels = data.pllTargetAcheive.map(item => {
                    const [start, end] = item.financial_year.split('-');
                    return `${start}-${end.slice(-2)}`; // "2019-20"
                });

                destroyDashboardChart("watercourseChart_3");
                dashboardCharts["watercourseChart_3"] = renderBarChart("#watercourseChart_3", [
                    { name: 'Targets', data: targetsData },
                    { name: 'Achieved', data: achievedData }
                ], ['#b71c1c', '#2e7d32'], labels, 600);
            }

            // --- WC Bar Chart ---
            if (document.querySelector("#watercourseChart")) {
                const wcData = data.achievedWatercourse || [];
                // const categories = wcData.length
                //     ? wcData.map(item => item.financial_year.split('-')[0] + '-' + item.financial_year.split('-')[1].slice(2))
                //     : ['0'];
                // const pc1 = wcData.map(item => parseFloat(item.pc1_target));
                // const awpb = wcData.map(item => parseFloat(item.awpb_target));
                // const achieved = wcData.map(item => parseInt(item.acheived));

                // destroyDashboardChart("watercourseChart");
                // dashboardCharts["watercourseChart"] = renderBarChart("#watercourseChart", [
                //     { name: 'PC-1 Targets', data: pc1 },
                //     { name: 'AWP Targets', data: awpb },
                //     { name: 'Achieved', data: achieved }
                // ], ['#b71c1c', '#ff9800', '#2e7d32'], categories, 550);

                const pc1 = wcData.map(item => item.pc1_target);
                const awpb = wcData.map(item => item.awpb_target);
                const achieved = wcData.map(item => item.achieved);

                const categories = wcData.map(item => {
                    const parts = item.financial_year.split('-');
                    return `${parts[0]}-${parts[1].slice(-2)}`; // e.g., "2019-20"
                });

                destroyDashboardChart("watercourseChart");
                dashboardCharts["watercourseChart"] = renderBarChart(
                    "#watercourseChart",
                    [
                        { name: 'PC-1 Targets', data: pc1 },
                        { name: 'AWP Targets', data: awpb },
                        { name: 'Achieved', data: achieved }
                    ],
                    ['#b71c1c', '#ff9800', '#2e7d32'],
                    categories,
                    550
                );
            }

            // --- WST Bar Chart ---
            if (document.querySelector("#watercourseChart_2")) {
                const achievedWSTRes = data.achievedWST || [];
                // const categories = achievedWSTRes.length
                //     ? achievedWSTRes.map(item => item.financial_year.split('-')[0] + '-' + item.financial_year.split('-')[1].slice(2))
                //     : ['0'];
                // const pc1 = achievedWSTRes.map(item => parseFloat(item.pc1_target));
                // const awpb = achievedWSTRes.map(item => parseFloat(item.awpb_target));
                // const achieved = achievedWSTRes.map(item => parseInt(item.acheived));

                // destroyDashboardChart("watercourseChart_2");
                // dashboardCharts["watercourseChart_2"] = renderBarChart("#watercourseChart_2", [
                //     { name: 'PC-1 Targets', data: pc1 },
                //     { name: 'AWP Targets', data: awpb },
                //     { name: 'Achieved', data: achieved }
                // ], ['#b71c1c', '#ff9800', '#2e7d32'], categories, 550, true, true);


                const pc1 = achievedWSTRes.map(item => item.pc1_target);
                const awpb = achievedWSTRes.map(item => item.awpb_target);
                const achieved = achievedWSTRes.map(item => item.achieved);

                const categories = achievedWSTRes.map(item => {
                    const parts = item.financial_year.split('-');
                    return `${parts[0]}-${parts[1].slice(-2)}`; // e.g., "2019-20"
                });

                destroyDashboardChart("watercourseChart_2");
                dashboardCharts["watercourseChart_2"] = renderBarChart(
                    "#watercourseChart_2",
                    [
                        { name: 'PC-1 Targets', data: pc1 },
                        { name: 'AWP Targets', data: awpb },
                        { name: 'Achieved', data: achieved }
                    ],
                    ['#b71c1c', '#ff9800', '#2e7d32'],
                    categories,
                    600,
                    true, true
                );
            }

            if (showLoader) $('#loading-overlay').fadeOut('slow');
        },
        error: function (xhr, status, error) {
            console.error('Dashboard data fetch error:', error);
            if (showLoader) $('#loading-overlay').fadeOut('slow');
        }
    });
}

// --- Init on page load ---
$(document).ready(function () {
    if (document.querySelector('[data-is-dashboard="true"]')) {
        fetchDashboardData({}, true);
    }
});

$('.chart-card').on('click', function () {
    const type = $(this).data('type');
    const filters = window.getDashboardFilters();
    const titleMap = {
        'lined_wc': 'DISTRICT WISE – LINED WATERCOURSES',
        'wc_icr1': 'DISTRICT WISE – UNDER LINING AT ICR-I',
        'wc_icr2': 'DISTRICT WISE – UNDER LINING AT ICR-II',
        'wst_completed': 'DISTRICT WISE – CONSTRUCTED WSTs',
        'wst_under_process': 'DISTRICT WISE – WST UNDER PROCESS',
        'pll_completed': 'DISTRICT WISE – PLL DELIVERED',
        'pll_under_process': 'DISTRICT WISE – PLL UNDER PROCESS'
    };

    $('#modalTitle').text(titleMap[type]);

    const $modal = $('#districtModal');
    const $table = $('#districtTable');

    if ($.fn.DataTable.isDataTable($table)) {
        $table.DataTable().destroy();
    }

    $table.find('thead,tbody,tfoot').empty();

    $modal.removeClass('hidden').addClass('show');
    $('body').addClass('overflow-hidden');

    $.ajax({
        url: '/api/dashboard/district-wise',
        type: 'GET',
        data: {
            type: type,
            zones: filters.zones
        },
        success: function (res) {
            if (!res.success || !res.data.length) {
                $table.find('tbody').html('<tr><td>No data found</td></tr>');
                return;
            }

            const data = res.data;
            const fys = [...new Set(data.flatMap(d => Object.keys(d.financial_years)))].sort();

            let head = '<tr><th>District</th>';
            fys.forEach(fy => head += `<th>${fy}</th>`);
            head += '<th>Total</th></tr>';
            $table.find('thead').html(head);

            let subTotal = {}, grand = 0;

            data.forEach(d => {
                let total = 0;
                let row = `<tr><td style="text-align: left !important;">${d.district}</td>`;
                fys.forEach(fy => {
                    const val = d.financial_years[fy] ?? 0;
                    total += val;
                    subTotal[fy] = (subTotal[fy] ?? 0) + val;
                    row += `<td>${val}</td>`;
                });
                row += `<td>${total}</td></tr>`;
                grand += total;
                $table.find('tbody').append(row);
            });

            let foot = '<tr><td>Total</td>';
            fys.forEach(fy => foot += `<td>${subTotal[fy]}</td>`);
            foot += `<td>${grand}</td></tr>`;
            $table.find('tfoot').html(foot);

            $table.DataTable({
                paging: true,
                searching: true,
                ordering: true,
                responsive: true
            });
        }
    });
});
$('#closeModal, #closeModalFooter').on('click', function () {
  const $modal = $('#districtModal');
  $modal.removeClass('show');
  $modal.addClass('hidden');
  $('body').removeClass('overflow-hidden');
});