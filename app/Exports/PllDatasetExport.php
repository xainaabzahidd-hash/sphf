<?php

namespace App\Exports;

use App\Models\MeDashboard;
use App\Models\PllProject;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PllDatasetExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Eager load related tables
        return PllProject::with([
            'zone',
            'division',
            'district',
            'tehsil',
        ])->get();
    }

    public function headings(): array
    {
        return [
            'Source Key',
            'PLL ID',
            'Zone/Unit',
            'Division',
            'District',
            'Tehsil',
            'Village',
            'Beneficiary Name',
            'Father Name',
            'CNIC No',
            'Contact No',
            'SSC',
            'Make/Model',
            'Coordinates',
            'Financial Year',
            'Comment',
            'Status',
            'Work Order Cancelled',
            'Cancellation Reason',
            'Total Unit Cost',
            'Govt Share',
            'Farmer Share',
            'Delivery Date',
            'Payment Status'
        ];
    }

    public function map($item): array
    {


        return [
            $item->source_key,
            $item->pll_id,
            $item->zone?->zone_name,
            $item->division?->division_name,
            $item->district?->district_name,
            $item->tehsil?->tehsil_name,
            $item->village,
            $item->beneficiary_name,
            $item->father_name,
            $item->cnic_no,
            $item->contact_no,
            $item->ssc,
            $item->make_model,
            $item->coordinates,
            $item->financial_year,
            $item->comment,
            $item->status,
            $item->work_order_cancelled,
            $item->cancellation_reason,
            $item->total_unit_cost,
            $item->govt_share,
            $item->farmer_share,
            $item->delivery_date,
            $item->payment_status,
        ];
    }
}
