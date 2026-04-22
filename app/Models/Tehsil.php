<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tehsil extends Model
{
    //
    protected $fillable = ['district_id', 'tehsil_name'];

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
