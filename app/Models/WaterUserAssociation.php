<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaterUserAssociation extends Model
{
    //
    protected $table = 'water_user_associations';
    
    protected $fillable = [
    'watercourse_id','reg_no','registration_date','coordinates','picture',
    'president_name','president_cnic','contact_no','total_shareholders',
    'male_members','female_members','gca','cca','total_length',
    'lining_length','design_discharge','design_discharge_lps','status','remarks'
];

    public function watercourse()
    {
        return $this->belongsTo(Watercourse::class);
    }

    public function technicalSanctions()
    {
        return $this->hasMany(TechnicalSanction::class, 'wua_id');
    }
}
