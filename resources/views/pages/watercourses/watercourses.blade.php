@extends('layouts.app')
@section('dashboard-title')
<h3>WATERCOURSES - PROGRESS DASHBOARD</h3>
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
                    <div class="kt-menu gap-5 lg:gap-7.5" data-kt-menu="true">

                        <x-dropdown-filter id="zoneFilter" title="Zone/Unit" :options="[]" searchable="true" />
                        <x-dropdown-filter id="divisionFilter" title="Division" :options="[]" searchable="true" />
                        <x-dropdown-filter id="districtFilter" title="District" :options="[]" searchable="true" />
                        <x-dropdown-filter id="tehsilFilter" title="Tehsil" :options="[]" searchable="true" />
                        <x-dropdown-filter id="canalFilter" title="Canal" :options="[]" searchable="true" />



                        <!-- <x-dropdown-filter title="Canal" :options="['Select All', 'Canal 1', 'Canal 2']" searchable="true" /> -->

                        <x-dropdown-filter title="Status" id="statusFilter" :options="[]" searchable="true" />

                        <x-dropdown-filter title="Search" id="searchFilter" :options="[]" searchable="true" />

                    </div>
                </div>
            </div>

        </div>
        @can('data export')
        <div class="flex items-center ml-auto me-2 export-white">
            <a href="{{ url('/api/export-watercourse') }}"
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
                        <div class="text-center">
                            <h4>PROJECT TARGETS</h4>
                        </div>
                        <!-- Chart Title -->
                        <div class="flex justify-between items-center">
                            <h4>PC-1</h4>
                            <h2 id="pc1Targets"></h2>
                        </div>
                        <div class="flex justify-between items-center">
                            <h4>AWP&B</h4>
                            <h2 id="AWPBTargets"></h2>
                        </div>
                    </div>

                </div>

                <div class="kt-card watercourse-card" data-type="totalWatercourse" style="cursor: pointer;" data-title="TOTAL LINED">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card2 flex flex-col place-content-center">

                        <!-- Chart Title -->
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%; font-size:18px !important">
                                TOTAL LINED WATERCOURSES​
                            </h4>
                            <h2 id="totalWatercourse"></h2>
                        </div>
                    </div>
                </div>



                <div class="kt-card  watercourse-card" data-type="pendingWatercourse" style="cursor: pointer;" data-title="UNDER- LINING">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card3 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%; font-size:18px !important">
                                UNDER- LINING WATERCOURSES
                            </h4>
                            <h2 id="pendingWatercourse"></h2>
                        </div>
                    </div>
                </div>
                <div class="kt-card watercourse-card" data-type="firstMilestone" style="cursor: pointer" data-title="AT 1ST MILESTONE">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card4 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">
                                AT 1ST MILESTONE
                            </h4>
                            <h2 id="firstMilestone" style="color:#FFB300">
                                </h3>
                        </div>
                    </div>
                </div>
                <div class="kt-card watercourse-card" data-type="secondMilestone" style="cursor: pointer;" data-title="AT 2ND MILESTONE">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card5 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">
                                AT 2ND MILESTONE
                            </h4>
                            <h2 id="secondMilestone" style="color:#FFB300">
                                </h3>
                        </div>
                    </div>
                </div>
                <div class="kt-card">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card6 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">
                                DECLARED STUCK UP
                            </h4>
                            <h2 style="color: #FF0000;">0</h3>
                        </div>
                    </div>
                </div>
                <div class="kt-card watercourse-card" data-type="atWODstage" style="cursor: pointer" data-title="WORK ORDER STAGE">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card6 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">
                                AT WORK ORDER STAGE
                            </h4>
                            <h2 id="atWODstage" style="color:#FFB300">
                                </h3>
                        </div>
                    </div>
                </div>
                <div class="kt-card watercourse-card" data-type="WODpending" style="cursor: pointer;" data-title="WORK ORDER PENDING">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card6 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">
                                WORK ORDER PENDING
                            </h4>
                            <h2 id="WODpending">
                                </h3>
                        </div>
                    </div>
                </div>
                <div class="kt-card">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card6 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">
                                AVG DAYS T.S. to FCR
                            </h4>
                            <h2 id="avgDaysTSToFCR" style="color: #0B3F01;">
                                </h3>
                        </div>
                    </div>
                </div>
                <div class="kt-card">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card6 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">
                                Average Length of Watercourse (Meters)
                            </h4>
                            <h2 id="avgLengthOfWC">
                                </h3>
                        </div>
                    </div>
                </div>
                <div class="kt-card">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card6 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">
                                Average Lining Length of Watercourse (Meters)
                            </h4>
                            <h2 id="avgLiningLengthOfWC">
                                </h3>
                        </div>
                    </div>
                </div>

                <div class="kt-card">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card6 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">
                                Average CCA (Acres)
                            </h4>
                            <h2 id="CCA_">
                                </h3>
                        </div>
                    </div>
                </div>

                <div class="kt-card">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card6 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">
                                Average Discharge (LPS)
                            </h4>
                            <h2 id="LPS">
                                </h3>
                        </div>
                    </div>
                </div>


                <div class="kt-card">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-left-card6 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h4 style="width: 50%">
                                Average Lining Cost Per Meters
                            </h4>
                            <h2 id="avgLiningCostPerMeter">
                                </h3>
                        </div>
                    </div>
                </div>


            </div>

            <div class="watercourses-section2 space-y-2">
                <div class="kt-card">
                    <div class="flex justify-center card-head-title" style="background-color: var(--danger-color); color: var(--mono);border-top-left-radius: calc(var(--radius) + 4px);
                               border-top-right-radius: calc(var(--radius) + 4px);">
                        <h3 class="text-center">
                            TARGET vs ACHIEVED
                        </h3>
                    </div>
                    <div class="kt-card-content flex flex-col place-content-center">

                        <!-- Chart Title -->


                        <!-- Chart Container -->
                        <div id="watercourseChart" class="w-full h-[450px]"></div>

                    </div>
                </div>
                <div class="kt-card">
                    <div class="flex justify-center card-head-title" style="background-color: var(--primary-color); color: var(--mono);border-top-left-radius: calc(var(--radius) + 4px);
                               border-top-right-radius: calc(var(--radius) + 4px);">
                        <h3 class="text-center">
                            MONTH WISE LINED WATERCOURSES COMPARISON
                        </h3>
                    </div>
                    <div class="kt-card-content flex flex-col place-content-center">

                        <!-- Chart Title -->


                        <!-- Chart Container -->
                        <div id="monthlyPerformanceChart" class="w-full h-[450px]"></div>

                    </div>
                </div>
                <div class="kt-card">
                    <div class="flex justify-center card-head-title"
                        style="background-color: var(--primary-color); color: var(--mono);
                                    border-top-left-radius: calc(var(--radius) + 4px);
                                    border-top-right-radius: calc(var(--radius) + 4px);">
                        <h3 class="text-center m-2">TREND OF LINING TYPES</h3>
                    </div>

                    <div class="kt-card-content flex flex-col place-content-center p-4">
                        <div class="flex gap-4">
                            <div id="targetDonutChart" style="width: 40%"></div>
                            <div id="targetLineChart" style="width: 60%"></div>
                        </div>
                    </div>
                </div>


            </div>

            <div class="watercourses-section3 space-y-2">
                <div class="kt-card">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-right-card1 flex flex-col place-content-center">
                        <div class="financial-progress">
                            <h4>
                                FINANCIAL PROGRESS (WCs)
                            </h4>
                        </div>
                    </div>
                </div>
                <div class="kt-card totalReleasedAmount" style="cursor: pointer;">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-right-card2 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h2 style="color: var(--mono);" id="totalReleasedAmount"></h2>
                            <div class="text-end" style="width: 50%">
                                <h4>
                                    TOTAL RELEASED AMOUNT
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-card totalVerifiedAmount" style="cursor: pointer;">
                    <!-- Chart Title -->
                    <div class="kt-card-content watercourses-right-card3 flex flex-col place-content-center">
                        <div class="flex justify-between items-center">
                            <h2 style="color: var(--mono);" id="totalVerifiedAmount"></h2>
                            <div class="text-end" style="width: 50%">
                                <h4>
                                    TOTAL FCR/VERIFIED AMOUNT
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="kt-card mt-3">
                    <div class="kt-card-content flex flex-col place-content-center">

                        <h3 class="text-center">
                            YEAR WISE RELEASED AMOUNT
                        </h3>
                        <div id="watercourseChart_2" class="w-full h-[450px]"></div>
                    </div>

                </div> -->

                <div class="kt-card">
                    <div class="flex justify-center card-head-title" style="background-color: var(--primary-color); color: var(--mono);border-top-left-radius: calc(var(--radius) + 4px);
                               border-top-right-radius: calc(var(--radius) + 4px);">

                        <h3 class="text-center">
                            YEAR WISE RELEASED AMOUNT
                        </h3>
                    </div>
                    <div class="kt-card-content flex flex-col place-content-center">

                        <!-- Chart Title -->


                        <!-- Chart Container -->
                        <div id="watercourseChart_2" class="w-full h-[450px]"></div>

                    </div>
                </div>
            </div>


        </div>
        <!-- end: grid -->
    </div>

</div>
<!-- End of Container -->

<!-- District-wise Summary Modal -->
<div id="watercourseModal" class="model hidden management">
    <div class="modal-content kt-scrollable-y-auto">
        <div class="modal-header">
            <h2 id="modalTitle">District Wise </h2>
            <button id="closeModal">✕</button>
        </div>
        <div class="modal-body">
            <div class="kt-container-fluid">
                <div class="grid gap-5 lg:gap-1.5 mb-5">
                    <table id="districtWatercourseTable" class="table table-striped table-hover table-bordered w-full">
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

<div id="watercourseModalFP" class="model hidden management">
    <div class="modal-content kt-scrollable-y-auto">
        <div class="modal-header">
            <h2 id="modalTitleFP">Financial Progress District Wise </h2>
            <button id="closeModalFP">✕</button>
        </div>
        <div class="modal-body">
            <div class="kt-container-fluid">
                <div class="grid gap-5 lg:gap-1.5 mb-5">
                    <table id="districtWatercourseTableFP" class="table table-striped table-hover table-bordered w-full">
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
    #watercourseModal .modal-header,
    #watercourseModalFP .modal-header {
        display: flex;
        justify-content: center;
        /* center the title */
        align-items: center;
        position: relative;
        padding: 1rem 2rem;
    }

    #watercourseModal .modal-header h2,
    #watercourseModalFP .modal-header h2 {
        font-size: 26px !important;
        font-weight: 700 !important;
    }

    #watercourseModal #closeModal,
    #closeModalFP {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
    }

    #watercourseModal .modal-body,
    #watercourseModalFP .modal-body {
        padding: 0 !important;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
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

    #districtWatercourseTable th,
    #districtWatercourseTable td,
    #districtWatercourseTable tfoot td

    /* #districtWatercourseTableFP th,
    #districtWatercourseTableFP td,
    #districtWatercourseTableFP tfoot td  */
        {
        border: 1px solid #000;
        /* bold black borders */
        text-align: center !important;
        /* center all cells */
        vertical-align: middle;
    }

    #districtWatercourseTableFP th:first-child {
        text-align: left !important;
    }

    /* First cell in the footer row */
    #districtWatercourseTableFP tfoot td:first-child {
        text-align: left !important;
    }
</style>

@section('scripts')
@vite('resources/js/pages/watercourses.js')
@endsection

</rewritten_file>