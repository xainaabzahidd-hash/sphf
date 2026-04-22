<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WstMilestonePayment extends Model
{
    protected $fillable = [
        'wst_id', 'ts_id', 'payment_criteria', 'amount_1st_bill',
        'date_1st_bill', 'amount_2nd_bill', 'date_2nd_bill',
        'amount_3rd_bill', 'date_3rd_bill', 'amount_4th_bill',
        'date_4th_bill', 'amount_final_bill', 'date_final_bill',
        'status', 'comments','is_revised_ts'
    ];

    public function wst() { return $this->belongsTo(WstBase::class, 'wst_id'); }
    public function technicalSanction() { return $this->belongsTo(WstIssuanceTs::class, 'ts_id'); }

    public function verifiedData()
    {
        return $this->hasOne(WstVerifiedData::class, 'milestone_payment_id');
    }
}
