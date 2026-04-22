<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WstIssuanceTs extends Model
{
    protected $fillable = [
        'wst_id', 'wua_id', 'issuance_date', 'govt_share',
        'community_share', 'work_order_date', 'comments',
        'completion_status', 'revised_ts'
    ];

    public function wst() { return $this->belongsTo(WstBase::class); }
    public function wua() { return $this->belongsTo(WstUserAssociation::class, 'wua_id'); }

    public function milestonePayments() { return $this->hasMany(WstMilestonePayment::class, 'ts_id'); }

    public function revisedTs() { return $this->hasMany(WstRevisedTs::class, 'ts_id'); }
}
