<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WstUserAssociation extends Model
{
  

    protected $fillable = [
    'wst_id',
    'reg_no',
    'registration_date',
    'president_name',
    'cnic',
    'contact',
    'total_shareholders',
    'male_member',
    'female_member',
    'total_members',
    'gca',
    'cca',
    'coordinates',
    'picture',

    // Newly added profile-related fields
    'wst_length',
    'wst_width',
    'wst_depth',
    'storage_capacity_m3',
    'storage_capacity_gallon',
    'design_discharge_cusec',
    'design_discharge_lps',
    'comments',
    'status'
  ];


    public function wst() { return $this->belongsTo(WstBase::class, 'wst_id'); }

    public function technicalSanctions()
    {
        return $this->hasMany(WstIssuanceTs::class, 'wua_id');
    }
}
