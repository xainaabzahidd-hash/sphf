<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'name',
        'file',
        'type',
        'category',
        'date',
        'user_id'
    ];

    protected $casts = [
        'date' => 'date:Y-m',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
