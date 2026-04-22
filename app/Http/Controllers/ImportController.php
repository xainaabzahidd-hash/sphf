<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Import;
use App\Jobs\ImportWatercoursesJob;
use Illuminate\Support\Facades\Storage;

class ImportController extends Controller
{
    public function index()
    {
        return view('imports.watercourses', [
            'imports' => Import::latest()->paginate(10)
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:20480', // 20 MB
        ]);

        $path = $request->file('file')->store('imports');

        // record import meta
        $import = Import::create([
            'file_path' => $path,
            'status'    => 'Pending',
            'processed_rows' => 0,
            'user_id'   => auth()->id(),
        ]);

        // queue job so browser can safely close
        ImportWatercoursesJob::dispatch($import->id)->onQueue('imports');

        return redirect()->back()->with('success',
            'Import queued successfully. You may close this page; processing will continue in background.'
        );
    }
}
