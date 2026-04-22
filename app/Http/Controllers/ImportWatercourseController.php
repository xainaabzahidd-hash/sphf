<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\ImportFile;
use App\Models\IrrigationSource;
use App\Models\MilestonePayment;
use App\Models\TechnicalSanction;
use App\Models\Tehsil;
use App\Models\TypeOfIrrigation;
use App\Models\TypeOfLining;
use App\Models\VerifiedData;
use App\Models\Watercourse;
use App\Models\WaterUserAssociation;
use App\Models\Zone;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\SimpleExcel\SimpleExcelReader;

class ImportWatercourseController extends Controller
{
    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv'
        ]);

        $file = $request->file('file');
        $tempPath = tempnam(sys_get_temp_dir(), 'wc_') . '.csv';
        file_put_contents($tempPath, file_get_contents($file->getRealPath()));

        $processed = $success = $failed = $skipped = 0;
        $errors = [];
        $rowNum = 0;

        // optional: log files
        $missingLog = storage_path('logs/wc_missing.csv');
        $errorLog = storage_path('logs/wc_errors.csv');
        file_put_contents($missingLog, "stage,zone,division,district,tehsil,row,reason\n");
        file_put_contents($errorLog, "row,error\n");

        try {
            SimpleExcelReader::create($tempPath)
                ->useDelimiter(',')
                ->getRows()
                ->each(function (array $row) use (
                    &$processed,
                    &$success,
                    &$failed,
                    &$skipped,
                    &$errors,
                    &$rowNum,
                    $missingLog,
                    $errorLog
                ) {
                    $rowNum++;
                    $processed++;

                    try {
                        // normalize headers
                        $row = $this->normalizeHeaders($row);

                        if ($this->isBlankRow($row)) {
                            $skipped++;
                            return;
                        }

                        $s = fn($key) => $this->cleanBasic($row[$key] ?? '');

                        // ----------------------------
                        // Generate WC ID
                        // ----------------------------
                        $wcId = $s('WC ID') ?: 'wc_missing_' . str_pad($rowNum, 6, '0', STR_PAD_LEFT);

                        // ----------------------------
                        // Lookup admin areas
                        // ----------------------------
                        $zoneName = $s('Zone/Unit');
                        $divName  = $s('Division');
                        $distName = $s('District');
                        $tehName  = $s('Tehsil');

                        [$distName] = $this->normalizeKohistan($distName, $tehName);

                        $zoneId     = Zone::where('zone_name', $zoneName)->value('id');
                        $divisionId = Division::where('division_name', $divName)->value('id');
                        $districtId = District::where('district_name', $distName)->value('id');
                        $tehsilId   = Tehsil::where('tehsil_name', $tehName)->value('id');

                        if (!$zoneId || !$divisionId || !$districtId || !$tehsilId) {
                            file_put_contents(
                                $missingLog,
                                "wc,$zoneName,$divName,$distName,$tehName,{$rowNum},admin mapping missing\n",
                                FILE_APPEND
                            );
                            $skipped++;
                            return;
                        }

                        // ----------------------------
                        // Lookups
                        // ----------------------------
                        $liningLabel = $s('Type of Lining') ?: '';
                        $lining = TypeOfLining::firstOrCreate(['lining_type' => $liningLabel]);

                        $irrigLabel = $s('Type of Irrigation Source') ?: '';
                        $irrig = TypeOfIrrigation::firstOrCreate(['irrigation_type' => $irrigLabel]);

                        $toNum = fn($v) => $this->num($v);
                        $toPct = fn($v) => $this->pct($v);

                        // ----------------------------
                        // DB Transaction
                        // ----------------------------
                        DB::transaction(function () use ($row, $s, $wcId, $zoneId, $divisionId, $districtId, $tehsilId, $lining, $irrig, $toNum, $toPct, $rowNum, $missingLog) {

                            $cleanScheme  = $this->sanitizeText($s('Watercourse Scheme Name') ?: $s('Scheme Name') ?: $s('Village') ?: $s('UC'));
                            if ($cleanScheme === '') {
                                file_put_contents(
                                    $missingLog,
                                    "wc,,,,,{$rowNum},missing scheme name\n",
                                    FILE_APPEND
                                );
                                throw new \RuntimeException("Missing scheme name");
                            }

                            $cleanUC      = $this->sanitizeText($s('UC'));
                            $cleanVillage = $this->sanitizeText($s('Village'));

                            // ----------------------------
                            // WATERCOURSE
                            // ----------------------------
                            $wc = new Watercourse();

                            $mixLiningType = null;
                            $mixValue = $row['Mix Lining Type'] ?? null;
                            if ($lining && strtolower($lining->lining_type) === 'mix' && !empty($mixValue)) {
                                if (is_array($mixValue)) {
                                    $mixLiningType = implode(',', $mixValue);
                                } else {
                                    $mixParts = preg_split('/[;,]/', $mixValue);
                                    $mixParts = array_map('trim', array_filter($mixParts));
                                    $mixLiningType = implode(',', $mixParts);
                                }
                            }

                            $wc->mix_lining_type        = $mixLiningType;
                            $wc->source_key             = $wcId;
                            $wc->zone_id                = $zoneId;
                            $wc->division_id            = $divisionId;
                            $wc->district_id            = $districtId;
                            $wc->tehsil_id              = $tehsilId;
                            $wc->scheme_name            = $cleanScheme;
                            $wc->uc                     = $cleanUC;
                            $wc->village                = $cleanVillage;
                            $wc->wc_category            = $this->wcCategory($s('Category of WC Improvement'));
                            $wc->previous_scheme_name   = $s('Previous Improvement Scheme Name');
                            $wc->type_of_lining_id      = $lining->id;
                            $wc->pvc_pipe_dia           = $toNum($row['PVC Pipe Dia'] ?? null) ?? 0;
                            $wc->type_of_irrigation_id  = $irrig->id;
                            $wc->financial_year         = $s('Financial Year');
                            $wc->status                 = $s('Status');
                            $wc->save();

                            // ----------------------------
                            // IRRIGATION SOURCE
                            // ----------------------------
                            $irrigationSourceData = [
                                'watercourse_id'   => $wc->id,
                                'irrigation_class' => $this->mapIrrigationClass($s('Type of Irrigation Source')),
                                'canal_type'       => $s('Type of Canal') ?: null,
                                'canal'            => $this->sanitizeText($s('Canal')) ?: null,
                                'branch'           => $this->sanitizeText($s('Branch')) ?: null,
                                'distri'           => $this->sanitizeText($s('Distributary')) ?: null,
                                'minor'            => $this->sanitizeText($s('Minor')) ?: null,
                            ];

                            $irrigType = strtolower($s('Type of Irrigation Source'));
                            if (str_contains($irrigType, 'non') || str_contains($irrigType, 'tube') || str_contains($irrigType, 'well') || str_contains($irrigType, 'spring') || str_contains($irrigType, 'river') || str_contains($irrigType, 'nallah')) {
                                $irrigationSourceData['non_canal_source_type'] = $this->mapNonCanalType($s('Non Canal Source'));
                                $irrigationSourceData['nallah_name'] = $this->sanitizeText($s('Nallah')) ?: null;
                                $irrigationSourceData['stream_name'] = $this->sanitizeText($s('Stream')) ?: null;
                                $irrigationSourceData['river_name'] = $this->sanitizeText($s('River')) ?: null;
                                $irrigationSourceData['other_source_name'] = $this->sanitizeText($s('Other Source')) ?: null;
                            }

                            IrrigationSource::create($irrigationSourceData);

                            // ----------------------------
                            // WATER USER ASSOCIATION
                            // ----------------------------
                            // Fetch from CSV using exact column name
                            $coordStr = $this->sanitizeText($s('Coordinate')) ?? null;
                            $coordStr = str_replace('"', '', $coordStr);

                            $wua = WaterUserAssociation::create([
                                'watercourse_id'     => $wc->id,
                                'reg_no'             => $s('WUA Registration No.'),
                                'registration_date'  => $this->date($row['WUA Registration Date'] ?? null),
                                'president_name'     => $this->sanitizeText($s('Name of WUA President')),
                                'president_cnic'     => $s('CNIC No. of WUA President'),
                                'contact_no'         => $s('Contact No. of WUA President'),
                                'total_shareholders' => $this->int($row['Total Number of Shareholders'] ?? null),
                                'male_members'       => $this->int($row['Male - Watercourse Association Members'] ?? null),
                                'female_members'     => $this->int($row['Female - Watercourse Association Members'] ?? null),
                                'gca'                => $toNum($row['Gross Command Area (GCA) - (Acres)'] ?? null),
                                'cca'                => $toNum($row['Cultural Command Area (CCA) - (Acres)'] ?? null),
                                'total_length'       => $toNum($row['Total Length of Watercourse - (Meter)'] ?? null),
                                'lining_length'      => $toNum($row['Sanctioned Lining Length of Watercourse (Meter)'] ?? null),
                                'design_discharge'   => $toNum($row['Design Discharge (Cusec)'] ?? null),
                                'design_discharge_lps' => $toNum($row['Design Discharge (LPS)'] ?? null),
                                'coordinates'        => $coordStr,
                                'picture'            => $this->sanitizeText($s('Picture of Watercourse - Before Lining')) ?: null,
                                'status'             => $this->mapProfileStatus($s('WC Identification (Completion Status)')),
                            ]);

                            // ----------------------------
                            // TECHNICAL SANCTION
                            // ----------------------------
                            $ts = TechnicalSanction::create([
                                'watercourse_id' => $wc->id,
                                'wua_id'         => $wua->id,
                                'ts_date'        => $this->date($row['Issuance Date of Govt Share'] ?? null),
                                // 'govt_share'     => $toNum($row['Govt. Share (Rs.)'] ?? null) ?? 0,
                                'govt_share'      => $toNum($row['Govt Share (Rs.)'] ?? null) ?? 0,
                                'community_share' => $toNum($row['Community Share (Rs.)'] ?? null) ?? 0,
                                'work_order_date' => $this->date($row['Work Order Date'] ?? null),
                                'status'         => $this->mapIssuanceStatus($s('WC Issuance of TS (Completion Status)')),
                            ]);

                            // ----------------------------
                            // MILESTONE PAYMENTS
                            // ----------------------------
                            $criteria = trim($s('WC Payment Released Criteria')) ?: null;
                            $mp = MilestonePayment::create([
                                'watercourse_id'   => $wc->id,
                                'ts_id'            => $ts->id,
                                'payment_criteria' => $criteria,
                                'amount_1st_bill'  => $toNum($row['Amount of ICR-I Released (Rs.)'] ?? null) ?? 0,
                                'date_1st_bill'    => $this->date($row['Date of ICR-I Released'] ?? null),
                                'amount_2nd_bill'  => $toNum($row['2nd Bill Payment (Rs.)'] ?? null) ?? 0,
                                'date_2nd_bill'    => $this->date($row['2nd Bill Issuance Date'] ?? null),
                                'amount_3rd_bill'  => $toNum($row['3rd Bill Payment (Rs.)'] ?? null) ?? 0,
                                'date_3rd_bill'    => $this->date($row['3rd Bill Issuance Date'] ?? null),
                                // 'amount_final_bill' => $toNum($row['Amount of Final Released (Rs.)'] ?? null) ?? 0,
                                'amount_final_bill' => $toNum($row['Amount of Final Released - (Rs.)'] ?? null) ?? 0,
                                'date_final_bill'  => $this->date($row['Date of Final Released'] ?? null),
                                'status'           => $this->mapMilestoneStatus($s('WC Milestone Payments (Completion Status)')),
                            ]);

                            // ----------------------------
                            // VERIFIED DATA
                            // ----------------------------
                            VerifiedData::create([
                                'watercourse_id'           => $wc->id,
                                'milestone_payment_id'     => $mp->id,
                                'executed_lining_length'   => $toNum($row['Executed Lining Length (Meter)'] ?? null) ?? 0,
                                'verified_total_amount'    => $toNum($row['Verified Total Amount (Rs.)'] ?? null) ?? 0,
                                // 'verified_govt_share'      => $toNum($row['Verified Govt. Share (Rs.)'] ?? null) ?? 0,
                                'verified_govt_share'       => $toNum($row['Verified TS Govt Share (Rs.)'] ?? null) ?? 0,
                                'verified_community_share' => $toNum($row['Verified Community Share (Rs.)'] ?? null) ?? 0,
                                'completion_date'          => $this->date($row['Completion Date'] ?? null),
                                'completion_year'          => $s('Completion Year') ?: null,
                                'additional_cca'           => $toNum($row['Additional CCA (Acres)'] ?? null) ?? 0,
                                'water_saving_percentage'  => $toPct($row['Water Saving (%)'] ?? null),
                                'water_losses_before'      => $toPct($row['Water Losses - Before Improvement'] ?? null),
                                'water_losses_after'       => $toPct($row['Water Losses - After Improvement'] ?? null),
                                'completion_status'        => $this->mapVerifiedStatus($s('WC Verified Data (Completion Status)')),
                            ]);
                        });

                        $success++;
                    } catch (\Throwable $e) {
                        $failed++;
                        $errors[] = "Row {$rowNum}: " . $e->getMessage();
                        file_put_contents($errorLog, "{$rowNum},\"" . str_replace('"', '""', $e->getMessage()) . "\"\n", FILE_APPEND);
                    }
                });

            // Save import file record
            ImportFile::create([
                'user_id'        => Auth::id(),
                'file_name'      => $file->getClientOriginalName(),
                'component_type' => $request->mainComponent,
                'sub_component'  => $request->subComponent ?? null
            ]);


            unlink($tempPath);

            $msg = "Import Completed. Total: $processed, Success: $success, Skipped: $skipped, Failed: $failed";
            if ($failed > 0) {
                $msg .= "<br>Errors:<br>" . implode("<br>", array_slice($errors, 0, 20));
                if (count($errors) > 20) $msg .= "<br>... and " . (count($errors) - 20) . " more errors";
                return response()->json(['status' => 'warning', 'message' => $msg]);
            }

            return response()->json(['status' => true, 'message' => $msg]);
        } catch (\Exception $e) {
            if (file_exists($tempPath)) unlink($tempPath);
            return response()->json(['status' => 'error', 'message' => 'Import failed: ' . $e->getMessage()]);
        }
    }


    private function cleanBasic($v): string
    {
        return trim(preg_replace('/\s+/', ' ', (string)$v));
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

    private function normalizeHeaders(array $row): array
    {
        $normalized = [];
        foreach ($row as $key => $value) {
            $key = preg_replace('/[\x{FEFF}\x{200B}\x{200C}\x{200D}]/u', '', $key);
            $key = trim(preg_replace('/\s+/', ' ', $key));
            $normalized[$key] = $value;
        }
        return $normalized;
    }

    private function isBlankRow(array $row): bool
    {
        foreach ($row as $v) {
            if (trim((string)$v) !== '') return false;
        }
        return true;
    }

    private function date($value)
    {
        if (!$value) return null;
        $value = str_replace(['.', ','], ['/', ''], (string)$value);
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    private function num($value)
    {
        if ($value === null) return null;
        $v = str_replace(['%', ',', ' '], '', (string)$value);
        return is_numeric($v) ? (float)$v : null;
    }

    private function pct($v)
    {
        $n = $this->num(str_replace('%', '', (string)$v));
        return $n === null ? null : max(0, min(100, $n));
    }

    private function int($v)
    {
        $v = trim((string)$v);
        return ctype_digit($v) ? (int)$v : null;
    }

    private function wcCategory($v)
    {
        $r = strtolower(trim((string)$v));
        if (str_contains($r, 'regular')) return 'regular_new';
        if (str_contains($r, 'additional')) return 'additional_lining';
        if (str_contains($r, 'rehab') || str_contains($r, '20')) return 'rehabilitation_20yrs';
        return null;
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

    private function mapIrrigationClass(string $v): ?string
    {
        $label = $this->mapIrrigationType($v);
        return $label === 'Unknown' ? null : $label;
    }


    private function normalizeKohistan($district, $teh): array
    {
        $d = strtolower(trim($district));
        if ($d !== 'kohistan') return [$district, false];

        $t = strtolower(trim($teh));
        if (in_array($t, ['dassu', 'pallas', 'kandia', 'ranolia'])) return ['Upper Kohistan', true];
        if (in_array($t, ['pattan'])) return ['Lower Kohistan', true];

        return [$district, false];
    }

    private function mapProfileStatus(?string $v): string
    {
        $r = strtolower(trim((string)$v));
        if (str_contains($r, 'reject')) return 'Rejected';
        if (str_contains($r, 'completed')) return 'Completed';
        return 'Pending';
    }

    private function mapIssuanceStatus(?string $v): string
    {
        $r = strtolower(trim((string)$v));
        if (str_contains($r, 'completed')) return 'Work Completed';
        if (str_contains($r, 'approved')) return 'TS Approved';
        if (str_contains($r, 'work order') || str_contains($r, 'issued'))
            return 'Work Order Issued';
        return 'TS Pending';
    }

    private function mapMilestoneStatus(?string $v): string
    {
        $r = strtolower(trim((string)$v));
        if (str_contains($r, 'completed')) return 'Completed';
        if (str_contains($r, 'progress') || str_contains($r, 'running')) return 'In Progress';
        return 'Pending';
    }

    private function mapVerifiedStatus(?string $v): string
    {
        $r = strtolower(trim((string)$v));
        if (str_contains($r, 'verified') || str_contains($r, 'completed')) return 'Verified';
        if (str_contains($r, 'reject')) return 'Rejected';
        return 'Pending';
    }
    private function mapNonCanalType($v)
    {
        $v = strtoupper(trim((string)$v));
        $map = ['KHWAR' => 'Stream', 'KHOR' => 'Stream', 'KHORR' => 'Stream', 'STEARM' => 'Stream', 'STREAM' => 'Stream', 'WST' => 'Stream', 'SPRING' => 'Spring', 'WELL' => 'Well', 'TUBE WELL' => 'Tube Well', 'TUBEWELL' => 'Tube Well', 'RIVER' => 'River', 'NULLAH' => 'Nallah', 'NALLAH' => 'Nallah',];
        if ($v === '' || $v === '?') return null;
        if (isset($map[$v])) return $map[$v];
        $valid = ['Stream', 'Spring', 'Well', 'Tube Well', 'River', 'Nallah', 'Other'];
        $norm = ucfirst(strtolower($v));
        return in_array($norm, $valid, true) ? $norm : null;
    }
}
