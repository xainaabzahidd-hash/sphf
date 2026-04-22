<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\SimpleExcel\SimpleExcelReader;
use App\Models\{ Zone, Division, District, Tehsil, MeDashboard };

class MeDashboardSeeder extends Seeder
{
    public function run(): void
    {
        $file = storage_path('app/me_dashboard.xlsx');

        if (!file_exists($file)) {
            dd("❌ Excel File Not Found: " . $file);
        }

        $rows = SimpleExcelReader::create($file)->getRows();
        $rowNumber = 1;

        foreach ($rows as $row) {

            // Helpers
            $clean = fn($v) => ($v === null || trim($v) === '') ? null : trim($v);
            $int   = fn($v) => (is_numeric($v) ? intval($v) : null);

            // Extract location names
            $zoneName     = $clean($row['Zone'] ?? null);
            $divisionName = $clean($row['Division'] ?? null);
            $districtName = $clean($row['District'] ?? null);
            $tehsilName   = $clean($row['Tehsil'] ?? null);

            //------------------------------
            // AUTO-CREATE LOCATION RECORDS
            //------------------------------

            // ZONE
            $zoneId = null;
            if ($zoneName) {
                $zoneId = Zone::firstOrCreate(
                    ['zone_name' => $zoneName],
                    ['created_at' => now(), 'updated_at' => now()]
                )->id;
            }

            // DIVISION
            $divisionId = null;
            if ($divisionName) {
                $divisionId = Division::firstOrCreate(
                    ['division_name' => $divisionName],
                    ['zone_id' => $zoneId], // link to zone
                    ['created_at' => now(), 'updated_at' => now()]
                )->id;
            }

            // DISTRICT
            $districtId = null;
            if ($districtName) {
                $districtId = District::firstOrCreate(
                    ['district_name' => $districtName],
                    ['division_id' => $divisionId],
                    ['created_at' => now(), 'updated_at' => now()]
                )->id;
            }

            // TEHSIL
            $tehsilId = null;
            if ($tehsilName) {
                $tehsilId = Tehsil::firstOrCreate(
                    ['tehsil_name' => $tehsilName],
                    ['district_id' => $districtId],
                    ['created_at' => now(), 'updated_at' => now()]
                )->id;
            }

            //------------------------------
            // INSERT INTO MAIN TABLE
            //------------------------------

            MeDashboard::create([
                'sr_no'     => $int($row['Sr.#'] ?? null),
                'scheme_id' => $clean($row['Scheme ID'] ?? null),

                'zone_id'     => $zoneId,
                'division_id' => $divisionId,
                'district_id' => $districtId,
                'tehsil_id'   => $tehsilId,

                'financial_year' => $clean($row['F.Year'] ?? null),
                'survey_date'    => $this->formatDate($row['Survey Date'] ?? null),
                'survey_type'    => $clean($row['Survey Type'] ?? null),

                'intervention' => $clean($row['Intervention'] ?? null),
                'scheme_name'  => $clean($row['Scheme Name'] ?? null),

                'latitude'  => $clean($row['Latitude'] ?? null),
                'longitude' => $clean($row['Longitude'] ?? null),

                'status_of_watercourse_improvement' =>
                    $clean($row['Status of the Watercourse Improvement'] ?? null),

                'category' => $clean($row['Category'] ?? null),
                'type'     => $clean($row['Type'] ?? null),

                'head'   => $int($row['Head'] ?? null),
                'middle' => $int($row['Middle'] ?? null),
                'tail'   => $int($row['Tail'] ?? null),

                'male'   => $int($row['Male'] ?? null),
                'female' => $int($row['Female'] ?? null),

                'coordinates' => $clean($row['Coordinates'] ?? null),

                'phase'         => $clean($row['Phase.#'] ?? null),
                'survey_date_2' => $this->formatDate($row['Survey Date.1'] ?? null),
                'team_no'       => $int($row['Team.#'] ?? null),
            ]);

            $rowNumber++;
        }

        echo "\n✔ M&E Dashboard Data Imported Successfully!\n";
    }

    private function formatDate($value)
    {
        if ($value === null || $value === '') return null;

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        if (is_numeric($value)) {
            return \Carbon\Carbon::createFromTimestamp(($value - 25569) * 86400)
                ->format('Y-m-d');
        }

        try {
            return \Carbon\Carbon::parse(trim($value))->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
