<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lintel extends Model
{
    protected $table = 'lintels';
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
        'ip_name'
    ];
}
