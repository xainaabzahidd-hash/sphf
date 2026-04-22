@extends('layouts.app')
@section('dashboard-title')
<h3>ME&IE CONSULTANTS - PROGRESS DASHBOARD</h3>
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
                    <div class="kt-menu gap-5 lg:gap-7.5" data-kt-menu="true" data-is-meie-dashboard="true">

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

                        <x-dropdown-filter
                            title="Survey Type"
                            name="survey_type"
                            :options="[]"
                            searchable="true" />

                        <x-dropdown-filter
                            title="Activity"
                            name="activity"
                            :options="[]"
                            searchable="true" />

                        <x-dropdown-filter
                            title="Search"
                            name="search"
                            :options="[]"
                            searchable="true" />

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
            <a href="{{ url('/api/export-meie') }}"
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
        <div class="grid lg:grid-cols-2 gap-5 lg:gap-7.5 items-stretch">

            <div class="lg:col-span-1">
                <div class="kt-card h-full">
                    <div class=" space-y-2">
                        <div class="flex justify-center card-head-title" style="background-color: var(--primary-light-color); color: var(--mono);border-top-left-radius: calc(var(--radius) + 4px);
                                   border-top-right-radius: calc(var(--radius) + 4px);">
                            <h3 class="text-center">
                                ACTIVITY WISE PROGRESS
                            </h3>
                        </div>
                        <div class="kt-card-content flex flex-col place-content-center">
                            <!-- Chart Container -->
                            <div id="stackedBarChart_activit"></div>
                        </div>


                    </div>
                </div>
            </div>
            <div class="lg:col-span-1">
                <div class="kt-card h-full">
                    <div class=" space-y-2">
                        <div class="flex justify-center card-head-title" style="background-color: var(--primary-light-color); color: var(--mono);border-top-left-radius: calc(var(--radius) + 4px);
                                   border-top-right-radius: calc(var(--radius) + 4px);">
                            <h3 class="text-center">
                                TARGET vs ACHIEVED
                            </h3>
                        </div>
                        <div class="kt-card-content flex flex-col place-content-center">
                            <!-- Chart Container -->
                            <div id="stackedBarChart_year"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid lg:grid-cols-2 gap-5 lg:gap-7.5 items-stretch">

            <div class="lg:col-span-1">
                <div class="" style="height: 600px;">
                    <!-- Chart Container --> <!-- Map Container with proper styling -->
                    <div id="map" style="height: 100%; width: 100%; border-radius: 0.75rem;"></div>
                </div>
            </div>
            <div class="lg:col-span-1">
                <div class="kt-card h-full">
                    <div class="space-y-2">
                        <div class="kt-card-content flex flex-col place-content-center">
                            <!-- Scrollable Chart Container -->
                            <div style="max-height: 550px; overflow-y: auto;">
                                <div id="districtHorizontalChart"></div>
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
@vite('resources/js/pages/meie-filter.js')
@endsection

</rewritten_file>