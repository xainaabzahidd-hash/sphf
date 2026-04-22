<?php

namespace App\Exports;

use App\Models\NMWCTabData;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class NwmcExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Return all NMWC records with related data.
     */
    public function collection()
    {
        return NMWCTabData::with([
            'zone',
            'division',
            'district',
            'tehsil',
            'typeOfLining'
        ])->get();
    }

    /**
     * CSV headers.
     */
    public function headings(): array
    {
        return [
            'ID',
            'Zone',
            'Division',
            'District',
            'Tehsil',
            'Type of Lining',
            'Name of Watercourse',
            'Financial Year',
            'WC/WST Type',
            'Village Council',
            'Provincial Constituency',
            'National Assembly',
            'Commencement Date',
            'Completion Date',
            'Total Material Cost',
            'Farmer Share',
            'Total Cost of Watercourse',
            'Created At',
            'Updated At',
        ];
    }

    /**
     * Map NMWC model to CSV row.
     */
    public function map($data): array
    {
        return [
            $data->id,
            $data->zone?->zone_name ?? '',
            $data->division?->division_name ?? '',
            $data->district?->district_name ?? '',
            $data->tehsil?->district_name ?? '',
            $data->typeOfLining?->lining_type ?? '',
            $data->name_of_watercourse,
            $data->financial_year,
            $data->wc_wst_type,
            $data->village_council,
            $data->provincial_constituency,
            $data->national_assembly,
            $data->commencement_date,
            $data->completion_date,
            $data->total_material_cost,
            $data->farmer_share,
            $data->total_cost_of_watercourse,
            $data->created_at,
            $data->updated_at,
        ];
    }
}
