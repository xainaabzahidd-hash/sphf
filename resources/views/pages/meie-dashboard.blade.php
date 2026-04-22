@extends('layouts.app')

@section('dashboard-title')
<h3 style="margin-top: 26px;">MONITORING AND EVALUATION</h3>
@endsection

@section('content')

<!-- NAVBAR (Same as layout) -->
<!-- <div class="flex items-stretch lg:fixed z-5 top-(--header-height) start-(--sidebar-width) end-5 h-(--navbar-height) mx-5 lg:mx-0 bg-muted"
    id="navbar">
    <div class="rounded-t-xl border border-input border-b-input bg-background filter-container flex items-stretch grow nav-color">
        <div class="kt-container-fluid flex justify-center items-stretch gap-5">
            <div class="grid items-stretch">
                <div class="kt-scrollable-x-auto flex items-stretch">
                    <h1 class="text-center text-3xl font-extrabold text-[#0A2A6A] tracking-wide" style="display: flex; align-items:center; color:white; font-family:Open Sans !important;font-size: 1.5em;">
                        Report Centre
                    </h1>
                </div>
            </div>
        </div>
    </div>
</div> -->

<!-- MAIN CONTENT AREA -->
<div class="kt-container-fluid" style="margin-top: 20px;">

    <!-- TABLE -->
    <table id="report_table" class="divide-y divide-gray-200 w-full">
        <thead class="bg-primary text-gray-700 nav-color">
            <tr>
                <th class="px-4 py-4 text-left text-sm font-semibold text-gray-600 text-mono">Report Name</th>
                <th class="px-4 py-4 text-left text-sm font-semibold text-gray-600 text-mono">Type</th>
                <th class="px-4 py-4 text-left text-sm font-semibold text-gray-600 text-mono">Category</th>
                <th class="px-4 py-4 text-left text-sm font-semibold text-gray-600 text-mono">Date</th>
                <th class="px-4 py-4 text-right text-sm font-semibold text-gray-600 text-mono" style="padding-right: 125px;">Actions</th>

            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">

            @forelse ($reports as $report)
            <tr
                data-id="{{ $report->id }}"
                data-date="{{ optional($report->report_date)->format('Y-m') }}"
                data-pdf="{{ route('reports.view', $report->id) }}">

                <td class="px-4 py-2">{{ $report->name }}</td>
                <td class="px-4 py-2">{{ $report->type }}</td>
                <td class="px-4 py-2">{{ $report->category }}</td>

                <td>
                    {{ $report->date ? \Carbon\Carbon::parse($report->date)->format('M, Y') : '-' }}
                </td>

                <td class="px-4 py-2 flex justify-end gap-2">

                    <!-- VIEW -->
                    <button
                        class="view-btn flex items-center gap-2 px-3 py-1 text-white rounded-md"
                        data-pdf="{{ route('reports.view', $report->id) }}" style="background-color: #408A40;">
                        View
                    </button>

                    <!-- DOWNLOAD -->
                    <a href="{{ route('reports.download', $report->id) }}"
                        class="download-btn flex items-center gap-2 px-3 py-1 text-white rounded-md" style="background-color: #205C2E;">
                        Download
                    </a>

                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-gray-500">
                    No reports found
                </td>
            </tr>
            @endforelse


        </tbody>
    </table>

</div>

<!-- PDF Modal OUTSIDE TABLE -->
<div id="pdfModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="pdf-modal-container">
        <div class="pdf-modal-header">
            <h3 style="font-weight: 500">PDF Preview</h3>
            <button id="closePDF" class="pdf-close-btn">&times;</button>
        </div>
        <iframe id="pdfFrame" src="" class="pdf-frame"></iframe>
    </div>
</div>

<style>
    .clickable {
        cursor: pointer;

        text-decoration: underline;
    }

    .view-btn {
        background-color: #103c64ff;
        /* dark green */
    }

    .view-btn:hover {
        background-color: #091f3cff;
        /* darker green */
    }

    .download-btn {
        background-color: #0f5132;
        /* dark green */
    }

    .download-btn:hover {
        background-color: #0b3d27;
        /* darker green */
    }

    .pdf-modal-header {
        display: flex;
        justify-content: space-between;
        /* title left, button right */
        align-items: center;
        padding: 10px 20px;
        background-color: #f5f5f5;
        border-bottom: 1px solid #ccc;
    }

    .pdf-close-btn {
        font-size: 24px;
        background: none;
        border: none;
        cursor: pointer;
        color: #333;
    }

    .pdf-close-btn:hover {
        color: red;
        /* hover effect optional */
    }

    #pdfModal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        display: none;
        /* default hidden */
        justify-content: center;
        align-items: center;
    }

    .pdf-modal-container {
        background-color: white;
        width: 40vw;
        height: 80vh;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .pdf-frame {
        flex: 1;
        width: 100%;
        height: 100%;
        border: none;
    }
</style>

@endsection

@section('scripts')
@vite(['resources/js/pages/report.js'])
@endsection