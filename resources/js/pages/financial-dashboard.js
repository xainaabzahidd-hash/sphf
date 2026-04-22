import '../app.js';
import {  renderDonutChart2 } from '../charts/donut-chart.js';
import { renderHorizontalBarChart } from '../charts/bar-chart.js';
let financialCharts = {}; // store chart instances

function destroyFinancialChart(id) {
    if (financialCharts[id]) {
        financialCharts[id].destroy();
        delete financialCharts[id];
    }
    const container = document.querySelector(`#${id}`);
    if (container) container.innerHTML = '';
}

export function loadFinancialProgress(zones = [], showLoader = true) {

    if (showLoader) {
        $('#loading-overlay').fadeIn('fast');
    }
   return $.ajax({
        url: `/api/financial-progress`,
        type: 'GET',
        data: { zones },
        dataType: 'json',

        success: function (res) {

            if (!res.success) return;

            console.log("Filtered financial-progress response", res);


            /* -------------------------------------------------------
                1) OVERALL PC1 DONUT
            --------------------------------------------------------*/
            destroyFinancialChart("donutPC1");

            const pc1_data = res.fundProvision;
            const pc1_labels = pc1_data.map(i => i.financial_year);
            const pc1_series = pc1_data.map(i => parseFloat(i.total_pc1));

            const pc1_total = "Rs" + (res.totalFundProvision / 1_000_000_000).toFixed(2) + "B";

            financialCharts["donutPC1"] = renderDonutChart2(
                "#donutPC1",
                pc1_series,
                pc1_labels,
                ['#1565c0', '#1976d2', '#42a5f5', '#90caf9'],
                pc1_total,
                { height: 350, width: 350, fontSize: '32px' }
            );


            /* -------------------------------------------------------
                2) OVERALL RELEASE DONUT
            --------------------------------------------------------*/
            destroyFinancialChart("donutReleases");

            const r_data = res.overallRelease;
            const r_labels = r_data.map(i => i.financial_year);
            const r_series = r_data.map(i => parseFloat(i.total_overall_release));
            const r_total = "Rs" + (res.totalOverallRelease / 1_000_000_000).toFixed(2) + "B";

            financialCharts["donutReleases"] = renderDonutChart2(
                "#donutReleases",
                r_series,
                r_labels,
                ['#1b5e20', '#2e7d32', '#66bb6a', '#81c784'],
                r_total,
                { height: 350, width: 350, fontSize: '42px' }
            );


            /* -------------------------------------------------------
                3) PC1 Vs RELEASE BAR
            --------------------------------------------------------*/
            destroyFinancialChart("overallPC1Chart");

            const barData = res.fundVsRelease;

            financialCharts["overallPC1Chart"] = renderHorizontalBarChart(
                "#overallPC1Chart",
                [
                    { name: "Overall Funds Provision - PC1", data: barData.map(d => Number(d.total_fundProvision)) },
                    { name: "Overall Releases", data: barData.map(d => Number(d.total_overallRelease)) }
                ],
                barData.map(d => d.financial_year),
                "OVERALL PC-1 PROVISIONS Vs RELEASES",
                ["#1565c0", "#1b5e20"]
            );


            /* -------------------------------------------------------
                4) PSDP PC1 DONUT
            --------------------------------------------------------*/
            destroyFinancialChart("donutPC1_2");

            const psdp = res.PSDPFund;
            const psdp_labels = psdp.map(i => i.financial_year);
            const psdp_series = psdp.map(i => Number(i.total_psdp_fund));
            const psdp_total = "Rs" + (res.totalPSDPFund / 1_000_000_000).toFixed(2) + "B";

            financialCharts["donutPC1_2"] = renderDonutChart2(
                "#donutPC1_2",
                psdp_series,
                psdp_labels,
                ['#1565c0', '#1976d2', '#42a5f5', '#90caf9'],
                psdp_total,
                { height: 350, width: 350, fontSize: '32px' }
            );


            /* -------------------------------------------------------
                5) PSDP RELEASE DONUT
            --------------------------------------------------------*/
            destroyFinancialChart("donutReleases_2");

            const psdp_rel = res.PSDPRelease;
            const psdp_rel_labels = psdp_rel.map(i => i.financial_year);
            const psdp_rel_series = psdp_rel.map(i => Number(i.total_psdp_release));
            const psdp_rel_total = "Rs" + (res.totalPSDPRelease / 1_000_000_000).toFixed(2) + "B";

            financialCharts["donutReleases_2"] = renderDonutChart2(
                "#donutReleases_2",
                psdp_rel_series,
                psdp_rel_labels,
                ['#1b5e20', '#2e7d32', '#66bb6a', '#81c784'],
                psdp_rel_total,
                { height: 350, width: 350, fontSize: '42px' }
            );


            /* -------------------------------------------------------
                6) ADP PC1 DONUT
            --------------------------------------------------------*/
            destroyFinancialChart("donutPC1_3");

            const adp = res.adpFund;
            const adp_labels = adp.map(i => i.financial_year);
            const adp_series = adp.map(i => Number(i.total_adp_fund));
            const adp_total = "Rs" + (res.totalADPFund / 1_000_000_000).toFixed(2) + "B";

            financialCharts["donutPC1_3"] = renderDonutChart2(
                "#donutPC1_3",
                adp_series,
                adp_labels,
                ['#1565c0', '#1976d2', '#42a5f5', '#90caf9'],
                adp_total,
                { height: 350, width: 350, fontSize: '32px' }
            );


            /* -------------------------------------------------------
                7) ADP RELEASE DONUT
            --------------------------------------------------------*/
            destroyFinancialChart("donutReleases_3");

            const adp_rel = res.adpRelease;
            const adp_rel_labels = adp_rel.map(i => i.financial_year);
            const adp_rel_series = adp_rel.map(i => Number(i.total_adp_release));
            const adp_rel_total = "Rs" + (res.totalADPRelease / 1_000_000_000).toFixed(2) + "B";

            financialCharts["donutReleases_3"] = renderDonutChart2(
                "#donutReleases_3",
                adp_rel_series,
                adp_rel_labels,
                ['#1b5e20', '#2e7d32', '#66bb6a', '#81c784'],
                adp_rel_total,
                { height: 350, width: 350, fontSize: '32px' }
            );


            /* -------------------------------------------------------
                8) PSDP BAR
            --------------------------------------------------------*/
            destroyFinancialChart("overallPC1Chart_2");

            const psdp_bar = res.psdpFundvsRelease;

            financialCharts["overallPC1Chart_2"] = renderHorizontalBarChart(
                "#overallPC1Chart_2",
                [
                    { name: "Overall Funds Provision - PC1", data: psdp_bar.map(d => Number(d.total_psdp_fundProvision)) },
                    { name: "Overall Releases", data: psdp_bar.map(d => Number(d.total_psdp_overallRelease)) }
                ],
                psdp_bar.map(d => d.financial_year),
                "PSDP FUNDS PROVISIONS Vs RELEASES",
                ["#1565c0", "#1b5e20"]
            );


            /* -------------------------------------------------------
                9) ADP BAR
            --------------------------------------------------------*/
            destroyFinancialChart("overallPC1Chart_3");

            const adp_bar = res.adpFundVsRelaese;

            financialCharts["overallPC1Chart_3"] = renderHorizontalBarChart(
                "#overallPC1Chart_3",
                [
                    { name: "ADP PC-1 Provision", data: adp_bar.map(d => Number(d.total_adp_pc1_provision)) },
                    { name: "ADP Allocation", data: adp_bar.map(d => Number(d.total_adp_allocation)) },
                    { name: "ADP Released", data: adp_bar.map(d => Number(d.total_adp_overallRelease)) },
                    { name: "ADP Utilized by EA", data: adp_bar.map(d => Number(d.total_adp_utilized)) }
                ],
                adp_bar.map(d => d.financial_year),
                "ADP FUNDS PROVISIONS Vs RELEASES",
                ["#1565c0", "#1976d2", "#1b5e20", "#66bb6a"]
            );

            if (showLoader) {
                $('#loading-overlay').fadeOut('slow');
            }
        },

        error: function (xhr, status, error) {
            console.error("Error fetching financial data:", error);
        }
    });
}

$(document).ready(function () {

    const isFinancial = document.querySelector('[data-is-financial="true"]');
    if (isFinancial) {
        return loadFinancialProgress({}, true);

    }
});
