<?php

namespace App\Exports;

use App\Models\MeDashboard;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MeieDatasetExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Eager load related tables
        return MeDashboard::with([
            'zone',
            'division',
            'district',
            'tehsil',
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
            'Survey Type',
            'Activity',
            'Type',
            'Scheme Name/Number',
            'Commencement Date',
            'Completion Date',
            'Status'
        ];
    }

    public function map($me): array
    {
        return [
            $me->id,
            $me->zone?->zone_name ?? '',
            $me->division?->division_name ?? '',
            $me->district?->district_name ?? '',
            $me->tehsil?->tehsil_name ?? '',
            $me->survey_type ?? '',
            $wua?->intervention ?? '',
            $wua?->type ?? '',
            $wua?->scheme_name ?? '',
        ];
    }
}
