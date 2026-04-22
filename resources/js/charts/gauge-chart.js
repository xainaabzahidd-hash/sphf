

//   GAUGE chart

// export function renderGaugeChart(selector, currentValue, maxValue) {
//     const percentage = (currentValue / maxValue) * 100;

//     const gaugeOptions = {
//         series: [percentage],
//         chart: {
//             height: 280,
//             type: 'radialBar',
//             offsetY: -10,
//             toolbar: { show: false }
//         },
//         plotOptions: {
//             radialBar: {
//                 startAngle: -120,
//                 endAngle: 120,
//                 hollow: { margin: 0, size: '60%', background: 'transparent' },
//                 track: {
//                     background: '#b71c1c',
//                     strokeWidth: '100%',
//                 },
//                 dataLabels: {
//                     show: true,
//                     name: { show: false },
//                     value: {
//                         offsetY: 10,
//                         fontSize: '32px',
//                         fontWeight: 600,
//                         color: '#1f3b52',
//                         formatter: function () {
//                             return currentValue.toLocaleString();
//                         }
//                     }
//                 }
//             }
//         },
//         fill: {
//             type: 'solid',
//             colors: ['#2e7d32']
//         },
//         stroke: {
//             lineCap: 'round'
//         },
//         labels: ['']
//     };

//     const gaugeChart = new ApexCharts(document.querySelector(selector), gaugeOptions);
//     gaugeChart.render();

//     return gaugeChart; // ✅ Return the instance so you can destroy later
// }


export function renderGaugeChart(selector, currentValue, maxValue) {
    const safeMax = maxValue > 0 ? maxValue : currentValue || 1;
    const percentage = Math.min((currentValue / safeMax) * 100, 100);

    console.log("maxValue",maxValue,"currentValue",currentValue);
    
    const gaugeOptions = {
        series: [percentage],
        chart: {
            height: 1000,
            width:"100%",
            type: 'radialBar',
            offsetY: -50,
            toolbar: { show: false },
            sparkline: { enabled: true },
        },
        plotOptions: {
            radialBar: {
                startAngle: -90,
                endAngle: 90,
                hollow: {
                    margin: 0,
                    size: '70%',
                    background: 'transparent'
                },
                track: {
                    background: '#b71c1c',
                    strokeWidth: '100%',
                },
                dataLabels: {
                    show: true,
                    name: { show: false },
                    value: {
                        offsetY: 0,
                        fontSize: '60px',
                        fontWeight: 500,
                        color: '#1f3b52',
                        fontFamily : 'Arial',
                        formatter: function () {
                            return currentValue.toLocaleString();
                        }
                    }
                }
            }
        },
        fill: { type: 'solid', colors: ['#2e7d32'] },
        stroke: { lineCap: 'butt' }, // flat ends
        labels: ['']
    };

    const container = document.querySelector(selector);
    container.innerHTML = '';

    const gaugeChart = new ApexCharts(container, gaugeOptions);
    gaugeChart.render();
    return gaugeChart;
}

