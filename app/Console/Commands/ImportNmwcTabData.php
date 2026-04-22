<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\SimpleExcel\SimpleExcelReader;
// use App\Models\NMWCTabData;
use App\Models\Zone;
use App\Models\Division;
use App\Models\District;
use App\Models\NMWCTabData;
use App\Models\Tehsil;
use App\Models\TypeOfLining;

class ImportNmwcTabData extends Command
{
    protected $signature = 'nmwc:import {file}';
    protected $description = 'Import NMWC_TAB_DATA Excel sheet';

    public function handle()
    {
        $file = $this->argument('file');

        if (!file_exists($file)) {
            $this->error("File not found: $file");
            return Command::FAILURE;
        }

        $this->info("Import started...");

        $rows = SimpleExcelReader::create($file)->getRows();

        $rows->each(function ($row) {

            // Helper to clean values
            $clean = function ($v) {
                if ($v === "" || $v === null || $v === " ") return null;
                if (is_numeric($v)) return $v + 0;   // force to number
                return $v;
            };

            // Map foreign keys, create if not exists
            // Zone
            $zone_id = Zone::firstOrCreate(
                ['zone_name' => $row['Zone'] ?? null]
            )->id;

            // Division (requires zone_id)
            $division_id = Division::firstOrCreate(
                ['division_name' => $row['Division'] ?? null, 'zone_id' => $zone_id]
            )->id;

            // District (requires division_id)
            $district_id = District::firstOrCreate(
                ['district_name' => $row['District'] ?? null, 'division_id' => $division_id]
            )->id;

            // Tehsil (requires district_id)
            $tehsil_id = Tehsil::firstOrCreate(
                ['tehsil_name' => $row['Tehsil'] ?? null, 'district_id' => $district_id]
            )->id;

            // Type of Lining (assume 'name' column)
            $type_of_lining_id = TypeOfLining::firstOrCreate(
                ['lining_type' => $row['Type of Lining'] ?? null]
            )->id;


            // Insert row
            NMWCTabData::create([
                'zone_id'                 => $zone_id,
                'division_id'             => $division_id,
                'district_id'             => $district_id,
                'tehsil_id'               => $tehsil_id,
                'type_of_lining_id'       => $type_of_lining_id,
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
        });

        $this->info("Import completed successfully!");
        return Command::SUCCESS;
    }
}
