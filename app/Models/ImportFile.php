<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'file_name',
        'component_type',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
