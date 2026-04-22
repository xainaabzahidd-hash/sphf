<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TechnicalSanction extends Model
{
    //
protected $table = 'technical_sanctions';

  protected $fillable = [
    'watercourse_id','wua_id','ts_date','govt_share','community_share',
    'work_order_date','status','comments'
];


    public function watercourse()
    {
        return $this->belongsTo(Watercourse::class);
    }

    public function wua()
    {
        return $this->belongsTo(WaterUserAssociation::class);
    }

    public function milestonePayments()
    {
        return $this->hasMany(MilestonePayment::class, 'ts_id');
    }
}
