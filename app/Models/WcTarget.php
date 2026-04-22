<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WcTarget extends Model
{
    use HasFactory;

    protected $table = 'wc_target';

    protected $fillable = [
        'zone_id',
        'financial_year',
        'PC1',
        'AWP_B',
    ];

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }
}
