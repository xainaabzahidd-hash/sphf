<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NMWCTabData extends Model
{
    use HasFactory;

    // Table name
    protected $table = 'NMWC_TAB_DATA';

    // Mass assignable columns
    protected $fillable = [
        'zone_id',
        'division_id',
        'district_id',
        'tehsil_id',
        'type_of_lining_id',
        'name_of_watercourse',
        'financial_year',
        'wc_wst_type',
        'village_council',
        'provincial_constituency',
        'national_assembly',
        'commencement_date',
        'completion_date',
        'total_material_cost',
        'farmer_share',
        'total_cost_of_watercourse',
    ];

    // Optional: define relationships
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

    public function typeOfLining()
    {
        return $this->belongsTo(TypeOfLining::class, 'type_of_lining_id');
    }
}
