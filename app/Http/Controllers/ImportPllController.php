<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\ImportFile;
use App\Models\PllProject;
use App\Models\Tehsil;
use App\Models\Zone;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Spatie\SimpleExcel\SimpleExcelReader;

class ImportPllController extends Controller
{
    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv',

        ]);

        $file = $request->file('file');
        $tempFilePath = tempnam(sys_get_temp_dir(), 'pll_') . '.csv';

        // Copy uploaded file content to temp file
        file_put_contents($tempFilePath, file_get_contents($file->getRealPath()));
        $missingLog = storage_path('logs/pll_missing.csv');
        $errorLog = storage_path('logs/pll_errors.csv');

        file_put_contents($missingLog, "stage,zone,division,district,tehsil,row,reason\n");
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

                    // Admin mapping
                    $zoneName = $s('Zone');
                    $divName  = $s('Division');
                    $distName = $s('District');
                    $tehName  = $s('Tehsil');

                    [$distName,] = $this->normalizeKohistan($distName, $tehName);

                    $zoneId     = Zone::where('zone_name', $zoneName)->value('id');
                    $divisionId = Division::where('division_name', $divName)->value('id');
                    $districtId = District::where('district_name', $distName)->value('id');
                    $tehsilId   = Tehsil::where('tehsil_name', $tehName)->value('id');

                    if (!$zoneId || !$divisionId || !$districtId || !$tehsilId) {
                        file_put_contents($missingLog, "pll,$zoneName,$divName,$distName,$tehName,{$count},admin mapping missing\n", FILE_APPEND);
                        continue;
                    }

                    // Map numeric and date fields
                    $totalUnitCost = $toNum($row['Total Unit Cost (RS.)'] ?? null);
                    $govtShare     = $toNum($row['Govt. Share (Rs.)'] ?? null);
                    $farmerShare   = $toNum($row['Farmer Share (Rs.)'] ?? null);
                    $deliveryDate  = $toDate($row['Delivery Date'] ?? null);

                    $paymentStatus = $s("WC Milestone Payments (Completion Status)");
                    $validStatuses = ['Pending', 'Completed'];
                    if (!in_array($paymentStatus, $validStatuses)) $paymentStatus = 'Pending';

                    $status = ucfirst(strtolower(trim($s("Status"))));
                    $statusMap = ['Delivered' => 'Completed'];
                    $status = $statusMap[$status] ?? $status;

                    // Create PLL record
                    PllProject::create([
                        'id'              => $s('PLL ID'),
                        'source_key'      => 'PLL-' . Str::uuid(),
                        'zone_id'         => $zoneId,
                        'division_id'     => $divisionId,
                        'district_id'     => $districtId,
                        'tehsil_id'       => $tehsilId,
                        'village'         => $s('Village'),
                        'beneficiary_name' => $s("Beneficiary's Name"),
                        'father_name'     => $s('Father Name'),
                        'cnic_no'         => $s('CNIC No.'),
                        'contact_no'      => $s('Contact No.'),
                        'ssc'             => $s('Name of SSC'),
                        'make_model'      => $s('Make & Model'),
                        'coordinates'     => $s('Coordinates'),
                        'picture'         => $s('PLL Picture'),
                        'financial_year'  => $s('Financial Year'),
                        'work_order_cancelled' => $this->toBool($s('Work Order Cancelled')),
                        'cancellation_reason' => $s('Cancellation Reason'),
                        'comment'         => $s('If any comment related to Verified Data'),
                        'total_unit_cost' => $totalUnitCost,
                        'govt_share'      => $govtShare,
                        'farmer_share'    => $farmerShare,
                        'delivery_date'   => $deliveryDate,
                        'status'          => $status,
                        'payment_status'  => $paymentStatus,
                    ]);

                    $imported++;
                } catch (\Throwable $e) {
                    file_put_contents($errorLog, "{$count},\"" . str_replace('"', '""', $e->getMessage()) . "\"\n", FILE_APPEND);
                }
            }

            ImportFile::create([
                'user_id' => Auth::id(),
                'file_name' => $file->getClientOriginalName(),
                'component_type' => $request->mainComponent,
                'sub_component' => $request->subComponent ?? null
            ]);

            // Cleanup temp file
            if (file_exists($tempFilePath)) {
                unlink($tempFilePath);
            }

            return response()->json([
                'status' => true,
                'message' => "Import completed. Total: $count, Success: $imported",
                'missing_log' => $missingLog,
                'error_log' => $errorLog
            ]);
        } catch (\Throwable $th) {
            if (file_exists($tempFilePath)) unlink($tempFilePath);
            return response()->json(['status' => 'error', 'message' => 'Import failed: ' . $e->getMessage()]);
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

    private function mapSSC($v): ?string
    {
        $v = trim(strtolower((string)$v));
        return match (true) {
            str_contains($v, 'cross')   => 'Cross Field Agro',
            str_contains($v, 'ruba')    => 'Ruba Digital',
            str_contains($v, 'modern')  => 'Modern Farming Laser',
            str_contains($v, 'haji')    => 'Haji & Sons International',
            str_contains($v, 'next')    => 'Next Level',
            default                     => null
        };
    }

    private function mapStatus(?string $v): string
    {
        $v = strtolower(trim((string)$v));
        $v = str_replace(['_', '-', '–', '—'], ' ', $v);
        $v = preg_replace('/\s+/', ' ', $v);

        if ($v === '') return 'Completed';    //means delivered
        if (str_contains($v, 'completed') || str_contains($v, 'delivered')) return 'Completed';
        if (str_contains($v, 'cancel')) return 'Cancelled';
        return 'Under Progress';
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
}
