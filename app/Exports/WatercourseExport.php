<?php

namespace App\Exports;

use App\Models\Watercourse;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WatercourseExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        // Eager load all related tables
        return Watercourse::with([
            'zone',
            'division',
            'district',
            'tehsil',
            'irrigationType',
            'liningType',
            'irrigationSource',
            'wua',
            'technicalSanctions',
            'milestonePayments',
            'verifiedData'
        ])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Scheme Name',
            'UC',
            'Village',
            'WC Category',
            'Type of Lining',
            'Mix Lining Type',
            'PVC Pipe Dia',
            'Type of Irrigation',
            'Financial Year',
            'Status',

            // Irrigation Source
            'Irrigation Class',
            'Canal Type',
            'Canal',
            'Branch',
            'Distributary',
            'Minor',
            'Non Canal Source',
            'Nallah',
            'Stream',
            'River',
            'Other Source',

            // Water User Association (first WUA)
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

            // Technical Sanction (first TS)
            'TS Date',
            'Govt Share',
            'Community Share',
            'Work Order Date',
            'TS Status',

            // Milestone Payment (first MP)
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

            // Verified Data (first Verified)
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

    public function map($wc): array
    {
        // Flatten relationships (first record only for simplicity)
        $irrig = $wc->irrigationSource;
        $wua = $wc->wua;
        $ts  = $wc->technicalSanctions->first();
        $mp  = $wc->milestonePayments->first();
        $vd  = $wc->verifiedData->first();

        return [
            $wc->id,
            $wc->scheme_name,
            $wc->uc,
            $wc->village,
            $wc->wc_category,
            $wc->type_of_lining?->lining_type ?? '',
            $wc->mix_lining_type,
            $wc->pvc_pipe_dia,
            $wc->type_of_irrigation?->name ?? '',
            $wc->financial_year,
            $wc->status,

            // Irrigation Source
            $irrig?->irrigation_class ?? '',
            $irrig?->canal_type ?? '',
            $irrig?->canal ?? '',
            $irrig?->branch ?? '',
            $irrig?->distri ?? '',
            $irrig?->minor ?? '',
            $irrig?->non_canal_source_type ?? '',
            $irrig?->nallah_name ?? '',
            $irrig?->stream_name ?? '',
            $irrig?->river_name ?? '',
            $irrig?->other_source_name ?? '',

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

            $wc->created_at,
            $wc->updated_at
        ];
    }
}
