<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\ImportFile;
use App\Models\MeDashboard;
use App\Models\Tehsil;
use App\Models\Zone;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\SimpleExcel\SimpleExcelReader;

class ImportMEIEController extends Controller
{
    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv',
        ]);

        $file = $request->file('file');
        $tempFilePath = tempnam(sys_get_temp_dir(), 'meie_tab_') . '.csv';
        file_put_contents($tempFilePath, file_get_contents($file->getRealPath()));

        $missingLog = storage_path('logs/meie_missing.csv');
        $errorLog = storage_path('logs/meie_errors.csv');

        file_put_contents($missingLog, "zone,division,district,tehsil,row,reason\n");
        file_put_contents($errorLog, "row,error\n");



        try {

            $rows = SimpleExcelReader::create($tempFilePath)->getRows();

            $count = 0;
            $imported = 0;

            foreach ($rows as $row) {
                $count++;
                try {
                    if ($this->isBlankRow($row)) continue;

                    $s = fn($key) => $this->s($row[$key] ?? '');
                    $toNum = fn($v) => $this->num($v);
                    $toDate = fn($v) => $this->date($v);

                    /** --- Admin Mapping --- */
                    $zoneName = $this->normalizeAdmin($s('Zone'));
                    $divName  = $this->normalizeAdmin($s('Division'));
                    $distName = $this->normalizeAdmin($s('District'));
                    $tehName  = $this->normalizeAdmin($s('Tehsil'));
                    [$distName,] = $this->normalizeKohistan($distName, $tehName);

                    $zoneId     = Zone::where('zone_name', $zoneName)->value('id');
                    $divisionId = Division::where('division_name', $divName)->value('id');
                    $districtId = District::where('district_name', $distName)->value('id');
                    $tehsilId   = Tehsil::where('tehsil_name', $tehName)->value('id');

                    if (!$zoneId || !$divisionId || !$districtId || !$tehsilId) {
                        file_put_contents(
                            $missingLog,
                            "$zoneName,$divName,$distName,$tehName,$count,Admin not found\n",
                            FILE_APPEND
                        );
                        continue;
                    }


                    MeDashboard::create([
                        'sr_no'           => $s('Sr.#'),
                        'scheme_id'      =>  $s('Scheme ID'),
                        'zone_id'         => $zoneId,
                        'division_id'     => $divisionId,
                        'district_id'     => $districtId,
                        'tehsil_id'       => $tehsilId,
                        'financial_year'  => $s('F.Year'),
                        'survey_date'   => $toDate($s("Survey Date")),
                        'survey_type'     => $s('Survey Type'),
                        'intervention' => $s('Intervention'),
                        'scheme_name'     => $s('Scheme Name'),
                        'latitude'  => $toNum($s('Latitude')),
                        'longitude' => $toNum($s('Longitude')),
                        'status_of_watercourse_improvement'      => $s('Status of the Watercourse Improvement'),
                        'category'     => $s('Category'),
                        'type'         => $s('Type'),
                        'head'   => $toNum($s('Head')),
                        'middle' => $toNum($s('Middle')),
                        'tail'   => $toNum($s('Tail')),
                        'male'   => $toNum($s('Male')),
                        'female' => $toNum($s('Female')),
                        'coordinates'      => $toNum($s('Latitude')) . ',' . $toNum($s('Longitude')),
                        'phase'    => $s('Phase.#'),
                        'survey_date_2' => $toDate($s("Survey Date")),
                        'team_no'          => $s('Team.#'),
                    ]);

                    $imported++;
                } catch (\Throwable $e) {
                    file_put_contents($errorLog, "{$count},\"" . str_replace('"', '""', $e->getMessage()) . "\"\n", FILE_APPEND);
                }
            }

            // Track imported file
            ImportFile::create([
                'user_id' => Auth::id(),
                'file_name' => $file->getClientOriginalName(),
                'component_type' => $request->mainComponent,
            ]);

            // Cleanup
            if (file_exists($tempFilePath)) unlink($tempFilePath);

            return response()->json([
                'status' => true,
                'message' => "NWMC import completed. Total: $count, Success: $imported",
                'missing_log' => $missingLog,
                'error_log' => $errorLog
            ]);
        } catch (\Throwable $th) {
            if (file_exists($tempFilePath)) unlink($tempFilePath);
            return response()->json(['status' => 'error', 'message' => 'Import failed: ' . $th->getMessage()]);
        }
    }

    /* ----------------- helpers ----------------- */
    private function isBlankRow(array $row): bool
    {
        foreach ($row as $v) if (trim((string)$v) !== '') return false;
        return true;
    }

    private function toBool($v): int
    {
        $v = strtolower(trim((string)$v));
        if ($v === '1' || $v === 'yes' || $v === 'true') return 1;
        return 0; // default
    }

    private function s($v): string
    {
        return trim(preg_replace('/\s+/', ' ', (string)$v));
    }

    private function date($v)
    {
        if (!$v) return null;
        try {
            return Carbon::parse($v)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function num($v)
    {
        if ($v === null) return null;
        $v = str_replace(['%', ' ', ','], '', (string)$v);
        if ($v === '' || $v === '?') return null;
        return is_numeric($v) ? (float)$v : null;
    }



    private function normalizeKohistan($district, $teh)
    {
        $d = strtolower(trim((string)$district));
        if ($d !== 'kohistan') return [$district, false];
        $t = strtolower(trim((string)$teh));
        $upper = ['dassu', 'pallas', 'kandia', 'ranolia'];
        $lower = ['pattan'];
        if (in_array($t, $upper, true)) return ['Upper Kohistan', true];
        if (in_array($t, $lower, true)) return ['Lower Kohistan', true];
        return [$district, false];
    }

    private function normalizeAdmin($v)
    {
        if ($v === null) return null;

        $v = trim($v);
        $v = preg_replace('/\s+/u', ' ', $v); // remove weird spaces
        $v = str_replace(['.', '-', '–', '—'], ' ', $v);
        $v = preg_replace('/\s+/u', ' ', $v);

        return $v;
    }
}
