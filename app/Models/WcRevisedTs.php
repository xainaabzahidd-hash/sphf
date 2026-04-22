<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WcRevisedTs extends Model
{
    protected $table = 'wc_revised_ts';

    protected $fillable = [
        'wc_id',
        'ts_id',
        'mp_id',
        'revised_issuance_date',
        'revised_total_amount',
        'revised_govt_share',
        'revised_community_share',
        'work_order_date',
        'comments',
        'completion_status',
    ];

    public function wc()
    {
        return $this->belongsTo(Watercourse::class, 'wc_id');
    }

    public function ts()
    {
        return $this->belongsTo(TechnicalSanction::class, 'ts_id');
    }

    public function milestonePayment()
    {
        return $this->belongsTo(MilestonePayment::class, 'mp_id');
    }
}
