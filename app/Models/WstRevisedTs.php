<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WstRevisedTs extends Model
{
    protected $fillable = [
        'wst_id', 'ts_id','mp_id', 'revised_issuance_date',
        'revised_total_amount', 'revised_govt_share',
        'revised_community_share', 'work_order_date',
        'comments', 'completion_status'
    ];

    public function wst() { return $this->belongsTo(WstBase::class, 'wst_id'); }
    public function ts() { return $this->belongsTo(WstIssuanceTs::class, 'ts_id'); }
}
