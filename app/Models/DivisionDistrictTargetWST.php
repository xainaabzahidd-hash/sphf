<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DivisionDistrictTargetWST extends Model
{
    use HasFactory;

    protected $table = 'division_district_target_wst';

    protected $fillable = [
        'financial_year',
        'zone_id',
        'division_id',
        'district_id',
        'targets',
        'achieved',
        'achieved_percent',
        'status'
    ];

    // Optional: relationships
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
}
