<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IrrigationSource extends Model
{
    //
    protected $table = 'irrigation_sources';
    
     protected $fillable = [
        'watercourse_id',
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
        'other_source_name'
    ];

    public function watercourse()
    {
        return $this->belongsTo(Watercourse::class);
    }
}
