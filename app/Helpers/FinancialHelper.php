<?php

namespace App\Helpers;

use Carbon\Carbon;

class FinancialHelper
{
    /**
     * Get financial year from a date.
     *
     * @param  string|\DateTime  $date
     * @return string
     */
    public static function financialYear($date)
    {
        if (!$date) {
            return null;
        }

        $dt = Carbon::parse($date);
        $month = $dt->month;
        $year  = $dt->year;

        return $month >= 7
            ? $year . '-' . ($year + 1)
            : ($year - 1) . '-' . $year;
    }
}
