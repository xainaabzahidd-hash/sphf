<?php

namespace App\Http\Controllers;

use App\Helpers\FinancialHelper;
use App\Models\District;
use App\Models\Division;
use App\Models\DivisionDistrictTargetWC;
use App\Models\IrrigationSource;
use App\Models\MeDashboard;
use App\Models\PllProject;
use App\Models\PllTarget;
use App\Models\Tehsil;
use App\Models\TypeOfLining;
use App\Models\Watercourse;
use App\Models\WcTarget;
use App\Models\WstBase;
use App\Models\WstIrrigationSource;
use App\Models\WstTarget;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $zonesId = $request->input('zones', []); // array of zone IDs, empty array means all zones

        // --- Total Watercourses ---
        $totalWatercourseQuery = Watercourse::join('verified_data', 'watercourses.id', '=', 'verified_data.watercourse_id')
            ->whereNotNull('verified_data.completion_date')
            ->where('status', 'completed');

        if (!empty($zonesId)) {
            $totalWatercourseQuery->whereIn('watercourses.zone_id', $zonesId);
        }

        $totalWatercourse = $totalWatercourseQuery->count();

        // --- ICR1 ---
        $ICR1 = DB::table('watercourses as w')
            ->join('verified_data as vd', 'vd.watercourse_id', '=', 'w.id')
            ->join('milestone_payments as mp', 'mp.id', '=', 'vd.milestone_payment_id')
            ->when(!empty($zonesId), function ($query) use ($zonesId) {
                return $query->whereIn('w.zone_id', $zonesId);
            })
            ->whereNull('vd.completion_date')
            ->whereNotNull('mp.date_1st_bill')
            ->whereNull('mp.date_2nd_bill')
            ->whereNull('mp.date_3rd_bill')
            ->whereNull('mp.date_4th_bill')
            ->select(
                DB::raw("CASE 
                WHEN MONTH(mp.date_1st_bill) >= 7 
                THEN CONCAT(YEAR(mp.date_1st_bill), '-', YEAR(mp.date_1st_bill)+1)
                ELSE CONCAT(YEAR(mp.date_1st_bill)-1, '-', YEAR(mp.date_1st_bill))
            END as tunure"),
                DB::raw('COUNT(*) as ICR1_count')
            )
            ->groupBy(DB::raw("CASE 
                WHEN MONTH(mp.date_1st_bill) >= 7 
                THEN CONCAT(YEAR(mp.date_1st_bill), '-', YEAR(mp.date_1st_bill)+1)
                ELSE CONCAT(YEAR(mp.date_1st_bill)-1, '-', YEAR(mp.date_1st_bill))
            END"))
            ->get();

        $totalICR1 = $ICR1->sum('ICR1_count');

        // --- ICR2 ---
        $ICR2 = DB::table('watercourses as w')
            ->join('verified_data as vd', 'vd.watercourse_id', '=', 'w.id')
            ->join('milestone_payments as mp', 'mp.id', '=', 'vd.milestone_payment_id')
            ->when(!empty($zonesId), function ($query) use ($zonesId) {
                return $query->whereIn('w.zone_id', $zonesId);
            })
            ->whereNull('vd.completion_date')
            ->whereNotNull('mp.date_1st_bill')
            ->whereNotNull('mp.date_2nd_bill')
            ->whereNull('mp.date_3rd_bill')
            ->whereNull('mp.date_4th_bill')
            ->select(
                DB::raw("CASE 
                WHEN MONTH(mp.date_2nd_bill) >= 7 
                THEN CONCAT(YEAR(mp.date_2nd_bill), '-', YEAR(mp.date_2nd_bill) + 1)
                ELSE CONCAT(YEAR(mp.date_2nd_bill) - 1, '-', YEAR(mp.date_2nd_bill))
            END AS tunure"),
                DB::raw("COUNT(*) as ICR2_count")
            )
            ->groupBy(DB::raw("CASE 
                WHEN MONTH(mp.date_2nd_bill) >= 7 
                THEN CONCAT(YEAR(mp.date_2nd_bill), '-', YEAR(mp.date_2nd_bill) + 1)
                ELSE CONCAT(YEAR(mp.date_2nd_bill) - 1, '-', YEAR(mp.date_2nd_bill))
            END"))
            ->get();

        $totalICR2 = $ICR2->sum('ICR2_count');

        // --- Total WST ---
        $totalWSTQuery = WstBase::join('wst_verified_data', 'wst_bases.id', '=', 'wst_verified_data.wst_id')
            // ->whereNotNull('wst_verified_data.completion_date')
            ->where('status', 'Completed');

        if (!empty($zonesId)) {
            $totalWSTQuery->whereIn('wst_bases.zone_id', $zonesId);
        }

        $totalWST = $totalWSTQuery->count();

        // --- WST Under Process ---
        $underProcessWST = DB::table('wst_bases as w')
            ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
            ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
            ->join('wst_milestone_payments as mp', 'mp.wst_id', '=', 'w.id')
            ->when(!empty($zonesId), fn($query) => $query->whereIn('w.zone_id', $zonesId))
            ->whereNotNull('ts.work_order_date')
            ->whereNotNull('mp.date_1st_bill')
            ->whereNotNull('mp.date_2nd_bill')
            ->whereNotNull('mp.date_3rd_bill')
            ->whereNotNull('mp.date_4th_bill')
            ->whereNull('mp.date_final_bill')
            ->whereNull('vd.completion_date')
            ->select(
                DB::raw("CASE 
                WHEN MONTH(mp.date_1st_bill) >= 7 
                THEN CONCAT(YEAR(mp.date_1st_bill), '-', YEAR(mp.date_1st_bill)+1)
                ELSE CONCAT(YEAR(mp.date_1st_bill)-1, '-', YEAR(mp.date_1st_bill))
            END as tenure"),
                DB::raw('COUNT(*) as underProcess_count')
            )
            ->groupBy(DB::raw("CASE 
                WHEN MONTH(mp.date_1st_bill) >= 7 
                THEN CONCAT(YEAR(mp.date_1st_bill), '-', YEAR(mp.date_1st_bill)+1)
                ELSE CONCAT(YEAR(mp.date_1st_bill)-1, '-', YEAR(mp.date_1st_bill))
            END"))
            ->get();

        $totalunderProcess = $underProcessWST->sum('underProcess_count');

        // --- Total PLL ---
        $totalPLLQuery = PllProject::where('status', 'Completed');

        if (!empty($zonesId)) {
            $totalPLLQuery->whereIn('zone_id', $zonesId);
        }

        $totalPLL = $totalPLLQuery->count();

        // --- PLL Under Process ---
        $underProcessPLL = PllProject::whereNotIn('status', ['Completed', 'Delivered'])
            ->when(!empty($zonesId), fn($query) => $query->whereIn('zone_id', $zonesId))
            ->whereNull('delivery_date')
            ->select(
                DB::raw("CASE 
                WHEN MONTH(created_at) >= 7 
                    THEN CONCAT(YEAR(created_at), '-', YEAR(created_at) + 1)
                ELSE CONCAT(YEAR(created_at) - 1, '-', YEAR(created_at))
            END as tenure"),
                DB::raw("COUNT(*) as underProcessPLL_count")
            )
            ->groupBy('tenure')
            ->get();

        $totalUnderProcessPLL = $underProcessPLL->sum('underProcessPLL_count');

        // --- PLL Target/Achieved ---
        // $pllTargetAcheive = PllProject::whereNotNull('delivery_date')
        //     ->when(!empty($zonesId), fn($query) => $query->whereIn('zone_id', $zonesId))
        //     ->where('status', 'Completed')
        //     ->get()
        //     ->groupBy(fn($row) => FinancialHelper::financialYear($row->delivery_date))
        //     ->map(fn($items) => [
        //         'financial_year' => FinancialHelper::financialYear($items->first()->delivery_date),
        //         'completed_count' => $items->count(),
        //     ])
        //     ->filter(fn($item) => $item['financial_year'] !== null)
        //     ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
        //     ->values();


        $pllTarget = PllTarget::when(!empty($zonesId), fn($q) => $q->whereIn('zone_id', $zonesId))
            ->get()
            ->groupBy(function ($item) {
                // Normalize FY: 2020-21 → 2020-2021
                $parts = explode('-', $item->financial_year);
                return $parts[0] . '-' . ($parts[0] + 1);
            })
            ->map(function ($items) {
                return [
                    'targets' => $items->sum('targets'),
                ];
            });

        $pllAchieved = PllProject::when(!empty($zonesId), fn($q) => $q->whereIn('zone_id', $zonesId))
            ->where('status', 'Completed')
            ->get()
            ->groupBy(function ($row) {
                // Normalize FY: 2020-21 → 2020-2021
                $parts = explode('-', $row->financial_year);
                return $parts[0] . '-' . ($parts[0] + 1);
            })
            ->map(fn($items) => $items->count());

        $allFinancialYears = collect(array_unique(array_merge(
            $pllTarget->keys()->toArray(),
            $pllAchieved->keys()->toArray()
        )));

        $pllTargetAcheive = $allFinancialYears
            ->map(function ($fy) use ($pllTarget, $pllAchieved) {
                return [
                    'financial_year' => $fy,
                    'targets'        => $pllTarget[$fy]['targets'] ?? 0,
                    'achieved'       => $pllAchieved[$fy] ?? 0,
                ];
            })
            ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
            ->values();



        // $wcTarget = WcTarget::when(!empty($zonesId), fn($query) => $query->whereIn('zone_id', $zonesId))
        //     ->get()
        //     ->mapWithKeys(function ($item) {
        //         $parts = explode('-', $item->financial_year);
        //         $fy = $parts[0] . '-' . ($parts[0] + 1); // normalize to "2019-2020"
        //         return [$fy => $item];
        //     });

        $wcTarget = WcTarget::when(!empty($zonesId), fn($query) => $query->whereIn('zone_id', $zonesId))
            ->get()
            ->groupBy(function ($item) {
                // Normalize target FY: 2020-21 → 2020-2021
                $parts = explode('-', $item->financial_year);
                $fy = $parts[0] . '-' . ($parts[0] + 1);
                return $fy;
            })
            ->map(function ($items) {
                return [
                    'pc1_target'  => $items->sum('PC1'),
                    'awpb_target' => $items->sum('AWP_B'),
                ];
            });

        // Achieved counts using financial_year field directly
        $achievedWcQuery = Watercourse::when(!empty($zonesId), fn($query) => $query->whereIn('zone_id', $zonesId))
            ->where('status', 'completed')
            ->get()
            ->groupBy(function ($row) {
                $parts = explode('-', $row->financial_year);
                return $parts[0] . '-' . ($parts[0] + 1); // normalize to 2020-2021
            })
            ->map(fn($items) => $items->count());

        $allFinancialYears = $wcTarget->keys(); // all years from targets

        $achievedWatercourse = $allFinancialYears->map(function ($fy) use ($wcTarget, $achievedWcQuery) {
            return [
                'financial_year' => $fy,
                'pc1_target'     => $wcTarget[$fy]['pc1_target'] ?? 0,
                'awpb_target'    => $wcTarget[$fy]['awpb_target'] ?? 0,
                'achieved'       => $achievedWcQuery[$fy] ?? 0,
            ];
        })->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
            ->values();



        // wst target and achieved
        $wstTarget = WstTarget::when(!empty($zonesId), fn($query) => $query->whereIn('zone_id', $zonesId))
            ->get()
            ->groupBy(function ($item) {
                // Normalize target FY: 2020-21 → 2020-2021
                $parts = explode('-', $item->financial_year);
                $fy = $parts[0] . '-' . ($parts[0] + 1);
                return $fy;
            })
            ->map(function ($items) {
                return [
                    'pc1_target'  => $items->sum('PC1'),
                    'awpb_target' => $items->sum('AWP_B'),
                ];
            });

        // Achieved counts using financial_year field directly
        $achievedWstQuery = WstBase::when(!empty($zonesId), fn($query) => $query->whereIn('zone_id', $zonesId))
            ->where('status', 'Completed')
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
                'pc1_target'     => $wstTarget[$fy]['pc1_target'] ?? 0,
                'awpb_target'    => $wstTarget[$fy]['awpb_target'] ?? 0,
                'achieved'       => $achievedWstQuery[$fy] ?? 0, // 0 if nothing achieved
            ];
        })->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
            ->values();



        $totalTargets = WcTarget::select(
            'zone_id',
            DB::raw('SUM(PC1) as total_pc1'),
            DB::raw('SUM(AWP_B) as total_awp_b')
        )
            ->when(!empty($zonesId), function ($query) use ($zonesId) {
                return $query->whereIn('zone_id', $zonesId);
            })
            ->groupBy('zone_id')
            ->get();

        // Calculate **grand totals** (sum of all zones)
        $PC1Target = $totalTargets->sum('total_pc1');



        $totalTargetsWST = WstTarget::select(
            'zone_id',
            DB::raw('SUM(PC1) as total_pc1'),
            DB::raw('SUM(AWP_B) as total_awp_b')
        )
            ->when(!empty($zonesId), function ($query) use ($zonesId) {
                return $query->whereIn('zone_id', $zonesId);
            })
            ->groupBy('zone_id')
            ->get();

        // Calculate **grand totals** (sum of all zones)
        $PC1TargetWST = $totalTargetsWST->sum('total_pc1');


        //  Total PLL Target

        $totalTargetsPll = PllTarget::select(
            'zone_id',
            DB::raw('SUM(targets) as total_target'),
        )
            ->when(!empty($zonesId), function ($query) use ($zonesId) {
                return $query->whereIn('zone_id', $zonesId);
            })
            ->groupBy('zone_id')
            ->get();

        // Calculate **grand totals** (sum of all zones)
        $targetPll = $totalTargetsPll->sum('total_target');

        return response()->json([
            "success" => true,
            "data" => [
                "totalWatercourse" => $totalWatercourse,
                "ICR" => $ICR1,
                "totalICR" => $totalICR1,
                "ICR2" => $ICR2,
                "totalICR2" => $totalICR2,
                'totalWST' => $totalWST,
                "underProcessWST" => $underProcessWST,
                "totalunderProcess" => $totalunderProcess,
                'totalPLL' => $totalPLL,
                "underProcessPLL" => $underProcessPLL,
                "totalUnderProcessPLL" => $totalUnderProcessPLL,
                "pllTargetAcheive" => $pllTargetAcheive,
                "achievedWatercourse" => $achievedWatercourse,
                "achievedWST" => $achievedWST,
                'PC1TargetWc' => $PC1Target,
                "PC1TargetWST" => $PC1TargetWST,
                "targetPll" => $targetPll
            ],
            "statusCode" => 200
        ]);
    }


    public function WSTDashboard()
    {
        try {
            $totalWatercourse = WstBase::join('wst_verified_data', 'wst_bases.id', '=', 'wst_verified_data.wst_id')
                ->whereNotNull('wst_verified_data.completion_date')
                ->where('status', 'Completed')
                ->count();
            // dd($totalWatercourse);

            $WODstage = DB::table('wst_bases as w')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                ->join('wst_milestone_payments as mp', 'mp.wst_id', '=', 'w.id')
                ->whereNotNull('ts.work_order_date')
                // ->whereNull('w.financial_year')
                ->whereNull('vd.completion_date')
                ->whereNull('mp.date_1st_bill')
                ->whereNull('mp.date_2nd_bill')
                ->whereNull('mp.date_3rd_bill')
                ->whereNull('mp.date_4th_bill')
                ->whereNull('mp.date_final_bill')
                ->count();

            $WODpending = DB::table('wst_bases as w')
                ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                ->whereNotNull('ts.issuance_date')
                ->whereNull('ts.work_order_date')
                ->count();


            $totalReleasedAmount = DB::table('wst_bases as w')
                ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->select(DB::raw('ROUND(SUM(vd.verified_govt_share)) as total'))
                ->first()
                ->total;

            $totalVerifiedAmount = DB::table('wst_bases as w')
                ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->select(DB::raw('ROUND(SUM(vd.verified_govt_share)) as total'))
                ->first()
                ->total;

            $achievedWST = DB::table('wst_bases as w')
                ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                ->whereNotNull('vd.completion_date')
                ->where('w.status', 'completed')
                ->get()
                ->groupBy(fn($row) => FinancialHelper::financialYear($row->completion_date))
                ->map(fn($items) => [
                    'financial_year' => FinancialHelper::financialYear($items->first()->completion_date),
                    'completed_count' => $items->count(),
                ])
                ->filter(fn($item) => $item['financial_year'] !== null)
                ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
                ->values();

            return response()->json([
                "success" => true,
                "data" => [
                    "totalWatercourse" => $totalWatercourse,
                    'atWODstage' => $WODstage,
                    "WODpending" => $WODpending,
                    "totalReleasedAmount" => $totalReleasedAmount,
                    "totalVerifiedAmount" => $totalVerifiedAmount,
                    'achievedWST' => $achievedWST

                ],
                "statusCode" => 200
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function PLLDashboard()
    {
        try {
            $totalPLL = PllProject::where('status', '!=', 'Completed')->count();
            $pllTargetAcheive = PllProject::whereNotNull('delivery_date')
                ->where('status', 'Completed')
                ->get()
                ->groupBy(fn($row) => FinancialHelper::financialYear($row->delivery_date))
                ->map(fn($items) => [
                    'financial_year' => FinancialHelper::financialYear($items->first()->delivery_date),
                    'completed_count' => $items->count(),
                ])
                ->filter(fn($item) => $item['financial_year'] !== null)
                ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
                ->values();
            return response()->json([
                "success" => true,
                "data" => [
                    "totalPLL" => $totalPLL,
                    "pllTargetAcheive" => $pllTargetAcheive
                ],
                "statusCode" => 200
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }


    public function wstDataSet(Request $request)
    {
        try {
            $query = WstBase::join('wst_verified_data', 'wst_bases.id', '=', 'wst_verified_data.wst_id')
                ->join('wst_user_associations as wst_ua', 'wst_bases.id', '=', 'wst_ua.wst_id')
                ->join('zones', 'zones.id', '=', 'wst_bases.zone_id')
                ->join('divisions', 'divisions.id', '=', 'wst_bases.division_id')
                ->join('districts', 'districts.id', '=', 'wst_bases.district_id')
                ->join('tehsils', 'tehsils.id', '=', 'wst_bases.tehsil_id')
                ->whereNotNull('wst_verified_data.completion_date')
                ->where('wst_bases.status', 'Completed')
                ->select(
                    'wst_bases.id',
                    'zones.zone_name',
                    'divisions.division_name',
                    'districts.district_name',
                    'tehsils.tehsil_name',
                    'wst_bases.type_of_structure',
                    'wst_ua.coordinates',
                    'wst_ua.president_name',
                    'wst_ua.storage_capacity_m3',
                    'wst_verified_data.completion_date',
                    'wst_bases.status'
                );

            // --- Apply filters dynamically ---
            if ($request->filled('zone')) {
                $query->whereIn('zones.id', (array) $request->zone);
            }
            if ($request->filled('division')) {
                $query->whereIn('divisions.id', (array) $request->division);
            }
            if ($request->filled('district')) {
                $query->whereIn('districts.id', (array) $request->district);
            }
            if ($request->filled('tehsil')) {
                $query->whereIn('tehsils.id', (array) $request->tehsil);
            }
            if ($request->filled('type_of_structure')) {
                $query->whereIn('wst_bases.type_of_structure', (array) $request->type_of_structure);
            }
            if ($request->filled('status')) {
                $query->whereIn('wst_bases.status', (array) $request->status);
            }

            $wstData = $query->get();

            // --- Handle AJAX request ---
            if ($request->ajax()) {
                return response()->json([
                    "success" => true,
                    "data" => $wstData
                ]);
            }

            return view('pages.wst.dataset', compact('wstData'));
        } catch (\Throwable $th) {
            return response()->json([
                "success" => false,
                "message" => $th->getMessage(),
                "successCode" => 500
            ], 500);
        }
    }


    public function wcTarget()
    {
        try {
            $wcTarget = WcTarget::where('zone_id', 1)
                ->get()
                ->mapWithKeys(function ($item) {
                    $parts = explode('-', $item->financial_year);
                    $fy = $parts[0] . '-' . ($parts[0] + 1); // normalize to "2019-2020"
                    return [$fy => $item];
                });


            $achievedWatercourse = Watercourse::join(
                'verified_data',
                'watercourses.id',
                '=',
                'verified_data.watercourse_id'
            )
                ->whereNotNull('verified_data.completion_date')
                ->where('watercourses.status', 'completed')
                ->get()
                ->groupBy(fn($row) => FinancialHelper::financialYear($row->completion_date))
                ->map(function ($items) use ($wcTarget) {

                    $financialYear = FinancialHelper::financialYear($items->first()->completion_date);

                    return [
                        'financial_year' => $financialYear,
                        'acheived' => $items->count(),
                        'pc1_target' => $wcTarget[$financialYear]->PC1 ?? 0,
                        'awpb_target' => $wcTarget[$financialYear]->AWP_B ?? 0,
                    ];
                })
                ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
                ->values();

            return response()->json([
                "success" => true,
                'data' => $achievedWatercourse,
                'successCode' => 200
            ]);
        } catch (\Exception $e) {

            return response()->json([
                "success" => false,
                "message" => $e->getMessage(),
                "successCode" => 500
            ], 500);
        }
    }

    public function wstTarget()
    {
        try {
            $wstTarget = WstTarget::where('zone_id', 1)
                ->get()
                ->mapWithKeys(function ($item) {
                    $parts = explode('-', $item->financial_year);
                    $fy = $parts[0] . '-' . (strlen($parts[1]) === 2 ? '20' . $parts[1] : $parts[1]);
                    return [$fy => $item];
                });

            $achievedWST = WstBase::join('wst_verified_data', 'wst_bases.id', '=', 'wst_verified_data.wst_id')
                ->whereNotNull('wst_verified_data.completion_date')
                ->where('wst_bases.status', 'Completed')
                ->get()
                ->groupBy(fn($row) => FinancialHelper::financialYear($row->completion_date))
                ->map(function ($items) use ($wstTarget) {

                    $financialYear = FinancialHelper::financialYear($items->first()->completion_date);

                    return [
                        'financial_year' => $financialYear,
                        'acheived' => $items->count(),
                        'pc1_target' => $wstTarget->get($financialYear)?->PC1 ?? 0,
                        'awpb_target' => $wstTarget->get($financialYear)?->AWP_B ?? 0,

                    ];
                })
                ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
                ->values();



            return response()->json([
                "success" => true,
                'data' => $achievedWST,
                'successCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                "success" => false,
                "message" => $th->getMessage(),
                "successCode" => 500
            ], 500);
        }
    }


    public function wcDataSet(Request $request)
    {
        try {
            $query = Watercourse::join('verified_data', 'watercourses.id', '=', 'verified_data.watercourse_id')
                ->join('water_user_associations as wc_ua', 'watercourses.id', '=', 'wc_ua.watercourse_id')
                ->join('zones', 'zones.id', '=', 'watercourses.zone_id')
                ->join('divisions', 'divisions.id', '=', 'watercourses.division_id')
                ->join('districts', 'districts.id', '=', 'watercourses.district_id')
                ->join('tehsils', 'tehsils.id', '=', 'watercourses.tehsil_id')
                ->join('type_of_irrigation', 'type_of_irrigation.id', '=', 'watercourses.type_of_irrigation_id')
                ->whereNotNull('verified_data.completion_date')
                ->where('watercourses.status', 'Completed')
                ->select(
                    'watercourses.id',
                    'zones.zone_name',
                    'divisions.division_name',
                    'districts.district_name',
                    'tehsils.tehsil_name',
                    'watercourses.scheme_name',
                    'type_of_irrigation.irrigation_type',
                    'wc_ua.coordinates',
                    'wc_ua.total_length',
                    'wc_ua.lining_length',
                    'verified_data.completion_date',
                    'watercourses.status'
                );

            // --- Apply filters dynamically ---
            if ($request->filled('zone')) {
                $query->whereIn('zones.id', $request->zone);
            }
            if ($request->filled('division')) {
                $query->whereIn('divisions.id', $request->division);
            }
            if ($request->filled('district')) {
                $query->whereIn('districts.id', $request->district);
            }
            if ($request->filled('tehsil')) {
                $query->whereIn('tehsils.id', $request->tehsil);
            }
            if ($request->filled('scheme_name')) {
                $query->whereIn('watercourses.scheme_name', $request->scheme_name);
            }
            if ($request->filled('status')) {
                $query->whereIn('watercourses.status', $request->status);
            }

            if ($request->filled('canal')) {
                $canals = $request->canal;
                $query->whereHas('irrigationSource', function ($q) use ($canals) {
                    $q->whereIn('distri', $canals);
                });
            }
            $wcData = $query->get();

            // --- Return JSON if AJAX, otherwise return view ---
            if ($request->ajax()) {
                return response()->json([
                    "success" => true,
                    "data" => $wcData
                ]);
            }

            return view('pages.watercourses.dataset', compact('wcData'));
        } catch (\Throwable $th) {
            return response()->json([
                "success" => false,
                "message" => $th->getMessage(),
                "successCode" => 500
            ], 500);
        }
    }



    public function watercourseDashboardWithFilters(Request $request)
    {
        try {
            // --- Fetch filters from request ---
            $zones = $request->input('zones', []);
            $divisions = $request->input('divisions', []);
            $districts = $request->input('districts', []);
            $tehsils = $request->input('tehsils', []);
            $status = $request->input('status', []);
            $canals = $request->input('canals', []);
            $search = $request->input('search', []);


            // --- Base query for Watercourses ---
            $baseQuery = Watercourse::query();

            // Apply filters
            if (!empty($zones)) $baseQuery->whereIn('zone_id', $zones);
            if (!empty($divisions)) $baseQuery->whereIn('division_id', $divisions);
            if (!empty($districts)) $baseQuery->whereIn('district_id', $districts);
            if (!empty($tehsils)) $baseQuery->whereIn('tehsil_id', $tehsils);
            if (!empty($status)) {
                $baseQuery->whereIn('watercourses.status', $status);
            }
            if (!empty($canals)) {
                $baseQuery->whereHas('irrigationSource', function ($q) use ($canals) {
                    $q->whereIn('distri', $canals);
                });
            }
            if (!empty($search)) {
                $baseQuery->where(function ($q) use ($search) {
                    $q->where('watercourses.scheme_name', $search);
                });
            }


            // --- Total / Pending Watercourses ---
            $totalWatercourse = (clone $baseQuery)
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->whereNotNull('vd.completion_date')
                ->where('status', 'completed')
                ->count();

            // $pendingWatercourse = (clone $baseQuery)
            //     ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
            //     ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
            //     ->join('milestone_payments as mp', 'mp.id', '=', 'vd.milestone_payment_id')
            //     ->where('watercourses.status', '!=', 'completed')
            //     ->whereNotNull('ts.ts_date')
            //     ->whereNotNull('ts.work_order_date')
            //     ->whereNotNull('mp.date_1st_bill')
            //     ->whereNotNull('mp.amount_1st_bill')
            //     ->whereNull('vd.completion_date')
            // ->whereNotNull('mp.date_2nd_bill')
            // ->whereNotNull('mp.amount_2nd_bill')
            // ->whereNotNull('mp.date_3rd_bill')
            // ->whereNotNull('mp.amount_3rd_bill')
            // ->whereNotNull('mp.date_4th_bill')
            // ->whereNotNull('mp.amount_4th_bill')
            // ->whereNotNull('mp.date_final_bill')
            // ->whereNotNull('mp.amount_final_bill')
            //     ->count();

            // $pendingWatercourse = (clone $baseQuery)
            //     ->leftJoin('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
            //     ->leftJoin('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
            //     ->leftJoin('milestone_payments as mp', 'mp.id', '=', 'vd.milestone_payment_id')
            //     ->whereIn('watercourses.status', ['1st Milestone', '2nd Milestone', 'Work Order Issued'])
            //     ->whereNotNull('ts.ts_date')
            //     ->whereNotNull('ts.work_order_date')
            //     ->whereNull('vd.completion_date')
            //     ->count();



            // --- Milestones ---
            $totalICR1 = (clone $baseQuery)
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->join('milestone_payments as mp', 'mp.id', '=', 'vd.milestone_payment_id')
                ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
                ->whereNotNull('ts.ts_date')
                ->whereNotNull('ts.work_order_date')
                ->whereNotNull('mp.date_1st_bill')
                ->whereNull('mp.date_2nd_bill')
                ->whereNull('mp.date_3rd_bill')
                ->whereNull('mp.date_4th_bill')
                ->whereNull('mp.date_final_bill')
                ->whereNull('vd.completion_date')
                ->count();

            $totalICR2 = (clone $baseQuery)
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->join('milestone_payments as mp', 'mp.id', '=', 'vd.milestone_payment_id')
                ->whereNull('vd.completion_date')
                ->whereNotNull('mp.date_1st_bill')
                ->whereNotNull('mp.date_2nd_bill')
                ->whereNull('mp.date_3rd_bill')
                ->whereNull('mp.date_4th_bill')
                ->whereNull('mp.date_final_bill')
                ->count();

            // --- At WOD Stage ---
            $WODstage = (clone $baseQuery)
                ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
                ->leftJoin('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->leftJoin('milestone_payments as mp', 'mp.watercourse_id', '=', 'watercourses.id')

                ->whereNotNull('ts.ts_date')
                ->whereNotNull('ts.work_order_date')

                ->whereNull('mp.date_1st_bill')
                ->whereNull('mp.date_2nd_bill')
                ->whereNull('mp.date_3rd_bill')
                ->whereNull('mp.date_4th_bill')
                ->whereNull('mp.date_final_bill')
                ->whereNull('vd.completion_date')
                ->count();


            // Work Order Pending
            $WODpending = (clone $baseQuery)
                ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
                ->leftJoin('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->leftJoin('milestone_payments as mp', 'mp.watercourse_id', '=', 'watercourses.id')

                ->whereNotNull('ts.ts_date')
                ->whereNull('ts.work_order_date')
                ->whereNull('vd.completion_date')

                ->whereNull('mp.date_1st_bill')
                ->whereNull('mp.date_2nd_bill')
                ->whereNull('mp.date_3rd_bill')
                ->whereNull('mp.date_4th_bill')
                ->whereNull('mp.date_final_bill')

                ->count();

            $pendingWatercourse = $totalICR1 + $totalICR2 + $WODstage;
            // --- Averages ---
            $avgDaysTSToFCR = (clone $baseQuery)
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
                ->whereNotNull('ts.ts_date')
                ->whereNotNull('vd.completion_date')
                ->select(DB::raw('ROUND(AVG(DATEDIFF(vd.completion_date, ts.ts_date)), 1) as avg_days'))
                ->value('avg_days');

            $avgLengthOfWC = (clone $baseQuery)
                ->join('water_user_associations as wua', 'wua.watercourse_id', '=', 'watercourses.id')
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->whereNotNull('vd.completion_date')
                ->select(DB::raw('ROUND(SUM(wua.total_length)/COUNT(vd.completion_date)) as avg_length'))
                ->value('avg_length');

            $avgLiningLengthOfWC = (clone $baseQuery)
                ->join('water_user_associations as wua', 'wua.watercourse_id', '=', 'watercourses.id')
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->whereNotNull('vd.completion_date')
                ->select(DB::raw('ROUND(SUM(wua.lining_length)/COUNT(vd.completion_date)) as avg_lining_length'))
                ->value('avg_lining_length');

            $CCA = (clone $baseQuery)
                ->join('water_user_associations as wua', 'wua.watercourse_id', '=', 'watercourses.id')
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->whereNotNull('vd.completion_date')
                ->select(DB::raw('ROUND(SUM(wua.cca)/COUNT(vd.completion_date)) as avg_cca'))
                ->value('avg_cca');

            $LPS = (clone $baseQuery)
                ->join('water_user_associations as wua', 'wua.watercourse_id', '=', 'watercourses.id')
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->whereNotNull('vd.completion_date')
                ->select(DB::raw('ROUND(SUM(wua.design_discharge_lps)/COUNT(vd.completion_date)) as avg_lps'))
                ->value('avg_lps');

            $avgLiningCostPerMeter = (clone $baseQuery)
                ->join('water_user_associations as wua', 'wua.watercourse_id', '=', 'watercourses.id')
                ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->whereNotNull('vd.completion_date')
                ->select(DB::raw('ROUND(SUM(vd.verified_total_amount)/SUM(wua.lining_length)) as avg_lining'))
                ->value('avg_lining');

            // --- Total Released / Verified Amounts ---
            // $totalReleasedAmount = (clone $baseQuery)
            //     ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
            //     ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
            //     ->select(DB::raw("
            //     CASE 
            //         WHEN SUM(vd.verified_govt_share) >= 1000000000 THEN CONCAT(ROUND(SUM(vd.verified_govt_share)/1000000000, 2), 'B')
            //         WHEN SUM(vd.verified_govt_share) >= 1000000 THEN CONCAT(ROUND(SUM(vd.verified_govt_share)/1000000, 2), 'M')
            //         WHEN SUM(vd.verified_govt_share) >= 1000 THEN CONCAT(ROUND(SUM(vd.verified_govt_share)/1000, 2), 'K')
            //         ELSE SUM(vd.verified_govt_share)
            //     END as total
            // "))->value('total');

            //         $totalReleasedAmount = (clone $baseQuery)
            //             ->leftJoin('milestone_payments as mp', 'mp.watercourse_id', '=', 'watercourses.id')
            //             ->select(DB::raw("
            //     CASE 
            //         WHEN SUM(
            //             COALESCE(mp.amount_1st_bill,0) + 
            //             COALESCE(mp.amount_2nd_bill,0) + 
            //             COALESCE(mp.amount_3rd_bill,0) + 
            //             COALESCE(mp.amount_4th_bill,0) + 
            //             COALESCE(mp.amount_final_bill,0)
            //         ) >= 1000000000 
            //             THEN CONCAT(
            //                 ROUND(
            //                     SUM(
            //                         COALESCE(mp.amount_1st_bill,0) + 
            //                         COALESCE(mp.amount_2nd_bill,0) + 
            //                         COALESCE(mp.amount_3rd_bill,0) + 
            //                         COALESCE(mp.amount_4th_bill,0) + 
            //                         COALESCE(mp.amount_final_bill,0)
            //                     )/1000000000, 2
            //                 ), 'B'
            //             )
            //         WHEN SUM(
            //             COALESCE(mp.amount_1st_bill,0) + 
            //             COALESCE(mp.amount_2nd_bill,0) + 
            //             COALESCE(mp.amount_3rd_bill,0) + 
            //             COALESCE(mp.amount_4th_bill,0) + 
            //             COALESCE(mp.amount_final_bill,0)
            //         ) >= 1000000 
            //             THEN CONCAT(
            //                 ROUND(
            //                     SUM(
            //                         COALESCE(mp.amount_1st_bill,0) + 
            //                         COALESCE(mp.amount_2nd_bill,0) + 
            //                         COALESCE(mp.amount_3rd_bill,0) + 
            //                         COALESCE(mp.amount_4th_bill,0) + 
            //                         COALESCE(mp.amount_final_bill,0)
            //                     )/1000000, 2
            //                 ), 'M'
            //             )
            //         WHEN SUM(
            //             COALESCE(mp.amount_1st_bill,0) + 
            //             COALESCE(mp.amount_2nd_bill,0) + 
            //             COALESCE(mp.amount_3rd_bill,0) + 
            //             COALESCE(mp.amount_4th_bill,0) + 
            //             COALESCE(mp.amount_final_bill,0)
            //         ) >= 1000 
            //             THEN CONCAT(
            //                 ROUND(
            //                     SUM(
            //                         COALESCE(mp.amount_1st_bill,0) + 
            //                         COALESCE(mp.amount_2nd_bill,0) + 
            //                         COALESCE(mp.amount_3rd_bill,0) + 
            //                         COALESCE(mp.amount_4th_bill,0) + 
            //                         COALESCE(mp.amount_final_bill,0)
            //                     )/1000, 2
            //                 ), 'K'
            //             )
            //         ELSE SUM(
            //             COALESCE(mp.amount_1st_bill,0) + 
            //             COALESCE(mp.amount_2nd_bill,0) + 
            //             COALESCE(mp.amount_3rd_bill,0) + 
            //             COALESCE(mp.amount_4th_bill,0) + 
            //             COALESCE(mp.amount_final_bill,0)
            //         )
            //     END as total
            // "))
            //             ->value('total');



            $totalReleasedAmount = (clone $baseQuery)
                ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
                ->join('milestone_payments as mp', 'mp.watercourse_id', '=', 'watercourses.id')
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->select(DB::raw("
        CASE
            WHEN SUM(vd.verified_govt_share) >= 1000000000 
                THEN CONCAT(ROUND(SUM(vd.verified_govt_share)/1000000000, 2), 'B')
            WHEN SUM(vd.verified_govt_share) >= 1000000 
                THEN CONCAT(ROUND(SUM(vd.verified_govt_share)/1000000, 2), 'M')
            WHEN SUM(vd.verified_govt_share) >= 1000 
                THEN CONCAT(ROUND(SUM(vd.verified_govt_share)/1000, 2), 'K')
            ELSE SUM(vd.verified_govt_share)
        END as total
    "))
                ->value('total');



            //         $deduction = 789210;

            //         $totalVerifiedAmount = (clone $baseQuery)
            //             ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
            //             ->join('milestone_payments as mp', 'mp.watercourse_id', '=', 'watercourses.id')
            //             ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
            //             ->select(DB::raw("
            //     CASE
            //         WHEN (SUM(vd.verified_govt_share) - $deduction) >= 1000000000 
            //             THEN CONCAT(ROUND((SUM(vd.verified_govt_share) - $deduction)/1000000000, 2), 'B')
            //         WHEN (SUM(vd.verified_govt_share) - $deduction) >= 1000000 
            //             THEN CONCAT(ROUND((SUM(vd.verified_govt_share) - $deduction)/1000000, 2), 'M')
            //         WHEN (SUM(vd.verified_govt_share) - $deduction) >= 1000 
            //             THEN CONCAT(ROUND((SUM(vd.verified_govt_share) - $deduction)/1000, 2), 'K')
            //         ELSE (SUM(vd.verified_govt_share) - $deduction)
            //     END as total
            // "))
            //             ->value('total');



            $totalVerifiedAmount = $totalReleasedAmount;

            // --- Monthly Watercourses Chart ---
            $completedWC = (clone $baseQuery)
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->whereNotNull('vd.completion_date')
                ->where('status', 'completed')
                ->select(
                    DB::raw("
                    CASE WHEN MONTH(vd.completion_date) >= 7
                    THEN CONCAT(YEAR(vd.completion_date), '-', YEAR(vd.completion_date)+1)
                    ELSE CONCAT(YEAR(vd.completion_date)-1, '-', YEAR(vd.completion_date))
                    END AS tenure
                "),
                    DB::raw("
                    CASE WHEN MONTH(vd.completion_date) >= 7 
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

            $monthlySeries = [];
            $temp = [];
            foreach ($completedWC as $row) {
                $tenure = $row->tenure;
                $finMonth = $row->fin_month;
                if (!isset($temp[$tenure])) $temp[$tenure] = array_fill(0, 12, 0);
                $temp[$tenure][$finMonth - 1] = $row->total;
            }
            foreach ($temp as $tenure => $months) {
                $monthlySeries[] = ['name' => $tenure, 'data' => $months];
            }

            // --- Achieved Watercourses ---
            // $achievedWC = (clone $baseQuery)
            //     ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
            //     ->whereNotNull('vd.completion_date')
            //     ->where('status', 'completed')
            //     ->get()
            //     ->groupBy(fn($row) => FinancialHelper::financialYear($row->completion_date))
            //     ->map(fn($items) => [
            //         'financial_year' => FinancialHelper::financialYear($items->first()->completion_date),
            //         'completed_count' => $items->count(),
            //     ])
            //     ->filter(fn($item) => $item['financial_year'] !== null)
            //     ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
            //     ->values();

            $wcTarget = DivisionDistrictTargetWC::when(!empty($zones), fn($query) => $query->whereIn('zone_id', $zones))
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
            $achievedWcQuery = Watercourse::when(!empty($zones), fn($query) => $query->whereIn('zone_id', $zones))
                ->when(!empty($divisions), fn($query) => $query->whereIn('division_id', $divisions))
                ->when(!empty($districts), fn($query) => $query->whereIn('district_id', $districts))
                ->when(!empty($tehsils), fn($query) => $query->whereIn('tehsil_id', $tehsils))
                ->when(!empty($status), fn($query) => $query->whereIn('watercourses.status', $status))
                ->when(!empty($canals), fn($query) => $query->whereHas('irrigationSource', function ($q) use ($canals) {
                    $q->whereIn('distri', $canals);
                }))
                ->when(!empty($search), fn($query) => $query->where(function ($q) use ($search) {
                    $q->where('watercourses.scheme_name', $search);
                }))
                // ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                // ->whereNotNull('vd.completion_date')
                ->where('status', 'completed')
                ->get()
                ->groupBy(function ($row) {
                    $parts = explode('-', $row->financial_year);
                    return $parts[0] . '-' . ($parts[0] + 1); // normalize to 2020-2021
                })
                ->map(fn($items) => $items->count());

            $allFinancialYears = $wcTarget->keys(); // all years from targets

            $achievedWatercourse = $allFinancialYears->map(function ($fy) use ($wcTarget, $achievedWcQuery) {
                return [
                    'financial_year' => $fy,
                    'pc1_target'     => $wcTarget[$fy]['target'] ?? 0,
                    // 'awpb_target'    => $wcTarget[$fy]['awpb_target'] ?? 0,
                    'achieved'       => $achievedWcQuery[$fy] ?? 0,
                ];
            })->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
                ->values();



            // --- Lining Type Area Chart ---
            $liningTypes = TypeOfLining::where('type', 'WC')->where('lining_type', '!=', '')
                ->pluck('lining_type', 'id')
                ->toArray();

            $liningCounts = (clone $baseQuery)
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->whereNotNull('vd.completion_date')
                ->select('watercourses.type_of_lining_id', 'vd.completion_date')
                ->get()
                ->groupBy(fn($row) => FinancialHelper::financialYear($row->completion_date))
                ->map(function ($items, $year) {
                    $counts = $items->groupBy('type_of_lining_id')->map(fn($rows) => $rows->count());
                    return ['financial_year' => $year, 'counts' => $counts];
                })
                ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
                ->values();

            $liningCategories = $liningCounts->pluck('financial_year')->toArray();
            $liningSeries = [];
            foreach ($liningTypes as $id => $name) {
                $data = [];
                foreach ($liningCounts as $yearData) {
                    $data[] = $yearData['counts'][$id] ?? 0;
                }
                $liningSeries[] = ['name' => $name, 'data' => $data];
            }

            // --- Lining Type Donut Chart ---
            $allWatercourses = (clone $baseQuery)
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->whereNotNull('vd.completion_date')
                ->where('status', 'Completed')
                ->select('watercourses.type_of_lining_id')
                ->get();

            $counts = $allWatercourses->groupBy('type_of_lining_id')->map(fn($items) => $items->count());
            $totalCount = $allWatercourses->count();

            $liningLabels = [];
            $liningPercentSeries = [];
            foreach ($liningTypes as $id => $name) {
                $liningLabels[] = $name;
                $liningPercentSeries[] = $totalCount > 0 ? round(($counts[$id] ?? 0) / $totalCount * 100, 1) : 0;
            }

            // --- Released Amount Chart by Financial Year ---
            $releasedAmountsByFY = (clone $baseQuery)
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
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


            $totalTargets = WcTarget::select(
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



            // --- Return JSON ---
            return response()->json([
                'success' => true,
                'data' => [
                    'totalWatercourse' => $totalWatercourse,
                    'pendingWatercourse' => $pendingWatercourse,
                    'firstMilestone' => $totalICR1,
                    'secondMilestone' => $totalICR2,
                    'atWODstage' => $WODstage,
                    'WODpending' => $WODpending,
                    'avgDaysTSToFCR' => $avgDaysTSToFCR,
                    'avgLengthOfWC' => $avgLengthOfWC,
                    'avgLiningLengthOfWC' => $avgLiningLengthOfWC,
                    'CCA_' => $CCA,
                    'LPS' => $LPS,
                    'avgLiningCostPerMeter' => $avgLiningCostPerMeter,
                    'totalReleasedAmount' => $totalReleasedAmount,
                    'totalVerifiedAmount' => $totalVerifiedAmount,
                    'monthlyWatercourses' => $monthlySeries,
                    'achievedWC' => $achievedWatercourse,
                    'liningCategories' => $liningCategories,
                    'liningSeries' => $liningSeries,
                    'liningLabels' => $liningLabels,
                    'liningPercentSeries' => $liningPercentSeries,
                    'releasedAmountByFY' => $releasedAmountsByFY,
                    'PC1Target' => $PC1Target,
                    'AWPBTarget' => $AWPBTarget

                ],
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
                'statusCode' => 500
            ], 500);
        }
    }

    public function watercourseDistrictFYSummary(Request $request)
    {
        $type      = $request->input('type');
        $zones     = $request->input('zones', []);
        $divisions = $request->input('divisions', []);
        $districts = $request->input('districts', []);
        $tehsils   = $request->input('tehsils', []);
        $status    = $request->input('status', []);
        $canals    = $request->input('canals', []);
        $search    = $request->input('search', []);

        /* -------------------------------------------------
    | Base Query (filters applied ONCE)
    -------------------------------------------------*/
        $baseQuery = Watercourse::query()
            ->leftJoin('districts', 'districts.id', '=', 'watercourses.district_id');

        if (!empty($zones)) {
            $baseQuery->whereIn('watercourses.zone_id', $zones);
        }

        if (!empty($divisions)) {
            $baseQuery->whereIn('watercourses.division_id', $divisions);
        }

        if (!empty($districts)) {
            $baseQuery->whereIn('watercourses.district_id', $districts);
        }

        if (!empty($tehsils)) {
            $baseQuery->whereIn('watercourses.tehsil_id', $tehsils);
        }

        if (!empty($status)) {
            $baseQuery->whereIn('watercourses.status', $status);
        }

        if (!empty($canals)) {
            $baseQuery->whereHas('irrigationSource', function ($q) use ($canals) {
                $q->whereIn('distri', $canals);
            });
        }

        if (!empty($search)) {
            $baseQuery->whereIn('watercourses.scheme_name', $search);
        }

        /* -------------------------------------------------
    | Type-specific logic
    -------------------------------------------------*/
        switch ($type) {

            case 'totalWatercourse':
                $query = (clone $baseQuery)
                    ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                    ->whereNotNull('vd.completion_date')
                    ->where('watercourses.status', 'Completed');
                break;

            case 'firstMilestone':
                $query = (clone $baseQuery)
                    ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                    ->join('milestone_payments as mp', 'mp.id', '=', 'vd.milestone_payment_id')
                    ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
                    ->whereNotNull('ts.ts_date')
                    ->whereNotNull('ts.work_order_date')
                    ->whereNotNull('mp.date_1st_bill')
                    ->whereNull('mp.date_2nd_bill')
                    ->whereNull('mp.date_3rd_bill')
                    ->whereNull('mp.date_4th_bill')
                    ->whereNull('mp.date_final_bill')
                    ->whereNull('vd.completion_date');
                break;

            case 'secondMilestone':
                $query = (clone $baseQuery)
                    ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                    ->join('milestone_payments as mp', 'mp.id', '=', 'vd.milestone_payment_id')
                    ->whereNotNull('mp.date_2nd_bill')
                    ->whereNull('mp.date_3rd_bill')
                    ->whereNull('mp.date_4th_bill')
                    ->whereNull('mp.date_final_bill')
                    ->whereNull('vd.completion_date');
                break;

            case 'atWODstage':
                $query = (clone $baseQuery)
                    ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
                    ->leftJoin('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                    ->leftJoin('milestone_payments as mp', 'mp.watercourse_id', '=', 'watercourses.id')
                    ->whereNotNull('ts.ts_date')
                    ->whereNotNull('ts.work_order_date')
                    ->whereNull('mp.date_1st_bill')
                    ->whereNull('mp.date_2nd_bill')
                    ->whereNull('mp.date_3rd_bill')
                    ->whereNull('mp.date_4th_bill')
                    ->whereNull('mp.date_final_bill')
                    ->whereNull('vd.completion_date');
                break;

            case 'WODpending':
                $query = (clone $baseQuery)
                    ->join('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
                    ->leftJoin('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                    ->leftJoin('milestone_payments as mp', 'mp.watercourse_id', '=', 'watercourses.id')
                    ->whereNotNull('ts.ts_date')
                    ->whereNull('ts.work_order_date')
                    ->whereNull('vd.completion_date')
                    ->whereNull('mp.date_1st_bill')
                    ->whereNull('mp.date_2nd_bill')
                    ->whereNull('mp.date_3rd_bill')
                    ->whereNull('mp.date_4th_bill')
                    ->whereNull('mp.date_final_bill');
                break;

            case 'pendingWatercourse':
                // Get all pending watercourse IDs first
                $pendingIds = (clone $baseQuery)
                    ->leftJoin('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                    ->leftJoin('milestone_payments as mp', 'mp.id', '=', 'vd.milestone_payment_id')
                    ->leftJoin('technical_sanctions as ts', 'ts.watercourse_id', '=', 'watercourses.id')
                    ->where(function ($q) {
                        // ICR1
                        $q->where(function ($q1) {
                            $q1->whereNotNull('ts.ts_date')
                                ->whereNotNull('ts.work_order_date')
                                ->whereNotNull('mp.date_1st_bill')
                                ->whereNull('mp.date_2nd_bill')
                                ->whereNull('mp.date_3rd_bill')
                                ->whereNull('mp.date_4th_bill')
                                ->whereNull('mp.date_final_bill')
                                ->whereNull('vd.completion_date');
                        })
                            // ICR2
                            ->orWhere(function ($q2) {
                                $q2->whereNotNull('mp.date_1st_bill')
                                    ->whereNotNull('mp.date_2nd_bill')
                                    ->whereNull('mp.date_3rd_bill')
                                    ->whereNull('mp.date_4th_bill')
                                    ->whereNull('mp.date_final_bill')
                                    ->whereNull('vd.completion_date');
                            })
                            // WOD stage
                            ->orWhere(function ($q3) {
                                $q3->whereNotNull('ts.ts_date')
                                    ->whereNotNull('ts.work_order_date')
                                    ->whereNull('mp.date_1st_bill')
                                    ->whereNull('mp.date_2nd_bill')
                                    ->whereNull('mp.date_3rd_bill')
                                    ->whereNull('mp.date_4th_bill')
                                    ->whereNull('mp.date_final_bill')
                                    ->whereNull('vd.completion_date');
                            });
                    })
                    ->select('watercourses.id', 'watercourses.district_id', 'districts.district_name', 'watercourses.financial_year')
                    ->distinct()
                    ->get();

                // Group by district and financial year
                $summary = $pendingIds
                    ->groupBy('district_id')
                    ->map(function ($rows) {
                        $districtName = $rows->first()->district_name;
                        $financial_years = $rows->groupBy('financial_year')
                            ->map(fn($fyRows) => $fyRows->count())
                            ->toArray();
                        $total = array_sum($financial_years);
                        return [
                            'district' => $districtName,
                            'financial_years' => $financial_years,
                            'total' => $total,
                        ];
                    })
                    ->values();

                return response()->json([
                    'success' => true,
                    'data' => $summary
                ]);


                break;

            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid type'
                ]);
        }

        /* -------------------------------------------------
    | Group by District + Financial Year
    -------------------------------------------------*/
        $summary = $query
            ->select(
                'watercourses.district_id',
                'districts.district_name',
                'watercourses.financial_year',
                DB::raw('COUNT(watercourses.id) as total')
            )
            ->groupBy(
                'watercourses.district_id',
                'districts.district_name',
                'watercourses.financial_year'
            )
            ->orderBy('districts.district_name')
            ->get()
            ->groupBy('district_id')
            ->map(function ($rows) {
                return [
                    'district' => $rows->first()->district_name,
                    'financial_years' => $rows->pluck('total', 'financial_year')->toArray(),
                    'total' => $rows->sum('total'),
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $summary
        ]);
    }


    public function watercourseFinancialProgress(Request $request)
    {
        try {

            $type      = $request->input('type');
            $zones     = $request->input('zones', []);
            $divisions = $request->input('divisions', []);
            $districts = $request->input('districts', []);
            $tehsils   = $request->input('tehsils', []);
            $status    = $request->input('status', []);
            $canals    = $request->input('canals', []);
            $search    = $request->input('search', []);

            $baseQuery = Watercourse::query();

            /* ------------------ Filters ------------------ */

            if (!empty($zones)) {
                $baseQuery->whereIn('watercourses.zone_id', $zones);
            }

            if (!empty($divisions)) {
                $baseQuery->whereIn('watercourses.division_id', $divisions);
            }

            if (!empty($districts)) {
                $baseQuery->whereIn('watercourses.district_id', $districts);
            }

            if (!empty($tehsils)) {
                $baseQuery->whereIn('watercourses.tehsil_id', $tehsils);
            }

            if (!empty($status)) {
                $baseQuery->whereIn('watercourses.status', $status);
            }

            if (!empty($canals)) {
                $baseQuery->whereHas('irrigationSource', function ($q) use ($canals) {
                    $q->whereIn('distri', $canals);
                });
            }

            if (!empty($search)) {
                $baseQuery->where('watercourses.scheme_name', 'like', "%{$search}%");
            }

            /* ------------------ Switch Logic ------------------ */

            switch ($type) {

                case 'releasedAmountDistrictWise':

                    $rows = (clone $baseQuery)
                        ->join('districts as d', 'd.id', '=', 'watercourses.district_id')
                        ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                        ->groupBy('d.id', 'd.district_name')
                        ->havingRaw('SUM(vd.verified_govt_share) > 0')
                        ->select(
                            'd.district_name as district',
                            DB::raw('SUM(vd.verified_govt_share) as amount')
                        )
                        ->orderBy('d.district_name')
                        ->get();

                    $title = 'District Wise Released Amount';
                    break;


                case 'verifiedAmountDistrictWise':

                    $rows = (clone $baseQuery)
                        ->join('districts as d', 'd.id', '=', 'watercourses.district_id')
                        ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                        ->groupBy('d.id', 'd.district_name')
                        ->havingRaw('SUM(vd.verified_govt_share) > 0')
                        ->select(
                            'd.district_name as district',
                            DB::raw('SUM(vd.verified_govt_share) as amount')
                        )
                        ->orderBy('d.district_name')
                        ->get();

                    $title = 'District Wise FCR / Verified Amount';
                    break;
            }


            /* ------------------ Unified Response ------------------ */

            return response()->json([
                'type'  => $type,
                'title' => $title,
                'rows'  => $rows->map(fn($row) => [
                    'district' => $row->district,
                    'amount'   => $row->amount,
                ])
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong',
                'error'   => $th->getMessage()
            ], 500);
        }
    }

    public function wstFinancialProgress(Request $request)
    {
        try {

            $type      = $request->input('type');
            $zones     = $request->input('zones', []);
            $divisions = $request->input('divisions', []);
            $districts = $request->input('districts', []);
            $tehsils   = $request->input('tehsils', []);


            $baseQuery = DB::table('wst_bases as w');

            /* ------------------ Filters ------------------ */

            if (!empty($zones)) {
                $baseQuery->whereIn('w.zone_id', $zones);
            }

            if (!empty($divisions)) {
                $baseQuery->whereIn('w.division_id', $divisions);
            }

            if (!empty($districts)) {
                $baseQuery->whereIn('w.district_id', $districts);
            }

            if (!empty($tehsils)) {
                $baseQuery->whereIn('w.tehsil_id', $tehsils);
            }

            /* ------------------ Switch Logic ------------------ */

            switch ($type) {

                case 'projectShareReleasedDistrictWise':
                    $rows = (clone $baseQuery)
                        ->join('districts as d', 'd.id', '=', 'w.district_id')
                        ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                        ->groupBy('d.id', 'd.district_name')
                        ->havingRaw('COALESCE(SUM(vd.verified_govt_share), 0) > 0')
                        ->select(
                            'd.district_name as district',
                            DB::raw('SUM(vd.verified_govt_share) as amount')
                        )
                        ->orderBy('d.district_name')
                        ->get();

                    $title = 'District Wise Project Share Released';
                    break;


                case 'totalWorkOrderAmountDistrictWise':
                    $rows = (clone $baseQuery)
                        ->join('districts as d', 'd.id', '=', 'w.district_id')
                        ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                        ->groupBy('d.id', 'd.district_name')
                        ->havingRaw('COALESCE(SUM(vd.verified_total_amount), 0) > 0')
                        ->select(
                            'd.district_name as district',
                            DB::raw('SUM(vd.verified_total_amount) as amount')
                        )
                        ->orderBy('d.district_name')
                        ->get();

                    $title = 'District Wise Total Work Order Amount';
                    break;


                case 'projectShareDistrictWise':
                    $rows = (clone $baseQuery)
                        ->join('districts as d', 'd.id', '=', 'w.district_id')
                        ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                        ->groupBy('d.id', 'd.district_name')
                        ->havingRaw('COALESCE(SUM(ts.govt_share), 0) > 0')
                        ->select(
                            'd.district_name as district',
                            DB::raw('SUM(ts.govt_share) as amount')
                        )
                        ->orderBy('d.district_name')
                        ->get();

                    $title = 'District Wise Project Share';
                    break;


                case 'farmerShareReceivedDistrictWise':
                    $rows = (clone $baseQuery)
                        ->join('districts as d', 'd.id', '=', 'w.district_id')
                        ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                        ->groupBy('d.id', 'd.district_name')
                        ->havingRaw('COALESCE(SUM(ts.community_share), 0) > 0')
                        ->select(
                            'd.district_name as district',
                            DB::raw('SUM(ts.community_share) as amount')
                        )
                        ->orderBy('d.district_name')
                        ->get();

                    $title = "District Wise Farmer's Share Received";
                    break;

                    return response()->json([
                        'message' => 'Invalid type'
                    ], 400);
            }

            /* ------------------ Unified Response ------------------ */

            return response()->json([
                'type'  => $type,
                'title' => $title,
                'rows'  => $rows->map(fn($row) => [
                    'district' => $row->district,
                    'amount'   => $row->amount,
                ])
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong',
                'error'   => $th->getMessage()
            ], 500);
        }
    }




    public function getWcList()
    {
        try {
            $getWcSchemeName = Watercourse::pluck('scheme_name');
            return response()->json([
                "success" => true,
                'data' => $getWcSchemeName,
                'successCode' => 200
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function getWatercourseFilters()
    {
        try {
            // Zones (only zones having watercourses)
            $zones = DB::table('watercourses')
                ->join('zones', 'zones.id', '=', 'watercourses.zone_id')
                ->select('zones.id', 'zones.zone_name')
                ->distinct()
                ->orderByRaw("FIELD(zones.zone_name, 'Punjab', 'KP', 'Balochistan', 'GB', 'AJK', 'ICT')")
                ->get();


            // Divisions with zone_id
            $divisions = DB::table('watercourses')
                ->join('divisions', 'divisions.id', '=', 'watercourses.division_id')
                ->select('divisions.id', 'divisions.division_name', 'watercourses.zone_id')
                ->distinct()
                ->orderBy('divisions.division_name')
                ->get();

            // Districts with division_id
            $districts = DB::table('watercourses')
                ->join('districts', 'districts.id', '=', 'watercourses.district_id')
                ->select('districts.id', 'districts.district_name', 'watercourses.division_id')
                ->distinct()
                ->orderBy('districts.district_name')
                ->get();

            // Tehsils with district_id
            $tehsils = DB::table('watercourses')
                ->join('tehsils', 'tehsils.id', '=', 'watercourses.tehsil_id')
                ->select('tehsils.id', 'tehsils.tehsil_name', 'watercourses.district_id')
                ->distinct()
                ->orderBy('tehsils.tehsil_name')
                ->get();

            // Canals (distri comes from irrigation_sources but ONLY those linked to watercourses)
            // $canals = IrrigationSource::select('distri')
            //     ->whereNotNull('distri')
            //     ->distinct()
            //     ->orderBy('distri')
            //     ->get();;
            $canals = DB::table('irrigation_sources as i')
                ->join('watercourses as w', 'w.id', '=', 'i.watercourse_id')
                ->join('zones as z', 'z.id', '=', 'w.zone_id')
                ->join('divisions as d', 'd.id', '=', 'w.division_id')
                ->join('districts as dist', 'dist.id', '=', 'w.district_id')
                ->join('tehsils as t', 't.id', '=', 'w.tehsil_id')
                ->select(
                    'i.distri',
                )
                ->whereNotNull('i.distri')
                ->distinct()
                ->orderBy('i.distri')
                ->get();

            // Status
            // $statuses = DB::table('watercourses')
            //     ->select('status')
            //     ->whereNotNull('status')
            //     ->distinct()
            //     ->orderBy('status')
            //     ->pluck('status');

            // Exclude TS Pending
            $statuses = DB::table('watercourses')
                ->select('status')
                ->whereNotNull('status')
                ->where('status', '<>', 'TS Pending')  // exclude TS Pending
                ->distinct()
                ->orderBy('status')
                ->pluck('status');

            // Search (scheme / name / code — adjust column if needed)
            $search = Watercourse::pluck('scheme_name');

            return response()->json([
                'success' => true,
                'data' => [
                    'zones'     => $zones,
                    'divisions' => $divisions,
                    'districts' => $districts,
                    'tehsils'   => $tehsils,
                    'canals'    => $canals,
                    'statuses'  => $statuses,
                    'search'    => $search,
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getWstFilters()
    {
        try {
            // Zones (only zones having wst_bases)
            // Zones (only zones having WSTs)
            $zones = DB::table('wst_bases')
                ->join('zones', 'zones.id', '=', 'wst_bases.zone_id')
                ->select('zones.id', 'zones.zone_name')
                ->distinct()
                ->orderByRaw("FIELD(zones.zone_name, 'Punjab', 'KP', 'Balochistan', 'GB', 'AJK', 'ICT')")
                ->get();


            // Divisions with zone_id
            $divisions = DB::table('wst_bases')
                ->join('divisions', 'divisions.id', '=', 'wst_bases.division_id')
                ->select('divisions.id', 'divisions.division_name', 'wst_bases.zone_id')
                ->distinct()
                ->orderBy('divisions.division_name')
                ->get();

            // Districts with division_id
            $districts = DB::table('wst_bases')
                ->join('districts', 'districts.id', '=', 'wst_bases.district_id')
                ->select('districts.id', 'districts.district_name', 'wst_bases.division_id')
                ->distinct()
                ->orderBy('districts.district_name')
                ->get();

            // Tehsils with district_id
            $tehsils = DB::table('wst_bases')
                ->join('tehsils', 'tehsils.id', '=', 'wst_bases.tehsil_id')
                ->select('tehsils.id', 'tehsils.tehsil_name', 'wst_bases.district_id')
                ->distinct()
                ->orderBy('tehsils.tehsil_name')
                ->get();

            // Canals (distri comes from irrigation_sources but ONLY those linked to watercourses)
            // $canals = WstIrrigationSource::select('distri')
            //     ->whereNotNull('distri')
            //     ->distinct()
            //     ->orderBy('distri')
            //     ->get();;
            $canals = DB::table('wst_irrigation_sources as i')
                ->join('wst_bases as w', 'w.id', '=', 'i.wst_id')
                ->join('zones as z', 'z.id', '=', 'w.zone_id')
                ->join('divisions as d', 'd.id', '=', 'w.division_id')
                ->join('districts as dist', 'dist.id', '=', 'w.district_id')
                ->join('tehsils as t', 't.id', '=', 'w.tehsil_id')
                ->select(
                    'i.distri',
                )
                ->whereNotNull('i.distri')
                ->distinct()
                ->orderBy('i.distri')
                ->get();


            // Status
            $statuses = DB::table('wst_bases')
                ->select('status')
                ->whereNotNull('status')
                ->distinct()
                ->orderBy('status')
                ->pluck('status');

            // Search (scheme / name / code — adjust column if needed)
            $search = DB::table('wst_bases')
                ->select('wst_name')
                ->whereNotNull('wst_name')
                ->distinct()
                ->orderBy('wst_name')
                ->pluck('wst_name');

            $financialYear = DB::table('wst_bases')
                ->select('financial_year')
                ->whereNotNull('financial_year')
                ->distinct()
                ->orderBy('financial_year')
                ->pluck('financial_year');

            return response()->json([
                'success' => true,
                'data' => [
                    'zones'     => $zones,
                    'divisions' => $divisions,
                    'districts' => $districts,
                    'tehsils'   => $tehsils,
                    'canals'    => $canals,
                    'statuses'  => $statuses,
                    'search'    => $search,
                    'financialYear' => $financialYear
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getPllFilters()
    {
        try {
            // Zones (only zones having pll_projects)
            // Zones (only zones having PLL projects)
            $zones = DB::table('pll_projects')
                ->join('zones', 'zones.id', '=', 'pll_projects.zone_id')
                ->select('zones.id', 'zones.zone_name')
                ->distinct()
                ->orderByRaw("FIELD(zones.zone_name, 'Punjab', 'KP', 'Balochistan', 'GB', 'AJK', 'ICT')")
                ->get();

            // Divisions with zone_id
            $divisions = DB::table('pll_projects')
                ->join('divisions', 'divisions.id', '=', 'pll_projects.division_id')
                ->select('divisions.id', 'divisions.division_name', 'pll_projects.zone_id')
                ->distinct()
                ->orderBy('divisions.division_name')
                ->get();

            // Districts with division_id
            $districts = DB::table('pll_projects')
                ->join('districts', 'districts.id', '=', 'pll_projects.district_id')
                ->select('districts.id', 'districts.district_name', 'pll_projects.division_id')
                ->distinct()
                ->orderBy('districts.district_name')
                ->get();

            // Tehsils with district_id
            $tehsils = DB::table('pll_projects')
                ->join('tehsils', 'tehsils.id', '=', 'pll_projects.tehsil_id')
                ->select('tehsils.id', 'tehsils.tehsil_name', 'pll_projects.district_id')
                ->distinct()
                ->orderBy('tehsils.tehsil_name')
                ->get();



            return response()->json([
                'success' => true,
                'data' => [
                    'zones'     => $zones,
                    'divisions' => $divisions,
                    'districts' => $districts,
                    'tehsils'   => $tehsils,
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
    public function getNwmcFilters()
    {
        try {
            // Zones (only zones having NMWC_TAB_DATA)
            $zones = DB::table('NMWC_TAB_DATA')
                ->join('zones', 'zones.id', '=', 'NMWC_TAB_DATA.zone_id')
                ->select('zones.id', 'zones.zone_name')
                ->distinct()
                ->orderByRaw("FIELD(zones.zone_name, 'Punjab', 'KP', 'Balochistan', 'GB', 'AJK', 'ICT')")
                ->get();

            // Divisions with zone_id
            $divisions = DB::table('NMWC_TAB_DATA')
                ->join('divisions', 'divisions.id', '=', 'NMWC_TAB_DATA.division_id')
                ->select('divisions.id', 'divisions.division_name', 'NMWC_TAB_DATA.zone_id')
                ->distinct()
                ->orderBy('divisions.division_name')
                ->get();

            // Districts with division_id
            $districts = DB::table('NMWC_TAB_DATA')
                ->join('districts', 'districts.id', '=', 'NMWC_TAB_DATA.district_id')
                ->select('districts.id', 'districts.district_name', 'NMWC_TAB_DATA.division_id')
                ->distinct()
                ->orderBy('districts.district_name')
                ->get();

            // Tehsils with district_id
            $tehsils = DB::table('NMWC_TAB_DATA')
                ->join('tehsils', 'tehsils.id', '=', 'NMWC_TAB_DATA.tehsil_id')
                ->select('tehsils.id', 'tehsils.tehsil_name', 'NMWC_TAB_DATA.district_id')
                ->distinct()
                ->orderBy('tehsils.tehsil_name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'zones'     => $zones,
                    'divisions' => $divisions,
                    'districts' => $districts,
                    'tehsils'   => $tehsils,
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }


    // public function getMeieFilters()
    // {
    //     try {
    //         // Zones (only zones having NMWC_TAB_DATA)

    //         $zones = Zone::whereIn('id', MeDashboard::pluck('zone_id')->filter())->orderByRaw("FIELD(zones.zone_name, 'Punjab', 'KP', 'Balochistan', 'GB', 'AJK', 'ICT')")->get(['id', 'zone_name']);

    //         $divisions = Division::whereIn('id', MeDashboard::pluck('division_id')->filter())->orderBy('division_name')->get(['id', 'division_name', 'zone_id']);

    //         $districts = District::whereIn('id', MeDashboard::pluck('district_id')->filter())->orderBy('district_name')->get(['id', 'district_name', 'division_id']);

    //         $tehsils = Tehsil::whereIn('id', MeDashboard::pluck('tehsil_id')->filter())->orderBy('tehsil_name')->get(['id', 'tehsil_name', 'district_id']);


    //         $surveyTypeOptions = [
    //             ['id' => 'Post Impact',  'name' => 'Post Impact'],
    //             ['id' => 'Monitoring',   'name' => 'Monitoring'],
    //             ['id' => 'Baseline-II',  'name' => 'Baseline-II'],
    //             ['id' => 'Baseline-I',   'name' => 'Baseline-I'],
    //         ];
    //         $activityOptions = [
    //             ['id' => 'PLL',                'name' => 'PLL'],
    //             ['id' => 'Water Channel',      'name' => 'Water Channel'],
    //             ['id' => 'Water Storage Tank', 'name' => 'Water Storage Tank'],
    //         ];

    //         $query = MeDashboard::select('scheme_name')->distinct();
    //         $wcwstNames = $query->pluck('scheme_name');
    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'zones'     => $zones,
    //                 'divisions' => $divisions,
    //                 'districts' => $districts,
    //                 'tehsils'   => $tehsils,
    //                 'surveyTypeOptions' => $surveyTypeOptions,
    //                 'activityOptions' => $activityOptions,
    //                 'wcwstNames' => $wcwstNames

    //             ]
    //         ]);
    //     } catch (\Throwable $th) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $th->getMessage()
    //         ], 500);
    //     }
    // }

    public function getMeieFilters(Request $request)
    {
        try {
            $zonesSelected = $request->zones ?? [];
            $divisionsSelected = $request->divisions ?? [];
            $districtsSelected = $request->districts ?? [];
            $tehsilsSelected = $request->tehsils ?? [];
            $surveyTypesSelected = $request->surveyType ?? [];
            $activitiesSelected = $request->activity ?? [];
            $searchSelected = $request->search ?? [];

            // --- Zones ---
            $zonesQuery = Zone::query();
            if ($zonesSelected) {
                $zonesQuery->whereIn('id', $zonesSelected);
            } else {
                $zonesQuery->whereIn(
                    'id',
                    MeDashboard::whereNotNull('zone_id')->pluck('zone_id')->unique()
                );
            }
            $zones = $zonesQuery
                ->orderByRaw("FIELD(zone_name, 'Punjab', 'KP', 'Balochistan', 'GB', 'AJK', 'ICT')")
                ->get(['id', 'zone_name']);

            // --- Divisions ---
            $divisionsQuery = Division::query();
            if ($divisionsSelected) {
                $divisionsQuery->whereIn('id', $divisionsSelected);
            } elseif ($zonesSelected) {
                $divisionsQuery->whereIn('zone_id', $zonesSelected);
            } else {
                $divisionsQuery->whereIn(
                    'id',
                    MeDashboard::whereNotNull('division_id')->pluck('division_id')->unique()
                );
            }
            $divisions = $divisionsQuery
                ->orderBy('division_name')
                ->get(['id', 'division_name', 'zone_id']);

            // --- Districts ---
            $districtsQuery = District::query();
            if ($districtsSelected) {
                $districtsQuery->whereIn('id', $districtsSelected);
            } elseif ($divisionsSelected) {
                $districtsQuery->whereIn('division_id', $divisionsSelected);
            } elseif ($zonesSelected) {
                $districtsQuery->whereIn('division_id', $divisions->pluck('id'));
            } else {
                $districtsQuery->whereIn(
                    'id',
                    MeDashboard::whereNotNull('district_id')->pluck('district_id')->unique()
                );
            }
            $districts = $districtsQuery
                ->orderBy('district_name')
                ->get(['id', 'district_name', 'division_id']);

            // --- Tehsils ---
            $tehsilsQuery = Tehsil::query();
            if ($tehsilsSelected) {
                $tehsilsQuery->whereIn('id', $tehsilsSelected);
            } elseif ($districtsSelected) {
                $tehsilsQuery->whereIn('district_id', $districtsSelected);
            } elseif ($divisionsSelected) {
                $tehsilsQuery->whereIn('district_id', $districts->pluck('id'));
            } else {
                $tehsilsQuery->whereIn(
                    'id',
                    MeDashboard::whereNotNull('tehsil_id')->pluck('tehsil_id')->unique()
                );
            }
            $tehsils = $tehsilsQuery
                ->orderBy('tehsil_name')
                ->get(['id', 'tehsil_name', 'district_id']);

            // --- Survey Types ---
            $surveyTypesQuery = DB::table('me_dashboards')->select('survey_type')->whereNotNull('survey_type');
            if ($surveyTypesSelected) $surveyTypesQuery->whereIn('survey_type', $surveyTypesSelected);
            if ($zonesSelected) $surveyTypesQuery->whereIn('zone_id', $zonesSelected);
            if ($divisionsSelected) $surveyTypesQuery->whereIn('division_id', $divisionsSelected);
            if ($districtsSelected) $surveyTypesQuery->whereIn('district_id', $districtsSelected);
            if ($tehsilsSelected) $surveyTypesQuery->whereIn('tehsil_id', $tehsilsSelected);
            $surveyTypes = $surveyTypesQuery->distinct()->orderBy('survey_type')->pluck('survey_type');

            // --- Activities / Interventions ---
            $activitiesQuery = DB::table('me_dashboards')->select('intervention')->whereNotNull('intervention');
            if ($activitiesSelected) $activitiesQuery->whereIn('intervention', $activitiesSelected);
            if ($zonesSelected) $activitiesQuery->whereIn('zone_id', $zonesSelected);
            if ($divisionsSelected) $activitiesQuery->whereIn('division_id', $divisionsSelected);
            if ($districtsSelected) $activitiesQuery->whereIn('district_id', $districtsSelected);
            if ($tehsilsSelected) $activitiesQuery->whereIn('tehsil_id', $tehsilsSelected);
            if ($surveyTypesSelected) $activitiesQuery->whereIn('survey_type', $surveyTypesSelected);
            $activities = $activitiesQuery->distinct()->orderBy('intervention')->pluck('intervention');

            // --- Schemes / Search ---
            $schemesQuery = DB::table('me_dashboards')->select(
                'id',
                'scheme_name',
                'financial_year',
                'zone_id',
                'division_id',
                'district_id',
                'tehsil_id',
                'survey_type',
                'intervention'
            );

            if ($zonesSelected) $schemesQuery->whereIn('zone_id', $zonesSelected);
            if ($divisionsSelected) $schemesQuery->whereIn('division_id', $divisionsSelected);
            if ($districtsSelected) $schemesQuery->whereIn('district_id', $districtsSelected);
            if ($tehsilsSelected) $schemesQuery->whereIn('tehsil_id', $tehsilsSelected);
            if ($surveyTypesSelected) $schemesQuery->whereIn('survey_type', $surveyTypesSelected);
            if ($activitiesSelected) $schemesQuery->whereIn('intervention', $activitiesSelected);
            if ($searchSelected) {
                $schemesQuery->whereIn('id', array_map('intval', $searchSelected));
            }



            $schemes = $schemesQuery->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'zones' => $zones,
                    'divisions' => $divisions,
                    'districts' => $districts,
                    'tehsils' => $tehsils,
                    'surveyTypes' => $surveyTypes,
                    'activities' => $activities,
                    'schemes' => $schemes
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }






    public function dashboardDistrictWiseModal(Request $request)
    {
        $type  = $request->type;
        $zones = $request->input('zones', []);

        /* =====================================
     | BASE QUERY FOR WATERCOURSES
     =====================================*/
        $wcBase = DB::table('watercourses as w')
            ->join('districts as d', 'd.id', '=', 'w.district_id');

        if (!empty($zones)) {
            $wcBase->whereIn('w.zone_id', $zones);
        }

        switch ($type) {

            /* ---------- LINED WATERCOURSE ---------- */
            case 'lined_wc':
                $query = (clone $wcBase)
                    ->join('verified_data as vd', 'vd.watercourse_id', '=', 'w.id')
                    ->whereNotNull('vd.completion_date')
                    ->where('w.status', 'Completed')
                    ->select(
                        'w.district_id',
                        'd.district_name',
                        'w.financial_year',
                        DB::raw('COUNT(*) as total')
                    )
                    ->groupBy('w.district_id', 'd.district_name', 'w.financial_year')
                    ->orderBy('d.district_name');
                break;

            /* ---------- ICR-I ---------- */
            case 'wc_icr1':
                $query = DB::table(DB::raw("
                (SELECT 
                    w.district_id,
                    d.district_name,
                    CASE 
                        WHEN MONTH(mp.date_1st_bill) >= 7 THEN CONCAT(YEAR(mp.date_1st_bill), '-', YEAR(mp.date_1st_bill)+1)
                        ELSE CONCAT(YEAR(mp.date_1st_bill)-1, '-', YEAR(mp.date_1st_bill))
                    END AS financial_year
                FROM watercourses w
                INNER JOIN districts d ON d.id = w.district_id
                INNER JOIN verified_data vd ON vd.watercourse_id = w.id
                INNER JOIN milestone_payments mp ON mp.id = vd.milestone_payment_id
                WHERE vd.completion_date IS NULL
                AND mp.date_1st_bill IS NOT NULL
                AND mp.date_2nd_bill IS NULL
                AND mp.date_3rd_bill IS NULL
                AND mp.date_4th_bill IS NULL
                " . (!empty($zones) ? "AND w.zone_id IN (" . implode(',', $zones) . ")" : "") . "
                ) as sub
            "))
                    ->select('district_id', 'district_name', 'financial_year', DB::raw('COUNT(*) as total'))
                    ->groupBy('district_id', 'district_name', 'financial_year')
                    ->orderBy('district_name');
                break;

            /* ---------- ICR-II ---------- */
            case 'wc_icr2':
                $query = DB::table(DB::raw("
                (SELECT 
                    w.district_id,
                    d.district_name,
                    CASE 
                        WHEN MONTH(mp.date_2nd_bill) >= 7 THEN CONCAT(YEAR(mp.date_2nd_bill), '-', YEAR(mp.date_2nd_bill)+1)
                        ELSE CONCAT(YEAR(mp.date_2nd_bill)-1, '-', YEAR(mp.date_2nd_bill))
                    END AS financial_year
                FROM watercourses w
                INNER JOIN districts d ON d.id = w.district_id
                INNER JOIN verified_data vd ON vd.watercourse_id = w.id
                INNER JOIN milestone_payments mp ON mp.id = vd.milestone_payment_id
                WHERE vd.completion_date IS NULL
                AND mp.date_1st_bill IS NOT NULL
                AND mp.date_2nd_bill IS NOT NULL
                AND mp.date_3rd_bill IS NULL
                AND mp.date_4th_bill IS NULL
                " . (!empty($zones) ? "AND w.zone_id IN (" . implode(',', $zones) . ")" : "") . "
                ) as sub
            "))
                    ->select('district_id', 'district_name', 'financial_year', DB::raw('COUNT(*) as total'))
                    ->groupBy('district_id', 'district_name', 'financial_year')
                    ->orderBy('district_name');
                break;

            /* ---------- WST COMPLETED ---------- */
            case 'wst_completed':
                $query = DB::table('wst_bases as w')
                    ->join('districts as d', 'd.id', '=', 'w.district_id')
                    ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                    ->where('w.status', 'Completed')
                    ->when($zones, fn($q) => $q->whereIn('w.zone_id', $zones))
                    ->select('w.district_id', 'd.district_name', 'w.financial_year', DB::raw('COUNT(*) as total'))
                    ->groupBy('w.district_id', 'd.district_name', 'w.financial_year')
                    ->orderBy('d.district_name');
                break;

            /* ---------- WST UNDER PROCESS ---------- */
            case 'wst_under_process':
                $query = DB::table('wst_bases as w')
                    ->join('districts as d', 'd.id', '=', 'w.district_id')
                    ->join('wst_verified_data as vd', 'vd.wst_id', '=', 'w.id')
                    ->join('wst_issuance_ts as ts', 'ts.wst_id', '=', 'w.id')
                    ->join('wst_milestone_payments as mp', 'mp.wst_id', '=', 'w.id')
                    ->whereNull('vd.completion_date')
                    ->whereNull('mp.date_final_bill')
                    ->when($zones, fn($q) => $q->whereIn('w.zone_id', $zones))
                    ->select(
                        'w.district_id',
                        'd.district_name',
                        DB::raw("
                        CASE 
                        WHEN MONTH(mp.date_1st_bill) >= 7 THEN CONCAT(YEAR(mp.date_1st_bill), '-', YEAR(mp.date_1st_bill)+1)
                        ELSE CONCAT(YEAR(mp.date_1st_bill)-1, '-', YEAR(mp.date_1st_bill))
                        END AS financial_year
                    "),
                        DB::raw('COUNT(*) as total')
                    )
                    ->groupBy('w.district_id', 'd.district_name', 'financial_year')
                    ->orderBy('d.district_name');
                break;

            /* ---------- PLL COMPLETED ---------- */
            case 'pll_completed':
                $query = DB::table('pll_projects as p')
                    ->join('districts as d', 'd.id', '=', 'p.district_id')
                    ->where('p.status', 'Completed')
                    ->when($zones, fn($q) => $q->whereIn('p.zone_id', $zones))
                    ->select('p.district_id', 'd.district_name', 'p.financial_year', DB::raw('COUNT(*) as total'))
                    ->groupBy('p.district_id', 'd.district_name', 'p.financial_year')
                    ->orderBy('d.district_name');
                break;

            /* ---------- PLL UNDER PROCESS ---------- */
            case 'pll_under_process':
                $query = DB::table('pll_projects as p')
                    ->join('districts as d', 'd.id', '=', 'p.district_id')
                    ->whereNotIn('p.status', ['Completed', 'Delivered'])
                    ->whereNull('p.delivery_date')
                    ->when($zones, fn($q) => $q->whereIn('p.zone_id', $zones))
                    ->select(
                        'p.district_id',
                        'd.district_name',
                        DB::raw("
                        CASE 
                        WHEN MONTH(p.created_at) >= 7 THEN CONCAT(YEAR(p.created_at), '-', YEAR(p.created_at)+1)
                        ELSE CONCAT(YEAR(p.created_at)-1, '-', YEAR(p.created_at))
                        END AS financial_year
                    "),
                        DB::raw('COUNT(*) as total')
                    )
                    ->groupBy('p.district_id', 'd.district_name', 'financial_year')
                    ->orderBy('d.district_name');
                break;

            default:
                return response()->json(['success' => false, 'message' => 'Invalid type']);
        }

        /* =====================================
     | FINAL FORMAT
     =====================================*/
        $data = $query->get()
            ->groupBy('district_id')
            ->map(fn($rows) => [
                'district' => $rows->first()->district_name,
                'financial_years' => $rows->pluck('total', 'financial_year')->toArray(),
                'total' => $rows->sum('total')
            ])
            ->values();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }


    private function normalizeFinancialYear($fy)
    {
        // Convert 2019-2020 → 2019-20
        if (preg_match('/^(\d{4})-(\d{4})$/', $fy, $matches)) {
            $start = $matches[1];
            $end   = substr($matches[2], 2);
            return $start . '-' . $end;
        }

        // Already in 2019-20 format
        return $fy;
    }
}
