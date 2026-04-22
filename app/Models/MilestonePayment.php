<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MilestonePayment extends Model
{
    //
    protected $table = 'milestone_payments';

     protected $fillable = [
    'watercourse_id','ts_id','payment_criteria',
    'amount_1st_bill','date_1st_bill','amount_2nd_bill','date_2nd_bill',
    'amount_3rd_bill','date_3rd_bill','amount_final_bill','date_final_bill',
    'status','remarks','is_revised_ts'
];


    public function watercourse()
    {
        return $this->belongsTo(Watercourse::class);
    }

    public function technicalSanction()
    {
        return $this->belongsTo(TechnicalSanction::class, 'ts_id');
    }

    public function verifiedData()
    {
        return $this->hasOne(VerifiedData::class, 'milestone_payment_id');
    }
}
