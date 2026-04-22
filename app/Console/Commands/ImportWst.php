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
    TypeOfLining,
    TypeOfIrrigation,
    WstBase,
    WstIrrigationSource,
    WstUserAssociation,
    WstIssuanceTs,
    WstMilestonePayment,
    WstVerifiedData
};
use Illuminate\Support\Str;

class ImportWst extends Command
{
    protected $signature = 'wst:import {file}';
    protected $description = 'Import WST master sheet (truncate and reload normalized data)';

    private string $missingLog;
    private string $errorLog;

    public function handle()
    {
        $file = $this->argument('file');
        if (!is_file($file)) {
            $this->error("CSV not found: {$file}");
            return Command::FAILURE;
        }

        $this->missingLog = storage_path('logs/wst_missing.csv');
        $this->errorLog   = storage_path('logs/wst_errors.csv');

        file_put_contents($this->missingLog, "stage,zone,division,district,tehsil,row,reason\n");
        file_put_contents($this->errorLog, "row,error\n");

        /** --- Truncate dependent tables --- */
        $this->info("Deleting previous WST data...");
        DB::statement("SET FOREIGN_KEY_CHECKS=0");
        WstIrrigationSource::truncate();
        WstVerifiedData::truncate();
        WstMilestonePayment::truncate();
        WstIssuanceTs::truncate();
        WstUserAssociation::truncate();
        WstBase::truncate();
        DB::statement("SET FOREIGN_KEY_CHECKS=1");
        $this->info("Old WST data cleared.");

        $rows = SimpleExcelReader::create($file)
            ->useDelimiter(',')
            ->getRows();
        $count = 0;
        $imported = 0;
        $missingCounter = 0;
        foreach ($rows as $row) {
            $count++;
            try {
                if ($this->isBlankRow($row)) continue;

                $s = fn($key) => $this->s($row[$key] ?? '');
                $toNum = fn($v) => $this->num($v);
                $toPct = fn($v) => $this->pct($v);

                $wstId = $s('WST ID');
                if ($wstId === '') {
                    $wstId = 'wc_missing_' . str_pad($missingCounter++, 6, '0', STR_PAD_LEFT);
                }
                $zoneName = $s('Zone/Unit');
                $divName  = $s('Division');
                $distName = $s('District');
                $tehName  = $s('Tehsil');

                [$distName,] = $this->normalizeKohistan($distName, $tehName);

                $zoneId     = Zone::where('zone_name', $zoneName)->value('id');
                $divisionId = Division::where('division_name', $divName)->value('id');
                $districtId = District::where('district_name', $distName)->value('id');
                $tehsilId   = Tehsil::where('tehsil_name', $tehName)->value('id');

                if (!$zoneId || !$divisionId || !$districtId || !$tehsilId) {
                    file_put_contents(
                        $this->missingLog,
                        "wst,$zoneName,$divName,$distName,$tehName,{$count},admin mapping missing\n",
                        FILE_APPEND
                    );
                    continue;
                }


                // $liningType = $s('Type of Lining');
                // $irrigType  = $s('Type of Irrigation Source');

                // if ($irrigType === '' || $irrigType === null) {
                //     return;
                // }
                // $lining = TypeOfLining::firstOrCreate(['lining_type' => $liningType ?: 'Unspecified']);
                // $irrig  = TypeOfIrrigation::firstOrCreate(['irrigation_type' => $irrigType ?: 'Unspecified']);

                $lining = TypeOfLining::firstOrCreate([
                    'lining_type' => $s('Type of Lining') ?: '',
                    'type' => 'WST'
                ]);

                $irrigLabel = $s('Type of Irrigation Source');
                $irrig = TypeOfIrrigation::firstOrCreate([
                    'irrigation_type' => $irrigLabel
                ]);

                DB::transaction(function () use ($s, $wstId, $row, $toNum, $toPct, $zoneId, $divisionId, $districtId, $tehsilId, $lining, $irrig) {

                    /** --- BASE --- */
                    $wst = new WstBase();
                    // $wst->source_key =  $s('Key');;
                    // $wst->source_key =  $wstId;

                    // --------------------------------------------------
                    // MIX LINING TYPE HANDLING (same logic as API)
                    // --------------------------------------------------
                    $mixLiningType = null;
                    $mixValue = $row['Mix Lining Type'] ?? null;

                    if ($lining && strtolower($lining->lining_type) === 'mix' && !empty($mixValue)) {

                        if (is_array($mixValue)) {
                            $mixLiningType = implode(',', $mixValue);
                        } else {
                            // normalize comma/semicolon separated CSV values
                            $mixParts = preg_split('/[;,]/', $mixValue);
                            $mixParts = array_map('trim', array_filter($mixParts));
                            $mixLiningType = implode(',', $mixParts);
                        }
                    }
                    $wst->source_key = 'WST-' . Str::uuid();
                    $wst->zone_id = $zoneId;
                    $wst->division_id = $divisionId;
                    $wst->district_id = $districtId;
                    $wst->tehsil_id = $tehsilId;
                    $wst->uc = $s('UC');
                    $wst->village = $s('Village');
                    $wst->lining_type_id = $lining->id;
                    $wst->mix_lining_type = $mixLiningType;
                    $wst->irrigation_type_id = $irrig->id;
                    $wst->wst_name = $s('WST Name');
                    $wst->non_canal_source = $this->mapNonCanalType($s('Non Canal Source'));
                    $wst->other_src = ($s('Non Canal Source') === 'Other Source') ? $s('Other Source') : null;
                    $wst->financial_year = $s('Financial Year');
                    $wst->status = $s('Status');
                    $wst->save();

                    $irrigType = strtolower($s('Type of Irrigation Source'));
                    $wstIrrigationData = [
                        'wst_id'               => $wst->id,
                        'irrigation_class'     => $this->mapIrrigationClass($s('Type of Irrigation Source')),
                        'canal_type'           => $s('Type of Canal') ?: null,
                        'canal'                => $this->sanitizeText($s('Canal')) ?: null,
                        'branch'               => $this->sanitizeText($s('Branch')) ?: null,
                        'distri'               => $this->sanitizeText($s('Distributary')) ?: null,
                        'minor'                => $this->sanitizeText($s('Minor')) ?: null,
                    ];

                    if (str_contains($irrigType, 'non') || str_contains($irrigType, 'tube') || str_contains($irrigType, 'well') || str_contains($irrigType, 'spring') || str_contains($irrigType, 'river') || str_contains($irrigType, 'nallah')) {
                        $wstIrrigationData['non_canal_source_type'] = $this->mapNonCanalType($s('Non Canal Source'));
                        $wstIrrigationData['nallah_name']           = $this->sanitizeText($s('Nallah')) ?: null;
                        $wstIrrigationData['stream_name']           = $this->sanitizeText($s('Stream')) ?: null;
                        $wstIrrigationData['river_name']            = $this->sanitizeText($s('River')) ?: null;
                        $wstIrrigationData['spring_name']           = $this->sanitizeText($s('Spring')) ?: null;
                        $wstIrrigationData['tube_well_name']        = $this->sanitizeText($s('Tube Well')) ?: null;
                        $wstIrrigationData['dug_well_name']         = $this->sanitizeText($s('Dug Well')) ?: null;
                        $wstIrrigationData['other_source_name']     = $this->sanitizeText($s('Other Source')) ?: null;
                    }

                    WstIrrigationSource::create($wstIrrigationData);


                    /** --- USER ASSOCIATION --- */
                    $wua = WstUserAssociation::create([
                        'wst_id' => $wst->id,
                        'reg_no' => $s('WUA Registration No.'),
                        'registration_date' => $this->date($row['WUA Registration Date'] ?? null),
                        'president_name' => $s('Name of WUA President'),
                        // 'cnic' => $s('CNIC No. of WUA President'),
                        'cnic' => $s('CNIC No'),
                        // 'contact' => $s('Contact No. of WUA President'),
                        'contact' => $s('Contact No'),
                        // 'total_shareholders' => $this->int($row['Total Number of Shareholders'] ?? null),
                        'total_shareholders' => $this->int($row['Total Number of Beneficiaries'] ?? null),
                        'male_member' => $this->int($row['Male - WUA Members'] ?? null),
                        'female_member' => $this->int($row['Female - WUA Members'] ?? null),
                        'total_members' => $this->int($row['Total WUA Members'] ?? null),
                        'gca' => $toNum($row['Gross Command Area (GCA) - (Acres)'] ?? null),
                        'cca' => $toNum($row['Cultural Command Area (CCA) - (Acres)'] ?? null),
                        'coordinates' => $s('Coordinates'),
                        'picture' => $s('Picture of WST Before Improvement'),
                        'wst_length' => $toNum($row['WST Length (Meter)'] ?? null),
                        'wst_width' => $toNum($row['WST Width (Meter)'] ?? null),
                        'wst_depth' => $toNum($row['WST Depth (Meter)'] ?? null),
                        'storage_capacity_m3' => $toNum($row['Storage Capacity (m3)'] ?? null),
                        'storage_capacity_gallon' => $toNum($row['Storage Capacity (Gallon)'] ?? null),
                        'design_discharge_cusec' => $toNum($row['Design Discharge (Cusec)'] ?? null),
                        'design_discharge_lps' => $toNum($row['Design Discharge (LPS)'] ?? null),
                        'comments' => $s('If any comment related to Profile Stage'),
                        'status' => $this->mapStatus($s('WST Identification (Completion Status)')),
                    ]);

                    /** --- ISSUANCE OF TS --- */
                    $ts = WstIssuanceTs::create([
                        'wst_id' => $wst->id,
                        'wua_id' => $wua->id,
                        // 'issuance_date' => $this->date($row['Issuance Date of Govt. Share'] ?? null),
                        'issuance_date' => $this->date($row['Issuance Date of TS'] ?? null),
                        // 'govt_share' => $toNum($row['Govt. Share (Rs.)'] ?? null),
                        'govt_share' => $toNum($row['Govt. Share/Material Cost (Rs.)'] ?? null),
                        // 'community_share' => $toNum($row['Community Share (Rs.)'] ?? null),
                        'community_share' => $toNum($row['Farmer Share (Rs.)'] ?? null),
                        'work_order_date' => $this->date($row['Work Order Date'] ?? null),
                        'completion_status' => $this->mapIssuanceStatus($s('WST Issuance of TS (Completion Status)')),
                        'comments' => $toNum($row['If any comment related to TS Stage'] ?? null),


                    ]);

                    /** --- MILESTONE PAYMENTS --- */
                    $mp = WstMilestonePayment::create([
                        'wst_id' => $wst->id,
                        'ts_id' => $ts->id,
                        'payment_criteria' => $this->trimLen($s('Payment Released Criteria'), 255),
                        'amount_1st_bill' => $toNum($row['Amount of ICR-I Released (Rs.)'] ?? null),
                        'date_1st_bill' => $this->date($row['Date of ICR-I Released'] ?? null),
                        'amount_2nd_bill' => $toNum($row['Amount of ICR-II Released (Rs.)'] ?? null),
                        'date_2nd_bill' => $this->date($row['Date of ICR-II Released'] ?? null),
                        'amount_final_bill' => $toNum($row['Amount of Final Released (Rs.)'] ?? null),
                        'date_final_bill' => $this->date($row['Date of Final Released'] ?? null),
                        'status' => $this->mapStatus($s('WST Milestone Payments (Completion Status)')),
                        'comments' => $toNum($row['If any comment related to Milestone Payments Stage'] ?? null),

                    ]);

                    /** --- VERIFIED DATA --- */
                    WstVerifiedData::create([
                        'wst_id' => $wst->id,
                        'milestone_payment_id' => $mp->id,
                        'completion_date' => $this->date($row['Completion Date'] ?? null),
                        'verified_total_amount' => $toNum($row['Verified Total Amount (Rs.)'] ?? null),
                        'verified_govt_share' => $toNum($row['Verified Govt. Share (Rs.)'] ?? null),
                        'verified_community_share' => $toNum($row['Verified Farmer Share (Rs.)'] ?? null),
                        'executed_length' => $toNum($row['Executed WST Length (Meter)'] ?? null),
                        'executed_width' => $toNum($row['Executed WST Width (Meter)'] ?? null),
                        'executed_depth' => $toNum($row['Executed WST Depth (Meter)'] ?? null),
                        'after_picture' => $s('Picture of WST - After Completion'),
                        'additional_cca' => $toNum($row['Addutitional CCA (Acres)'] ?? null),
                        'water_saving_percentage' => $toPct($row['Water Saving (%)'] ?? null),
                        'water_losses_before' => $toPct($row['Water Losses - Before Improvement'] ?? null),
                        'water_losses_after' => $toPct($row['Water Losses - After Improvement'] ?? null),
                        'completion_status' => $this->mapVerifiedStatus($s('WST Verified Data (Completion Status)')),
                    ]);
                });

                $imported++;
                if ($imported % 100 === 0) $this->info("$imported rows imported...");
            } catch (\Throwable $e) {
                file_put_contents($this->errorLog, "{$count},\"" . str_replace('"', '""', $e->getMessage()) . "\"\n", FILE_APPEND);
                $this->error("Row {$count} failed: " . $e->getMessage());
            }
        }

        $this->info("✅ Import finished. Total imported: $imported");
        $this->line("📄 Missing admin/log: {$this->missingLog}");
        $this->line("📄 Errors log: {$this->errorLog}");
        return Command::SUCCESS;
    }

    /* ----------------- helpers ----------------- */


    private function mapIrrigationClass(string $v): ?string
    {
        $label = $this->mapIrrigationType($v);
        return $label === 'Unknown' ? null : $label;
    }

    private function mapIrrigationType(string $v): string
    {
        $r = strtolower(trim($v));

        if (str_contains($r, 'non-canal')) {
            return 'Non-Canal Command Area';
        }

        if (str_contains($r, 'canal')) {
            return 'Canal Command Area';
        }

        return 'Unknown';
    }

    private function sanitizeText($v): string
    {
        // remove invalid UTF8 characters
        $v = mb_convert_encoding($v, 'UTF-8', 'UTF-8');

        // remove non-breaking space
        $v = str_replace("\xC2\xA0", ' ', $v);

        // remove weird replacement chars
        $v = str_replace(['�'], '', $v);

        // normalize spaces
        return trim(preg_replace('/\s+/', ' ', $v));
    }
    private function isBlankRow(array $row): bool
    {
        foreach ($row as $v) if (trim((string)$v) !== '') return false;
        return true;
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
        return is_numeric($v) ? (0 + $v) : null;
    }
    private function pct($v)
    {
        $n = $this->num(str_replace('%', '', (string)$v));
        if ($n === null) return null;
        return max(0, min(100, $n));
    }
    private function int($v)
    {
        if ($v === null) return null;
        $v = trim((string)$v);
        return ctype_digit($v) ? (int)$v : null;
    }
    private function trimLen($v, $l)
    {
        if (!$v) return null;
        $v = trim($v);
        return $v === '' ? null : mb_substr($v, 0, $l);
    }

    private function mapMixLiningType($v)
    {
        $r = strtolower(trim((string)$v));
        if ($r === '') return null; // leave blank if missing
        return match (true) {
            str_contains($r, 'pcc') => 'PCC',
            str_contains($r, 'brick') => 'Brick Masonry',
            str_contains($r, 'stone') => 'Stone Masonry',
            default => null
        };
    }

    private function mapNonCanalType($v)
    {
        $v = strtoupper(trim((string)$v));

        $map = [
            'KHWAR'   => 'Stream',
            'KHOR'    => 'Stream',
            'KHORR'   => 'Stream',
            'STREAM'  => 'Stream',
            'SPRING'  => 'Spring',
            'WELL'    => 'Well',
            'TUBE WELL' => 'Tube Well',
            'RIVER'   => 'River',
            'NULLAH'  => 'Nallah',
        ];

        // If it's a known value, return it
        if (isset($map[$v])) {
            return $map[$v];
        }

        // Normalize and check for valid entries
        $valid = ['Stream', 'Spring', 'Well', 'Tube Well', 'River', 'Nallah', 'Other Source'];
        $norm  = ucfirst(strtolower($v));

        // If recognized, return normalized version
        if (in_array($norm, $valid, true)) {
            return $norm;
        }

        // Default fallback if blank or unknown
        return 'Other Source';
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

    /* ----------------- STATUS MAPPERS ----------------- */

    private function mapStatus(?string $v): string
    {
        $v = strtolower(trim((string)$v));

        // Normalize dashes, underscores, and multiple spaces
        $v = str_replace(['_', '-', '–', '—'], ' ', $v);
        $v = preg_replace('/\s+/', ' ', $v);

        // Completed keyword check
        if ($v !== '' && str_contains($v, 'completed')) {
            return 'Completed';
        }

        // Default to Pending
        return 'Pending';
    }

    private function mapVerifiedStatus(?string $v): string
    {
        $v = strtolower(trim((string)$v));

        // Normalize variations
        $v = str_replace(['_', '-', '–', '—'], ' ', $v);
        $v = preg_replace('/\s+/', ' ', $v);

        if ($v === '') return 'Pending';
        if (str_contains($v, 'completed') || str_contains($v, 'verified')) return 'Verified';
        if (str_contains($v, 'reject')) return 'Rejected';

        return 'Pending';
    }

    private function mapIssuanceStatus(?string $v): string
    {
        $v = strtolower(trim((string)$v));

        // Normalize variations
        $v = str_replace(['_', '-', '–', '—'], ' ', $v);
        $v = preg_replace('/\s+/', ' ', $v);

        if ($v === '') return 'TS Pending';
        if (str_contains($v, 'completed')) return 'Completed';
        if (str_contains($v, 'cancel')) return 'Cancelled';

        return 'TS Pending';
    }
}
