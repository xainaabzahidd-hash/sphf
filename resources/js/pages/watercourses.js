
import '../app.js';
import { renderBarChart, renderVerticalBarChart, renderBarChartWatercourses } from '../charts/bar-chart.js';
import { renderDonutChart2 } from '../charts/donut-chart.js';
import { debounce } from '../delayLoader.js';

let allZones = [];
let allDivisions = [];
let allDistricts = [];
let allTehsils = [];
let allCanals = [];
let allSearch = [];
let allStatus = [];

// Store selected values
const selectedValues = {
  "Zone/Unit": [],
  "Division": [],
  "District": [],
  "Tehsil": [],
  'Canal': [],
  "Status": [],
  'Search': []
};

let areaChart = null; // store ApexCharts instance for area chart
let monthlyChart = null;
let achievedChart = null;
let donutChart = null;
let releasedChart = null;

const activeRequests = {};

function runWithAbort(key, requestFn) {
  if (activeRequests[key]) {
    console.log("req", activeRequests[key]);

    activeRequests[key].abort();
  }

  const req = requestFn();

  console.log("type of req", typeof req);

  if (req && typeof req.abort === "function") {
    activeRequests[key] = req;
  }
}

// Generic function to populate dropdowns
function populateDropdown(title, items = [], labelKey = "name", valueKey = "id") {
  const $menuItem = $(`.kt-menu-title:contains(${title})`).closest('.kt-menu-item');
  const $list = $menuItem.find('.dropdown-list');
  $list.empty();

  const prefix = title.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9\-]/g, '');

  // Add Select All
  $list.append(`
        <li class="flex items-center px-3 py-2 hover:bg-gray-100">
            <input id="${prefix}-all" type="checkbox" class="filter-all">
            <label for="${prefix}-all" class="ms-2 text-gray-700 text-sm font-medium">Select All</label>
        </li>
    `);

  // Add items
  $.each(items, function (index, item) {
    const inputId = `${prefix}-${index}`;
    const label = item[labelKey];
    const value = item[valueKey];
    $list.append(`
            <li class="flex items-center px-3 py-2 hover:bg-gray-100">
                <input type="checkbox" id="${inputId}" value="${value}" class="filter-item" checked>
                <label for="${inputId}" class="ms-2 text-gray-700 text-sm font-medium">${label}</label>
            </li>
        `);
  });

  // --- Force scroll ---
  $list.css({
    'max-height': '250px',   // max height of dropdown
    'overflow-y': 'auto',    // vertical scroll
    'display': 'block'       // ensure list is visible
  });

  const $all = $(`#${prefix}-all`);
  const $items = $list.find(".filter-item");

  $all.prop("checked", $items.length && $items.filter(":checked").length === $items.length);

  // $all.on("change", function () {
  //   const isChecked = $(this).is(":checked");
  //   $items.prop("checked", isChecked);
  //   selectedValues[title] = getSelected(title);
  //   refreshFilters(title);

  //   // fetchDashboardWithFilters(false);
  //   debounce('watercourse', () => fetchDashboardWithFilters(false), 1000);
  // });
  $all.on("change", function () {
    const isChecked = $(this).is(":checked");
    $items.prop("checked", isChecked);

    selectedValues[title] = getSelected(title);

    // --- CLEAR CHILD FILTERS IF PARENT IS "ALL SELECTED" ---
    if (selectedValues[title].length === 0) {
      if (title === "Zone/Unit") {
        selectedValues["Division"] = [];
        selectedValues["District"] = [];
        selectedValues["Tehsil"] = [];
      } else if (title === "Division") {
        selectedValues["District"] = [];
        selectedValues["Tehsil"] = [];
      } else if (title === "District") {
        selectedValues["Tehsil"] = [];
      }
    }

    refreshFilters(title);
    // debounce('watercourse', () => fetchDashboardWithFilters(false), 1000);

    debounce('watercourse', () => {
      runWithAbort('watercourse', () => fetchDashboardWithFilters(false));
    }, 1500);

  });


  $items.on("change", function () {
    const checkedCount = $items.filter(":checked").length;
    $all.prop("checked", checkedCount === $items.length);
    selectedValues[title] = getSelected(title);
    refreshFilters(title);

    // fetchDashboardWithFilters(false);
    // debounce('watercourse', () => fetchDashboardWithFilters(false), 1000);
    debounce('watercourse', () => {
      runWithAbort('watercourse', () => fetchDashboardWithFilters(false));
    }, 1500);
  });
}



// Get selected IDs
// function getSelected(title) {
//   return $(`.kt-menu-title:contains(${title})`)
//     .closest(".kt-menu-item")
//     .find(".dropdown-list input.filter-item:checked")
//     .map((i, el) => $(el).val())
//     .get();
// }
function getSelected(title) {
  const $menuItem = $(`.kt-menu-title:contains(${title})`).closest(".kt-menu-item");
  const $items = $menuItem.find(".dropdown-list input.filter-item");
  const $checked = $items.filter(":checked");

  // If all items are checked, treat as "no filter" (return empty array)
  if ($checked.length === $items.length) return [];

  return $checked.map((i, el) => $(el).val()).get();
}

// Refresh dependent filters
function refreshFilters(changed) {
  if (changed === "Zone/Unit") {
    const selectedZones = selectedValues["Zone/Unit"].map(String);

    // Filter divisions based on selected zones
    const filteredDivisions = selectedZones.length
      ? allDivisions.filter(d => selectedZones.includes(d.zone_id?.toString()))
      : allDivisions.slice();
    populateDropdown("Division", filteredDivisions, 'division_name');

    // Filter districts based on filtered divisions
    const filteredDivisionIds = filteredDivisions.map(d => d.id.toString());
    const filteredDistricts = filteredDivisionIds.length
      ? allDistricts.filter(d => filteredDivisionIds.includes(d.division_id?.toString()))
      : allDistricts.slice();
    populateDropdown("District", filteredDistricts, 'district_name');

    // Filter tehsils based on filtered districts
    const filteredDistrictIds = filteredDistricts.map(d => d.id.toString());
    const filteredTehsils = filteredDistrictIds.length
      ? allTehsils.filter(t => filteredDistrictIds.includes(t.district_id?.toString()))
      : allTehsils.slice();

    // Preserve previously selected tehsils if they still exist
    const prevTehsils = selectedValues["Tehsil"];
    populateDropdown("Tehsil", filteredTehsils, 'tehsil_name');
    selectedValues["Tehsil"] = filteredTehsils
      .filter(t => prevTehsils.includes(t.id?.toString()))
      .map(t => t.id?.toString());
  }

  if (changed === "Division") {
    const selectedDivisions = selectedValues["Division"].map(String);

    const filteredDistricts = selectedDivisions.length
      ? allDistricts.filter(d => selectedDivisions.includes(d.division_id?.toString()))
      : allDistricts.slice();
    populateDropdown("District", filteredDistricts, 'district_name');

    const filteredDistrictIds = filteredDistricts.map(d => d.id.toString());
    const filteredTehsils = filteredDistrictIds.length
      ? allTehsils.filter(t => filteredDistrictIds.includes(t.district_id?.toString()))
      : allTehsils.slice();

    // Preserve previously selected tehsils
    const prevTehsils = selectedValues["Tehsil"];
    populateDropdown("Tehsil", filteredTehsils, 'tehsil_name');
    selectedValues["Tehsil"] = filteredTehsils
      .filter(t => prevTehsils.includes(t.id?.toString()))
      .map(t => t.id?.toString());
  }

  if (changed === "District") {
    const selectedDistricts = selectedValues["District"].map(String);

    const filteredTehsils = selectedDistricts.length
      ? allTehsils.filter(t => selectedDistricts.includes(t.district_id?.toString()))
      : allTehsils.slice();

    // Preserve previously selected tehsils
    const prevTehsils = selectedValues["Tehsil"];
    populateDropdown("Tehsil", filteredTehsils, 'tehsil_name');
    selectedValues["Tehsil"] = filteredTehsils
      .filter(t => prevTehsils.includes(t.id?.toString()))
      .map(t => t.id?.toString());
  }
}


// Fetch Dashboard with filters
function fetchDashboardWithFilters(showLoader = true) {
  const filters = {
    zones: selectedValues["Zone/Unit"],
    divisions: selectedValues["Division"],
    districts: selectedValues["District"],
    tehsils: selectedValues["Tehsil"],
    status: selectedValues["Status"],
    canals: selectedValues['Canal'],
    search: selectedValues['Search']
  };

  if (showLoader) $('#loading-overlay').fadeIn('fast');

  return $.ajax({
    url: '/api/dashboard/new/watercourse',
    type: 'GET',
    dataType: 'json',
    data: filters,
    success: function (response) {
      if (!response.success) return;


      const data = response.data;

      const fmt = n => Number(n || 0).toLocaleString('en-US');

      $('#pc1Targets').text(fmt(data.PC1Target));
      $('#AWPBTargets').text(fmt(data.AWPBTarget));

      
      // $('#pc1Targets').text(data.PC1Target.toLocaleString());
      // $('#AWPBTargets').text(data.AWPBTarget.toLocaleString());
      
      // Update stats
      $('#totalWatercourse').text(fmt(data.totalWatercourse));
      $('#pendingWatercourse').text(fmt(data.pendingWatercourse));
      $('#firstMilestone').text(fmt(data.firstMilestone));
      $('#secondMilestone').text(fmt(data.secondMilestone));
      $('#atWODstage').text(fmt(data.atWODstage));
      $('#WODpending').text(fmt(data.WODpending));
      $('#avgDaysTSToFCR').text(data.avgDaysTSToFCR ? fmt(data.avgDaysTSToFCR) : '0');
      $('#avgLengthOfWC').text(data.avgLengthOfWC ? fmt(data.avgLengthOfWC) : '0');
      $('#avgLiningLengthOfWC').text(data.avgLiningLengthOfWC ? fmt(data.avgLiningLengthOfWC) : '0');
      $('#CCA_').text(data.CCA_ ? fmt(data.CCA_) : '0');
      $('#LPS').text(data.LPS ? fmt(data.LPS) : '0');
      $('#avgLiningCostPerMeter').text(data.avgLiningCostPerMeter ? fmt(data.avgLiningCostPerMeter) : '0');
      $('#totalReleasedAmount').text(data.totalReleasedAmount ? `Rs${data.totalReleasedAmount}` : "Rs0");
      $('#totalVerifiedAmount').text(data.totalVerifiedAmount ? `Rs${data.totalVerifiedAmount}` : "Rs0");

      // Monthly Watercourses Chart
      // Monthly Watercourses Chart
      if (monthlyChart) monthlyChart.destroy();
      const months = ['M01-Jul', 'M02-Aug', 'M03-Sep', 'M04-Oct', 'M05-Nov', 'M06-Dec', 'M07-Jan', 'M08-Feb', 'M09-Mar', 'M10-Apr', 'M11-May', 'M12-Jun'];
      const colors = ['#ff9800', '#1b5e20', '#fdd835', '#4caf50', '#f44336'];
      const formattedSeries = data.monthlyWatercourses.map(item => ({
        ...item,
        name: `${item.name.split('-')[0]}-${item.name.split('-')[1].slice(2)}`
      }));
      monthlyChart = new ApexCharts(document.querySelector("#monthlyPerformanceChart"), {
        series: formattedSeries,
        chart: { type: 'bar', height: 400, toolbar: { show: false } },
        colors: colors,
        plotOptions: { bar: { horizontal: false, columnWidth: '60%', borderRadius: 3 } },
        dataLabels: { enabled: false },
        stroke: { show: true, width: 2, colors: ['transparent'] },
        xaxis: { categories: months, labels: { style: { fontSize: '13px', fontWeight: 500, fontFamily: 'Open Sans !important' } } },
        yaxis: { labels: { formatter: val => val, style: { fontSize: '13px', fontWeight: 500, fontFamily: 'Open Sans !important' } } },
        fill: { opacity: 1 },
        legend: { position: 'bottom', horizontalAlign: 'center', fontSize: '13px', fontWeight: 600, fontFamily: 'Open Sans' },
        tooltip: {
          shared: true, intersect: false, style: {
            fontSize: '13px',
            fontFamily: 'Open Sans'
          },
        }
      });
      monthlyChart.render();

      // Achieved Watercourses Chart
      if (achievedChart) achievedChart.destroy();
      const wcData = data.achievedWC || [];
      const labels = wcData.map(item => {
        const [start, end] = item.financial_year.split('-');
        return `${start}-${end.slice(-2)}`; // "2019-20"
      });

      const targetsData = wcData.map(item => Number(item.pc1_target));
      const achievedData = wcData.map(item => Number(item.achieved));

      achievedChart = new ApexCharts(document.querySelector("#watercourseChart"), {
        series: [
          { name: 'Targets', data: targetsData },
          { name: 'Achieved', data: achievedData }
        ],
        chart: { type: 'bar', height: 350, toolbar: { show: false } },
        colors: ['#b71c1c', '#2e7d32'],
        plotOptions: { bar: { horizontal: false, columnWidth: '75%', borderRadius: 3, endingShape: 'rounded', dataLabels: { position: 'top' } } },
        dataLabels: { enabled: true, formatter: val => val.toLocaleString(), offsetY: -30, style: { fontSize: '13px', colors: ['#000'] } },
        xaxis: { categories: labels, axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { fontSize: '13px', colors: '#000' } } },
        yaxis: { labels: { formatter: val => val >= 1000 ? (val / 1000) + 'K' : val, style: { fontSize: '13px', colors: '#000' } }, min: 0 },
        grid: { borderColor: '#e0e0e0', strokeDashArray: 3 },
        tooltip: {
          custom: function ({ series, seriesIndex, dataPointIndex, w }) {
            const target = series[0][dataPointIndex];
            const achieved = series[1][dataPointIndex];
            const achievedPercent =
              target > 0 ? ((achieved / target) * 100).toFixed(1) : 0;

            const year = w.globals.labels[dataPointIndex];
            return `
                <div style="background:#fff; padding:10px 14px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.15); min-width:140px;">
                    <div style="font-weight:700; margin-bottom:6px;">${year}</div>
                    <div style="display:flex; justify-content:space-between; align-items:center; font-size:18px; margin-bottom:3px;">
                        <span><span style="display:inline-block;width:10px;height:10px;background:#b71c1c;margin-right:6px;"></span>Targets:</span>
                        <span style="font-weight:600;">${target.toLocaleString()}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center; font-size:18px; margin-bottom:3px;">
                        <span><span style="display:inline-block;width:10px;height:10px;background:#2e7d32;margin-right:6px;"></span>Achieved:</span>
                        <span style="font-weight:600;">${achieved.toLocaleString()}</span>
                    </div>
                </div>
            `;
          }
        },
        legend: {
          fontSize: '18px',
          fontWeight: 600,
          fontFamily: 'Open Sans',
        },
      });
      achievedChart.render();

      // Lining Area Chart
      if (areaChart) areaChart.destroy();
      const formattedLabels = data.liningCategories.map(fy => {
        const [start, end] = fy.split('-');
        return `${start}-${end.slice(2)}`;
      });
      areaChart = new ApexCharts(document.querySelector("#targetLineChart"), {
        series: data.liningSeries,
        chart: { type: 'area', height: 350, toolbar: { show: false } },
        colors: ['#FF9800', '#F7C32E', '#FFC107', '#14776D', '#9C27B0', '#00BCD4', '#F44336', '#9E9D24', '#795548', '#607D8B'],
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 0.4, opacityFrom: 0.3, opacityTo: 0.1, stops: [0, 100] } },
        xaxis: { categories: formattedLabels, labels: { style: { fontSize: '12px', fontFamily: 'Open Sans' } } },
        yaxis: { labels: { formatter: val => val >= 1000 ? (val / 1000).toFixed(1) + 'K' : val, style: { fontFamily: 'Open Sans' } } },
        legend: { position: 'bottom', horizontalAlign: 'center', fontSize: '13px', fontWeight: 600, fontFamily: 'Open Sans' },
        tooltip: {
          style: {
            fontSize: '13px',
            fontFamily: 'Open Sans'
          }
        },
      });
      areaChart.render();

      // Lining Donut Chart
      if (donutChart) donutChart.destroy();
      // const donutColors = ['#F7C32E', '#14776D', '#2196F3', '#E91E63', '#9E9E9E', '#4CAF50', '#607D8B', '#FF9800', '#9C27B0', '#795548'];
      const donutColors = ['#FF9800', '#F7C32E', '#FFC107', '#14776D', '#9C27B0', '#00BCD4', '#F44336', '#9E9D24', '#795548', '#607D8B'];
      donutChart = new ApexCharts(document.querySelector("#targetDonutChart"), {
        series: data.liningPercentSeries,
        chart: { type: 'donut', height: 280 },
        labels: data.liningLabels,
        colors: donutColors,
        legend: false,
        tooltip: {
          style: {
            fontSize: '13px',
            fontFamily: 'Oswald'
          }
        },
        plotOptions: {
          pie: {
            donut: {
              size: '45%',
            }
          }
        },
        dataLabels: {
          enabled: true,
          style: {
            fontWeight: '400'
          }
        },

      });
      donutChart.render();


      // Release Amount chart
      if (releasedChart) releasedChart.destroy();

      if (data.releasedAmountByFY && data.releasedAmountByFY.length) {
        const releasedLabels = data.releasedAmountByFY.map(item => item.financial_year.split('-')[0] + '-' + item.financial_year.split('-')[1].slice(2));
        // const releasedLabels = data.releasedAmountByFY.map(item => item.financial_year);
        const releasedData = data.releasedAmountByFY.map(item => item.total_released);

        releasedChart = new ApexCharts(document.querySelector("#watercourseChart_2"), {
          series: [{ name: 'Released Amount', data: releasedData }],
          chart: { type: 'bar', height: 450, toolbar: { show: false } },
          colors: ['#1565c0'],
          xaxis: {
            categories: releasedLabels,
            labels: {
              show: true,
              rotate: -45,
              rotateAlways: true,
              hideOverlappingLabels: false,
              style: { fontSize: '13px', fontFamily: 'Open Sans' }
            }
          },
          yaxis: {
            labels: {
              formatter: function (val) {
                if (val >= 1_000_000_000) return (val / 1_000_000_000).toFixed(1) + 'B';
                if (val >= 1_000_000) return (val / 1_000_000).toFixed(1) + 'M';
                if (val >= 1_000) return (val / 1_000).toFixed(1) + 'K';
                return val;
              },
              style: { fontSize: '13px', colors: '#000', fontFamily: 'Open Sans', }
            },
            min: 0,
            title: { text: '' }
            // labels: { formatter: val => val.toLocaleString() },
            // min: 0
          },
          dataLabels: { enabled: false },
          tooltip: {
            style: {
              fontSize: '18px',
              fontFamily: 'Open Sans'
            }
          }
        });

        releasedChart.render();
      }

      if (showLoader) $('#loading-overlay').fadeOut('slow');

    },
    error: function (err) {
      console.error('Failed to fetch dashboard', err);
      if (showLoader) $('#loading-overlay').fadeOut('slow');
    }
  });
}

// --- Initialize ---
// $(document).ready(function () {

//   // const statusOptions = [
//   //   { name: "1st Milestone", value: "1st Milestone" },
//   //   { name: "2nd Milestone", value: "2nd Milestone" },
//   //   { name: "TS Pending", value: "TS Pending" },
//   //   { name: "Work Order Issued", value: "Work Order Issued" }
//   // ];
//   $.when(
//     $.get('/api/zone/list'),
//     $.get('/api/division/list'),
//     $.get('/api/district/list'),
//     $.get('/api/tehsil/list'),
//     $.get('/api/irrigation/sources'),
//     $.get('/api/watercourse/list'),
//     $.get('/api/wc/status/list')
//   ).done(function (zoneRes, divRes, distRes, tehsilRes, canalRes, searchRes, statusRes) {
//     allZones = zoneRes[0].data;
//     allDivisions = divRes[0].data;
//     allDistricts = distRes[0].data;
//     allTehsils = tehsilRes[0].data;
//     allCanals = canalRes[0].data;
//     allSearch = searchRes[0].data;
//     allStatus = statusRes[0].statusOptions.map(s => ({ name: s, value: s }));




//     const schemeItems = allSearch.map(name => ({ scheme_name: name, id: name }));

//     populateDropdown("Search", schemeItems, 'scheme_name', 'id');
//     populateDropdown("Zone/Unit", allZones, 'zone_name');
//     populateDropdown("Division", allDivisions, 'division_name');
//     populateDropdown("District", allDistricts, 'district_name');
//     populateDropdown("Tehsil", allTehsils, 'tehsil_name');
//     populateDropdown("Canal", allCanals, 'distri', 'distri');
//     populateDropdown("Status", allStatus, 'name', 'value');
//     fetchDashboardWithFilters(true); // initial load
//   });
// });

$('.watercourse-card').on('click', function () {
  const type = $(this).data('type');
  const title = $(this).data('title');

  $('#modalTitle').text(`DISTRICT WISE PROGRESS - ${title} (WATERCOURSES)`);

  // $('#modalTitle').text('DISTRICT WISE PROGRESS - COMPLETED (WATERCOURSES)');

  const $modal = $('#watercourseModal');
  const $thead = $('#districtWatercourseTable thead');
  const $tbody = $('#districtWatercourseTable tbody');
  const $tfoot = $('#districtWatercourseTable tfoot');

  $modal.removeClass('hidden').addClass('show');
  $('body').addClass('overflow-hidden');

  // Destroy previous table if exists
  if ($.fn.DataTable.isDataTable('#districtWatercourseTable')) {
    $('#districtWatercourseTable').DataTable().destroy();
  }

  $thead.empty();
  $tbody.empty();
  $tfoot.empty();

  $.ajax({
    url: '/api/watercourse/district-fy-summary',
    type: 'GET',
    data: {
      type: type,
      zones: selectedValues["Zone/Unit"],
      divisions: selectedValues["Division"],
      districts: selectedValues["District"],
      tehsils: selectedValues["Tehsil"],
      canals: selectedValues["Canal"],
      status: selectedValues["Status"],
      search: selectedValues["Search"]
    },
    success: function (res) {
      if (!res.success || !res.data.length) {
        $tbody.html('<tr><td colspan="100%">No data found</td></tr>');
        return;
      }

      const data = res.data;
      const allFYs = [...new Set(data.flatMap(d => Object.keys(d.financial_years)))].sort();

      // Build table header
      let theadHtml = '<tr><th>District</th>';
      allFYs.forEach(fy => { theadHtml += `<th>${fy}</th>`; });
      theadHtml += '<th>Total</th></tr>';
      $thead.html(theadHtml);

      // Build table body & calculate subtotal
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

      // Build footer for Sub Total
      let footerHtml = '<tr><td>Total</td>';
      allFYs.forEach(fy => footerHtml += `<td>${subTotal[fy]}</td>`);
      footerHtml += `<td>${grandTotal}</td></tr>`;
      $tfoot.html(footerHtml);

      // Initialize DataTable
      $('#districtWatercourseTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        autoWidth: false,
        responsive: true,
        lengthMenu: [5, 10, 25, 50],
        pageLength: 10,
        language: {
          search: "_INPUT_",
          searchPlaceholder: "Search Districts..."
        },
        columnDefs: [
          { className: "text-center", targets: "_all" }
        ],
        footerCallback: function () {
          // optional: recalc subtotal dynamically on page change, sort, or search
        }
      });
    },
    error: function () {
      alert('Failed to fetch district summary');
    }
  });

  // Close modal
  $('#closeModal').off('click').on('click', function () {
    $modal.addClass('hidden').removeClass('show');
    $('body').removeClass('overflow-hidden');
  });
});

    $('#reset-filters').on('click', function () {
        console.log("Resetting all filters...");

        // Clear selectedValues
        for (let key in selectedValues) {
            selectedValues[key] = [];
        }

        // Reset all dropdowns
        const $allCheckboxes = $('.dropdown-list input.filter-item, .dropdown-list input.filter-all');
        $allCheckboxes.prop('checked', true);

        // Refresh dropdowns to show full list
        refreshFilters("Zone/Unit"); // This will cascade to Division, District, Tehsil

        // Fetch data after reset
        fetchDashboardWithFilters();
    });


// Close modal buttons
$('#closeModal, #closeModalFooter').on('click', function () {
  const $modal = $('#watercourseModal');
  $modal.removeClass('show');
  $modal.addClass('hidden');
  $('body').removeClass('overflow-hidden');
});



$(document).ready(function () {

  $.get('/api/watercourse/filters', function (res) {

    if (!res.success) return;

    const data = res.data;

    allZones = data.zones;
    allDivisions = data.divisions;
    allDistricts = data.districts;
    allTehsils = data.tehsils;
    allCanals = data.canals;
    allSearch = data.search;
    allStatus = data.statuses.map(s => ({ name: s, value: s }));

    const schemeItems = allSearch.map(name => ({
      scheme_name: name,
      id: name
    }));

    populateDropdown("Search", schemeItems, 'scheme_name', 'id');
    populateDropdown("Zone/Unit", allZones, 'zone_name');
    populateDropdown("Division", allDivisions, 'division_name');
    populateDropdown("District", allDistricts, 'district_name');
    populateDropdown("Tehsil", allTehsils, 'tehsil_name');
    populateDropdown("Canal", allCanals, 'distri', 'distri');
    populateDropdown("Status", allStatus, 'name', 'value');

    fetchDashboardWithFilters(true);
  });
});

$('.totalReleasedAmount').on('click', function () {
  openFinancialProgressModal(
    'releasedAmountDistrictWise',
    'RELEASED AMOUNT'
  );
});

$('.totalVerifiedAmount').on('click', function () {
  openFinancialProgressModal(
    'verifiedAmountDistrictWise',
    'FCR / VERIFIED AMOUNT'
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

  const $modal = $('#watercourseModalFP');
  const $thead = $('#districtWatercourseTableFP thead');
  const $tbody = $('#districtWatercourseTableFP tbody');
  const $tfoot = $('#districtWatercourseTableFP tfoot');
  
  // Set title
  $('#modalTitleFP').text(`FINANCIAL PROGRESS DISTRICT WISE - ${titleText}`);

  // Show modal
  $modal.removeClass('hidden').addClass('show');
  $('body').addClass('overflow-hidden');

  // Destroy old datatable if exists
  if ($.fn.DataTable.isDataTable('#districtWatercourseTableFP')) {
    $('#districtWatercourseTableFP').DataTable().destroy();
  }

  // Clear table
  $thead.empty();
  $tbody.empty();
  $tfoot.empty();

  $.ajax({
    url: '/api/watercourse/district-fp-summary',
    type: 'GET',
    data: {
      type: type,
      zones: selectedValues["Zone/Unit"],
      divisions: selectedValues["Division"],
      districts: selectedValues["District"],
      tehsils: selectedValues["Tehsil"],
      canals: selectedValues["Canal"],
      status: selectedValues["Status"],
      search: selectedValues["Search"]
    },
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
      $('#districtWatercourseTableFP').DataTable({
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
