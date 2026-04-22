<?php

namespace App\Http\Controllers;

use App\Models\Watercourse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WCStuckupController extends Controller
{
    public function getStuckUpPayments(Request $request)
    {
        $zones     = $request->input('zones', []);
        $divisions = $request->input('divisions', []);
        $districts = $request->input('districts', []);
        $tehsils   = $request->input('tehsils', []);

        $query = Watercourse::query()
            ->select([
                'watercourses.id',
                'watercourses.scheme_name',
                'zones.zone_name',
                'districts.district_name',
                'milestone_payments.amount_1st_bill',
                'milestone_payments.date_1st_bill',
                'milestone_payments.amount_2nd_bill',
                'milestone_payments.date_2nd_bill',
                'milestone_payments.date_3rd_bill',
                'milestone_payments.amount_3rd_bill',
                'milestone_payments.date_4th_bill',

                'verified_data.completion_date',
                'technical_sanctions.work_order_date',

                DB::raw("
                CASE 
                    WHEN milestone_payments.date_1st_bill IS NULL
                     AND milestone_payments.date_2nd_bill IS NULL
                     AND milestone_payments.date_3rd_bill IS NULL
                     AND milestone_payments.date_4th_bill IS NULL
                     AND technical_sanctions.work_order_date IS NOT NULL

                     AND verified_data.completion_date IS NULL
                        THEN DATEDIFF(CURDATE(), milestone_payments.date_1st_bill)
                    ELSE 0
                END AS stuck_days_icr1
            "),
                DB::raw("
                CASE 
                    WHEN milestone_payments.date_1st_bill IS NOT NULL
                     AND milestone_payments.date_2nd_bill IS  NULL
                     AND milestone_payments.date_3rd_bill IS NULL
                     AND milestone_payments.date_4th_bill IS NULL
                     AND verified_data.completion_date IS NULL
                        THEN DATEDIFF(CURDATE(), milestone_payments.date_2nd_bill)
                    ELSE 0
                END AS stuck_days_icr2
            "),
            ])
            ->leftJoin('zones', 'zones.id', '=', 'watercourses.zone_id')
            ->leftJoin('districts', 'districts.id', '=', 'watercourses.district_id')
            ->leftJoin('milestone_payments', 'milestone_payments.watercourse_id', '=', 'watercourses.id')
            ->leftJoin('verified_data', 'verified_data.watercourse_id', '=', 'watercourses.id')
            ->leftJoin('technical_sanctions', 'technical_sanctions.watercourse_id', '=', 'watercourses.id');

        // Apply filters
        if (!empty($zones)) $query->whereIn('watercourses.zone_id', $zones);
        if (!empty($divisions)) $query->whereIn('watercourses.division_id', $divisions);
        if (!empty($districts)) $query->whereIn('watercourses.district_id', $districts);
        if (!empty($tehsils)) $query->whereIn('watercourses.tehsil_id', $tehsils);

        // Only get records that are actually stuck
        $query->havingRaw('stuck_days_icr1 > 0 OR stuck_days_icr2 > 0');

        $data = $query->get();

        // Combine ICR1 + ICR2 for range counts
        $allStuckDays = $data->pluck('stuck_days_icr1')
            ->merge($data->pluck('stuck_days_icr2'))
            ->filter(fn($d) => $d > 0);

        $counts = [
            'suspected' => $allStuckDays->filter(fn($d) => $d >= 100 && $d <= 119)->count(),
            'observed'  => $allStuckDays->filter(fn($d) => $d >= 120 && $d <= 149)->count(),
            'highly'    => $allStuckDays->filter(fn($d) => $d >= 150)->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $data,
            'counts' => $counts
        ]);
    }
}
