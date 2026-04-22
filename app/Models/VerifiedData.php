<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerifiedData extends Model
{
    //
    protected $table = 'verified_data';
    
      protected $fillable = [
    'watercourse_id','milestone_payment_id','executed_lining_length',
    'verified_total_amount','verified_govt_share','verified_community_share',
    'completion_date','completion_year','additional_cca',
    'water_saving_percentage','water_losses_before','water_losses_after','completion_status',
    'remarks'
];

    public function watercourse()
    {
        return $this->belongsTo(Watercourse::class);
    }

    public function milestonePayment()
    {
        return $this->belongsTo(MilestonePayment::class);
    }
}
