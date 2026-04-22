<?php

namespace App\Exports;

use App\Models\FinancialProgressData;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FinancialProgressExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return FinancialProgressData::orderBy('financial_year', 'asc')->get();
    }
    public function headings(): array
    {
        return [
            'ID',
            'Zone',
            'Financial Year',

            'WC PC-1',
            'WC AWP',
            'WC Completed',

            'WST PC-1',
            'WST AWP',
            'WST Completed',

            'PLL PC-1',
            'PLL AWP',
            'PLL Delivered',

            'ADP PC-1 Provision',
            'ADP Allocation',
            'ADP Released',
            'ADP Utilized',

            'PSDP PC-1 Provision',
            'PSDP Releases',

            'Overall PC-1 Provision',
            'Overall Releases',

            'Created At',
            'Updated At',
        ];
    }

    /**
     * Map DB row to Excel row
     */
    public function map($data): array
    {
        return [
            $data->id,
            $data->zone,
            $data->financial_year,

            $data->wc_pc1,
            $data->wc_awp,
            $data->wc_completed,

            $data->wst_pc1,
            $data->wst_awp,
            $data->wst_completed,

            $data->pll_pc1,
            $data->pll_awp,
            $data->pll_delivered,

            $data->adp_pc1_provision,
            $data->adp_allocation,
            $data->adp_released,
            $data->adp_utilized,

            $data->psdp_pc1_provision,
            $data->psdp_releases,

            $data->overall_pc1_provision,
            $data->overall_releases,

            $data->created_at,
            $data->updated_at,
        ];
    }
}
