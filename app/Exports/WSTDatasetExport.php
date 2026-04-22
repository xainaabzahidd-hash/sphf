<?php

namespace App\Exports;

use App\Models\WstBase;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WSTDatasetExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Eager load related tables
        return WstBase::with([
            'zone',
            'division',
            'district',
            'tehsil',
            'wua',
            'verifiedData'
        ])->get();
    }

    public function headings(): array
    {
        return [
            'SR.',
            'Zone/Unit',
            'Division',
            'District',
            'Tehsil',
            'Type of Structure',
            'Coordinates',
            'Beneficiary Name',
            'Storage Capacity (Gallon)',
            'Commencement Date',
            'Completion Date',
            'Status'
        ];
    }

    public function map($wst): array
    {
        $wua = $wst->wua;
        $vd  = $wst->verifiedData->first();
        return [
            $wst->id,
            $wst->zone?->zone_name ?? '',
            $wst->division?->division_name ?? '',
            $wst->district?->district_name ?? '',
            $wst->tehsil?->tehsil_name ?? '',
            $wst->type_of_structure ?? '',
            $wua?->coordinates ?? '',
            $wua?->beneficiary_name ?? '',
            $wua?->storage_capacity_gallon ?? '',
            $wst->commencement_date ?? '-',
            $vd->completion_date ?? '-',
            $wst->status ?? '',
        ];
    }
}
