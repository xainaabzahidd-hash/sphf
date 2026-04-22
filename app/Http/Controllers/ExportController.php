<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ExportController extends Controller
{
    public function downloadSample(Request $request)
    {
        $file = basename($request->query('file', 'WC_sample_final')); // sanitize
        $fileWithExtension = $file . '.csv';

        // Correct path
        $path = storage_path("app/public/samples/$fileWithExtension");

        if (!file_exists($path)) {
            abort(404, 'Sample file not found.');
        }

        Log::info("Sample CSV requested: $file"); // optional logging

        return response()->download($path, $fileWithExtension);
    }
}
