@extends('layouts.app')

@section('content')
<!-- Inner Navbar -->
<div class="flex items-stretch lg:fixed z-5 top-(--header-height) start-(--sidebar-width) end-5 h-(--navbar-height) mx-5 lg:mx-0 bg-muted"
    id="navbar">
    <div class="rounded-t-xl border border-input border-b-input bg-background filter-container flex items-stretch grow">
        <!-- Container -->
        <div class="kt-container-fluid flex justify-center items-stretch gap-5 nav-color">
            <div class="grid items-stretch">
                <div class="kt-scrollable-x-auto flex items-stretch">
                    <div class="kt-menu gap-5 lg:gap-7.5" data-kt-menu="true">
                        @include('includes.admin-forms-navbar')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End of Inner Navbar -->

<!-- Container -->
<div class="kt-container-fluid">
    <div class="grid mb-5">
        <div class="flex justify-between items-center">
            <!-- Search Box on Left -->
            <div id="customSearch" class="flex items-center gap-2">
                {{-- <label for="zoneSearch" class="font-medium text-gray-700">Search:</label> --}}
                <input type="text" id="search" placeholder="Search Zones"
                    class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:bg-primary form-search">
            </div>

            <!-- Add New Zone button -->
            @can('zone create')
            <button type="button" id="openModal"
                class="export-btn flex items-center gap-2 px-4 py-2 text-black font-semibold rounded-lg shadow-sm hover:shadow-md transition-all duration-200">
                + Add New Zone
            </button>
            @endcan
        </div>


        <table id="zone_table" class="divide-y divide-gray-200 w-full">
            <thead class="bg-primary form-title">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">SR.</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Zone/Unit</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Created At</th>
                    <th class="px-4 py-2 text-right text-sm font-semibold text-gray-600 text-mono" style="padding-right: 65px;">
                        Actions
                    </th>

                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 form-body">

            </tbody>
        </table>
    </div>
</div>
<!-- End of Container -->

<!-- Modal -->
<div id="modal" class="model hidden management">
    <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
            <h2 id="modalTitle">Zone</h2>
            <button id="closeModal">✕</button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body">
            <div class="form-group">
                <label for="zoneName" class="form-label">Name</label>
                <input id="zoneName" type="text" placeholder="Enter name">
                <input type="hidden" id="zoneId">
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
            <button id="cancel">Cancel</button>
            <button id="saveBtn">Submit</button>
        </div>
    </div>
</div>

@endsection

@section('scripts')
@vite('resources/js/admin-forms/zone.js')
@endsection

<script type="text/template" id="zone-action-buttons">
    <div class="flex justify-end gap-2">
        @can('zone edit')
            <button class="edit-btn px-2 py-1 bg-yellow-500 text-white rounded-md">
                Edit
            </button>
        @endcan
        @can('zone delete')
            <button class="delete-btn px-2 py-1 bg-red-600 text-white rounded-md">
                Delete
            </button>
        @endcan
    </div>
</script>


</rewritten_file>