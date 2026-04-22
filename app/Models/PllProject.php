<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PllProject extends Model
{
    protected $fillable = [
        'source_key',
        'pll_id',
        'zone_id',
        'division_id',
        'district_id',
        'tehsil_id',
        'village',
        'beneficiary_name',
        'father_name',
        'cnic_no',
        'contact_no',
        'ssc',
        'make_model',
        'coordinates',
        'picture',
        'financial_year',
        'comment',
        'status',
        'work_order_cancelled',
        'cancellation_reason',
        'total_unit_cost',
        'govt_share',
        'farmer_share',
        'delivery_date',
        'payment_status',
    ];

    // Relationships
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
}
