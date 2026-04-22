<?php

namespace App\Exports;

use App\Models\Watercourse;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WatercourseStuckupExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        set_time_limit(0);

        ini_set('memory_limit', '1024M');

        return Watercourse::with([
            'zone',
            'division',
            'district',
            'tehsil',
            'verifiedData',
            'milestonePayments'
        ])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Scheme Name',
            'Zone Name',
            'District Name',
            '1st Bill Amount',
            '1st Bill Date',
            '2nd Bill Amount',
            '2nd Bill Date',
            '3rd Bill Date',
            'Completion Date',
        ];
    }

    public function map($wc): array
    {
        $mp  = $wc->milestonePayments->first();
        $vd  = $wc->verifiedData->first();
        return [
            $wc->zone?->zone_name ?? '',
            $wc->division?->division_name ?? '',
            $wc->district?->district_name ?? '',
            $wc->tehsil?->tehsil_name ?? '',
            $wc->scheme_name ?? '',
            $mp->amount_1st_bill,
            $mp->date_1st_bill,
            $mp->amount_2nd_bill,
            $mp->date_2nd_bill,
            $mp->date_3rd_bill,
            $vd->completion_date,
        ];
    }
}
