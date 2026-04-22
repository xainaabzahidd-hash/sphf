import '../app.js';
import { debounce } from '../delayLoader.js';
import { fetchMEIEMarkersWithFilters } from './meie.js';

let allZones = [];
let allDivisions = [];
let allDistricts = [];
let allTehsils = [];
let allsurveyTypeOptions = [];
let allactivityOptions = [];
let allSearch = [];

// Store selected values
const selectedValues = {
    "Zone/Unit": [],
    "Division": [],
    "District": [],
    "Tehsil": [],
    "Survey Type": [],
    "Activity": [],
    "Search": []
};

const activeRequests = {};
const isMEIEDashboard = document.querySelector('[data-is-meie-dashboard="true"]')
const isMEIEDataSetDashboard = document.querySelector('[data-is-meieDataSet-dashboard="true"]')

function runWithAbort(key, requestFn) {
    if (activeRequests[key]) {
        activeRequests[key].abort();
    }
    const req = requestFn();
    if (req && typeof req.abort === "function") {
        activeRequests[key] = req;
    }
}
function getSelected(title) {
    const $menuItem = $(`.kt-menu-title:contains(${title})`).closest(".kt-menu-item");
    const $items = $menuItem.find(".dropdown-list input.filter-item");
    const $checked = $items.filter(":checked");
    if ($checked.length === $items.length) return [];
    return $checked.map((i, el) => $(el).val()).get();
}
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

    $list.css({
        'max-height': '250px',
        'overflow-y': 'auto',
        'display': 'block'
    });

    const $all = $(`#${prefix}-all`);
    const $items = $list.find(".filter-item");

    $all.prop("checked", $items.length && $items.filter(":checked").length === $items.length);


    $all.on("change", () => debounce('filters', () => {
        if ($all.is(":checked")) {
            // Parent "Select All" is checked
            selectedValues[title] = []; // means "all selected"

            // Reset child selections
            const children = {
                "Zone/Unit": ["Division", "District", "Tehsil", "Survey Type", "Activity", "Search"],
                "Division": ["District", "Tehsil", "Survey Type", "Activity", "Search"],
                "District": ["Tehsil", "Survey Type", "Activity", "Search"],
                "Tehsil": ["Survey Type", "Activity", "Search"],
                "Survey Type": ["Activity", "Search"],
                "Activity": ["Search"]
            };
            (children[title] || []).forEach(child => selectedValues[child] = []);

            // Fetch backend for updated filters and then populate children
            fetchFiltersFromBackend(title);

            // Fetch dashboard
            runWithAbort('meie', () => fetchDashboardWithFilters(false));
        } else {
            // Parent partially checked, fetch normal filtered children
            selectedValues[title] = getSelected(title);
            fetchFiltersFromBackend(title);
            runWithAbort('meie', () => fetchDashboardWithFilters(false));
        }
    }));



    $items.on("change", () => debounce('filters', () => {
        selectedValues[title] = getSelected(title);
        fetchFiltersFromBackend(title);
        runWithAbort('meie', () => fetchDashboardWithFilters(false));
    }));




}
// --- Preserve previous selection while populating dropdown ---
function preserveAndPopulate(title, items, labelKey, valueKey = "id") {
     const prevSelected = (selectedValues[title] || []).map(String);

    const isChecked = prevSelected.length === 0
        ? false // optional: default false or true for initial load
        : prevSelected.includes(value);

    populateDropdown(title, items, labelKey, valueKey);
    const validIds = items.map(i => String(i[valueKey]));
    selectedValues[title] = prevSelected.filter(v => validIds.includes(v));
}

// --- Fetch filters from backend based on selected values ---
let filterRequestCounter = 0;

function fetchFiltersFromBackend(changedFilter) {
    const currentRequest = ++filterRequestCounter;

    return $.get('/api/meie/filters', {
        zones: selectedValues["Zone/Unit"],
        divisions: selectedValues["Division"],
        districts: selectedValues["District"],
        tehsils: selectedValues["Tehsil"],
        surveyType: selectedValues["Survey Type"],
        activity: selectedValues["Activity"],
        search: selectedValues["Search"]
    }, function (res) {
        if (!res.success) return;
        if (currentRequest !== filterRequestCounter) return; // discard old responses

        const data = res.data;

        allZones = data.zones || [];
        allDivisions = data.divisions || [];
        allDistricts = data.districts || [];
        allTehsils = data.tehsils || [];
        allsurveyTypeOptions = (data.surveyTypes || []).map(s => ({ id: s, name: s }));
        allactivityOptions = (data.activities || []).map(a => ({ id: a, name: a }));

        allSearch = (data.schemes || []).map(s => ({
            id: s.id,
            name: s.scheme_name
        }));

        // Update selectedValues based on the backend filtered options
        switch (changedFilter) {
            case "Zone/Unit":
                preserveAndPopulate("Division", allDivisions, "division_name");
                preserveAndPopulate("District", allDistricts, "district_name");
                preserveAndPopulate("Tehsil", allTehsils, "tehsil_name");
                preserveAndPopulate("Survey Type", allsurveyTypeOptions);
                preserveAndPopulate("Activity", allactivityOptions, "name", "id");
                preserveAndPopulate("Search", allSearch, "name", "id");
                break;
            case "Division":
                preserveAndPopulate("District", allDistricts, "district_name");
                preserveAndPopulate("Tehsil", allTehsils, "tehsil_name");
                preserveAndPopulate("Survey Type", allsurveyTypeOptions);
                preserveAndPopulate("Activity", allactivityOptions, "name", "id");
                preserveAndPopulate("Search", allSearch, "name", "id");
                break;
            case "District":
                preserveAndPopulate("Tehsil", allTehsils, "tehsil_name");
                preserveAndPopulate("Survey Type", allsurveyTypeOptions);
                preserveAndPopulate("Activity", allactivityOptions, "name", "id");
                preserveAndPopulate("Search", allSearch, "name", "id");
                break;
            case "Tehsil":
                preserveAndPopulate("Survey Type", allsurveyTypeOptions);
                preserveAndPopulate("Activity", allactivityOptions, "name", "id");
                preserveAndPopulate("Search", allSearch, "name", "id");
                break;
            case "Survey Type":
                preserveAndPopulate("Activity", allactivityOptions, "name", "id");
                preserveAndPopulate("Search", allSearch, "name", "id");
                break;
            case "Activity":
                preserveAndPopulate("Search", allSearch, "name", "id");
                break;
            default:
                // Initial load: preserve all
                preserveAndPopulate("Zone/Unit", allZones, "zone_name");
                preserveAndPopulate("Division", allDivisions, "division_name");
                preserveAndPopulate("District", allDistricts, "district_name");
                preserveAndPopulate("Tehsil", allTehsils, "tehsil_name");
                preserveAndPopulate("Survey Type", allsurveyTypeOptions);
                preserveAndPopulate("Activity", allactivityOptions, "name", "id");
                preserveAndPopulate("Search", allSearch, "name", "id");
                break;
        }
    });
}

// --- Fetch Dashboard with filters ---
function fetchDashboardWithFilters(showLoader = true) {
    const filters = {
        zones: selectedValues["Zone/Unit"],
        divisions: selectedValues["Division"],
        districts: selectedValues["District"],
        tehsils: selectedValues["Tehsil"],
        surveyType: selectedValues["Survey Type"],
        activity: selectedValues["Activity"],
        search: selectedValues["Search"]
    };

    if (isMEIEDashboard) {
        runWithAbort('meie', () =>
            fetchMEIEMarkersWithFilters(filters, false)
        );
    }
    if (isMEIEDataSetDashboard) {
        debounce('meie-dataset', () => {
            runWithAbort('meie-dataset', () =>
                fetchMEDashboardTableWithFilters(filters, false)
            );
        });
    }
}

// --- Initialize ---
$(document).ready(function () {
    fetchFiltersFromBackend();
});

// Close modal buttons
$('#closeModal, #closeModalFooter').on('click', function () {
    const $modal = $('#watercourseModal');
    $modal.removeClass('show');
    $modal.addClass('hidden');
    $('body').removeClass('overflow-hidden');
});

// ---------------- RESET FILTERS ----------------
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
    // This will cascade to Division, District, Tehsil

    // Fetch data after reset
    fetchDashboardWithFilters();
    fetchFiltersFromBackend();
});