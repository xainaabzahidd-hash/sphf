<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeOfLining extends Model
{
    protected $table = 'type_of_lining';

      protected $fillable = [
        'lining_type',
        'type'
    ];
    //
}
