@extends('layouts.app')
@section('dashboard-title')
<h3>GIS Dashboard - Water Storage Tanks</h3>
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
                    <div class="kt-menu gap-5 lg:gap-7.5" data-kt-menu="true" data-is-gisWST-dashboard="true">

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

                        <x-dropdown-filter id="canalFilter" title="Canal" :options="[]" searchable="true" />



                        <!-- <x-dropdown-filter title="Canal" :options="['Select All', 'Canal 1', 'Canal 2']" searchable="true" /> -->

                        <!-- <x-dropdown-filter title="Status" id="statusFilter" :options="[]" searchable="true" /> -->

                        <x-dropdown-filter title="Search" id="searchFilter" :options="[]" searchable="true" />

                        <!-- <x-dropdown-filter
                            title="Wst Canal"
                            name="wstCanal"
                            :options="[]"
                            searchable="true" />


                        <x-dropdown-filter
                            title="Wst Status"
                            name="wstStatus"
                            :options="[]"
                            searchable="true" />


                        <x-dropdown-filter
                            title="Wst Search"
                            name="wstSearch"
                            :options="[]"
                            searchable="true" /> -->
                        <!-- <x-dropdown-filter title="Canal" :options="['Select All', 'Canal 1', 'Canal 2']"
                            searchable="true" />

                        <x-dropdown-filter title="Status" :options="['Select All', 'Active', 'Inactive']"
                            searchable="true" />

                        <x-dropdown-filter title="Search" :options="['Select All', 'Search1', 'Search2']"
                            searchable="true" /> -->
                        {{-- Add other independent filters as needed --}}
                    </div>
                </div>
            </div>
        </div>
        @can('data export')
        <div class="flex items-center ml-auto me-2 export-white">
            <a href="{{ url('/api/export-wst') }}"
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
            <div class="lg:col-span-2">
                <div class="kt-card h-full">
                    <div id="map" class=""></div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="kt-card">
                    <div class="kt-card-content gis-dashboard-right-card1 flex flex-col place-content-center">

                        <!-- Chart Title -->
                        <div class="justify-center">
                            <h3 class="text-center gis-left-title">
                                CONSTRUCTED WATER STORAGE TANKS
                            </h3>
                            <h2 class="text-center" id="totalWST"></h2>
                        </div>
                    </div>

                </div>
                <div class="kt-card mt-3">
                    <div class="gis-right-details kt-card-content gis-dashboard-right-card2 flex flex-col place-content-center">

                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span>Status:</span>
                                <span id="status">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Zone/Units:</span>
                                <span id="zone_units">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span>District:</span>
                                <span id="district">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Tehsil:</span>
                                <span id="tehsil">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span>UC:</span>
                                <span id="uc">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Beneficiary Name:</span>
                                <span id="wst_name">-</span>
                            </div>
                            <!-- <div class="flex justify-between">
                                    <span>Name of WUA's President:</span>
                                    <span id="wua_president"></span>
                                </div> -->
                            <div class="flex justify-between">
                                <span>CCA (Acres):</span>
                                <span id="cca_acres">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Capacity (Gallons):</span>
                                <span id="storage_capacity_gallon">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Discharge (LPS):</span>
                                <span id="design_discharge_lps">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Commencement Date:</span>
                                <span id="commencement_date">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Completion Date:</span>
                                <span id="completion_date">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Total Cost (Rs.):</span>
                                <span id="total_cost_rs">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Govt. Share (Rs.):</span>
                                <span id="govt_share_rs">-</span>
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
@endsection

@section('scripts')
@vite('resources/js/pages/gis-wst-dashboard.js')
@vite('resources/js/generic-filter.js')
@endsection

</rewritten_file>