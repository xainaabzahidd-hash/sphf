<?php

namespace App\Exports;

use App\Models\Watercourse;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WatercourseDatasetExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */

    public function collection()
    {
        set_time_limit(0);

        ini_set('memory_limit', '1024M');

        // Eager load only the relationships we need
        return Watercourse::with([
            'zone',
            'division',
            'district',
            'tehsil',
            'irrigationType',
            'wua',
            'verifiedData'
        ])->get();
    }

    public function headings(): array
    {
        return [
            'Zone Name',
            'Division Name',
            'District Name',
            'Tehsil Name',
            'Scheme Name',
            'Type of Irrigation',
            'Coordinates',
            'Total Length',
            'Sanction Lining Length',
            'Lining Length',
            'Commencement Date',
            'Completion Date',
            'Status'
        ];
    }

    public function map($wc): array
    {
        $wua = $wc->wua;
        $vd  = $wc->verifiedData->first();
        return [
            $wc->zone?->zone_name ?? '',
            $wc->division?->division_name ?? '',
            $wc->district?->district_name ?? '',
            $wc->tehsil?->tehsil_name ?? '',
            $wc->scheme_name ?? '',
            $wc->type_of_irrigation?->irrigation_type ?? '',
            $wua?->coordinates ?? '',
            $wua->total_length ?? '',
            $wua->sanction_lining_length ?? '-',
            $wua->lining_length ?? '',
            $wc->commencement_date ?? '-',
            $vd->completion_date ?? '-',
            $wc->status ?? '',
        ];
    }
}
