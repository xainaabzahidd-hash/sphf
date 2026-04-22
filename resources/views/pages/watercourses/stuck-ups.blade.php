@extends('layouts.app')
@section('dashboard-title')
<h3>WATERCOURSES - STUCK UP CASES</h3>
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
                    <div class="kt-menu gap-5 lg:gap-7.5" data-kt-menu="true" data-is-wc-stuckup-dashboard="true">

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
                            title="Status"
                            name="status"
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
            <a href="{{ url('/api/export-wcstuckup') }}"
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
<div class="kt-container-fluid stuckup-container" style="margin-top: 32px">
    <div class="grid gap-5 lg:gap-1.5 mb-5">
        <!-- begin: grid -->
        <div class="grid lg:grid-cols-3 gap-5 lg:gap-7.5 items-stretch">
            <div class="lg:col-span-1">
                <div class="kt-card">
                    <!-- Chart Title -->
                    <div class="kt-card-content  wcStuck-left-card flex flex-col place-content-center">
                        <div class="flex justify-between items-center" style="padding-left: 15px; padding-right: 15px;">
                            <h4 style="width: 50%">
                                SUSPECTED STUCK UPS
                                <br/>
                                Range: 100 - 119
                            </h4>
                            <h2 id="suspected-count" style="color: #FFC107;">0</h2>
                        </div>
                    </div>
                </div>
            </div>




            <div class="lg:col-span-1">
                <div class="kt-card">
                    <!-- Chart Title -->
                    <div class="kt-card-content  wcStuck-left-card flex flex-col place-content-center">
                        <div class="flex justify-between items-center" style="padding-left: 15px; padding-right: 15px;">
                            <h4 style="width: 50%">
                                OBSERVED STUCK UPS
                                <br/>
                                Range: 120 - 149
                            </h4>
                            <h2 id="observed-count" style="color:#FF8F00">0</h2>
                        </div>
                    </div>
                </div>
            </div>


            <div class="lg:col-span-1">
                <div class="kt-card">
                    <!-- Chart Title -->
                    <div class="kt-card-content wcStuck-left-card flex flex-col place-content-center">
                        <div class="flex justify-between items-center" style="padding-left: 15px; padding-right: 15px;">
                            <h4 style="width: 50%">
                                HIGHLY PROBLEMATIC
                                <br/>
                                Range: >150
                            </h4>
                            <h2 id="highly-count" style="color: #E64A19;">0</h2>
                        </div>
                    </div>
                </div>
            </div>


        </div>
        <!-- end: grid -->

        <div class="stuckupStyling">
            <table id="wc_stockUps_table" class="divide-y divide-gray-200">
                <thead class="bg-primary">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">SR.</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Zone/Unit</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">District</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Watercourse Scheme
                            Name</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Released Amount of
                            ICR-I</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Date of ICR-I
                            Released</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Stuck-Up at ICR-I
                        </th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Released Amount of
                            ICR-II</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Date of ICR-II
                            Released</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Stuck-Up at ICR-II
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr>
                        <td class="px-4 py-2 text-gray-800">1</td>
                        <td class="px-4 py-2 text-gray-800">Punjab</td>
                        <td class="px-4 py-2 text-gray-800">Sahiwal</td>
                        <td class="px-4 py-2 text-gray-800">Muhammad Ali </td>
                        <td class="px-4 py-2 text-gray-800">Rs340,000.00</td>
                        <td class="px-4 py-2 text-gray-800">Mar 26, 2025</td>
                        <td class="px-4 py-2 text-gray-800">230</td>
                        <td class="px-4 py-2 text-gray-800">Rs0.00</td>
                        <td class="px-4 py-2 text-gray-800">-</td>
                        <td class="px-4 py-2 text-gray-800">0</td>

                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-gray-800">2</td>
                        <td class="px-4 py-2 text-gray-800">Punjab</td>
                        <td class="px-4 py-2 text-gray-800">Sahiwal</td>
                        <td class="px-4 py-2 text-gray-800">Muhammad</td>
                        <td class="px-4 py-2 text-gray-800">Rs340,000.00</td>
                        <td class="px-4 py-2 text-gray-800">Mar 26, 2025</td>
                        <td class="px-4 py-2 text-gray-800">230</td>
                        <td class="px-4 py-2 text-gray-800">Rs0.00</td>
                        <td class="px-4 py-2 text-gray-800">-</td>
                        <td class="px-4 py-2 text-gray-800">0</td>

                    </tr>

                </tbody>
            </table>
        </div>

    </div>

</div>
<!-- End of Container -->
@endsection

@section('scripts')
@vite('resources/js/pages/watercourses_stuckups.js')
@vite('resources/js/generic-filter.js')
@endsection

</rewritten_file>