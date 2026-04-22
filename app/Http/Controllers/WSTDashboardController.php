<?php

namespace App\Http\Controllers;

use App\Helpers\FinancialHelper;
use App\Models\DivisionDistrictTargetWST;
use App\Models\WstBase;
use App\Models\WstTarget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WSTDashboardController extends Controller
{
    public function wstMonthWiseComp()
    {
        try {
            $completedWST = DB::table('wst_bases as w')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->whereNotNull('vd.completion_date')
                ->where('w.status', 'completed')
                ->select(
                    // Financial Year (Jul → Jun)
                    DB::raw("
            CASE 
                WHEN MONTH(vd.completion_date) >= 7
                THEN CONCAT(YEAR(vd.completion_date), '-', YEAR(vd.completion_date)+1)
                ELSE CONCAT(YEAR(vd.completion_date)-1, '-', YEAR(vd.completion_date))
            END AS tenure
        "),

                    // Financial Month Number (Jul=1, Aug=2 ... Jun=12)
                    DB::raw("
            CASE 
                WHEN MONTH(vd.completion_date) >= 7 
                THEN MONTH(vd.completion_date) - 6
                ELSE MONTH(vd.completion_date) + 6
            END AS fin_month
        "),

                    DB::raw("COUNT(*) AS total")
                )
                ->groupBy('tenure', 'fin_month')
                ->orderBy('tenure')
                ->orderBy('fin_month')
                ->get();



            $series = [];
            $temp = [];

            foreach ($completedWST as $row) {
                $tenure = $row->tenure;
                $finMonth = $row->fin_month;

                if (!isset($temp[$tenure])) {
                    // Fill all 12 months with 0 initially
                    $temp[$tenure] = array_fill(0, 12, 0);
                }

                // fin_month (1–12) → array index (0–11)
                $temp[$tenure][$finMonth - 1] = $row->total;
            }

            // Convert to chart structure
            foreach ($temp as $tenure => $months) {
                $series[] = [
                    'name' => $tenure,
                    'data' => $months,
                ];
            }

            return response()->json([
                "success" => true,
                "data" => [
                    "monthlyWST" => $series

                ],
                "statusCode" => 200
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function wstReleasedAmountChartData()
    {
        try {
            // Fetch released amount grouped by financial year
            $releasedAmounts = DB::table('wst_bases as w')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                // ->where('w.zone_id', 1)
                ->whereNotNull('vd.verified_govt_share')
                ->get()
                ->groupBy(fn($row) => FinancialHelper::financialYear($row->completion_date))
                ->map(fn($items) => [
                    'financial_year' => FinancialHelper::financialYear($items->first()->completion_date),
                    'total_released' => round($items->sum('verified_govt_share')),
                ])
                ->filter(fn($item) => $item['financial_year'] !== null)
                ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
                ->values();

            return response()->json([
                'success' => true,
                'data' => $releasedAmounts,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function wstFinancialProgress()
    {
        try {
            $projectShareReleased = WstBase::join('wst_verified_data as vd', 'vd.wst_id', '=', 'wst_bases.id')
                ->whereNotNull('vd.completion_date')
                ->where('status', '=', 'Completed')
                // ->sum('vd.verified_govt_share');
                ->select(DB::raw("
                    CASE 
                        WHEN SUM(vd.verified_govt_share) >= 1000000000 THEN CONCAT(ROUND(SUM(vd.verified_govt_share) / 1000000000, 2), 'B')
                        WHEN SUM(vd.verified_govt_share) >= 1000000 THEN CONCAT(ROUND(SUM(vd.verified_govt_share) / 1000000, 2), 'M')
                        WHEN SUM(vd.verified_govt_share) >= 1000 THEN CONCAT(ROUND(SUM(vd.verified_govt_share) / 1000, 2), 'K')
                        ELSE SUM(vd.verified_govt_share)
                    END as total
                "))->value('total');

            $totalWorkOrderAmount =  WstBase::join('wst_verified_data as vd', 'vd.wst_id', '=', 'wst_bases.id')
                ->whereNotNull('vd.completion_date')
                ->where('status', '=', 'Completed')
                ->select(DB::raw("
                    CASE 
                        WHEN SUM(vd.verified_total_amount) >= 1000000000 THEN CONCAT(ROUND(SUM(vd.verified_total_amount) / 1000000000, 2), 'B')
                        WHEN SUM(vd.verified_total_amount) >= 1000000 THEN CONCAT(ROUND(SUM(vd.verified_total_amount) / 1000000, 2), 'M')
                        WHEN SUM(vd.verified_total_amount) >= 1000 THEN CONCAT(ROUND(SUM(vd.verified_total_amount) / 1000, 2), 'K')
                        ELSE SUM(vd.verified_total_amount)
                    END as total
                "))->value('total');

            $projectShare = WstBase::join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'wst_bases.id')
                ->select(DB::raw("
                    CASE 
                        WHEN SUM(ts.govt_share) >= 1000000000 THEN CONCAT(ROUND(SUM(ts.govt_share) / 1000000000, 2), 'B')
                        WHEN SUM(ts.govt_share) >= 1000000 THEN CONCAT(ROUND(SUM(ts.govt_share) / 1000000, 2), 'M')
                        WHEN SUM(ts.govt_share) >= 1000 THEN CONCAT(ROUND(SUM(ts.govt_share) / 1000, 2), 'K')
                        ELSE SUM(ts.govt_share)
                    END as total
                "))->value('total');


            $farmerShareReceived = WstBase::join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'wst_bases.id')
                ->select(DB::raw("
                    CASE 
                        WHEN SUM(ts.community_share) >= 1000000000 THEN CONCAT(ROUND(SUM(ts.community_share) / 1000000000, 2), 'B')
                        WHEN SUM(ts.community_share) >= 1000000 THEN CONCAT(ROUND(SUM(ts.community_share) / 1000000, 2), 'M')
                        WHEN SUM(ts.community_share) >= 1000 THEN CONCAT(ROUND(SUM(ts.community_share) / 1000, 2), 'K')
                        ELSE SUM(ts.community_share)
                    END as total
                "))->value('total');

            return view('pages.wst.wst', compact('projectShareReleased', 'totalWorkOrderAmount', 'projectShare', 'farmerShareReceived'));
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function WSTDashboardCombined(Request $request)
    {
        try {
            // -----------------------------
            // 1. Collect Filters
            // -----------------------------
            $zones     = $request->input('zones', []);
            $divisions = $request->input('divisions', []);
            $districts = $request->input('districts', []);
            $tehsils   = $request->input('tehsils', []);


            // COMMON FILTER CALLBACK
            $applyFilters = function ($query) use ($zones, $divisions, $districts, $tehsils) {
                if (!empty($zones)) {
                    $query->whereIn('w.zone_id', $zones);
                }
                if (!empty($divisions)) {
                    $query->whereIn('w.division_id', $divisions);
                }
                if (!empty($districts)) {
                    $query->whereIn('w.district_id', $districts);
                }
                if (!empty($tehsils)) {
                    $query->whereIn('w.tehsil_id', $tehsils);
                }
            };


            // ------------------------------------------------------------
            // 2. TOTAL COMPLETED WST
            // ------------------------------------------------------------
            $totalWatercourse = DB::table('wst_bases as w')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                // ->whereNotNull('vd.completion_date')
                ->where('w.status', 'Completed')
                ->when(true, $applyFilters)
                ->count();


            // ------------------------------------------------------------
            // 3. WOD STAGE COUNT
            // ------------------------------------------------------------
            $WODstage = DB::table('wst_bases as w')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                ->join('wst_milestone_payments as mp', 'mp.wst_id', '=', 'w.id')
                ->whereNotNull('ts.work_order_date')
                ->whereNull('vd.completion_date')
                ->whereNull('mp.date_1st_bill')
                ->whereNull('mp.date_2nd_bill')
                ->whereNull('mp.date_3rd_bill')
                ->whereNull('mp.date_4th_bill')
                ->whereNull('mp.date_final_bill')
                ->when(true, $applyFilters)
                ->count();


            // ------------------------------------------------------------
            // 4. WOD PENDING
            // ------------------------------------------------------------
            $WODpending = DB::table('wst_bases as w')
                ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                ->whereNotNull('ts.issuance_date')
                ->whereNull('ts.work_order_date')
                ->when(true, $applyFilters)
                ->count();


            // ------------------------------------------------------------
            // 5. TOTAL RELEASED AMOUNT
            // ------------------------------------------------------------
            $totalReleasedAmount = DB::table('wst_bases as w')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->when(true, $applyFilters)
                ->sum('vd.verified_govt_share');


            // ------------------------------------------------------------
            // 6. TOTAL VERIFIED AMOUNT
            // ------------------------------------------------------------
            $totalVerifiedAmount = DB::table('wst_bases as w')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->when(true, $applyFilters)
                ->sum('vd.verified_govt_share');


            // ------------------------------------------------------------
            // 7. YEAR-WISE COMPLETION (ACHIEVED)
            // ------------------------------------------------------------
            // $achievedWST = DB::table('wst_bases as w')
            //     ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
            //     ->whereNotNull('vd.completion_date')
            //     ->where('w.status', 'Completed')
            //     ->when(true, $applyFilters)
            //     ->get()
            //     ->groupBy(fn($row) => FinancialHelper::financialYear($row->completion_date))
            //     ->map(fn($items) => [
            //         'financial_year' => FinancialHelper::financialYear($items->first()->completion_date),
            //         'completed_count' => $items->count(),
            //     ])
            //     ->values();

            // $wcTarget = WstTarget::when(!empty($zones), fn($query) => $query->whereIn('zone_id', $zones))
            //     ->get()
            //     ->mapWithKeys(function ($item) {
            //         // Convert 2019-20 → 2019-2020
            //         $parts = explode('-', $item->financial_year);
            //         $fy = $parts[0] . '-' . ($parts[0] + 1);
            //         return [$fy => $item];
            //     });

            // $achievedWST = DB::table('wst_bases as w')
            //     ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
            //     ->whereNotNull('vd.completion_date')
            //     ->where('w.status', 'completed')
            //     ->get()
            //     ->groupBy(fn($row) => FinancialHelper::financialYear($row->completion_date))
            //     ->map(function ($items, $financialYear) use ($wcTarget) {

            //         return [
            //             'financial_year' => $financialYear,
            //             'acheived'       => $items->count(),
            //             'pc1_target'     => $wcTarget[$financialYear]->PC1 ?? 0,
            //             'awpb_target'    => $wcTarget[$financialYear]->AWP_B ?? 0,
            //         ];
            //     })
            //     ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
            //     ->values();

            $wstTarget = DivisionDistrictTargetWST::when(!empty($zones), fn($query) => $query->whereIn('zone_id', $zones))
                ->when(!empty($divisions), fn($query) => $query->whereIn('division_id', $divisions))
                ->when(!empty($districts), fn($query) => $query->whereIn('district_id', $districts))
                ->get()
                ->groupBy(function ($item) {
                    // Normalize financial year: 2020-21 → 2020-2021
                    $parts = explode('-', $item->financial_year);
                    return $parts[0] . '-' . ($parts[0] + 1);
                })
                ->map(function ($items) {
                    return [
                        'target'   => $items->sum('targets'),      // sum targets
                        'achieved' => $items->sum('achieved'),     // sum achieved
                    ];
                });
            // Achieved counts using financial_year field directly
            $achievedWstQuery = WstBase::when(!empty($zones), fn($query) => $query->whereIn('zone_id', $zones))
                ->when(!empty($divisions), fn($query) => $query->whereIn('division_id', $divisions))
                ->when(!empty($districts), fn($query) => $query->whereIn('district_id', $districts))
                ->when(!empty($tehsils), fn($query) => $query->whereIn('tehsil_id', $tehsils))
                ->where('wst_bases.status', 'Completed')
                ->get()
                ->groupBy(function ($row) {
                    $parts = explode('-', $row->financial_year);
                    return $parts[0] . '-' . ($parts[0] + 1); // normalize to match targets
                })
                ->map(fn($items) => $items->count());

            $allFinancialYears = $wstTarget->keys(); // all years from targets

            $achievedWST = $allFinancialYears->map(function ($fy) use ($wstTarget, $achievedWstQuery) {
                return [
                    'financial_year' => $fy,
                    'pc1_target'     => $wstTarget[$fy]['target'] ?? 0,
                    // 'awpb_target'    => $wstTarget[$fy]['awpb_target'] ?? 0,
                    'achieved'       => $achievedWstQuery[$fy] ?? 0, // 0 if nothing achieved
                ];
            })->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
                ->values();


            // ------------------------------------------------------------
            // 8. MONTH-WISE COMPLETION (12 Months)
            // ------------------------------------------------------------
            $completedWST = DB::table('wst_bases as w')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->whereNotNull('vd.completion_date')
                ->where('w.status', 'Completed')
                ->when(true, $applyFilters)
                ->select(
                    DB::raw("
                    CASE 
                        WHEN MONTH(vd.completion_date) >= 7
                        THEN CONCAT(YEAR(vd.completion_date), '-', YEAR(vd.completion_date)+1)
                        ELSE CONCAT(YEAR(vd.completion_date)-1, '-', YEAR(vd.completion_date))
                    END AS tenure
                "),
                    DB::raw("
                    CASE 
                        WHEN MONTH(vd.completion_date) >= 7 
                        THEN MONTH(vd.completion_date) - 6
                        ELSE MONTH(vd.completion_date) + 6
                    END AS fin_month
                "),
                    DB::raw("COUNT(*) AS total")
                )
                ->groupBy('tenure', 'fin_month')
                ->orderBy('tenure')
                ->orderBy('fin_month')
                ->get();

            $monthly = [];
            foreach ($completedWST as $row) {
                if (!isset($monthly[$row->tenure])) {
                    $monthly[$row->tenure] = array_fill(0, 12, 0);
                }
                $monthly[$row->tenure][$row->fin_month - 1] = $row->total;
            }

            $monthlySeries = [];
            foreach ($monthly as $tenure => $months) {
                $monthlySeries[] = [
                    'name' => $tenure,
                    'data' => $months,
                ];
            }


            // ------------------------------------------------------------
            // 9. RELEASED AMOUNT BY YEAR (CHART)
            // ------------------------------------------------------------
            $releasedAmountYearly = DB::table('wst_bases as w')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->when(true, $applyFilters)
                ->whereNotNull('vd.verified_govt_share')
                ->get()
                ->groupBy(fn($row) => FinancialHelper::financialYear($row->completion_date))
                ->map(fn($items) => [
                    'financial_year' => FinancialHelper::financialYear($items->first()->completion_date),
                    'total_released' => round($items->sum('verified_govt_share')),
                ])
                ->filter(fn($item) => $item['financial_year'] !== null)
                ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
                ->values();



            // ------------------------------------------------------------
            // 10. FINANCIAL PROGRESS TOTALS
            // ------------------------------------------------------------


            $projectShareReleased = $this->formatAmount($totalReleasedAmount);

            $totalWorkOrderAmount = DB::table('wst_bases as w')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->when(true, $applyFilters)
                ->sum('vd.verified_total_amount');
            $totalWorkOrderAmount = $this->formatAmount($totalWorkOrderAmount);

            $projectShare = DB::table('wst_bases as w')
                ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                ->when(true, $applyFilters)
                ->sum('ts.govt_share');
            $projectShare = $this->formatAmount($projectShare);

            $farmerShareReceived = DB::table('wst_bases as w')
                ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                ->when(true, $applyFilters)
                ->sum('ts.community_share');
            $farmerShareReceived = $this->formatAmount($farmerShareReceived);


            $totalTargets = WstTarget::select(
                'zone_id',
                DB::raw('SUM(PC1) as total_pc1'),
                DB::raw('SUM(AWP_B) as total_awp_b')
            )
                ->when(!empty($zones), function ($query) use ($zones) {
                    return $query->whereIn('zone_id', $zones);
                })
                ->groupBy('zone_id')
                ->get();

            // Calculate **grand totals** (sum of all zones)
            $PC1Target = $totalTargets->sum('total_pc1');
            $AWPBTarget = $totalTargets->sum('total_awp_b');

            // ------------------------------------------------------------
            // 11. FINAL RESPONSE
            // ------------------------------------------------------------
            return response()->json([
                "success" => true,
                "data" => [
                    "totalWatercourse"      => $totalWatercourse,
                    "atWODstage"            => $WODstage,
                    "WODpending"            => $WODpending,
                    "totalReleasedAmount"   => $totalReleasedAmount,
                    "totalVerifiedAmount"   => $totalVerifiedAmount,
                    "achievedWST"           => $achievedWST,
                    "monthlyWST"            => $monthlySeries,
                    "releasedAmountYearly"  => $releasedAmountYearly,
                    "financialProgress" => [  // <- wrap here
                        "projectShareReleased"  => $projectShareReleased,
                        "totalWorkOrderAmount"  => $totalWorkOrderAmount,
                        "projectShare"          => $projectShare,
                        "farmerShareReceived"   => $farmerShareReceived
                    ],
                    "PC1Target"             => $PC1Target,
                    "AWPBTarget"            => $AWPBTarget
                ],
                "statusCode" => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                "success" => false,
                "message" => $th->getMessage(),
            ], 500);
        }
    }



    public function getDistrictSummary(Request $request)
    {
        $type      = $request->input('type'); // 👈 NEW
        $zones     = $request->input('zones', []);
        $divisions = $request->input('divisions', []);
        $districts = $request->input('districts', []);
        $tehsils   = $request->input('tehsils', []);

        // COMMON FILTER CALLBACK
        $applyFilters = function ($query) use ($zones, $divisions, $districts, $tehsils) {
            if (!empty($zones)) {
                $query->whereIn('w.zone_id', $zones);
            }
            if (!empty($divisions)) {
                $query->whereIn('w.division_id', $divisions);
            }
            if (!empty($districts)) {
                $query->whereIn('w.district_id', $districts);
            }
            if (!empty($tehsils)) {
                $query->whereIn('w.tehsil_id', $tehsils);
            }
        };

        // TYPES
        $types = [
            'totalWst' => function ($query) {
                $query->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                    ->where('w.status', 'Completed');
            },

            'atWODStage' => function ($query) {
                $query->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                    ->leftJoin('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                    ->leftJoin('wst_milestone_payments as mp', 'mp.wst_id', '=', 'w.id')
                    ->whereNotNull('ts.work_order_date')
                    ->whereNull('vd.completion_date')
                    ->whereNull('mp.date_1st_bill')
                    ->whereNull('mp.date_2nd_bill')
                    ->whereNull('mp.date_3rd_bill')
                    ->whereNull('mp.date_4th_bill')
                    ->whereNull('mp.date_final_bill');
            },

            'WODPending' => function ($query) {
                $query->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                    ->whereNotNull('ts.issuance_date')
                    ->whereNull('ts.work_order_date');
            },
        ];

        // ❌ Invalid type protection
        if (!isset($types[$type])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid WST summary type'
            ], 400);
        }

        // BASE QUERY
        $query = DB::table('wst_bases as w')
            ->when(true, $applyFilters);

        // APPLY TYPE FILTER
        $types[$type]($query);

        // GROUP BY DISTRICT & FY
        $districtData = $query->select(
            'w.district_id',
            'w.financial_year',
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('w.district_id', 'w.financial_year')
            ->get()
            ->groupBy('district_id')
            ->map(function ($items) {
                $districtName = DB::table('districts')
                    ->where('id', $items->first()->district_id)
                    ->value('district_name') ?? 'Unknown';

                $fyTotals = $items->pluck('total', 'financial_year')->toArray();

                return [
                    'district' => $districtName,
                    'financial_years' => $fyTotals,
                    'total' => array_sum($fyTotals),
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $districtData
        ]);
    }




    public function getFinancialYear(Request $request)
    {
        try {
            $zones = $request->input('zones', []);
            $divisions = $request->input('divisions', []);
            $districts = $request->input('districts', []);
            $tehsils = $request->input('tehsils', []);

            $query = WstBase::select('financial_year')->distinct();

            // Only add whereIn if array is not empty
            if (!empty($zones)) {
                $query->whereIn('zone_id', $zones);
            }
            if (!empty($divisions)) {
                $query->whereIn('division_id', $divisions);
            }
            if (!empty($districts)) {
                $query->whereIn('district_id', $districts);
            }
            if (!empty($tehsils)) {
                $query->whereIn('tehsil_id', $tehsils);
            }

            $years = $query->orderBy('financial_year', 'desc')->pluck('financial_year');

            return response()->json(['data' => $years]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => $th->getMessage()
            ], 500);
        }
    }


    public function getFilterList(Request $request)
    {
        try {
            // --- Search: WST Name ---
            $search = DB::table('wst_bases')
                ->select('wst_name')
                ->orderBy('wst_name')
                ->pluck('wst_name')
                ->toArray();

            // --- Status ---
            $status = DB::table('wst_bases')
                ->select('status')
                ->distinct()
                ->orderBy('status')
                ->pluck('status')
                ->toArray();

            // --- Canal (from wst_irrigation_sources) ---
            $canal = DB::table('wst_irrigation_sources')
                ->select('distri')
                ->distinct()
                ->orderBy('distri')
                ->pluck('distri')
                ->toArray();

            return response()->json([
                'success' => true,
                'data' => [
                    'searchOptions' => $search,
                    'statusOptions' => $status,
                    'canalOptions' => $canal,
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }


    private function formatAmount($value)
    {
        if ($value >= 1_000_000_000) return round($value / 1_000_000_000, 2) . 'B';
        if ($value >= 1_000_000) return round($value / 1_000_000, 2) . 'M';
        if ($value >= 1_000) return round($value / 1_000, 2) . 'K';
        return $value;
    }
}
