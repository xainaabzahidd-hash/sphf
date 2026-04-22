<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::get();

        return view('pages.report.report', compact('reports'));
    }

    public function meieIndex()
    {
        $reports = Report::get();

        return view('pages.meie-dashboard', compact('reports'));
    }



    public function view(Report $report)
    {
        $filePath = storage_path('app/public/' . $report->file);
        abort_unless(file_exists($filePath), 404);

        return response()->file($filePath);
    }

    public function download(Report $report)
    {
        $filePath = storage_path('app/public/' . $report->file);

        abort_unless(file_exists($filePath), 404);

        return response()->download($filePath);
    }




    public function adminIndex()
    {

        $reports = Report::get();
        return view('admin-forms.report', compact('reports'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'type' => 'required|string',
            'category' => 'required|string',
            'date' => 'required|date_format:Y-m',
            'file' => 'required|file|mimes:pdf',
        ]);

        $file = $request->file('file')->store('reports', 'public');

        $report = Report::create([
            'name' => $request->name,
            'type' => $request->type,
            'category' => $request->category,
            'date' => $request->date,
            'file' => $file,
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Report added successfully',
            'report' => $report
        ]);
    }

    public function update(Request $request, Report $report)
    {
        $request->validate([
            'file' => 'nullable|file|mimes:pdf',
            'name' => 'required|string',
            'type' => 'required|string',
            'category' => 'required|string',
            'date' => 'nullable|date',
        ]);

        if ($request->hasFile('file')) {
            // delete old file
            if ($report->file && Storage::disk('public')->exists($report->file)) {
                Storage::disk('public')->delete($report->file);
            }
            $report->file = $request->file('file')->store('reports', 'public');
        }

        $report->update($request->only('name', 'type', 'category', 'date'));

        // Return updated report
        return response()->json([
            'message' => 'Report updated successfully',
            'report' => $report
        ]);
    }






    public function edit(Report $report)
    {
        return response()->json(['data' => $report]);
    }




    public function destroy(Report $report)
    {
        if ($report->file && Storage::disk('public')->exists($report->file)) {
            Storage::disk('public')->delete($report->file);
        }

        $report->delete();

        return response()->json(['message' => 'Report deleted successfully']);
    }
}
