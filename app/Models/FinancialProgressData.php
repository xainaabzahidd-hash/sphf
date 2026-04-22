<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialProgressData extends Model
{
    protected $table = 'financial_progress_data';

    protected $fillable = [
        'zone','financial_year',

        'wc_pc1','wc_awp','wc_completed',
        'wst_pc1','wst_awp','wst_completed',
        'pll_pc1','pll_awp','pll_delivered',
        'adp_pc1_provision','adp_allocation','adp_released','adp_utilized',
        'psdp_pc1_provision','psdp_releases',
        'overall_pc1_provision','overall_releases'
    ];
}
