<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WstIrrigationSource extends Model
{
    use HasFactory;

    protected $table = 'wst_irrigation_sources';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'wst_id',
        'irrigation_class',
        'canal_type',
        'distri',
        'branch',
        'minor',
        'canal',
        'non_canal_source_type',
        'tube_well_name',
        'nallah_name',
        'stream_name',
        'spring_name',
        'river_name',
        'dug_well_name',
        'other_source_name',
    ];
    
    public function wstBase()
    {
        return $this->belongsTo(WstBase::class, 'wst_id');
    }
}
