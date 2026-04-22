<?php

namespace App\Exports;

use App\Models\PllTarget;
use App\Models\WcTarget;
use App\Models\WstTarget;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DashboardExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        $wc = WcTarget::orderBy('financial_year')->get();
        $wst = WstTarget::orderBy('financial_year')->get();
        $pll = PllTarget::orderBy('financial_year')->get();

        $maxRows = max($wc->count(), $wst->count(), $pll->count());

        $combined = new Collection();

        for ($i = 0; $i < $maxRows; $i++) {
            $combined->push([
                'wc' => $wc->get($i),
                'wst' => $wst->get($i),
                'pll' => $pll->get($i),
            ]);
        }

        return $combined;
    }

    public function headings(): array
    {
        return [
            'WC Zone',
            'WC Financial Year',
            'WC PC-1',
            'WC AWP&B',
            '', // empty column after WC
            'WST Zone',
            'WST Financial Year',
            'WST PC-1',
            'WST AWP',
            '', // empty column after WST
            'PLL Zone',
            'PLL Financial Year',
            'PLL Targets',
            'PLL Achieved',
        ];
    }

    public function map($row): array
    {
        return [
            // WC columns
            optional($row['wc'])->zone?->zone_name,
            optional($row['wc'])->financial_year,
            optional($row['wc'])->PC1,
            optional($row['wc'])->AWP_B,
            '', // empty column after WC

            // WST columns
            optional($row['wst'])->zone?->zone_name,
            optional($row['wst'])->financial_year,
            optional($row['wst'])->PC1,
            optional($row['wst'])->AWP_B,
            '', // empty column after WST

            // PLL columns
            optional($row['pll'])->zone?->zone_name,
            optional($row['pll'])->financial_year,
            optional($row['pll'])->targets,
            optional($row['pll'])->achieved,
        ];
    }
}
