<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WstVerifiedData extends Model
{
  protected $fillable = [
    'wst_id',
    'milestone_payment_id',

    'executed_length',
    'executed_width',
    'executed_depth',
    'after_picture',

    'additional_cca',
    'verified_govt_share',
    'verified_community_share',
    'verified_total_amount',
    'completion_date',
    'completion_year',
    'water_saving_percentage',
    'water_losses_before',
    'water_losses_after',
    'completion_status',
    'remarks'
];


    public function wst() { return $this->belongsTo(WstBase::class, 'wst_id'); }
    public function milestonePayment() { return $this->belongsTo(WstMilestonePayment::class, 'milestone_payment_id'); }
}
