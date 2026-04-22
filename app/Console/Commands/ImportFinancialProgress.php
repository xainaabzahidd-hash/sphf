<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\SimpleExcel\SimpleExcelReader;
use App\Models\FinancialProgressData;

class ImportFinancialProgress extends Command
{
    protected $signature = 'financial:import {file}';
    protected $description = 'Import financial vs progress Excel sheet';

public function handle()
{
    $file = $this->argument('file');

    if (!file_exists($file)) {
        $this->error("File not found: $file");
        return Command::FAILURE;
    }

    $this->info("Import started...");

    $rows = SimpleExcelReader::create($file)->getRows();

    $rows->each(function ($row) {

        $clean = function ($v) {
            if ($v === "" || $v === null || $v === " ") return null;
            if (is_numeric($v)) return $v + 0;   // force to number
            return null;
        };

        FinancialProgressData::create([
            'zone'                     => $row['Zone'] ?? null,
            'financial_year'           => $row['Financial Year'] ?? null,

            'wc_pc1'                   => $clean($row['WC_PC-1'] ?? null),
            'wc_awp'                   => $clean($row['WC_AWP'] ?? null),
            'wc_completed'             => $clean($row['WC_Completed'] ?? null),

            'wst_pc1'                  => $clean($row['WST_PC-1'] ?? null),
            'wst_awp'                  => $clean($row['WST_AWP'] ?? null),
            'wst_completed'            => $clean($row['WST_Completed'] ?? null),

            'pll_pc1'                  => $clean($row['PLL_PC-1'] ?? null),
            'pll_awp'                  => $clean($row['PLL_AWP'] ?? null),
            'pll_delivered'            => $clean($row['PLL_Delivered'] ?? null),

            'adp_pc1_provision'        => $clean($row['ADP_PC-1 Provision'] ?? null),
            'adp_allocation'           => $clean($row['ADP_Allocation'] ?? null),
            'adp_released'             => $clean($row['ADP_Released'] ?? null),
            'adp_utilized'             => $clean($row['ADP_Utilized by EA'] ?? null),

            'psdp_pc1_provision'       => $clean($row['PSDP_PC-1 Provision'] ?? null),
            'psdp_releases'            => $clean($row['PSDP Releases'] ?? null),

            'overall_pc1_provision'    => $clean($row['Overall Funds Provision - PC1'] ?? null),
            'overall_releases'         => $clean($row['Overall Releases'] ?? null),
        ]);

    });

    $this->info("Import completed successfully!");
    return Command::SUCCESS;
}


}
