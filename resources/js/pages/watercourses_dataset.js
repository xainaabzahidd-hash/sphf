import '../app.js';
import { debounce } from '../delayLoader.js';
// import { debounce } from '../delayLoader.js';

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
let wcDataTable;
$(document).ready(function () {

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

    wcDataTable = $('#wc_dataset_table').DataTable({
        paging: true,
        searching: false,
        ordering: true,
        info: false,
        lengthChange: false,
        pageLength: 20,
        createdRow: function (row, data, dataIndex) {
            if (dataIndex % 2 === 0) {
                $(row).addClass('bg-white-100');
            } else {
                $(row).addClass('bg-blue-100');
            }
        }
    });
});


function fetchDashboardWithFilters(showLoader = true) {
    if (showLoader) {
        $('#loading-overlay').fadeIn('fast');
    }
    $.ajax({
        url: '/watercourses/dataset', // Your API route
        type: 'GET',
        data: getSelectedFilters(),
        success: function (res) {
            if (res.success) {
                populateTable(res.data);
            } else {
                console.error('Error fetching data', res.message);
            }
        },
        error: function (err) {
            console.error('AJAX error', err);
        },
        complete: function () {
            if (showLoader) {
                $('#loading-overlay').fadeOut('slow');
            }
        }
    });
}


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
    //     const isChecked = $(this).is(":checked");
    //     $items.prop("checked", isChecked);
    //     selectedValues[title] = getSelected(title);
    //     refreshFilters(title);
    //     // fetchDashboardWithFilters(false);
    //     debounce('watercourseDataSet', () => fetchDashboardWithFilters(false), 1000);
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
        debounce('watercourseDataSet', () => fetchDashboardWithFilters(false), 1000);
    });

    $items.on("change", function () {
        const checkedCount = $items.filter(":checked").length;
        $all.prop("checked", checkedCount === $items.length);
        selectedValues[title] = getSelected(title);
        refreshFilters(title);
        // fetchDashboardWithFilters(false);
        debounce('watercourseDataSet', () => fetchDashboardWithFilters(false), 1000);
    });
}



// Get selected IDs
function getSelected(title) {
    const $menuItem = $(`.kt-menu-title:contains(${title})`).closest(".kt-menu-item");
    const $items = $menuItem.find(".dropdown-list input.filter-item");
    const $checked = $items.filter(":checked");

    // If all items are checked, treat as "no filter" (return empty array)
    if ($checked.length === $items.length) return [];

    return $checked.map((i, el) => $(el).val()).get();
}

function getSelectedFilters() {
    return {
        zone: selectedValues["Zone/Unit"] || [],
        division: selectedValues["Division"] || [],
        district: selectedValues["District"] || [],
        tehsil: selectedValues["Tehsil"] || [],
        canal: selectedValues["Canal"] || [],
        scheme_name: selectedValues["Search"] || [],
        status: selectedValues["Status"] || []
    };
}

function populateTable(data) {
    const table = $('#wc_dataset_table').DataTable();

    wcDataTable.clear();

    data.forEach((wc, index) => {
        table.row.add([
            index + 1,
            wc.zone_name,
            wc.division_name,
            wc.district_name,
            wc.tehsil_name,
            wc.scheme_name,
            wc.irrigation_type,
            wc.coordinates,
            wc.total_length,
            wc.sanction_lining_length ?? '-',
            wc.lining_length,
            wc.commencement_date ?? '-',
            wc.completion_date ?? '-',
            wc.status
        ]);
    });

    wcDataTable.draw();
}

$(document).ready(function () {

    // const statusOptions = [
    //     { name: "1st Milestone", value: "1st Milestone" },
    //     { name: "2nd Milestone", value: "2nd Milestone" },
    //     { name: "TS Pending", value: "TS Pending" },
    //     { name: "Work Order Issued", value: "Work Order Issued" }
    // ];
    // $.when(
    //     $.get('/api/zone/list'),
    //     $.get('/api/division/list'),
    //     $.get('/api/district/list'),
    //     $.get('/api/tehsil/list'),
    //     $.get('/api/irrigation/sources'),
    //     $.get('/api/watercourse/list')
    // ).done(function (zoneRes, divRes, distRes, tehsilRes, canalRes, searchRes) {
    //     allZones = zoneRes[0].data;
    //     allDivisions = divRes[0].data;
    //     allDistricts = distRes[0].data;
    //     allTehsils = tehsilRes[0].data;
    //     allCanals = canalRes[0].data;
    //     allSearch = searchRes[0].data;


    //     const schemeItems = allSearch.map(name => ({ scheme_name: name, id: name }));

    //     populateDropdown("Search", schemeItems, 'scheme_name', 'id');
    //     populateDropdown("Zone/Unit", allZones, 'zone_name');
    //     populateDropdown("Division", allDivisions, 'division_name');
    //     populateDropdown("District", allDistricts, 'district_name');
    //     populateDropdown("Tehsil", allTehsils, 'tehsil_name');
    //     populateDropdown("Canal", allCanals, 'distri', 'distri');
    //     populateDropdown("Status", statusOptions, 'name', 'value');

    //     fetchDashboardWithFilters(true);
    // });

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