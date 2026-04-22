@extends('layouts.app')
@section('dashboard-title')
<h3>LASER LAND LEVELING - PROGRESS DASHBOARD</h3>
@endsection
@section('content')
<!-- Inner Navbar -->
<div class="flex items-stretch lg:fixed z-5 top-(--header-height) start-(--sidebar-width) end-5 h-(--navbar-height) mx-5 lg:mx-0 bg-muted"
    id="navbar" style="margin-top: 32px">
    <div class="rounded-t-xl border border-input border-b-input filter-container flex items-stretch grow nav-color">
        <button
            id="reset-filters"
            style="font-size:19px; font-family:Oswald, sans-serif !important"
            class="px-4 text-white flex items-center whitespace-nowrap">
            Reset Filters
        </button>
        <!-- Container -->
        <div class="kt-container-fluid flex justify-center items-stretch gap-5">
            <div class="grid items-stretch">
                <div class="kt-scrollable-x-auto flex items-stretch">
                    <div class="kt-menu gap-5 lg:gap-7.5" data-kt-menu="true" data-is-pll-dashboard="true">

                        <x-dropdown-filter
                            title="Zone/Unit"
                            name="zone"
                            :api="'/api/zone/list'"
                            :options="[]"
                            searchable="true" />

                        <x-dropdown-filter
                            title="Division"
                            name="division"
                            :api="'/api/division/list'"
                            dependsOn="zone"
                            :options="[]"
                            searchable="true" />

                        <x-dropdown-filter
                            title="District"
                            name="district"
                            :api="'/api/district/list'"
                            dependsOn="division"
                            :options="[]"
                            searchable="true" />

                        <x-dropdown-filter
                            title="Tehsil"
                            name="tehsil"
                            :api="'/api/tehsil/list'"
                            dependsOn="district"
                            :options="[]"
                            searchable="true" />

                        {{-- Add other independent filters as needed --}}
                    </div>
                </div>
            </div>
        </div>
        @can('data export')
        <div class="flex items-center ml-auto me-2 export-white">
            <a href="{{ url('/api/export-pll') }}"
                class="export-btn flex items-center gap-2 px-4 py-2 text-black font-semibold rounded-lg shadow-sm hover:shadow-md transition-all duration-200 whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12v8m0 0l-4-4m4 4l4-4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v8" />
                </svg>
                Dataset
            </a>
        </div>
        @endcan
        <!-- End of Container -->
    </div>
</div>
<!-- End of Inner Navbar -->

<!-- Container -->
<div class="kt-container-fluid" style="margin-top: 32px">
    <div class="grid gap-5 lg:gap-7.5 mb-5">
        <!-- begin: grid -->
        <div class="flex justify-between gap-5 lg:gap-7.5 items-stretch">

            <div class="watercourses-section1 lg:col-span-1 space-y-2">
                <div class="kt-card">
                    <div class="kt-card-content watercourses-left-card1 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4>PROJECT TARGETS</h4>
                            <h2 id="projectTargets"></h2>
                        </div>
                    </div>
                </div>

                <div class="kt-card pll-card" data-type="totalPLL" style="cursor: pointer;" data-title="DELIVERED">
                    <div class="kt-card-content watercourses-left-card2 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%; font-size:1.15em !important">DELIVERED:</h4>
                            <h2 id="totalPLL"></h2>
                        </div>
                    </div>
                </div>

                <div class="kt-card pll-card" data-type="totalUnderProcessPLL" style="cursor: pointer;" data-title="UNDER PROCESS">
                    <div class="kt-card-content watercourses-left-card3 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%; font-size:1.15em !important">UNDER PROCESS</h4>
                            <h2 id="totalUnderProcessPLL"></h2>
                        </div>
                    </div>
                </div>

                <div class="kt-card pll-card" data-type="purchaseOrderIssued" style="cursor: pointer;" data-title="PURCHASE ORDER ISSUED">
                    <div class="kt-card-content watercourses-left-card4 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">PURCHASE ORDER ISSUED</h4>
                            <h2 id="purchaseOrderIssued" style="color: #FFB300;">0</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="watercourses-section2 space-y-2">
                <div class="kt-card">
                    <div class="flex justify-center card-head-title" style="background-color: var(--danger-color); color: var(--mono);border-top-left-radius: calc(var(--radius) + 4px); border-top-right-radius: calc(var(--radius) + 4px);">
                        <h3 class="text-center">TARGET vs ACHIEVED</h3>
                    </div>
                    <div class="kt-card-content flex flex-col place-content-center">
                        <div id="watercourseChart" class="w-full h-[450px]"></div>
                    </div>
                </div>
            </div>

            <div class="watercourses-section3 space-y-2">
                <div class="kt-card">
                    <div class="kt-card-content watercourses-right-card1 flex flex-col place-content-center financial-progress">
                        <div class="items-center">
                            <h4>FINANCIAL PROGRESS</h4>
                        </div>
                    </div>
                </div>

                <div class="kt-card projectShareReleased" style="cursor: pointer;">
                    <div class="kt-card-content watercourses-right-card2 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h2 id="projectShareReleased" style="color: var(--mono);">Rs</h2>
                            <div class="text-end" style="width: 50%">
                                <h4>PROJECT SHARE RELEASED</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="kt-card totalWorkOrderAmount" style="cursor: pointer;">
                    <div class="kt-card-content watercourses-right-card3 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h2 id="totalWorkOrderAmount" style="color: var(--mono);">Rs</h2>
                            <div class="text-end" style="width: 50%">
                                <h4>TOTAL WORK ORDER AMOUNT</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4 (style of card 2) -->
                <div class="kt-card projectShare" style="cursor: pointer;">
                    <div class="kt-card-content watercourses-right-card2 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h2 id="projectShare" style="color: var(--mono);">Rs</h2>
                            <div class="text-end" style="width: 50%">
                                <h4>PROJECT SHARE</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 5 (style of card 2) -->
                <div class="kt-card farmerShareReceived" style="cursor: pointer;">
                    <div class="kt-card-content watercourses-right-card2 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h2 id="farmerShareReceived" style="color: var(--mono);">Rs</h2>
                            <div class="text-end" style="width: 50%">
                                <h4>FARMER's SHARE RECEIVED</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- end: grid -->
    </div>
</div>
<!-- End of Container -->

<div id="pllModal" class="model hidden management">
    <div class="modal-content kt-scrollable-y-auto">
        <div class="modal-header">
            <h2 id="modalTitle">District Wise</h2>
            <button id="closePllModal">✕</button>
        </div>
        <div class="modal-body">
            <div class="kt-container-fluid">
                <div class="grid gap-5 lg:gap-1.5 mb-5">
                    <table id="districtPllTable" class="table w-full">
                        <thead>
                            <!-- Dynamic financial-year headers will be inserted here -->
                        </thead>
                        <tbody>
                            <!-- District-wise rows will be inserted here dynamically -->
                        </tbody>
                        <tfoot class="bg-gray-200 font-bold" style="font-weight: 600; background-color:#205C2E !important; color:#fff">
                            <!-- Sub Total row will be inserted here -->
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <!-- Optional footer for close button -->
        <!--
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="closePllModalFooter">Close</button>
        </div>
        -->
    </div>
</div>


<div id="pllModalFP" class="model hidden management">
    <div class="modal-content kt-scrollable-y-auto">
        <div class="modal-header">
            <h2 id="modalTitleFP">Financial Progress District Wise </h2>
            <button id="closeModalFP">✕</button>
        </div>
        <div class="modal-body">
            <div class="kt-container-fluid">
                <div class="grid gap-5 lg:gap-1.5 mb-5">
                    <table id="districtPllTableFP" class="table table-striped table-hover table-bordered w-full">
                        <thead class="bg-primary form-title text-white">
                            <!-- Dynamic financial-year headers inserted here -->
                        </thead>
                        <tbody class="form-body">
                            <!-- District-wise rows inserted dynamically -->
                        </tbody>
                        <tfoot class="bg-gray-200 font-bold" style="font-weight: 600; background-color:#205C2E; color:#fff">
                            <!-- Sub Total row will be inserted here -->
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

<style>
    #pllModal .modal-body,
    #pllModalFP .modal-body {
        padding: 0 !important;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    #pllModal .modal-header,
    #pllModalFP .modal-header{
        display: flex;
        justify-content: center;
        /* center the title */
        align-items: center;
        position: relative;
        padding: 1rem 2rem;
    }

    #pllModal .modal-header h2,
    #pllModalFP .modal-header h2{
        font-size: 26px !important;
        font-weight: 700 !important;
    }

    #pllModal #closePllModal, #closeModalFP {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
    }

    .model.management .modal-content {
        width: 50% !important;
        /* increase from 40% to 70% */
        max-width: 90% !important;
        /* optional, keeps it from exceeding 90% of screen width */
        max-height: 90%;
        background: #fff;
        border-radius: 0.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        transform: scale(0.95);
        opacity: 0;
        transition: transform 0.3s ease, opacity 0.3s ease;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        font-family: "Open Sans" !important;
        text-align: left !important;
    }

    .table th,
    .table td {
        padding: 0.65rem 1rem;
        border: 1px solid #e2e8f0;
        text-align: center;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .table thead th {
        background-color: #205C2E;
        /* Primary blue */
        color: #fff;
        font-weight: 600;
        text-align: center !important;
    }

    .table tbody tr:hover {
        background-color: #f2f2f2;
        /* Light hover */
        cursor: pointer;
    }

    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #cbd5e1;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        width: 200px;
    }

    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #cbd5e1;
        border-radius: 0.25rem;
        padding: 0.25rem;
    }

    #districtPllTable td,
    #districtPllTable th,
    #districtPllTable tfoot td {
        border: 1px solid #000;
        text-align: center !important;
        vertical-align: middle;
    }
      #districtPllTable th:first-child,
      #districtPllTable td:first-child,
      #districtPllTableFP th:first-child,
       #districtPllTableFP td:first-child{
        text-align: left !important;
      }
</style>
@section('scripts')
@vite('resources/js/pages/pll.js')
@vite('resources/js/generic-filter.js')
@endsection
</rewritten_file>