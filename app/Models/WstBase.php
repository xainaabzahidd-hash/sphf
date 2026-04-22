<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WstBase extends Model
{
    protected $fillable = [
        'zone_id', 'division_id', 'district_id', 'tehsil_id',
        'wst_name', 'uc', 'village', 'type_of_structure',
        'lining_type_id', 'mix_lining_type', 'irrigation_type_id',
        'previous_scheme_name', 'previous_lining_length',
        'previous_type_of_lining', 'previous_type_of_irrigation',
        'non_canal_source', 'other_src', 'financial_year', 'comments',
        "status"
    ];

    public function zone() { return $this->belongsTo(Zone::class); }
    public function division() { return $this->belongsTo(Division::class); }
    public function district() { return $this->belongsTo(District::class); }
    public function tehsil() { return $this->belongsTo(Tehsil::class); }

    public function liningType() { return $this->belongsTo(TypeOfLining::class, 'lining_type_id'); }
    public function irrigationType() { return $this->belongsTo(TypeOfIrrigation::class, 'irrigation_type_id'); }

    public function wua() { return $this->hasOne(WstUserAssociation::class, 'wst_id'); }
    public function technicalSanctions() { return $this->hasMany(WstIssuanceTs::class, 'wst_id'); }
    public function milestonePayments() { return $this->hasMany(WstMilestonePayment::class, 'wst_id'); }
    public function verifiedData() { return $this->hasMany(WstVerifiedData::class, 'wst_id'); }
     public function irrigationSource()
    {
        return $this->hasOne(WstIrrigationSource::class);
    }
}
