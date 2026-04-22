
//  Bar Chart 

export function renderBarChart(elementId, seriesData, colors, categories = ['2019-20', '2020-21', '2021-22', '2022-23', '2023-24'], height = 450, showDataLabels = true, isWSTBarChart) {

    
    var options = {
        series: seriesData,
        chart: {
            type: 'bar',
            height: height,
            toolbar: { show: false },
            background: isWSTBarChart ? '#CFE2F1':'#fff',
            width:"100%",
        },
        colors: colors,
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '90%',
                borderRadius: 1,
                endingShape: 'rounded',
                dataLabels: { position: 'top' },
            },
        },
        dataLabels: {
            enabled: showDataLabels,
            formatter: function (val) { return val.toLocaleString(); },
            offsetY: -30,
            style: { fontSize: '13px', colors: ['#000'], fontWeight:700, fontFamily: 'Open Sans'},
        },
        xaxis: {
            categories: categories,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { fontSize: '13px', colors: '#000',fontFamily: 'Open Sans', fontWeight:500 } }
        },
        yaxis: {
            labels: {
                formatter: function (val) {
                    if (val >= 1_000_000_000) return (val / 1_000_000_000).toFixed(1) + 'B';
                    if (val >= 1_000_000) return (val / 1_000_000).toFixed(1) + 'M';
                    if (val >= 1_000) return (val / 1_000).toFixed(1) + 'K';
                    return val;
                },
                style: { fontSize: '13px', colors: '#000', fontFamily: 'Open Sans', fontWeight:500 }
            },
            min: 0,
            title: { text: '' }
        },
        grid: { borderColor: '#e0e0e0', strokeDashArray: 3 },
        legend: {
            position: 'bottom',
            horizontalAlign: 'center',
            fontSize: '18px',
            fontWeight: 600,
            fontFamily:"Open Sans",
            markers: { width: 16, height: 16, radius: 2 },
            itemMargin: { horizontal: 40, vertical: 5 }
        },
        tooltip: {
            style: {
                fontSize: '18px',
                fontFamily: 'Oswald'
            },
            // y: { formatter: function (val) { return val.toLocaleString(); } }
        }

        //         tooltip: {
        //     custom: function({ series, seriesIndex, dataPointIndex, w }) {
        //         return '<div style="padding:12px; font-size:16px; color:#000; background:#fff; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.15);">' +
        //                'Value: ' + series[seriesIndex][dataPointIndex].toLocaleString() +
        //                '</div>';
        //     }
        // }

    };

    var chart = new ApexCharts(document.querySelector(elementId), options);
    chart.render();

    return chart
}


// Horizontal Bar Chart 

export function renderHorizontalBarChart(
    elementId,
    seriesData,
    categories,
    titleText,
    colors
) {
    function formatCurrency(val) {
        if (val >= 1_000_000_000) {
            return 'Rs' + (val / 1_000_000_000).toFixed(2) + 'B';
        } else if (val >= 1_000_000) {
            return 'Rs' + (val / 1_000_000).toFixed(2) + 'M';
        } else if (val >= 1_000) {
            return 'Rs' + (val / 1_000).toFixed(2) + 'K';
        } else {
            return 'Rs' + val.toFixed(2);
        }
    }
    const options = {
        series: seriesData,
        chart: {
            type: 'bar',
            height: 600,
            toolbar: { show: false },
            foreColor: '#000',
        },
        colors: colors,
        plotOptions: {
            bar: {
                horizontal: true,
                barHeight: '80%',
                borderRadius: 1,
                dataLabels: { position: 'center' },
            },
        },
        dataLabels: {
            enabled: true,
            // formatter: (val) => `Rs${val.toFixed(2)}B`,
            formatter: (val) => formatCurrency(val),

            style: { fontSize: '15px', colors: ['#fff'] , fontWeight:500, fontFamily:'Arial'},
        },
        xaxis: {
            categories,
            // labels: { formatter: (val) => val + 'B' },
            labels: {
                formatter: (val) => {
                    // Show shorter x-axis labels if needed
                    if (val >= 1_000_000_000) return (val / 1_000_000_000).toFixed(2) + 'B';
                    if (val >= 1_000_000) return (val / 1_000_000).toFixed(2) + 'M';
                    if (val >= 1_000) return (val / 1_000).toFixed(2) + 'K';
                    return val.toFixed(2);
                },
                style:{ fontSize:"14px", fontFamily:'Arial'},
            },
        },
        yaxis: {
            labels: { style: { fontSize: '14px', fontWeight: 500, fontFamily:'Arial' } },
        },
        legend: {
            position: 'bottom',
            horizontalAlign: 'center',
            fontSize: '18px',
            fontWeight: 600,
            fontFamily: 'Arial',
            markers: { width: 20, height: 20, radius: 2 },
            itemMargin: { horizontal: 20, vertical: 5 },
        },
        grid: { borderColor: '#e0e0e0', strokeDashArray: 4 },
        title: {
            text: titleText,
            align: 'center',
            style: { fontSize: '24px', fontWeight: 700, color: '#1f3b52', fontFamily:"Arial" },
        },
        tooltip: {
            style: {
                fontSize: '18px',
                fontFamily: 'Arial'
            },
            y: { formatter: (val) => `Rs${val.toFixed(2)}B` },
        },
    };

    const chart = new ApexCharts(document.querySelector(elementId), options);
    chart.render();
    return chart;
}

export function renderVerticalBarChart(
    elementId,
    seriesData,
    categories,
    colors,
    titleText = ''
) {
    const formatNumber = (val) => {
        if (val >= 1000000) return (val / 1000000).toFixed(1) + 'M';
        if (val >= 1000) return (val / 1000).toFixed(1) + 'K';
        return val;
    };

    const options = {
        series: seriesData, // [{ name: '2019-20', data: [...] }, ...]
        chart: {
            type: 'bar',
            height: 400,
            toolbar: { show: false },
            foreColor: '#000',
        },
        colors: colors,
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '60%',
                borderRadius: 3,
            },
        },
        dataLabels: {
            enabled: false,
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent'],
        },
        xaxis: {
            categories: categories, // ['M01-Jul', 'M02-Aug', ...]
            labels: {
                style: { fontSize: '13px', fontWeight: 500 , fontFamily:"Open Sans" },
            },
        },
        yaxis: {
            labels: {
                formatter: (val) => formatNumber(val),
                style: { fontSize: '13px', fontWeight: 500, fontFamily:"Open Sans" },
            },
        },
        fill: { opacity: 1 },
        legend: {
            position: 'bottom',
            horizontalAlign: 'center',
            fontSize: '13px',
            fontWeight: 600,
            fontFamily: "Open Sans",
            markers: { width: 20, height: 20, radius: 2 },
            itemMargin: { horizontal: 15, vertical: 5 },
        },
        tooltip: {
            shared: true,
            intersect: false,
            style: {
                fontSize: '13px',
                fontFamily: 'Open Sans'
            },
            y: {
                formatter: (val) => formatNumber(val),
            },
        },
        grid: {
            borderColor: '#e0e0e0',
            strokeDashArray: 4,
        },
        title: {
            text: titleText,
            align: 'center',
            style: { fontSize: '18px', fontWeight: 700, color: '#1f3b52' },
        },
    };

    const chart = new ApexCharts(document.querySelector(elementId), options);
    chart.render();
    return chart;
}



export function renderBarChartWatercourses(elementId, seriesData, colors, categories = ['2019-20', '2020-21', '2021-22', '2022-23', '2023-24'], height = 450) {
    var options = {
        series: seriesData,
        chart: {
            type: 'bar',
            height: height,
            toolbar: { show: false },
            background: '#fff',
        },
        colors: colors,
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '75%',
                borderRadius: 3,
                endingShape: 'rounded',
                dataLabels: { position: 'top' },
            },
        },
        dataLabels: {
            enabled: true,
            formatter: function (val) {
                return val.toLocaleString();
            },
            offsetY: -30,
            style: { fontSize: '13px', colors: ['#000'],fontFamily: 'Open Sans !important'},
        },
        xaxis: {
            categories: categories,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { fontSize: '13px', colors: '#000', fontFamily:"Open Sans" } },
        },
        yaxis: {
            labels: {
                formatter: function (val) {
                    if (val >= 1000) return (val / 1000) + 'K';
                    return val;
                },
                style: { fontSize: '13px', colors: '#000' , fontFamily:"Open Sans"},
            },
            min: 0,
            title: { text: '' },
        },
        grid: { borderColor: '#e0e0e0', strokeDashArray: 3 },
        legend: {
            position: 'bottom',
            horizontalAlign: 'center',
            fontSize: '18px',
            fontWeight: 600,
            fontFamily: 'Open Sans',
            markers: { width: 16, height: 16, radius: 2 },
            itemMargin: { horizontal: 40, vertical: 5 },
        },
        tooltip: {
            custom: function ({ series, seriesIndex, dataPointIndex, w }) {
                const target = series[0][dataPointIndex];   // Targets
                const achieved = series[1][dataPointIndex]; // Achieved
                const achievedPercent = ((achieved / target) * 100);

                const year = w.globals.labels[dataPointIndex];

                return `
                    <div style="background:#fff; padding:10px 14px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.15); min-width:140px;">
                        <div style="font-weight:700; margin-bottom:6px;">${year}</div>
                        <div style="display:flex; justify-content:space-between; align-items:center;  font-size:18px; font-family:Open Sans; margin-bottom:3px;">
                            <span><span style="display:inline-block;width:10px;height:10px;background:${colors[0]};border-radius:2px;margin-right:6px;"></span>Targets:</span>
                            <span style="font-weight:600;">${target.toLocaleString()}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; align-items:center;  font-size:18px; font-family:Open Sans; margin-bottom:3px;">
                            <span><span style="display:inline-block;width:10px;height:10px;background:${colors[1]};border-radius:2px;margin-right:6px;"></span>Achieved: </span>
                            <span style="font-weight:600;">${achieved.toLocaleString()}</span>
                        </div>
                    </div>
                `;
            }
        }
    };

    var chart = new ApexCharts(document.querySelector(elementId), options);
    chart.render();
    return chart;
}


export function renderStackedBarChart(elementId, seriesData, colors, categories = [], height = 400) {

    // Helper: determine brightness of hex color (simple luminance formula)
    function isDarkColor(hex) {
        const c = hex.replace('#', '');
        const r = parseInt(c.substr(0, 2), 16);
        const g = parseInt(c.substr(2, 2), 16);
        const b = parseInt(c.substr(4, 2), 16);
        const brightness = (r * 299 + g * 587 + b * 114) / 1000;
        return brightness < 150; // lower = darker
    }

    var options = {
        series: seriesData,
        chart: {
            type: 'bar',
            stacked: true,
            height: height,
            toolbar: { show: false },
            background: '#fff',
        },
        colors: colors,
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '60%',
                borderRadius: 3,
                dataLabels: { position: 'top' },
            },
        },
        dataLabels: {
            enabled: true,
            formatter: val => val > 0 ? val : '',
            offsetY: -1,
            style: {
                fontSize: '15px',
                fontWeight: 400,
                fontFamily:"Oswald",
                // automatically choose text color based on background
                colors: colors.map(c => (isDarkColor(c) ? '#fff' : '#000'))
            },
        },
        xaxis: {
            categories: categories,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { fontSize: '16px', colors: '#000', fontFamily:"Oswald" } },
        },
        yaxis: {
            labels: {
                formatter: function (val) {
                    if (val >= 1000) return (val / 1000) + 'K';
                    return val;
                },
                style: { fontSize: '16px', colors: '#000', fontFamily:"Oswald" },
            },
            min: 0,
            title: { text: '' },
        },
        grid: { borderColor: '#e0e0e0', strokeDashArray: 3 },
        legend: {
            position: 'bottom',
            horizontalAlign: 'center',
            fontSize: '16px',
            fontWeight: 600,
            fontFamily:"Roboto Condensed",
            markers: { width: 14, height: 14, radius: 2 },
            itemMargin: { horizontal: 20, vertical: 5 },
        },
        tooltip: {
            custom: function ({ series, seriesIndex, dataPointIndex, w }) {
                const category = w.globals.labels[dataPointIndex];
                const values = w.config.series.map((s, i) => `
                    <div style="margin:3px 0;">
                        <span style="color:${w.config.colors[i]}; font-size:18px;">&#9632;</span>
                        ${s.name}: <b>${s.data[dataPointIndex]}</b>
                    </div>
                `).join('');

                return `
                    <div style="background:#fff; padding:10px 14px; border-radius:6px; 
                                box-shadow:0 2px 6px rgba(0,0,0,0.15); 
                                font-family:'Open Sans',sans-serif; color:#000;">
                        <strong style="font-size:18px;">${category}</strong>
                        <hr style="margin:6px 0; border:none; border-top:1px solid #ddd;">
                        ${values}
                    </div>
                `;
            }
        }
    };

    var chart = new ApexCharts(document.querySelector(elementId), options);
    chart.render();
    return chart;
}

// Horizontal District Ranking Chart
export function renderDistrictHorizontalChart(elementId, categories, values, color = '#007bff') {
    const options = {
        series: [{
            name: 'Count',
            data: values
        }],
        chart: {
            type: 'bar',
            height: 1700,
            toolbar: { show: false },
            foreColor: '#000',
            offsetX: 20,
        },
        colors: [color],
        plotOptions: {
            bar: {
                horizontal: true,
                barHeight: '60%',
                borderRadius: 1,
                gap: '15px',
            },
        },
        dataLabels: {
            enabled: false,
        },
        xaxis: {
            categories: categories,
            labels: {
                style: { fontSize: '13px', fontFamily:"Roboto Condensed" },
            },
            title: {
                text: '', // Optional: 'Value'
            }
        },
        yaxis: {
            labels: {
                style: { fontSize: '14px', fontWeight: 500, fontFamily:"Roboto Condensed"},
            },
        },
        grid: {
            borderColor: '#e0e0e0',
            strokeDashArray: 3,
            xaxis: {
                lines: { show: true },
            },
        },
        tooltip: {
            y: {
                formatter: (val) => val.toLocaleString(),
            },
            style: {
                fontSize: '16px',
                fontFamily: 'Oswald'
            },
        },
    };

    const chart = new ApexCharts(document.querySelector(elementId), options);
    chart.render();
    return chart;
}

