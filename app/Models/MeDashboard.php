<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeDashboard extends Model
{
    use HasFactory;

    protected $fillable = [
        'sr_no',
        'scheme_id',
        'zone_id',
        'division_id',
        'district_id',
        'tehsil_id',
        'financial_year',
        'survey_date',
        'survey_type',
        'intervention',
        'scheme_name',
        'latitude',
        'longitude',
        'status_of_watercourse_improvement',
        'category',
        'type',
        'head',
        'middle',
        'tail',
        'male',
        'female',
        'coordinates',
        'phase',
        'survey_date_2',
        'team_no',
    ];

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
