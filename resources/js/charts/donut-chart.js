export function renderDonutChart(selector, seriesData, labels, colors, totalValue, settings = {}) {
    const chartHeight = settings.height || 180;
    const chartWidth = settings.width || 180;
    const totalFontSize = settings.fontSize || '28px';

    // Function to calculate contrast color (black or white) based on background
    function getContrastColor(hex) {
        hex = hex.replace('#','');
        const r = parseInt(hex.substring(0,2),16);
        const g = parseInt(hex.substring(2,4),16);
        const b = parseInt(hex.substring(4,6),16);
        const luminance = (0.299*r + 0.587*g + 0.114*b)/255;
        return luminance > 0.5 ? '#000000' : '#ffffff';
    }

    const options = {
        series: seriesData,
        chart: {
            type: 'donut',
            height: 230,
            width: 230
        },
        labels: labels,
        colors: colors,
        plotOptions: {
            pie: {
                donut: {
                    size: '42%',
                    labels: {
                        show: true,
                        name: { show: true },
                        value: {
                            show: true,
                            fontSize: '36px',
                            fontWeight: 400,
                            fontFamily : 'Arial',
                            formatter: function (val) {
                                const total = seriesData.reduce((a,b)=>a+b,0);
                                return ((val/total)*100).toFixed(1) + '%';
                            },
                            color: '#000' // fallback
                        },
                        total: {
                            show: true,
                            showAlways: true,
                            label: '',
                            fontSize: totalFontSize,
                            fontWeight: 700,
                            color: '#1f3b52',
                            formatter: function () {
                                return totalValue;
                            }
                        }
                    }
                }
            }
        },
        legend: { show: false },
        dataLabels: {
            enabled: true,
            formatter: function (val, opts) {
                return seriesData[opts.seriesIndex];
            },
            style: {
                fontSize: '14px',
                fontWeight: 'bold',
                colors: colors.map(c => getContrastColor(c)) // dynamically switch text color
            },
            dropShadow: { enabled: false }
        },
        tooltip: {
            custom: function({ series, seriesIndex, dataPointIndex, w }) {
                const value = series[seriesIndex];
                const total = series.reduce((a,b)=>a+b,0);
                const percentage = ((value/total)*100).toFixed(1);
                const label = w.globals.labels[seriesIndex];
                return `
                    <div style="
                        background: rgba(255,255,255,0.95);
                        padding: 8px 12px;
                        border-radius: 6px;
                        font-size: 18px;
                        font-family: Open Sans, sans-serif;
                        color: #111;
                        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
                    ">
                        <span>${label}</span><br>
                        <strong>${value.toLocaleString()} (${percentage}%)</strong>
                    </div>
                `;
            }
        }
    };

    const chart = new ApexCharts(document.querySelector(selector), options);
    chart.render();
    return chart;
}






export function renderDonutChart2(selector, seriesData, labels, colors, totalValue, settings = {}) {
    const chartHeight = settings.height || 180;
    const chartWidth = settings.width || 180;
    const totalFontSize = settings.fontSize || '28px';

    // Function to calculate contrast color (black or white) based on background
    function getContrastColor(hex) {
        hex = hex.replace('#','');
        const r = parseInt(hex.substring(0,2),16);
        const g = parseInt(hex.substring(2,4),16);
        const b = parseInt(hex.substring(4,6),16);
        // Calculate luminance
        const luminance = (0.299*r + 0.587*g + 0.114*b)/255;
        return luminance > 0.5 ? '#000000' : '#ffffff';
    }

    const options = {
        series: seriesData,
        chart: { type: 'donut', height: 380, width: 380 },
        labels: labels,
        colors: colors,
        plotOptions: {
            pie: {
                donut: {
                    size: '45%',
                    labels: {
                        show: true,
                        name: { show: true },
                        value: {
                            show: true,
                            fontSize: '36px',
                            fontWeight: 500,
                            fontFamily: 'Impact',
                            formatter: function (val) {
                                return val.toFixed(1) + '%';
                            },
                            color: '#000' // fallback, overridden dynamically below
                        },
                        total: {
                            show: true,
                            showAlways: true,
                            label: '',
                            fontSize: totalFontSize,
                            fontWeight: 700,
                            color: '#1f3b52',
                            formatter: function () {
                                return totalValue;
                            }
                        }
                    }
                }
            }
        },
        legend: { show: false },
        dataLabels: {
            enabled: true,
            formatter: function (val, opts) {
                return val.toFixed(1) + '%';
            },
            style: {
                fontSize: '20px',
                fontWeight:"500",
                fontFamily:"Arial",
                colors: colors.map(c => getContrastColor(c)) // dynamically switch text color
            },
            dropShadow: { enabled: false }
        },
     
        tooltip: {
    custom: function({ series, seriesIndex, dataPointIndex, w }) {
        const value = series[seriesIndex];
        const total = series.reduce((a,b)=>a+b,0);
        const percentage = ((value/total)*100).toFixed(1);
        const label = w.globals.labels[seriesIndex];

        return `
            <div style="
                background: rgba(255,255,255,0.95);
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 18px;
                font-family: Oswald;
                color: #111;
                box-shadow: 0 2px 6px rgba(0,0,0,0.15);
            ">
                <span>${label}</span><br>
               <strong> ${value.toLocaleString()} (${percentage}%)</strong> 
            </div>
        `;
    }
}

    };

    const chart = new ApexCharts(document.querySelector(selector), options);
    chart.render();
    return chart;
}

