<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PllTarget extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel convention)
    protected $table = 'pll_target';

    // Mass assignable fields
    protected $fillable = [
        'financial_year',
        'zone_id',
        'targets',
        'achieved',
    ];

    // Optional: if you want timestamps handled automatically
    public $timestamps = true;

    // Relationships
    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }
}
