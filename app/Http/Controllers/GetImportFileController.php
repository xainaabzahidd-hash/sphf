<?php

namespace App\Http\Controllers;

use App\Models\ImportFile;
use Illuminate\Http\Request;

class GetImportFileController extends Controller
{
    public function getImportFiles()
    {
        // $files = ImportFile::orderBy('created_at', 'desc')->get(['id', 'file_name', 'component_type', 'created_at']);
        $files = ImportFile::join('users', 'users.id', '=', 'import_files.user_id')
            ->orderBy('import_files.created_at', 'desc')
            ->get([
                'import_files.id',
                'import_files.file_name',
                'import_files.component_type',
                'import_files.created_at',
                'users.name as username'
            ]);


        return response()->json([
            'status' => true,
            'data' => $files
        ]);
    }
}
