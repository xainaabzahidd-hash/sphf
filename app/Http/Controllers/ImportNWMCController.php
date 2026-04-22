<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\ImportFile;
use App\Models\NMWCTabData;
use App\Models\Tehsil;
use App\Models\TypeOfLining;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\SimpleExcel\SimpleExcelReader;

class ImportNWMCController extends Controller
{
    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv',
        ]);

        $file = $request->file('file');
        $tempFilePath = tempnam(sys_get_temp_dir(), 'nwmc_tab_') . '.csv';
        file_put_contents($tempFilePath, file_get_contents($file->getRealPath()));

        $missingLog = storage_path('logs/nwmc_missing.csv');
        $errorLog = storage_path('logs/nwmc_errors.csv');

        file_put_contents($missingLog, "zone,division,district,tehsil,row,reason\n");
        file_put_contents($errorLog, "row,error\n");

        try {

            $rows = SimpleExcelReader::create($tempFilePath)->getRows();

            $count = 0;
            $imported = 0;

            foreach ($rows as $row) {
                $count++;
                try {
                    // Skip blank rows
                    if (empty(array_filter($row))) continue;

                    $clean = fn($v) => ($v === "" || $v === null || $v === " ") ? null : (is_numeric($v) ? $v + 0 : $v);

                    // Zone / Division / District / Tehsil
                    $zoneId = Zone::firstOrCreate(['zone_name' => $row['Zone'] ?? null])->id;
                    $divisionId = Division::firstOrCreate(['division_name' => $row['Division'] ?? null, 'zone_id' => $zoneId])->id;
                    $districtId = District::firstOrCreate(['district_name' => $row['District'] ?? null, 'division_id' => $divisionId])->id;
                    $tehsilId = Tehsil::firstOrCreate(['tehsil_name' => $row['Tehsil'] ?? null, 'district_id' => $districtId])->id;

                    // Type of Lining
                    $typeOfLiningId = TypeOfLining::firstOrCreate(['lining_type' => $row['Type of Lining'] ?? null])->id;

                    // Create NWMC row
                    NMWCTabData::create([
                        'zone_id'                 => $zoneId,
                        'division_id'             => $divisionId,
                        'district_id'             => $districtId,
                        'tehsil_id'               => $tehsilId,
                        'type_of_lining_id'       => $typeOfLiningId,
                        'name_of_watercourse'     => $row['Name of Watercourse'] ?? null,
                        'financial_year'          => $row['Financial Year'] ?? null,
                        'wc_wst_type'             => $row['WC/WST Type'] ?? null,
                        'village_council'         => $row['Village Council'] ?? null,
                        'provincial_constituency' => $row['Provincial Constituency'] ?? null,
                        'national_assembly'       => $row['National Assembly'] ?? null,
                        'commencement_date'       => $row['Commencement Date'] ?? null,
                        'completion_date'         => $row['Completion Date'] ?? null,
                        'total_material_cost'     => $clean($row['Total Material Cost'] ?? null),
                        'farmer_share'            => $clean($row['Farmer Share'] ?? null),
                        'total_cost_of_watercourse' => $clean($row['Total Cost of Watercourse'] ?? null),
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
}
