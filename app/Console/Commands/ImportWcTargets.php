<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\SimpleExcel\SimpleExcelReader;
use App\Models\{Zone, Division, District, DivisionDistrictTargetWC, PllTarget};

class ImportWcTargets extends Command
{
    protected $signature = 'wc-target:import {file}';
    protected $description = 'Import WC Targets CSV';

    private string $missingLog;
    private string $errorLog;

    public function handle()
    {
        $file = $this->argument('file');
        if (!is_file($file)) {
            $this->error("CSV not found: {$file}");
            return Command::FAILURE;
        }

        $this->missingLog = storage_path('logs/wc_targets_missing.csv');
        $this->errorLog   = storage_path('logs/wc_targets_errors.csv');

        file_put_contents($this->missingLog, "zone,division,district,row,reason\n");
        file_put_contents($this->errorLog, "row,error\n");

        $this->info("Deleting previous WC Targets data...");
        DB::statement("SET FOREIGN_KEY_CHECKS=0");
        DivisionDistrictTargetWC::truncate();
        DB::statement("SET FOREIGN_KEY_CHECKS=1");
        $this->info("Old data cleared.");

        $rows = SimpleExcelReader::create($file)->useDelimiter(',')->getRows();
        $count = 0;
        $imported = 0;

        foreach ($rows as $row) {
            $count++;
            try {
                if ($this->isBlankRow($row)) continue;

                $zoneName     = $this->s($row['Zone/Unit'] ?? '');
                $divisionName = $this->s($row['Division'] ?? '');
                $districtName = $this->s($row['District'] ?? '');
                $financialYear= $this->s($row['Year'] ?? '');
                $targets      = $this->num($row['Targets'] ?? 0);
                $achieved     = $this->num($row['Achieved'] ?? 0);
                $achievedPercent = $this->num($row['Achieved %'] ?? 0);
                $status      = $this->s($row['Status'] ?? '');

                // Lookup IDs
                $zoneId     = Zone::where('zone_name', $zoneName)->value('id');
                $divisionId = Division::where('division_name', $divisionName)->value('id');
                $districtId = District::where('district_name', $districtName)->value('id');

                if (!$zoneId || !$divisionId || !$districtId) {
                    file_put_contents(
                        $this->missingLog,
                        "$zoneName,$divisionName,$districtName,$count,admin mapping missing\n",
                        FILE_APPEND
                    );
                    continue;
                }

                DivisionDistrictTargetWC::create([
                    'financial_year' => $financialYear,
                    'zone_id'        => $zoneId,
                    'division_id'    => $divisionId,
                    'district_id'    => $districtId,
                    'targets'        => $targets,
                    'achieved'       => $achieved,
                    'achieved_percent'=> $achievedPercent,
                    'status'         => $status,
                ]);

                $imported++;
                if ($imported % 50 === 0) $this->info("$imported rows imported...");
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

    private function s($v): string
    {
        return trim(preg_replace('/\s+/', ' ', (string)$v));
    }

    private function num($v)
    {
        if ($v === null) return 0;
        $v = str_replace(['%', ' ', ','], '', (string)$v);
        return is_numeric($v) ? (float)$v : 0;
    }
}
