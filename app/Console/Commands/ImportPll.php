<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\SimpleExcel\SimpleExcelReader;
use Carbon\Carbon;
use App\Models\{
    Zone,
    Division,
    District,
    Tehsil,
    PllProject
};
use Illuminate\Support\Str;

class ImportPll extends Command
{
    protected $signature = 'pll:import {file}';
    protected $description = 'Import PLL master sheet (truncate and reload normalized data)';

    private string $missingLog;
    private string $errorLog;

    public function handle()
    {
        $file = $this->argument('file');
        if (!is_file($file)) {
            $this->error("CSV not found: {$file}");
            return Command::FAILURE;
        }

        $this->missingLog = storage_path('logs/pll_missing.csv');
        $this->errorLog   = storage_path('logs/pll_errors.csv');

        file_put_contents($this->missingLog, "stage,zone,division,district,tehsil,row,reason\n");
        file_put_contents($this->errorLog, "row,error\n");

        /** --- Truncate --- */
        $this->info("Deleting previous PLL data...");
        DB::statement("SET FOREIGN_KEY_CHECKS=0");
        PllProject::truncate();
        DB::statement("SET FOREIGN_KEY_CHECKS=1");
        $this->info("Old PLL data cleared.");

        $rows = SimpleExcelReader::create($file)->useDelimiter(';')->getRows();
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


                $zoneName = $s('Zone/Unit');
                $divName  = $s('Division');
                $distName = $s('District');
                $tehName  = $s('Tehsil');

                if ($tehName === '') {
                    $this->info("Skipping row {$count} because Tehsil is empty.");
                    continue;
                }
                [$distName,] = $this->normalizeKohistan($distName, $tehName);

                $zoneId     = Zone::where('zone_name', $zoneName)->value('id');
                $divisionId = Division::where('division_name', $divName)->value('id');
                $districtId = District::where('district_name', $distName)->value('id');
                $tehsilId   = Tehsil::where('tehsil_name', $tehName)->value('id');

                if (!$zoneId || !$divisionId || !$districtId || !$tehsilId) {
                    file_put_contents(
                        $this->missingLog,
                        "pll,$zoneName,$divName,$distName,$tehName,{$count},admin mapping missing\n",
                        FILE_APPEND
                    );
                    continue;
                }


                $totalUnitCost = $toNum($row['Total Unit Cost (RS.)'] ?? null);
                $govtShare     = $toNum($row['Govt. Share (Rs.)'] ?? null);
                $farmerShare   = $toNum($row['Farmer Share (Rs.)'] ?? null);
                $deliveryDate  = $this->date($row['Delivery Date'] ?? null);

                $paymentStatus = $s("WC Milestone Payments (Completion Status)");
                $validStatuses = ['Pending', 'Completed'];
                if (!in_array($paymentStatus, $validStatuses)) {
                    $paymentStatus = 'Pending'; // default fallback
                }

                $status = trim($s("Status")); // or the correct column name

                // Normalize
                $status = ucfirst(strtolower($status));
                // Map CSV → DB ENUM
                $mapStatus = [
                    'Delivered' => 'Completed',
                ];
                $status = $mapStatus[$status] ?? null;
                /** --- Create PLL Project --- */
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
                if ($imported % 100 === 0) $this->info("$imported rows imported...");
            } catch (\Throwable $e) {
                file_put_contents(
                    $this->errorLog,
                    "{$count},\"" . str_replace('"', '""', $e->getMessage()) . "\"\n",
                    FILE_APPEND
                );
                $this->error("Row {$count} failed: " . $e->getMessage());
            }
        }

        $this->info("✅ Import finished. Total imported: $imported");
        $this->line("📄 Missing admin/log: {$this->missingLog}");
        $this->line("📄 Errors log: {$this->errorLog}");
        return Command::SUCCESS;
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
