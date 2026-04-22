<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Import extends Model
{
    protected $fillable = [
        'file_path',
        'status',
        'processed_rows',
        'missing_log',
        'error_log',
    ];
}
