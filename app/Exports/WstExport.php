<?php

namespace App\Exports;

use App\Models\WstBase;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WstExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Return all WST records with eager-loaded relationships.
     */
    public function collection()
    {
        set_time_limit(0);

        ini_set('memory_limit', '1024M');

        return WstBase::with([
            'zone',
            'division',
            'district',
            'tehsil',
            'liningType',
            'irrigationType',
            'wua',
            'technicalSanctions',
            'milestonePayments',
            'verifiedData',
        ])->get();
    }

    /**
     * CSV headers.
     */
    public function headings(): array
    {
        return [
            'ID',
            'WST Name',
            'UC',
            'Village',
            'Type of Structure',
            'Type of Lining',
            'Mix Lining Type',
            'Type of Irrigation',
            'Previous Scheme Name',
            'Previous Lining Length',
            'Previous Type of Lining',
            'Previous Type of Irrigation',
            'Non Canal Source',
            'Other Source',
            'Financial Year',
            'Comments',

            // WUA
            'WUA Reg No',
            'WUA Registration Date',
            'President Name',
            'President CNIC',
            'Contact No',
            'Total Shareholders',
            'Male Members',
            'Female Members',
            'GCA',
            'CCA',
            'Total Length',
            'Lining Length',
            'Design Discharge',
            'Design Discharge LPS',
            'Coordinates',
            'Picture',
            'WUA Status',

            // Technical Sanction
            'TS Date',
            'Govt Share',
            'Community Share',
            'Work Order Date',
            'TS Status',

            // Milestone Payment
            'Payment Criteria',
            '1st Bill Amount',
            '1st Bill Date',
            '2nd Bill Amount',
            '2nd Bill Date',
            '3rd Bill Amount',
            '3rd Bill Date',
            'Final Bill Amount',
            'Final Bill Date',
            'Milestone Status',

            // Verified Data
            'Executed Lining Length',
            'Verified Total Amount',
            'Verified Govt Share',
            'Verified Community Share',
            'Completion Date',
            'Completion Year',
            'Additional CCA',
            'Water Saving %',
            'Water Loss Before',
            'Water Loss After',
            'Verified Status',

            'Created At',
            'Updated At'
        ];
    }

    /**
     * Map WST model to CSV row.
     */
    public function map($wst): array
    {
        // Single record from hasMany relationships
        $wua = $wst->wua;
        $ts  = $wst->technicalSanctions()->first();
        $mp  = $wst->milestonePayments()->first();
        $vd  = $wst->verifiedData()->first();

        return [
            $wst->id,
            $wst->wst_name,
            $wst->uc,
            $wst->village,
            $wst->type_of_structure,
            $wst->liningType?->lining_type ?? '',
            $wst->mix_lining_type,
            $wst->irrigationType?->name ?? '',
            $wst->previous_scheme_name,
            $wst->previous_lining_length,
            $wst->previous_type_of_lining,
            $wst->previous_type_of_irrigation,
            $wst->non_canal_source,
            $wst->other_src,
            $wst->financial_year,
            $wst->comments,

            // WUA
            $wua?->reg_no ?? '',
            $wua?->registration_date ?? '',
            $wua?->president_name ?? '',
            $wua?->president_cnic ?? '',
            $wua?->contact_no ?? '',
            $wua?->total_shareholders ?? '',
            $wua?->male_members ?? '',
            $wua?->female_members ?? '',
            $wua?->gca ?? '',
            $wua?->cca ?? '',
            $wua?->total_length ?? '',
            $wua?->lining_length ?? '',
            $wua?->design_discharge ?? '',
            $wua?->design_discharge_lps ?? '',
            $wua?->coordinates ?? '',
            $wua?->picture ?? '',
            $wua?->status ?? '',

            // Technical Sanction
            $ts?->ts_date ?? '',
            $ts?->govt_share ?? '',
            $ts?->community_share ?? '',
            $ts?->work_order_date ?? '',
            $ts?->status ?? '',

            // Milestone Payment
            $mp?->payment_criteria ?? '',
            $mp?->amount_1st_bill ?? '',
            $mp?->date_1st_bill ?? '',
            $mp?->amount_2nd_bill ?? '',
            $mp?->date_2nd_bill ?? '',
            $mp?->amount_3rd_bill ?? '',
            $mp?->date_3rd_bill ?? '',
            $mp?->amount_final_bill ?? '',
            $mp?->date_final_bill ?? '',
            $mp?->status ?? '',

            // Verified Data
            $vd?->executed_lining_length ?? '',
            $vd?->verified_total_amount ?? '',
            $vd?->verified_govt_share ?? '',
            $vd?->verified_community_share ?? '',
            $vd?->completion_date ?? '',
            $vd?->completion_year ?? '',
            $vd?->additional_cca ?? '',
            $vd?->water_saving_percentage ?? '',
            $vd?->water_losses_before ?? '',
            $vd?->water_losses_after ?? '',
            $vd?->completion_status ?? '',

            $wst->created_at,
            $wst->updated_at
        ];
    }
}
