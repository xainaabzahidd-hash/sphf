<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    //
    protected $fillable = ['zone_name'];

    public function divisions()
    {
        return $this->hasMany(Division::class);
    }
}
