<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roof extends Model
{
    protected $table = 'roofs';
    public $timestamps = true;
    protected $fillable = [
        'uuid',
        'district',
        'tehsil',
        'village',
        'residence',
        'latitude',
        'longitude',
        'beneficiary_name',
        'cnic',
    ];
}
