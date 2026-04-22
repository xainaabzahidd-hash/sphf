<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plinth extends Model
{
    protected $table = 'plinths';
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
