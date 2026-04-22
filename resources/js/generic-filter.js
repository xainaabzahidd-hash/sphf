import { debounce } from "./delayLoader";
import { fetchDashboardData } from "../js/pages/dashboard"
import { loadFinancialProgress } from "../js/pages/financial-dashboard"
import { fetchMEIEMarkersWithFilters } from "../js/pages/meie"
import { fetchNWMCWithFilters } from "../js/pages/nwmc"

// generic-filter.js

const activeRequests = {};

function runWithAbort(key, requestFn) {    
    if (activeRequests[key]) {
        console.log("req",activeRequests[key]);
        
        activeRequests[key].abort();
    }

    const req = requestFn();

    console.log("type of req", typeof req);
    
    if (req && typeof req.abort === "function") {
        activeRequests[key] = req;
    }
}
$(document).ready(function () {

    const isDashboard = document.querySelector('[data-is-dashboard="true"]');
    const isFinancial = document.querySelector('[data-is-financial="true"]');
    const isWSTDashboard = document.querySelector('[data-is-wst-dashboard=true]');
    const isPLLDashboard = document.querySelector('[data-is-pll-dashboard="true"]');
    const isPLLDatasetDashboard = document.querySelector('[data-is-pllDataSet-dashboard="true"]');
    const isNWMCDashboard = document.querySelector('[data-is-nwmc-dashboard="true"]')
    const isGISWCDashboard = document.querySelector('[data-is-gisWC-dashboard="true"]')
    const isGISWSTDashboard = document.querySelector('[data-is-gisWST-dashboard="true"]')
    const isMEIEDashboard = document.querySelector('[data-is-meie-dashboard="true"]')
    const isMEIEDataSetDashboard = document.querySelector('[data-is-meieDataSet-dashboard="true"]')
    const isWCStuckupDashboard = document.querySelector('[data-is-wc-stuckup-dashboard="true"]')
    // --- Cached Data ---
    let allZones = [];
    let allDivisions = [];
    let allDistricts = [];
    let allTehsils = [];
    let allCanals = [];
    let allSearch = [];

    let allStatus = [];
    let allSurveyType = [];
    let allAcitivityOptions = [];
    let allWcWstNames = []

    // Store selected values for filters
    const selectedValues = {
        "Zone/Unit": [],
        "Division": [],
        "District": [],
        "Tehsil": [],
        "Canal": [],
        "Status": [],
        "Search": [],
        "Financial Year": [],
        "Syrvey Type": [],
        "Activity": [],
        // "WC/WST Name": [],
        'Wst Canal': [],
        'Wst Status': [],
        'Wst Search': [],
    };
    window.getWSTFilters = function () {
        return {
            zones: selectedValues["Zone/Unit"],
            divisions: selectedValues["Division"],
            districts: selectedValues["District"],
            tehsils: selectedValues["Tehsil"],
        };
    };

    window.getPLLFilters = function () {
        return {
            zones: selectedValues["Zone/Unit"],
            divisions: selectedValues["Division"],
            districts: selectedValues["District"],
            tehsils: selectedValues["Tehsil"],
        };
    };
    window.getDashboardFilters = function () {
        return {
            zones: selectedValues["Zone/Unit"],
        };
    };

    // Generic function to populate dropdowns
    function populateDropdown(title, items = [], labelKey = "name", valueKey = "id") {
        const $menuItem = $(`.kt-menu-title:contains(${title})`).closest('.kt-menu-item');
        if (!$menuItem.length) return; // skip if dropdown not on this page

        const $list = $menuItem.find('.dropdown-list');
        $list.empty();

        const prefix = title.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9\-]/g, '');

        // Add "Select All"
        $list.append(`
            <li class="flex items-center px-3 py-2 hover:bg-gray-100">
                <input id="${prefix}-all" type="checkbox" class="filter-all">
                <label for="${prefix}-all" class="ms-2 text-gray-700 text-sm font-medium">Select All</label>
            </li>
        `);

        // Add items
        items.forEach((item, index) => {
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

        // Add scroll to dropdown
        $list.css({
            'max-height': '250px',
            'overflow-y': 'auto',
            'display': 'block'
        });

        const $all = $(`#${prefix}-all`);
        const $items = $list.find('.filter-item');

        // Initialize "Select All" checkbox
        $all.prop("checked", $items.length && $items.filter(":checked").length === $items.length);

        // Event: Select All
        // $all.on("change", function () {
        //     const isChecked = $(this).is(":checked");
        //     $items.prop("checked", isChecked);

        //     // Use updated getSelected to handle "Select All"
        //     selectedValues[title] = getSelected(title);

        //     refreshFilters(title);
        //     fetchDashboardWithFilters();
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
            fetchDashboardWithFilters();
        });

        // Event: Individual item change
        $items.on("change", function () {
            const checkedCount = $items.filter(":checked").length;
            $all.prop("checked", checkedCount === $items.length);
            selectedValues[title] = getSelected(title);
            refreshFilters(title);
            fetchDashboardWithFilters();
        });
    }

    // Get selected IDs for a dropdown
    function getSelected(title) {
        const $menuItem = $(`.kt-menu-title:contains(${title})`).closest(".kt-menu-item");
        const $items = $menuItem.find(".dropdown-list input.filter-item");
        const $checked = $items.filter(":checked");

        // If all items are checked, treat as "no filter" (return empty array)
        if ($checked.length === $items.length) return [];

        return $checked.map((i, el) => $(el).val()).get();
    }


    // Handle cascading filters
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




    // Fetch dashboard data based on filters
    function fetchDashboardWithFilters() {

        const filters = {
            zones: selectedValues["Zone/Unit"],
            divisions: selectedValues["Division"],
            districts: selectedValues["District"],
            tehsils: selectedValues["Tehsil"],
            canals: selectedValues["Canal"],
            status: selectedValues["Status"],
            financialyear: selectedValues['Financial Year'],
            surveyType: selectedValues["Survey Type"],
            activity: selectedValues['Activity'],
            wc_wst_name: selectedValues['Search'],
        };

        if (isDashboard) {
            debounce('dashboard', () => {
                runWithAbort('dashboard', () =>
                    fetchDashboardData(filters, false)
                );
            });
        }

        else if (isFinancial) {
            debounce('financial', () => {
                runWithAbort('financial', () =>
                    loadFinancialProgress(filters.zones, false)
                );
            });
        }

        else if (isWSTDashboard) {
            debounce('wst', () => {
                runWithAbort('wst', () =>
                    loadWSTDashboard(filters, false)
                );
            });
        }

        else if (isPLLDashboard) {
            debounce('pll', () => {
                runWithAbort('pll', () =>
                    fetchPLLDashboard(filters, false)
                );
            });
        }

        else if (isPLLDatasetDashboard) {
            debounce('pll-dataset', () => {
                runWithAbort('pll-dataset', () =>
                    fetchPLLDashboardTableWithFilters(filters, false)
                );
            });
        }


        else if (isNWMCDashboard) {
            debounce('nwmc', () => {
                runWithAbort('nwmc', () =>
                    fetchNWMCWithFilters(filters, false)
                );
            });
        }

        else if (isGISWCDashboard) {
            debounce('gis-wc', () => {
                runWithAbort('gis-wc', () =>
                    fetchWatercourseMarkersWithFilters(filters, false)
                );
            });
        }

        else if (isGISWSTDashboard) {
            debounce('gis-wst', () => {
                runWithAbort('gis-wst', () =>
                    fetchWSTMarkersWithFilters(filters, false)
                );
            });
        }

        else if (isMEIEDashboard) {
            debounce('meie', () => {
                runWithAbort('meie', () =>
                    fetchMEIEMarkersWithFilters(filters, false)
                );
            });
        }

        else if (isMEIEDataSetDashboard) {
            debounce('meie-dataset', () => {
                runWithAbort('meie-dataset', () =>
                    fetchMEDashboardTableWithFilters(filters, false)
                );
            });
        }

        else if (isWCStuckupDashboard) {
            debounce('wc-stuckup', () => {
                runWithAbort('wc-stuckup', () =>
                    fetchWCStuckUpsTableWithFilters(filters, false)
                );
            });
        }
    }



    if (isWCStuckupDashboard) {
        console.log("isWCStuckupDashboard", isWCStuckupDashboard);

        $.get('/api/watercourse/filters', function (res) {

            if (!res.success) return;

            const data = res.data;

            allZones = data.zones;
            allDivisions = data.divisions;
            allDistricts = data.districts;
            allTehsils = data.tehsils;
            allStatus = data.statuses.map(s => ({ name: s, value: s }));

            populateDropdown("Zone/Unit", allZones, 'zone_name');
            populateDropdown("Division", allDivisions, 'division_name');
            populateDropdown("District", allDistricts, 'district_name');
            populateDropdown("Tehsil", allTehsils, 'tehsil_name');
            populateDropdown("Status", allStatus, 'name', 'value');

            // fetchDashboardWithFilters();
        });
    }

    if (isGISWCDashboard) {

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

            // fetchDashboardWithFilters();
        });
    }

    if (isGISWSTDashboard) {


        $.get('/api/wst/filters', function (res) {

            if (!res.success) return;

            const data = res.data;
            console.log("wst filter data", data);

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

            // fetchDashboardWithFilters();
        });
    }


    if (isWSTDashboard) {

        $.get('/api/wst/filters', function (res) {

            if (!res.success) return;

            const data = res.data;
            console.log("wst filter data", data);

            allZones = data.zones;
            allDivisions = data.divisions;
            allDistricts = data.districts;
            allTehsils = data.tehsils;


            populateDropdown("Zone/Unit", allZones, 'zone_name');
            populateDropdown("Division", allDivisions, 'division_name');
            populateDropdown("District", allDistricts, 'district_name');
            populateDropdown("Tehsil", allTehsils, 'tehsil_name');

            const fyOptions = data.financialYear.map(fy => ({ id: fy, name: fy }));
            populateDropdown("Financial Year", fyOptions, 'name', 'id');

            // fetchDashboardWithFilters();
        });
    }

    if (isPLLDashboard || isPLLDatasetDashboard) {

        $.get('/api/pll/filters', function (res) {

            if (!res.success) return;

            const data = res.data;
            console.log("wst filter data", data);

            allZones = data.zones;
            allDivisions = data.divisions;
            allDistricts = data.districts;
            allTehsils = data.tehsils;


            populateDropdown("Zone/Unit", allZones, 'zone_name');
            populateDropdown("Division", allDivisions, 'division_name');
            populateDropdown("District", allDistricts, 'district_name');
            populateDropdown("Tehsil", allTehsils, 'tehsil_name');

            // fetchDashboardWithFilters();
        });
    }

    if (isNWMCDashboard) {

        $.get('/api/nwmc/filters', function (res) {

            if (!res.success) return;

            const data = res.data;
            console.log("wst filter data", data);

            allZones = data.zones;
            allDivisions = data.divisions;
            allDistricts = data.districts;
            allTehsils = data.tehsils;


            populateDropdown("Zone/Unit", allZones, 'zone_name');
            populateDropdown("Division", allDivisions, 'division_name');
            populateDropdown("District", allDistricts, 'district_name');
            populateDropdown("Tehsil", allTehsils, 'tehsil_name');

            // fetchDashboardWithFilters();
        });
    }

    if (isMEIEDashboard) {


        $.get('/api/meie/filters', function (res) {

            if (!res.success) return;

            const data = res.data;
            console.log("wst filter data", data);

            allZones = data.zones;
            allDivisions = data.divisions;
            allDistricts = data.districts;
            allTehsils = data.tehsils;
            allSurveyType = data.surveyTypeOptions,
                allAcitivityOptions = data.activityOptions,
                allWcWstNames = data.wcwstNames.map(name => ({ id: name, name: name }));

            populateDropdown("Zone/Unit", allZones, 'zone_name');
            populateDropdown("Division", allDivisions, 'division_name');
            populateDropdown("District", allDistricts, 'district_name');
            populateDropdown("Tehsil", allTehsils, 'tehsil_name');
            populateDropdown("Survey Type", allSurveyType, 'name', 'id');
            populateDropdown("Activity", allAcitivityOptions, 'name', 'id');
            populateDropdown("Search", allWcWstNames, 'name', 'id');

            // fetchDashboardWithFilters();
        });
    }

    if (isMEIEDataSetDashboard) {


        $.get('/api/meie/filters', function (res) {

            if (!res.success) return;

            const data = res.data;
            console.log("wst filter data", data);

            allZones = data.zones;
            allDivisions = data.divisions;
            allDistricts = data.districts;
            allTehsils = data.tehsils;
            allSurveyType = data.surveyTypeOptions,
                allAcitivityOptions = data.activityOptions,
                allWcWstNames = data.wcwstNames.map(name => ({ id: name, name: name }));

            populateDropdown("Zone/Unit", allZones, 'zone_name');
            populateDropdown("Division", allDivisions, 'division_name');
            populateDropdown("District", allDistricts, 'district_name');
            populateDropdown("Tehsil", allTehsils, 'tehsil_name');
            populateDropdown("Survey Type", allSurveyType, 'name', 'id');
            populateDropdown("Activity", allAcitivityOptions, 'name', 'id');
            populateDropdown("Search", allWcWstNames, 'name', 'id');

            // fetchDashboardWithFilters();
        });
    }

    if (isDashboard || isFinancial) {
        $.get('/api/zone/list', function (res) {

            if (!res.success) return;

            // const data = res.data;
            const customOrder = ['Punjab', 'KP', 'Balochistan', 'GB', 'AJK', 'ICT'];
            // Sort data according to custom order
            const data = res.data.sort((a, b) => {
                let indexA = customOrder.indexOf(a.zone_name);
                let indexB = customOrder.indexOf(b.zone_name);

                // Unknown zones go last
                if (indexA === -1) indexA = 999;
                if (indexB === -1) indexB = 999;

                return indexA - indexB;
            });
            populateDropdown("Zone/Unit", data, 'zone_name');

            // fetchDashboardWithFilters();
        });
    }


    // function loadFinancialYears() {
    //     const filters = {
    //         zones: selectedValues["Zone/Unit"],
    //         divisions: selectedValues["Division"],
    //         districts: selectedValues["District"],
    //         tehsils: selectedValues["Tehsil"]
    //     };

    //     $.get('/api/financial-years/list', filters).done(function (res) {
    //         console.log("res", res);

    //         // Each item is already a string
    //         const fyOptions = res.data.map(fy => ({ id: fy, name: fy }));
    //         populateDropdown("Financial Year", fyOptions, 'name', 'id');

    //     }).fail(function (xhr, status, error) {
    //         console.error("Financial Years API error:", error);
    //     });
    // }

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
        refreshFilters("Zone/Unit"); // This will cascade to Division, District, Tehsil

        // Fetch data after reset
        fetchDashboardWithFilters();
    });


});
