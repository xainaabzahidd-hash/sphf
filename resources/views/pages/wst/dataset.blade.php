@extends('layouts.app')
@section('dashboard-title')
<h3>WATER STORAGE TANK DATASET</h3>
@endsection
@section('content')
<!-- Inner Navbar -->
<div class="flex items-stretch lg:fixed z-5 top-(--header-height) start-(--sidebar-width) end-5 h-(--navbar-height) mx-5 lg:mx-0 bg-muted"
    id="navbar" style="margin-top: 32px">
    <div class="rounded-t-xl border border-input border-b-input filter-container bg-background flex items-stretch grow nav-color">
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

                        <x-dropdown-filter title="Status" id="statusFilter" :options="[]" searchable="true" />

                        <x-dropdown-filter title="Search" id="searchFilter" :options="[]" searchable="true" />
                        <!-- <x-dropdown-filter id="canalFilter" title="Canal" :options="[]" searchable="true" /> -->
                        <!-- <x-dropdown-filter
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
        <!-- Right section: Download icon -->
        @can('data export')
        <div class="flex items-center ml-auto me-2 export-white">
            <a href="{{ url('/api/export-wstdataset') }}"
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
        <table id="wst_dataset_table" class="divide-y divide-gray-200">
            <thead class="bg-primary">
                <tr>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">SR.</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Zone/Unit</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Division</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">District</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Tehsil</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Type of Structure</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Coordinates</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Beneficary Name</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Storage Capacity
                        (Gallon)</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Commencement Date</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Completion Date</th>
                    <th class="px-1 py-1 text-left text-sm font-semibold text-gray-600 text-mono">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($wstData as $index => $wst)
                <tr>
                    <td class="px-1 py-1 text-gray-800">{{ $index + 1 }}</td>
                    <td class="px-1 py-1 text-gray-800">{{ $wst->zone_name }}</td>
                    <td class="px-1 py-1 text-gray-800">{{ $wst->division_name }}</td>
                    <td class="px-1 py-1 text-gray-800">{{ $wst->district_name }}</td>
                    <td class="px-1 py-1 text-gray-800">{{ $wst->tehsil_name }}</td>
                    <td class="px-1 py-1 text-gray-800">{{ $wst->type_of_structure }}</td>
                    <td class="px-1 py-1 text-gray-800">{{ $wst->coordinates }}</td>
                    <td class="px-1 py-1 text-gray-800">{{ $wst->president_name }}</td>
                    <td class="px-1 py-1 text-gray-800">{{ $wst->storage_capacity_m3 }}</td>
                    <td class="px-1 py-1 text-gray-800">{{ $wst->Commencement_date ?? '' }}</td>
                    <td class="px-1 py-1 text-gray-800">{{ $wst->completion_date }}</td>
                    <td class="px-1 py-1 text-gray-800">{{ $wst->status }}</td>
                </tr>
                @endforeach
            </tbody>
            <!-- <tbody class="divide-y divide-gray-200">
                <tr>
                    <td class="px-1 py-1 text-gray-800">1</td>
                    <td class="px-1 py-1 text-gray-800">AJK</td>
                    <td class="px-1 py-1 text-gray-800">Poonch</td>
                    <td class="px-1 py-1 text-gray-800">Sudhnoti</td>
                    <td class="px-1 py-1 text-gray-800">Baloch</td>
                    <td class="px-1 py-1 text-gray-800">WHS</td>
                    <td class="px-1 py-1 text-gray-800">33.636200, 73.668600</td>
                    <td class="px-1 py-1 text-gray-800">Thulli Zaireen</td>
                    <td class="px-1 py-1 text-gray-800">31960</td>
                    <td class="px-1 py-1 text-gray-800">-</td>
                    <td class="px-1 py-1 text-gray-800">-</td>
                    <td class="px-1 py-1 text-gray-800">Work Order Pending</td>

                </tr>
                <tr>
                    <td class="px-1 py-1 text-gray-800">2</td>
                    <td class="px-1 py-1 text-gray-800">AJK</td>
                    <td class="px-1 py-1 text-gray-800">Poonch</td>
                    <td class="px-1 py-1 text-gray-800">Sudhnoti</td>
                    <td class="px-1 py-1 text-gray-800">Baloch</td>
                    <td class="px-1 py-1 text-gray-800">WHS</td>
                    <td class="px-1 py-1 text-gray-800">33.636200, 73.668600</td>
                    <td class="px-1 py-1 text-gray-800">Thulli Zaireen</td>
                    <td class="px-1 py-1 text-gray-800">31960</td>
                    <td class="px-1 py-1 text-gray-800">-</td>
                    <td class="px-1 py-1 text-gray-800">-</td>
                    <td class="px-1 py-1 text-gray-800">Work Order Pending</td>

                </tr>
                <tr>
                    <td class="px-1 py-1 text-gray-800">3</td>
                    <td class="px-1 py-1 text-gray-800">AJK</td>
                    <td class="px-1 py-1 text-gray-800">Poonch</td>
                    <td class="px-1 py-1 text-gray-800">Sudhnoti</td>
                    <td class="px-1 py-1 text-gray-800">Baloch</td>
                    <td class="px-1 py-1 text-gray-800">WHS</td>
                    <td class="px-1 py-1 text-gray-800">33.636200, 73.668600</td>
                    <td class="px-1 py-1 text-gray-800">Thulli Zaireen</td>
                    <td class="px-1 py-1 text-gray-800">31960</td>
                    <td class="px-1 py-1 text-gray-800">-</td>
                    <td class="px-1 py-1 text-gray-800">-</td>
                    <td class="px-1 py-1 text-gray-800">Work Order Pending</td>

                </tr>
                <tr>
                    <td class="px-1 py-1 text-gray-800">4</td>
                    <td class="px-1 py-1 text-gray-800">AJK</td>
                    <td class="px-1 py-1 text-gray-800">Poonch</td>
                    <td class="px-1 py-1 text-gray-800">Sudhnoti</td>
                    <td class="px-1 py-1 text-gray-800">Baloch</td>
                    <td class="px-1 py-1 text-gray-800">WHS</td>
                    <td class="px-1 py-1 text-gray-800">33.636200, 73.668600</td>
                    <td class="px-1 py-1 text-gray-800">Thulli Zaireen</td>
                    <td class="px-1 py-1 text-gray-800">31960</td>
                    <td class="px-1 py-1 text-gray-800">-</td>
                    <td class="px-1 py-1 text-gray-800">-</td>
                    <td class="px-1 py-1 text-gray-800">Work Order Pending</td>

                </tr>
                <tr>
                    <td class="px-1 py-1 text-gray-800">5</td>
                    <td class="px-1 py-1 text-gray-800">AJK</td>
                    <td class="px-1 py-1 text-gray-800">Poonch</td>
                    <td class="px-1 py-1 text-gray-800">Sudhnoti</td>
                    <td class="px-1 py-1 text-gray-800">Baloch</td>
                    <td class="px-1 py-1 text-gray-800">WHS</td>
                    <td class="px-1 py-1 text-gray-800">33.636200, 73.668600</td>
                    <td class="px-1 py-1 text-gray-800">Thulli Zaireen</td>
                    <td class="px-1 py-1 text-gray-800">31960</td>
                    <td class="px-1 py-1 text-gray-800">-</td>
                    <td class="px-1 py-1 text-gray-800">-</td>
                    <td class="px-1 py-1 text-gray-800">Work Order Pending</td>

                </tr>


            </tbody> -->
        </table>

    </div>

</div>
<!-- End of Container -->
@endsection

@section('scripts')
@vite('resources/js/pages/wst_dataset.js')
@endsection

</rewritten_file>