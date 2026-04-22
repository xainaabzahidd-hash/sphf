<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\SimpleExcel\SimpleExcelReader;
use App\Models\{ Zone, Division, District, Tehsil };

class WcImportAdmin extends Command
{
    protected $signature = 'wc:import-admin {file}';
    protected $description = 'Import Zones → Divisions → Districts → Tehsils from WC Master CSV';

    public function handle()
    {
        $file = $this->argument('file');
        if (!is_file($file)) {
            $this->error("CSV not found: {$file}");
            return Command::FAILURE;
        }

        $rows = SimpleExcelReader::create($file)
            ->useDelimiter(';')
            ->getRows();

        $missingLog = storage_path('logs/wc_missing.csv');
        file_put_contents($missingLog, "zone,division,district,tehsil,reason\n");

        // Caches
        $zoneIds = [];
        $divisionIds = [];
        $districtIds = [];
        $tehsilIds = [];

        $created = ['zone'=>0,'div'=>0,'dist'=>0,'teh'=>0];
        $count = 0;

        foreach ($rows as $row) {
            $count++;
            $row = $this->normalizeHeaders($row);

            // Always use Zone column FIRST
            $zoneName = $this->clean($row['Zone'] ?? '');

            // Division fallback
            $divName =
                $this->clean($row['Admin Division'] ?? '') ?: 
                $this->clean($row['Division'] ?? '');

            // District fallback
            $distName =
                $this->clean($row['Admin District'] ?? '') ?: 
                $this->clean($row['District'] ?? '');

            // Tehsil fallback
            $tehName =
                $this->clean($row['Admin Tehsil'] ?? '') ?: 
                $this->clean($row['Tehsil'] ?? '');

            // Normalize Kohistan districts
            [$distName] = $this->normalizeKohistan($distName, $tehName);

            // Skip if completely blank
            if (!$zoneName && !$divName && !$distName && !$tehName) {
                continue;
            }

            // Missing required
            if (!$zoneName || !$divName || !$distName || !$tehName) {
                file_put_contents(
                    $missingLog,
                    "{$zoneName},{$divName},{$distName},{$tehName},missing\n",
                    FILE_APPEND
                );
                continue;
            }

            // ---------------------------
            // ZONE
            // ---------------------------
            if (!isset($zoneIds[$zoneName])) {
                $z = Zone::firstOrCreate(['zone_name' => $zoneName]);
                $zoneIds[$zoneName] = $z->id;
                if ($z->wasRecentlyCreated) $created['zone']++;
            }
            $zoneId = $zoneIds[$zoneName];

            // ---------------------------
            // DIVISION
            // ---------------------------
            $divKey = "$zoneId|$divName";
            if (!isset($divisionIds[$divKey])) {
                $d = Division::firstOrCreate([
                    'division_name' => $divName,
                    'zone_id'       => $zoneId
                ]);
                $divisionIds[$divKey] = $d->id;
                if ($d->wasRecentlyCreated) $created['div']++;
            }
            $divisionId = $divisionIds[$divKey];

            // ---------------------------
            // DISTRICT
            // ---------------------------
            $distKey = "$divisionId|$distName";
            if (!isset($districtIds[$distKey])) {
                $di = District::firstOrCreate([
                    'district_name' => $distName,
                    'division_id'   => $divisionId
                ]);
                $districtIds[$distKey] = $di->id;
                if ($di->wasRecentlyCreated) $created['dist']++;
            }
            $districtId = $districtIds[$distKey];

            // ---------------------------
            // TEHSIL
            // ---------------------------
            $tehKey = "$districtId|$tehName";
            if (!isset($tehsilIds[$tehKey])) {
                $t = Tehsil::firstOrCreate([
                    'tehsil_name' => $tehName,
                    'district_id' => $districtId
                ]);
                $tehsilIds[$tehKey] = $t->id;
                if ($t->wasRecentlyCreated) $created['teh']++;
            }

            if ($count % 300 == 0) {
                $this->info("$count rows processed...");
            }
        }

        $this->info("DONE → Zones:{$created['zone']} Divisions:{$created['div']} Districts:{$created['dist']} Tehsils:{$created['teh']}");
        return Command::SUCCESS;
    }

    private function clean($v)
    {
        // Strong cleanup: remove hidden UTF-8 characters
        $v = preg_replace('/[\x{FEFF}\x{200B}-\x{200D}\x{00A0}]/u', '', $v);
        return trim(preg_replace('/\s+/', ' ', (string)$v));
    }

    private function normalizeHeaders($row)
    {
        $out = [];
        foreach ($row as $k => $v) {
            $k = preg_replace('/[\x{FEFF}\x{200B}-\x{200D}]/u', '', $k);
            $k = trim(preg_replace('/\s+/', ' ', $k));
            $out[$k] = $v;
        }
        return $out;
    }

    private function normalizeKohistan($district, $tehsil)
    {
        $d = strtolower($district);
        if ($d !== "kohistan") return [$district, false];

        $t = strtolower($tehsil);
        if (in_array($t, ['dassu','pallas','kandia','ranolia'])) return ['Upper Kohistan', true];
        if (in_array($t, ['pattan'])) return ['Lower Kohistan', true];

        return [$district, false];
    }
}
