<?php

namespace App\Exports;

use App\Models\PllProject;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PllExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Return all PLL records with related location data.
     */
    public function collection()
    {
        return PllProject::with([
            'zone',
            'division',
            'district',
            'tehsil',
        ])->get();
    }

    /**
     * CSV headers.
     */
    public function headings(): array
    {
        return [
            'ID',
            'PLL ID',
            'Zone',
            'Division',
            'District',
            'Tehsil',
            'Village',
            'Beneficiary Name',
            'Father Name',
            'CNIC No',
            'Contact No',
            'SSC',
            'Make / Model',
            'Coordinates',
            'Picture',
            'Financial Year',
            'Comment',
            'Status',
            'Work Order Cancelled',
            'Cancellation Reason',
            'Total Unit Cost',
            'Govt Share',
            'Farmer Share',
            'Delivery Date',
            'Payment Status',
            'Created At',
            'Updated At',
        ];
    }

    /**
     * Map PLL model to CSV row.
     */
    public function map($pll): array
    {
        return [
            $pll->id,
            $pll->pll_id,
            $pll->zone?->zone_name ?? '',
            $pll->division?->division_name ?? '',
            $pll->district?->district_name ?? '',
            $pll->tehsil?->tehsil_name ?? '',
            $pll->village,
            $pll->beneficiary_name,
            $pll->father_name,
            $pll->cnic_no,
            $pll->contact_no,
            $pll->ssc,
            $pll->make_model,
            $pll->coordinates,
            $pll->picture,
            $pll->financial_year,
            $pll->comment,
            $pll->status,
            $pll->work_order_cancelled,
            $pll->cancellation_reason,
            $pll->total_unit_cost,
            $pll->govt_share,
            $pll->farmer_share,
            $pll->delivery_date,
            $pll->payment_status,
            $pll->created_at,
            $pll->updated_at,
        ];
    }
}
