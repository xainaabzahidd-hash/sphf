@extends('layouts.app')

@section('dashboard-title')
<h3>NPIWC-II PROGRESS DASHBOARD</h3>
@endsection

@section('content')
<!-- Inner Navbar -->
<div class="flex items-stretch lg:fixed z-5 top-(--header-height) start-(--sidebar-width) end-5 h-(--navbar-height) mx-5 lg:mx-0 bg-muted"
    id="navbar" style="margin-top: 32px">
    <div class="rounded-t-xl border border-input border-b-input bg-background filter-container flex items-stretch grow nav-color">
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
                    <div class="kt-menu gap-5 lg:gap-7.5" data-kt-menu="true" data-is-dashboard="true">

                        <x-dropdown-filter
                            title="Zone/Unit"
                            name="zone"
                            :api="'/api/zone/list'"
                            :options="[]"
                            searchable="true" />

                    </div>
                </div>
            </div>
        </div>

        <!-- Right section: Download icon -->
        @can('data export')
        <div class="flex items-center ml-auto me-2 export-white">
            <a href="{{ url('/api/export-dashboard') }}"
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
        <div class="grid lg:grid-cols-3 gap-5 lg:gap-7.5 items-stretch">
            <div class="lg:col-span-1">
                <div class="kt-card h-full">
                    <div class="kt-card-content flex flex-col items-center justify-center">

                        <!-- Gauge Chart -->
                        <div class="w-full" style="margin-top: 10px;">
                            <div id="watercourseGauge_1"></div>

                            <!-- Start and End values -->
                            <div class="gauge-labels">
                                <span id="watercourseCurrent">0</span>
                                <span id="watercourseTarget"></span>
                            </div>
                        </div>





                        <!-- Gauge Label -->
                        <div class="graph-title-text-lg text-white text-center rounded-md py-2 px-4 text-lg shadow-md chart-card" style="width: 85%" data-type="lined_wc">
                            LINNED WATERCOURSES
                        </div>

                        <!-- Donut Charts -->
                        <div class="flex flex-col lg:flex-row items-center justify-center gap-6 mt-2">
                            <div class="flex flex-col items-center chart-card" data-type="wc_icr1">
                                <div id="donutICR1" class="w-[160px] h-[160px]"></div>
                                <div
                                    class="graph-title-text-sm text-white text-center rounded-md py-1.5 px-3 text-sm shadow-md">
                                    UNDER LINING AT ICR-I
                                </div>
                            </div>

                            <div class="flex flex-col items-center chart-card" data-type="wc_icr2">
                                <div id="donutICR2" class="w-[160px] h-[160px]"></div>
                                <div
                                    class="graph-title-text-sm text-white text-center rounded-md py-1.5 px-3 text-sm shadow-md">
                                    UNDER LINING AT ICR-II
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>




            <div class="lg:col-span-2">
                <div class="kt-card h-full">
                    <div class="kt-card-content flex flex-col place-content-center">

                        <!-- Chart Title -->
                        <div class="flex justify-center">
                            <h2 class="text-center main-heading">
                                1- Improvement of Watercourses:
                            </h2>
                        </div>

                        <!-- Chart Container -->
                        <!-- previously added class class="w-full h-[450px]" -->
                        <div id="watercourseChart" class="w-full h-full"></div>

                    </div>
                </div>
            </div>


        </div>
        <!-- end: grid -->
    </div>


    {{-- section 2 --}}
    <div class="grid gap-5 lg:gap-7.5 mb-5">
        <!-- begin: grid -->
        <div class="grid lg:grid-cols-3 gap-5 lg:gap-7.5 items-stretch">
            <div class="lg:col-span-1">
                <div class="kt-card h-full">
                    <div class="kt-card-content flex flex-col items-center justify-center p-6 gap-6" style="background-color: #CFE2F1; height:100%">

                        <!-- Gauge Chart -->
                        <div class="w-full" style="margin-top: 10px;">
                            <div id="watercourseGauge_2"></div>

                            <div class="gauge-labels">
                                <span id="WSTCurrent">0</span>
                                <span id="WSTTarget"></span>
                            </div>

                        </div>

                        <!-- Gauge Label -->
                        <div class=" graph-title-text-lg text-white text-center rounded-md py-2 px-4 text-lg shadow-md chart-card" style="width: 85%" data-type="wst_completed">
                            CONSTRUCTED WSTs
                        </div>

                        <!-- Donut Charts -->
                        <div class="flex flex-col lg:flex-row items-center justify-center gap-6 mt-2 chart-card" data-type="wst_under_process">
                            <div class="flex flex-col items-center">
                                <div id="donutICR3" class="w-[160px] h-[160px]"></div>
                                <div
                                    class="graph-title-text-sm text-white text-center rounded-md py-1.5 px-3 text-sm shadow-md">
                                    UNDER PROCESS
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>




            <div class="lg:col-span-2" style="background-color: #CFE2F1;">
                <div class="kt-card h-full" style="background-color: #CFE2F1;">
                    <div class="kt-card-content flex flex-col place-content-center">

                        <!-- Chart Title -->
                        <div class="flex justify-center">
                            <h2 class="text-center main-heading">
                                2- Construction of Water Storage Tanks:
                            </h2>
                        </div>

                        <!-- Chart Container -->
                        <div id="watercourseChart_2" class="w-full h-full"></div>

                    </div>
                </div>
            </div>


        </div>
        <!-- end: grid -->
    </div>



    {{-- section 3 --}}
    <div class="grid gap-5 lg:gap-7.5 mb-5">
        <!-- begin: grid -->
        <div class="grid lg:grid-cols-3 gap-5 lg:gap-7.5 items-stretch">
            <div class="lg:col-span-1">
                <div class="kt-card h-full">
                    <div class="kt-card-content flex flex-col items-center justify-center p-6 gap-6">

                        <!-- Gauge Chart -->
                        <div class="w-full" style="margin-top: 10px;">
                            <div id="watercourseGauge_3"></div>

                            <div class="gauge-labels">
                                <span id="pLLCurrent">0</span>
                                <span id="pLLTarget">47,000</span>
                            </div>
                        </div>

                        <!-- Gauge Label -->
                        <div
                            class="graph-title-text-lg text-white font-bold text-center rounded-md py-2 px-4 text-lg shadow-md chart-card" style="width: 85%" data-type="pll_completed">
                            PLL DELIVERED
                        </div>

                        <!-- Donut Charts -->
                        <div class="flex flex-col lg:flex-row items-center justify-center gap-6 mt-2 chart-card" data-type="pll_under_process">
                            <div class="flex flex-col items-center">
                                <div id="donutICR4" class="w-[160px] h-[160px]"></div>
                                <div
                                    class="graph-title-text-sm text-white text-center rounded-md py-1.5 px-3 text-sm shadow-md">
                                    UNDER PROCESS
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>




            <div class="lg:col-span-2">
                <div class="kt-card h-full">
                    <div class="kt-card-content flex flex-col place-content-center">

                        <!-- Chart Title -->
                        <div class="flex justify-center">
                            <h2 class="text-center main-heading">
                                3- Provision of Precision Laser Land Leveler
                            </h2>
                        </div>

                        <!-- Chart Container -->
                        <div id="watercourseChart_3" class="w-full h-full"></div>

                    </div>
                </div>
            </div>


        </div>
        <!-- end: grid -->
    </div>


</div>
<!-- End of Container -->

<div id="districtModal" class="model hidden management">
    <div class="modal-content kt-scrollable-y-auto">
        <div class="modal-header">
            <h2 id="modalTitle">District Wise</h2>
            <button id="closeModal">✕</button>
        </div>
        <div class="modal-body">
            <div class="kt-container-fluid">
                <div class="grid gap-5 lg:gap-1.5 mb-5">
                    <table id="districtTable" class="table table-striped table-hover table-bordered w-full">
                        <thead class="bg-primary form-title text-white">
                            <!-- Dynamic headers -->
                        </thead>
                        <tbody class="form-body">
                            <!-- Dynamic rows -->
                        </tbody>
                        <tfoot class="bg-gray-200 font-bold" style="font-weight: 600; background-color:#205C2E; color:#fff">
                            <!-- Subtotal row -->
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

<style>
    #districtModal .modal-header {
        display: flex;
        justify-content: center;
        /* center the title */
        align-items: center;
        position: relative;
        padding: 1rem 2rem;
    }

    #districtModal .modal-header h2 {
        font-size: 26px !important;
        font-weight: 700 !important;
    }

    #districtModal #closeModal {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
    }

    #districtModal .modal-body {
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

    #districtTable th,
    #districtTable td,
    #districtTable tfoot td {
        border: 1px solid #000;
        /* bold black borders */
        text-align: center !important;
        /* center all cells */
        vertical-align: middle;
    }

    .chart-card {
        cursor: pointer;
    }
</style>
@section('scripts')
<!-- @vite('resources/js/pages/dashboard.js') -->
@vite('resources/js/generic-filter.js')

@endsection

</rewritten_file>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->


<!-- <script src="{{ asset('js/dashboard.js') }}"></script> -->