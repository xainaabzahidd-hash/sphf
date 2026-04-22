@extends('layouts.app')
@section('dashboard-title')
<h3>PLL - DATASET</h3>
@endsection
@section('content')
<!-- Inner Navbar -->
<div class="flex items-stretch lg:fixed z-5 top-(--header-height) start-(--sidebar-width) end-5 h-(--navbar-height) mx-5 lg:mx-0 bg-muted"
    id="navbar" style="margin-top: 32px">
    <div class="nav-color rounded-t-xl border border-input border-b-input filter-container flex items-stretch grow">
        <button
            id="reset-filters"
            style="font-size:19px; font-family:Oswald, sans-serif !important"
            class="px-4 text-white flex items-center whitespace-nowrap">
            Reset Filters
        </button>
        <!-- Container -->
        <div class="kt-container-fluid flex justify-center items-stretch gap-5 ">
            <div class="grid items-stretch">
                <div class="kt-scrollable-x-auto flex items-stretch">
                    <div class="kt-menu gap-5 lg:gap-7.5" data-kt-menu="true" data-is-pllDataSet-dashboard="true">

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
        <!-- Right section: Download icon -->
        @can('data export')
        <div class="flex items-center ml-auto me-2 export-white">
            <a href="{{ url('/api/export-plldataset') }}"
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
<div class="kt-container-fluid stuckupStyling">
    <div class="grid gap-5 lg:gap-1.5 mb-5">
        <table id="pll_dataset_table" class="divide-y divide-gray-200">
            <thead class="bg-primary">
                <tr>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">SR.</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Zone/Unit</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Division</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">District</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Tehsil</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Village</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Beneficiary Name</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Father Name</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">CNIC No</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Contact No</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">SSC</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Make / Model</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Coordinates</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Financial Year</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Coordinates</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Work Order Cancelled</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Cancellation Reason</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Total Unit Cost</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Govt Share</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Farmer Share</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Delivery Date</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Payment Status</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>

    </div>

</div>
<!-- End of Container -->
@endsection

@section('scripts')
@vite('resources/js/pages/pll-dataset.js')
@vite('resources/js/generic-filter.js')
@endsection

</rewritten_file>