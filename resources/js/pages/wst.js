
import '../app.js';
import { renderBarChart, renderVerticalBarChart, renderBarChartWatercourses } from '../charts/bar-chart.js';
import { renderDonutChart2 } from '../charts/donut-chart.js';

// $(document).ready(function () {
//   // Chart 1
//   // renderBarChartWatercourses("#watercourseChart", [
//   //   { name: 'Targets', data: [5330, 10320, 12221, 11639, 7768] },
//   //   { name: 'Achieved', data: [5017, 2515, 6335, 1683, 4475] },
//   // ],
//   //   ['#b71c1c', '#2e7d32'],
//   //   ['2019-20', '2020-21', '2021-22', '2022-23', '2023-24'],
//   //   350);

//   // Chart 2
//   // renderBarChart("#watercourseChart_2", [
//   //   { name: 'Released Amount', data: [1500, 2984, 3895, 3785, 2675] },
//   // ], ['#1565c0']);


//   // watercorses vertical bar chart
//   // renderVerticalBarChart(
//   //   "#monthlyPerformanceChart",
//   //   [
//   //     { name: '2019-20', data: [120, 80, 100, 60, 90, 110, 70, 60, 130, 150, 170, 1826] },
//   //     { name: '2020-21', data: [100, 60, 90, 50, 70, 100, 60, 50, 120, 130, 140, 660] },
//   //     { name: '2021-22', data: [110, 70, 95, 55, 85, 105, 65, 55, 125, 140, 155, 1165] },
//   //     { name: '2022-23', data: [50, 30, 45, 25, 35, 55, 40, 25, 60, 70, 80, 89] },
//   //     { name: '2023-24', data: [40, 25, 35, 20, 30, 45, 30, 20, 50, 55, 60, 47] },
//   //   ],
//   //   ['M01-Jul', 'M02-Aug', 'M03-Sep', 'M04-Oct', 'M05-Nov', 'M06-Dec', 'M07-Jan', 'M08-Feb', 'M09-Mar', 'M10-Apr', 'M11-May', 'M12-Jun'],
//   //   ['#ff9800', '#1b5e20', '#fdd835', '#4caf50', '#f44336'], // colors for each year
//   // );

//   // donut
//   renderDonutChart2(
//     "#targetDonutChart",
//     [42.5, 28.1, 10, 7.5, 5, 4.9, 2],
//     ['Bricks', 'Stone', 'PCPS', 'PCC', 'Cement', 'Steel', 'Others'],
//     ['#F7C32E', '#14776D', '#2196F3', '#E91E63', '#9E9E9E', '#4CAF50', '#607D8B'],
//     { height: 280, width: 280 }
//   );


//   // Line Chart
//   const lineOptions = {
//     series: [
//       { name: 'Bricks', data: [200, 150, 250, 104] },
//       { name: 'PCPS', data: [1200, 800, 1000, 0] },
//       { name: 'PCC', data: [300, 350, 600, 196] },
//       { name: 'Stone Masonry', data: [100, 90, 150, 1] },
//       { name: 'HDPE', data: [400, 380, 500, 420] },
//       { name: 'RCC Pipe', data: [30, 25, 20, 6] },
//       { name: 'Mix', data: [150, 120, 180, 193] },
//       { name: 'PVC Pipe', data: [600, 500, 700, 647] },
//     ],
//     chart: {
//       type: 'area',
//       height: 300,
//       toolbar: { show: false },
//     },
//     colors: ['#FF9800', '#F7C32E', '#FFC107', '#14776D', '#9C27B0', '#00BCD4', '#F44336', '#9E9D24'],
//     dataLabels: { enabled: false },
//     stroke: { curve: 'smooth', width: 2 },
//     fill: {
//       type: 'gradient',
//       gradient: {
//         shadeIntensity: 0.4,
//         opacityFrom: 0.3,
//         opacityTo: 0.1,
//         stops: [0, 100],
//       },
//     },
//     xaxis: {
//       categories: ['2019-20', '2020-21', '2021-22', '2022-23'],
//       labels: { style: { fontSize: '12px' } },
//     },
//     yaxis: {
//       labels: {
//         formatter: (val) => (val >= 1000 ? (val / 1000).toFixed(1) + 'K' : val),
//       },
//     },
//     legend: {
//       position: 'bottom',
//       horizontalAlign: 'center',
//       fontSize: '13px',
//       fontWeight: 600,
//     },
//     tooltip: {
//       shared: true,
//       intersect: false,
//       custom: function ({ series, seriesIndex, dataPointIndex, w }) {
//         const year = w.globals.labels[dataPointIndex];
//         let tooltipHTML = `<div style="padding:8px 10px;">`;
//         tooltipHTML += `<div style="font-weight:600; font-size:14px; margin-bottom:6px;">${year}</div>`;
//         for (let i = 0; i < series.length; i++) {
//           const color = w.globals.colors[i];
//           const value = series[i][dataPointIndex];
//           tooltipHTML += `
//           <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:3px;">
//             <div style="display:flex; align-items:center;">
//               <span style="display:inline-block;width:10px;height:10px;background:${color};border-radius:50%;margin-right:6px;"></span>
//               <span style="font-size:18px; font-family:Open Sans;">${w.globals.seriesNames[i]}</span>
//             </div>
//             <span style="font-weight:600; font-size:18px; font-family:Open Sans;">${value >= 1000 ? (value / 1000).toFixed(1) + 'K' : value}</span>
//           </div>
//         `;
//         }
//         tooltipHTML += `</div>`;
//         return tooltipHTML;
//       },
//     },
//   };

//   const lineChart = new ApexCharts(document.querySelector("#targetLineChart"), lineOptions);
//   lineChart.render();

// });

// $(document).ready(function () {
//   $.ajax({
//     url: `api/dashboard/wst`,
//     dataType: 'json',
//     success: function (response) {
//       console.log("response", response)
//       if (response.success) {

//         $('#totalWst').text(response.data.totalWatercourse.toLocaleString());
//         // $('#pendingWst').text(response.data.pendingWatercourse.toLocaleString());
//         $('#atWODStage').text(response.data.atWODstage.toLocaleString());
//         $('#WODPending').text(response.data.WODpending.toLocaleString());




//         $('#totalReleasedAmount').text(response.data.totalReleasedAmount.toLocaleString());
//         $('#totalVerifiedAmount').text(response.data.totalVerifiedAmount.toLocaleString());

//         const labels = response.data.achievedWST.map(item => {
//           const parts = item.financial_year.split('-');
//           return parts[0] + '-' + parts[1].slice(2);
//         });

//         const achievedData = response.data.achievedWST.map(item => item.completed_count);

//         // Make sure targetsData matches labels length (example: repeat last value or fetch dynamically)
//         const targetsData = [5330, 1032, 1221, 1139, 7768, 5000];

//         renderBarChartWatercourses(
//           "#watercourseChart",
//           [
//             { name: 'Targets', data: achievedData },
//             { name: 'Achieved', data: achievedData }
//           ],
//           ['#b71c1c', '#2e7d32'],
//           labels,
//           350
//         );


//       }


//     },
//     error: function (xhr, status, error) {
//       console.error('Dashboard data fetch error:', error);
//     }
//   });
// });

// // wst monthly comparison

// $(document).ready(function () {
//   $.ajax({
//     url: `api/wst/comparision/`,
//     dataType: 'json',
//     success: function (response) {
//       console.log("response", response)
//       const months = [
//         'M01-Jul', 'M02-Aug', 'M03-Sep', 'M04-Oct', 'M05-Nov', 'M06-Dec',
//         'M07-Jan', 'M08-Feb', 'M09-Mar', 'M10-Apr', 'M11-May', 'M12-Jun'
//       ];

//       // optional: colors for each year
//       const colors = ['#ff9800', '#1b5e20', '#fdd835', '#4caf50', '#f44336'];
//       if (response.success) {

//         const series = response.data.monthlyWST;

//         renderVerticalBarChart("#monthlyPerformanceChart", series, months, colors);
//       }


//     },
//     error: function (xhr, status, error) {
//       console.error('Dashboard data fetch error:', error);
//     }
//   });

//   $.ajax({
//     url: `api/wst/releasedAmount/`,
//     dataType: 'json',
//     success: function (response) {
//       if (response.success) {
//         const data = response.data;
//         const showDataLabels = false
//         // Extract labels (financial years) and values (total released)
//         const labels = data.map(item => item.financial_year);
//         const values = data.map(item => item.total_released);

//         renderBarChart(
//           "#watercourseChart_2",
//           [
//             { name: 'Released Amount', data: values },
//           ],
//           ['#1565c0'],
//           labels, // pass labels if your chart function accepts them
//           450,
//           showDataLabels
//         );
//       }
//     },
//     error: function (xhr, status, error) {
//       console.error('Dashboard data fetch error:', error);
//     }
//   });



// });



let wstCharts = {}; // store chart instances

function destroyWSTChart(id) {
  if (wstCharts[id]) {
    wstCharts[id].destroy();
    delete wstCharts[id];
  }
}

window.loadWSTDashboard = function (filters = {}, showLoader = true) {

  if (showLoader) {
    $('#loading-overlay').fadeIn('fast');
  }

  return $.ajax({
    url: `/api/wstFilters`,
    type: 'GET',
    data: filters,
    dataType: 'json',
    global: false,
    success: async function (res) {
      const data = res.data;

      $('#pc1Targets').text(data.PC1Target.toLocaleString());
      $('#AWPBTargets').text(data.AWPBTarget.toLocaleString());

      // KPIs
      $('#totalWst').text(data.totalWatercourse.toLocaleString());
      $('#atWODStage').text(data.atWODstage.toLocaleString());
      $('#WODPending').text(data.WODpending.toLocaleString());
      $('#totalReleasedAmount').text(data.totalReleasedAmount.toLocaleString());
      $('#totalVerifiedAmount').text(data.totalVerifiedAmount.toLocaleString());

      // Render charts
      destroyWSTChart("watercourseChart");
      const wcData = data.achievedWST || [];
      const labels = wcData.map(item => {
        const [start, end] = item.financial_year.split('-');
        return `${start}-${end.slice(-2)}`; // "2019-20"
      });

      const targetsData = wcData.map(item => Number(item.pc1_target));
      const achievedData = wcData.map(item => Number(item.achieved));

      wstCharts["watercourseChart"] = renderBarChartWatercourses("#watercourseChart", [
        { name: 'Targets', data: targetsData },
        { name: 'Achieved', data: achievedData }
      ], ['#b71c1c', '#2e7d32'], labels, 350);

      destroyWSTChart("monthlyPerformanceChart");
      const monthlyWST = data.monthlyWST.map(item => ({
        ...item,
        name: `${item.name.split('-')[0]}-${item.name.split('-')[1].slice(2)}`
      }));
      wstCharts["monthlyPerformanceChart"] = renderVerticalBarChart("#monthlyPerformanceChart", monthlyWST,
        ['M01-Jul', 'M02-Aug', 'M03-Sep', 'M04-Oct', 'M05-Nov', 'M06-Dec', 'M07-Jan', 'M08-Feb', 'M09-Mar', 'M10-Apr', 'M11-May', 'M12-Jun'],
        ['#ff9800', '#1b5e20', '#fdd835', '#4caf50', '#f44336']
      );

      destroyWSTChart("watercourseChart_2");
      const releasedLabels = data.releasedAmountYearly.map(item => item.financial_year.split('-')[0] + '-' + item.financial_year.split('-')[1].slice(2));
      // const releasedLabels = data.releasedAmountYearly.map(x => x.financial_year);
      const releasedValues = data.releasedAmountYearly.map(x => x.total_released);
      const showDataLabels = false;

      wstCharts["watercourseChart_2"] = renderBarChart("#watercourseChart_2",
        [{ name: 'Released Amount', data: releasedValues }],
        ['#1565c0'],
        releasedLabels,
        450,
        showDataLabels
      );

      // FINANCIAL KPIs
      $('#projectShareReleased').text(`Rs${data.financialProgress.projectShareReleased.toLocaleString()}`);
      $('#totalWorkOrderAmount').text(`Rs${data.financialProgress.totalWorkOrderAmount.toLocaleString()}`);
      $('#projectShare').text(`Rs${data.financialProgress.projectShare.toLocaleString()}`);
      $('#farmerShareReceived').text(`Rs${data.financialProgress.farmerShareReceived.toLocaleString()}`);

      // Wait for all charts to finish rendering
      await Promise.all(Object.values(wstCharts).map(chart => chart.rendered ? chart.rendered() : Promise.resolve()));

    },
    error: function (xhr, status, error) {
      console.error("Error fetching WST dashboard data:", error);
    },
    complete: function () {
      if (showLoader) {
        $('#loading-overlay').fadeOut('slow');
      }
    }
  });
};


$(document).ready(function () {
  loadWSTDashboard({}, true)
});

// Example for WST
$('.wst-card').on('click', function () {
    const type = $(this).data('type');
    const title = $(this).data('title');
    const filters = window.getWSTFilters();

    const $modal = $('#wstModal');
    const $thead = $('#districtWstTable thead');
    const $tbody = $('#districtWstTable tbody');
    const $tfoot = $('#districtWstTable tfoot');

    $('#modalTitle').text(`DISTRICT WISE PROGRESS - ${title} (WATER STORAGE TANK)`);
    $modal.removeClass('hidden').addClass('show');
    $('body').addClass('overflow-hidden');

    // Destroy previous DataTable if exists
    if ($.fn.DataTable.isDataTable('#districtWstTable')) {
        $('#districtWstTable').DataTable().destroy();
    }

    // Clear previous content
    $thead.empty();
    $tbody.empty();
    $tfoot.empty();

    $.ajax({
        url: '/api/wst/district-summary',
        type: 'GET',
        data: { type, ...filters },
        success: function (res) {
            if (!res.success || !res.data.length) {
                $tbody.html('<tr><td colspan="100%">No data found</td></tr>');
                return;
            }

            const data = res.data;
            const allFYs = [...new Set(data.flatMap(d => Object.keys(d.financial_years)))].sort();

            // 1️⃣ Build header
            let theadHtml = '<tr><th>District</th>';
            allFYs.forEach(fy => theadHtml += `<th>${fy}</th>`);
            theadHtml += '<th>Total</th></tr>';
            $thead.html(theadHtml);

            // 2️⃣ Build body & compute subtotal
            const subTotal = {};
            let grandTotal = 0;

            data.forEach(d => {
                let row = `<tr><td style="text-align: left !important;">${d.district}</td>`;
                let districtTotal = 0;

                allFYs.forEach(fy => {
                    const val = d.financial_years[fy] || 0;
                    row += `<td>${val}</td>`;
                    districtTotal += val;
                    subTotal[fy] = (subTotal[fy] || 0) + val;
                });

                row += `<td>${districtTotal}</td></tr>`;
                grandTotal += districtTotal;

                $tbody.append(row);
            });

            // 3️⃣ Build footer (Sub Total)
            let footerHtml = '<tr><td>Total</td>';
            allFYs.forEach(fy => footerHtml += `<td>${subTotal[fy]}</td>`);
            footerHtml += `<td>${grandTotal}</td></tr>`;
            $tfoot.html(footerHtml);

            // 4️⃣ Initialize DataTable
            $('#districtWstTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                order: [[1, 'desc']],
                autoWidth: false,
                responsive: true,
                lengthMenu: [5, 10, 25, 50],
                pageLength: 10,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search Districts..."
                },
                columnDefs: [
                    { targets: '_all', className: 'dt-left' } // Left align all cells
                ],
                footerCallback: function (row, data, start, end, display) {
                    // Keep footer at bottom if needed
                }
            });
        },
        error: function () {
            $tbody.html('<tr><td colspan="100%">Failed to fetch data</td></tr>');
        }
    });

    // Close modal
    $('#closeModal').off('click').on('click', function () {
        $modal.addClass('hidden').removeClass('show');
        $('body').removeClass('overflow-hidden');
    });
});



// Close modal buttons
$('#closeModal, #closeModalFooter').on('click', function () {
  const $modal = $('#watercourseModal');
  $modal.removeClass('show');
  $modal.addClass('hidden');
  $('body').removeClass('overflow-hidden');
});


$('.projectShareReleased').on('click', function () {
  openFinancialProgressModal(
    'projectShareReleasedDistrictWise',
    'PROJECT SHARE RELEASED'
  );
});

$('.totalWorkOrderAmount').on('click', function () {
  openFinancialProgressModal(
    'totalWorkOrderAmountDistrictWise',
    'TOTAL WORK ORDER AMOUNT'
  );
});

$('.projectShare').on('click', function () {
  openFinancialProgressModal(
    'projectShareDistrictWise',
    'PROJECT SHARE'
  );
});

$('.farmerShareReceived').on('click', function () {
  openFinancialProgressModal(
    'farmerShareReceivedDistrictWise',
    'FARMERs SHARE RECEIVED'
  );
});

function formatAmount(num) {
  num = Number(num);
  if (num >= 1_000_000_000) return (num / 1_000_000_000).toFixed(2) + 'B';
  if (num >= 1_000_000) return (num / 1_000_000).toFixed(2) + 'M';
  if (num >= 1_000) return (num / 1_000).toFixed(2) + 'K';
  return num.toFixed(2);
}

function openFinancialProgressModal(type, titleText) {

  const $modal = $('#wstModalFP');
  const $thead = $('#districtWstTableFP thead');
  const $tbody = $('#districtWstTableFP tbody');
  const $tfoot = $('#districtWstTableFP tfoot');

  // Set title
  $('#modalTitleFP').text(`FINANCIAL PROGRESS DISTRICT WISE - ${titleText}`);

  // Show modal
  $modal.removeClass('hidden').addClass('show');
  $('body').addClass('overflow-hidden');

  // Destroy old datatable if exists
  if ($.fn.DataTable.isDataTable('#districtWstTableFP')) {
    $('#districtWstTableFP').DataTable().destroy();
  }

  const filters = window.getWSTFilters();
  // Clear table
  $thead.empty();
  $tbody.empty();
  $tfoot.empty();

  $.ajax({
    url: '/api/wst/district-fp-summary',
    type: 'GET',
    data: { type, ...filters },
    success: function (res) {


      if (!res.rows || !res.rows.length) {
        $tbody.html('<tr><td colspan="2">No data found</td></tr>');
        return;
      }

      // Table Header
      $thead.html(`
                <tr>
                    <th>DISTRICT</th>
                    <th>${titleText}</th>
                </tr>
            `);

      // Table Body
      let totalRaw = 0;
      res.rows.forEach(row => {
        // convert string to number for total calculation
        totalRaw += Number(row.amount);

        $tbody.append(`
        <tr>
            <td style="text-align:left">${row.district}</td>
             <td>${formatAmount(row.amount)}</td>
        </tr>
    `);
      });

      // Footer (Total)
      $tfoot.html(`
    <tr>
        <td>Total</td>
        <td>${formatAmount(totalRaw)}</td>
    </tr>
`);


      // Init DataTable
      $('#districtWstTableFP').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        responsive: true,
        autoWidth: false,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        language: {
          search: "_INPUT_",
          searchPlaceholder: "Search District..."
        },
        columnDefs: [
          { className: "text-center", targets: "_all" }
        ]
      });
    },
    error: function () {
      alert('Failed to load financial progress data');
    }
  });

  // Close modal
  $('#closeModalFP').off('click').on('click', function () {
    $modal.addClass('hidden').removeClass('show');
    $('body').removeClass('overflow-hidden');
  });
}
