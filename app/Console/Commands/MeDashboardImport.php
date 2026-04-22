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
    MeDashboard,
    Tehsil
};
use Illuminate\Support\Str;


class MeDashboardImport extends Command
{

    protected $signature = 'me:import {file}';
    protected $description = 'Import MEIE master sheet (truncate and reload normalized data)';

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
        MeDashboard::truncate();
        DB::statement("SET FOREIGN_KEY_CHECKS=1");
        $this->info("Old PLL data cleared.");

        $rows = SimpleExcelReader::create($file)
            ->useDelimiter(',')
            ->getRows(); // auto-detect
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


                // $zoneName = $s('Zone');
                // $divName  = $s('Division');
                // $distName = $s('District');
                // $tehName  = $s('Tehsil');

                $zoneName = $this->normalizeAdmin($s('Zone'));
                $divName  = $this->normalizeAdmin($s('Division'));
                $distName = $this->normalizeAdmin($s('District'));
                $tehName  = $this->normalizeAdmin($s('Tehsil'));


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
