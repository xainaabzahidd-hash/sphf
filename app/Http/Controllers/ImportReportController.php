<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ImportFile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\SimpleExcel\SimpleExcelReader;

class ImportReportController extends Controller
{
    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv',
        ]);

        $file = $request->file('file');
        $tempFilePath = tempnam(sys_get_temp_dir(), 'reports_') . '.csv';
        file_put_contents($tempFilePath, file_get_contents($file->getRealPath()));

        $errorLog = storage_path('logs/report_import_errors.csv');
        file_put_contents($errorLog, "row,error\n");

        $rows = SimpleExcelReader::create($tempFilePath)->getRows();

        $total = 0;
        $imported = 0;

        foreach ($rows as $row) {
            $total++;

            try {
                if ($this->isBlankRow($row)) {
                    continue;
                }

                // 🔒 Normalize date to YYYY-MM ONLY
                $date = $this->normalizeDate($row['date'] ?? null);
                if (!$date) {
                    throw new \Exception('Invalid date. Expected YYYY-MM');
                }

                DB::beginTransaction();

                Report::create([
                    'name'     => $this->s($row['name'] ?? ''),
                    'file'     => $this->s($row['file'] ?? ''),
                    'type'     => $this->s($row['type'] ?? 'MMR'),
                    'category' => $this->s($row['category'] ?? 'Monthly'),
                    'date'     => $date,   // CHAR(7) safe
                ]);

                DB::commit();
                $imported++;

            } catch (\Throwable $e) {
                DB::rollBack();
                file_put_contents(
                    $errorLog,
                    "{$total},\"" . str_replace('"', '""', $e->getMessage()) . "\"\n",
                    FILE_APPEND
                );
            }
        }

        ImportFile::create([
            'user_id'        => Auth::id(),
            'file_name'      => $file->getClientOriginalName(),
            'component_type' => 'Reports',
        ]);

        if (file_exists($tempFilePath)) {
            unlink($tempFilePath);
        }

        return response()->json([
            'status'    => true,
            'message'   => "Import complete. Total: {$total}, Imported: {$imported}",
            'error_log' => $errorLog,
        ]);
    }

    /* ================= HELPERS ================= */

    private function normalizeDate($v): ?string
    {
        if (!$v) return null;

        $v = trim((string)$v);

        // Already YYYY-MM
        if (preg_match('/^\d{4}-\d{2}$/', $v)) {
            return $v;
        }

        // Convert full date → YYYY-MM
        try {
            return Carbon::parse($v)->format('Y-m');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function isBlankRow(array $row): bool
    {
        foreach ($row as $v) {
            if (trim((string)$v) !== '') return false;
        }
        return true;
    }

    private function s($v): string
    {
        return trim(preg_replace('/\s+/', ' ', (string)$v));
    }
}
