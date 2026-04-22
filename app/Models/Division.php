<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    //
    protected $fillable = ['zone_id', 'division_name'];

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function districts()
    {
        return $this->hasMany(District::class);
    }
}
