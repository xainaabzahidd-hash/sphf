<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Spatie\SimpleExcel\SimpleExcelReader;
use Carbon\Carbon;
use App\Models\{
    Zone, Division, District, Tehsil,
    TypeOfIrrigation, TypeOfLining,
    Watercourse, IrrigationSource,
    WaterUserAssociation, TechnicalSanction,
    MilestonePayment, VerifiedData, Import
};

class WatercourseImporter
{
    public function import(string $filePath, ?Import $import = null): array
    {
        if (!is_file($filePath)) {
            throw new \RuntimeException("CSV not found: {$filePath}");
        }

        $rows = SimpleExcelReader::create($filePath)->getRows();
        $processed = 0;

        foreach ($rows as $row) {
            DB::beginTransaction();
            try {
                $key = trim($row['Key'] ?? '');
                if ($key === '') { DB::rollBack(); continue; }

                // resolve admin hierarchy
                $zoneId     = Zone::where('zone_name', $row['Zone'] ?? '')->value('id');
                $divisionId = Division::where('division_name', $row['Admin Division'] ?? '')->value('id');
                $districtId = District::where('district_name', $row['Admin District'] ?? '')->value('id');
                $tehsilId   = Tehsil::where('tehsil_name', $row['Admin Tehsil'] ?? '')->value('id');

                if (!$zoneId || !$divisionId || !$districtId || !$tehsilId) {
                    DB::rollBack(); continue;
                }

                // lining and irrigation lookups
                $lining = TypeOfLining::firstOrCreate(['lining_type' => $row['Type of Lining'] ?: 'Unspecified']);
                $irrig  = TypeOfIrrigation::firstOrCreate(['irrigation_type' => $row['Type of Irrigation Source'] ?: 'Unspecified']);

                /** --- Watercourse upsert --- */
                $wc = Watercourse::updateOrCreate(
                    ['source_key' => $key],
                    [
                        'zone_id' => $zoneId,
                        'division_id' => $divisionId,
                        'district_id' => $districtId,
                        'tehsil_id' => $tehsilId,
                        'scheme_name' => $row['Watercourse Scheme Name'] ?? '',
                        'financial_year' => $row['Financial Year'] ?? null,
                        'status' => $this->mapStatus($row['Watercourse (Completion Status)'] ?? null),
                        'type_of_lining_id' => $lining->id,
                        'type_of_irrigation_id' => $irrig->id,
                    ]
                );

                /** --- WUA upsert --- */
                $wua = WaterUserAssociation::updateOrCreate(
                    ['watercourse_id' => $wc->id],
                    [
                        'reg_no' => $row['WUA Registration No.'] ?? null,
                        'registration_date' => $this->date($row['WUA Registration Date'] ?? null),
                        'president_name' => $row['Name of WUA President'] ?? null,
                        'contact_no' => $row['Contact No. of WUA President'] ?? null,
                        'status' => $this->mapStatus($row['WC Identification (Completion Status)'] ?? null),
                    ]
                );

                /** --- Technical Sanction --- */
                $ts = TechnicalSanction::updateOrCreate(
                    ['watercourse_id' => $wc->id],
                    [
                        'wua_id' => $wua->id,
                        'ts_date' => $this->date($row['Issuance Date of Govt Share'] ?? null),
                        'govt_share' => $this->num($row['Govt. Share (Rs.)'] ?? null),
                        'community_share' => $this->num($row['Community Share (Rs.)'] ?? null),
                        'work_order_date' => $this->date($row['Work Order Date'] ?? null),
                        'status' => $this->mapStatus($row['WC Profile (Completion Status)'] ?? null),
                    ]
                );

                /** --- Milestone Payments --- */
                $mp = MilestonePayment::updateOrCreate(
                    ['watercourse_id' => $wc->id],
                    [
                        'ts_id' => $ts->id,
                        'payment_criteria' => $row['WC Payment Released Criteria'] ?? null,
                        'amount_1st_bill' => $this->num($row['Amount of ICR-I Released (Rs.)'] ?? null),
                        'amount_final_bill' => $this->num($row['Amount of Final Released (Rs.)'] ?? null),
                        'date_final_bill' => $this->date($row['Date of Final Released'] ?? null),
                        'status' => $this->mapStatus($row['WC Milestone Payments (Completion Status)'] ?? null),
                    ]
                );

                /** --- Verified Data --- */
                VerifiedData::updateOrCreate(
                    ['watercourse_id' => $wc->id],
                    [
                        'milestone_payment_id' => $mp->id,
                        'executed_lining_length' => $this->num($row['Executed Lining Length (Meter)'] ?? null),
                        'verified_total_amount' => $this->num($row['Verified Total Amount (Rs.)'] ?? null),
                        'completion_date' => $this->date($row['Completion Date'] ?? null),
                        'status' => $this->mapStatus($row['WC Verified Data (Completion Status)'] ?? null),
                    ]
                );

                DB::commit();
                $processed++;
                if ($processed % 100 === 0 && $import) {
                    $import->update(['processed_rows' => $processed]);
                }
            } catch (\Throwable $e) {
                DB::rollBack();
                if ($import) $import->update(['status' => 'Failed', 'error_message' => $e->getMessage()]);
                throw $e;
            }
        }

        return ['processed' => $processed];
    }

    /* Helpers */

    private function mapStatus(?string $v): string
    {
        $v = strtolower(trim((string)$v));
        return str_contains($v, 'completed') ? 'Completed' : 'Pending';
    }

    private function num($v)
    {
        if ($v === null) return null;
        $v = str_replace([',', ' '], '', (string)$v);
        return is_numeric($v) ? $v + 0 : null;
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

}
