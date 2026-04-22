<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WstTarget extends Model
{
    use HasFactory;

    protected $table = 'wst_target';

    protected $fillable = [
        'zone_id',
        'financial_year',
        'PC1',
        'AWP_B',
    ];

    // Optional: relationship to Zone
    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }
}
