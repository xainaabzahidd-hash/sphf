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
                    <input type="text" id="search" placeholder="Search Irrigation Source"
                        class="form-search px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:bg-primary">
                </div>

                <!-- Add New Zone button -->
                 @can('Irrigation source create')
                <button type="button" id="openModal"
                    class="export-btn flex items-center gap-2 px-4 py-2 text-black font-semibold rounded-lg shadow-sm hover:shadow-md transition-all duration-200">
                    + Add New Irrigation Source
                </button>
                @endcan
            </div>

            <table id="zone_table" class="divide-y divide-gray-200">
                <thead class="bg-primary form-title">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">SR.</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Type of Irrigation
                            Source</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Created At</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 text-mono">Actions</th>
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
                <h2 id="modalTitle">Tehsil</h2>
                <button id="closeModal">✕</button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <div class="form-group">
                    <label for="divisionName" class="form-label">Irrigation Source</label>
                    <input id="divisionName" type="text" placeholder="Enter Irrigation Source">
                    <input type="hidden" id="divisionId">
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite('resources/js/admin-forms/irrigation-source.js')
@endsection

</rewritten_file>

<script type="text/template" id="irrigation-action-buttons">
    @can('Irrigation source edit')
        <button class="edit-btn px-2 py-1 bg-yellow-500 text-white rounded-md">Edit</button>
    @endcan
    @can('Irrigation source delete')
        <button class="delete-btn px-2 py-1 bg-red-600 text-white rounded-md">Delete</button>
    @endcan
</script>