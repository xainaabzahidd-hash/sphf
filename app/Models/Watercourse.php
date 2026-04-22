<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Watercourse extends Model
{
    //
    protected $table = 'watercourses'; //  IMPORTANT

    protected $fillable = [
        'zone_id',
        'division_id',
        'district_id',
        'tehsil_id',
        'scheme_name',
        'uc',
        'village',
        'wc_category',
        'previous_scheme_name',
        'previous_scheme_year',
        'previous_lining_length',
        'type_of_lining_id',
        'pvc_pipe_dia',
        'type_of_irrigation_id',
        'financial_year',
        'status',
        'mix_lining_type',
        'work_order_cancelled',
        'cancellation_reason',
        'remarks',
        'source_key'
    ];



    // Location relationships
    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function tehsil()
    {
        return $this->belongsTo(Tehsil::class);
    }

    // Reference types
    public function liningType()
    {
        return $this->belongsTo(TypeOfLining::class, 'type_of_lining_id');
    }

    public function irrigationType()
    {
        return $this->belongsTo(TypeOfIrrigation::class, 'type_of_irrigation_id');
    }

    // Child entities
    public function irrigationSource()
    {
        return $this->hasOne(IrrigationSource::class);
    }

    public function wua()
    {
        return $this->hasOne(WaterUserAssociation::class);
    }

    public function technicalSanctions()
    {
        return $this->hasMany(TechnicalSanction::class);
    }

    public function milestonePayments()
    {
        return $this->hasMany(MilestonePayment::class);
    }

    public function verifiedData()
    {
        return $this->hasMany(VerifiedData::class);
    }
}
