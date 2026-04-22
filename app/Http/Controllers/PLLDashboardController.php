<?php

namespace App\Http\Controllers;

use App\Helpers\FinancialHelper;
use App\Models\PllProject;
use App\Models\PllTarget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PLLDashboardController extends Controller
{
    public function pllFinancialProgress()
    {
        try {
            $projectShareReleased = PllProject::whereNotNull('delivery_date')
                ->where('status', '=', 'Completed')
                ->select(DB::raw("
                    CASE 
                        WHEN SUM(govt_share) >= 1000000000 THEN CONCAT(ROUND(SUM(govt_share) / 1000000000, 2), 'B')
                        WHEN SUM(govt_share) >= 1000000 THEN CONCAT(ROUND(SUM(govt_share) / 1000000, 2), 'M')
                        WHEN SUM(govt_share) >= 1000 THEN CONCAT(ROUND(SUM(govt_share) / 1000, 2), 'K')
                        ELSE SUM(govt_share)
                    END as total
                "))->value('total');

            $totalWorkOrderAmount =  PllProject::whereNotNull('delivery_date')
                ->where('status', '=', 'Completed')
                ->select(DB::raw("
                    CASE 
                        WHEN SUM(total_unit_cost) >= 1000000000 THEN CONCAT(ROUND(SUM(total_unit_cost) / 1000000000, 2), 'B')
                        WHEN SUM(total_unit_cost) >= 1000000 THEN CONCAT(ROUND(SUM(total_unit_cost) / 1000000, 2), 'M')
                        WHEN SUM(total_unit_cost) >= 1000 THEN CONCAT(ROUND(SUM(total_unit_cost) / 1000, 2), 'K')
                        ELSE SUM(total_unit_cost)
                    END as total
                "))->value('total');

            $projectShare = PllProject::select(DB::raw("CASE 
                        WHEN SUM(govt_share) >= 1000000000 THEN CONCAT(ROUND(SUM(govt_share) / 1000000000, 2), 'B')
                        WHEN SUM(govt_share) >= 1000000 THEN CONCAT(ROUND(SUM(govt_share) / 1000000, 2), 'M')
                        WHEN SUM(govt_share) >= 1000 THEN CONCAT(ROUND(SUM(govt_share) / 1000, 2), 'K')
                        ELSE SUM(govt_share)
                    END as total
                "))->value('total');


            $farmerShareReceived = PllProject::whereNotNull('delivery_date')
                ->where('status', '=', 'Completed')
                ->select(DB::raw("
                CASE 
                    WHEN SUM(farmer_share) >= 1000000000 THEN CONCAT(ROUND(SUM(farmer_share) / 1000000000, 2), 'B')
                    WHEN SUM(farmer_share) >= 1000000 THEN CONCAT(ROUND(SUM(farmer_share) / 1000000, 2), 'M')
                    WHEN SUM(farmer_share) >= 1000 THEN CONCAT(ROUND(SUM(farmer_share) / 1000, 2), 'K')
                    ELSE SUM(farmer_share)
                END as total
            "))->value('total');

            return view('pages.pll.pll', compact('projectShareReleased', 'totalWorkOrderAmount', 'projectShare', 'farmerShareReceived'));
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function pllDashboardWithFilters(Request $request)
    {
        try {
            // Get filter arrays
            $zones     = $request->input('zones', []);
            $divisions = $request->input('divisions', []);
            $districts = $request->input('districts', []);
            $tehsils   = $request->input('tehsils', []);

            // Base query for ongoing PLL projects
            $ongoingQuery = PllProject::query()->where('status', ['Completed', 'Delivered']);
            if (!empty($zones))     $ongoingQuery->whereIn('zone_id', $zones);
            if (!empty($divisions)) $ongoingQuery->whereIn('division_id', $divisions);
            if (!empty($districts)) $ongoingQuery->whereIn('district_id', $districts);
            if (!empty($tehsils))   $ongoingQuery->whereIn('tehsil_id', $tehsils);

            $totalPLL = $ongoingQuery->count();

            $underProcessPLL = PllProject::whereNotIn('status', ['Completed', 'Delivered'])
                ->when(!empty($zones), fn($query) => $query->whereIn('zone_id', $zones))
                ->when(!empty($divisions), fn($query) => $query->whereIn('division_id', $divisions))
                ->when(!empty($districts), fn($query) => $query->whereIn('district_id', $districts))
                ->when(!empty($tehsils), fn($query) => $query->whereIn('tehsil_id', $tehsils))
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

            // Base query for completed PLL projects (for financials and chart)
            $completedQuery = PllProject::whereNotNull('delivery_date')
                ->where('status', ['Completed', 'Delivered']);
            if (!empty($zones))     $completedQuery->whereIn('zone_id', $zones);
            if (!empty($divisions)) $completedQuery->whereIn('division_id', $divisions);
            if (!empty($districts)) $completedQuery->whereIn('district_id', $districts);
            if (!empty($tehsils))   $completedQuery->whereIn('tehsil_id', $tehsils);

            // Financial aggregates
            $projectShareReleased  = $this->formatCurrency($completedQuery->sum('govt_share'));
            $totalWorkOrderAmount  = $this->formatCurrency($completedQuery->sum('total_unit_cost'));
            // $projectShare          = $this->formatCurrency(PllProject::sum('govt_share'));
            $projectShare          = $this->formatCurrency($completedQuery->sum('govt_share'));
            $farmerShareReceived   = $this->formatCurrency($completedQuery->sum('farmer_share'));

            // Targets vs Achieved chart data
            // $pllTargetAcheive = $completedQuery->get()
            //     ->groupBy(fn($row) => FinancialHelper::financialYear($row->delivery_date))
            //     ->map(fn($items) => [
            //         'financial_year' => FinancialHelper::financialYear($items->first()->delivery_date),
            //         'completed_count' => $items->count(),
            //     ])
            //     ->filter(fn($item) => $item['financial_year'] !== null)
            //     ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
            //     ->values();

            $pllTargets = PllTarget::select(
                'zone_id',
                DB::raw('SUM(targets) as targets'),
                DB::raw('SUM(achieved) as achieved')
            )
                ->when(!empty($zones), function ($query) use ($zones) {
                    $query->whereIn('zone_id', $zones);
                })
                // ->when(!empty($divisions), function ($query) use ($divisions) {
                //     $query->whereIn('division_id', $divisions);
                // })
                // ->when(!empty($districts), function ($query) use ($districts) {
                //     $query->whereIn('district_id', $districts);
                // })
                // ->when(!empty($tehsils), function ($query) use ($tehsils) {
                //     $query->whereIn('tehsil_id', $tehsils);
                // })
                ->groupBy('zone_id')
                ->get();

            $targets = $pllTargets->sum('targets');
            $achieved = $pllTargets->sum('achieved');

            $pllTarget = PllTarget::when(!empty($zones), fn($q) => $q->whereIn('zone_id', $zones))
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

            $pllAchieved = PllProject::when(!empty($zones), fn($q) => $q->whereIn('zone_id', $zones))->when(!empty($divisions), fn($q) => $q->whereIn('division_id', $divisions))
                ->when(!empty($districts), fn($q) => $q->whereIn('district_id', $districts))
                ->when(!empty($tehsils), fn($q) => $q->whereIn('tehsil_id', $tehsils))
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

            $pllTargetAcheiveFinal = $allFinancialYears
                ->map(function ($fy) use ($pllTarget, $pllAchieved) {
                    return [
                        'financial_year' => $fy,
                        'targets'        => $pllTarget[$fy]['targets'] ?? 0,
                        'achieved'       => $pllAchieved[$fy] ?? 0,
                    ];
                })
                ->sortBy(fn($item) => (int) substr($item['financial_year'], 0, 4))
                ->values();



            return response()->json([
                "success" => true,
                "data" => [
                    "targets" => $targets,
                    "achieved" => $achieved,
                    "totalPLL" => $totalPLL,
                    "totalUnderProcessPLL" => $totalUnderProcessPLL,
                    // "pllTargetAcheive" => $pllTargetAcheive,
                    "projectShareReleased" => $projectShareReleased,
                    "totalWorkOrderAmount" => $totalWorkOrderAmount,
                    "projectShare" => $projectShare,
                    "farmerShareReceived" => $farmerShareReceived,
                    "pllTargetAcheiveFinal" => $pllTargetAcheiveFinal,
                ],
                "statusCode" => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function pllDistrictFYSummary(Request $request)
    {
        $type      = $request->input('type'); // totalPLL | totalUnderProcessPLL
        $zones     = $request->input('zones', []);
        $divisions = $request->input('divisions', []);
        $districts = $request->input('districts', []);
        $tehsils   = $request->input('tehsils', []);

        $baseQuery = PllProject::query();

        /* ---------------- COMMON FILTERS ---------------- */

        if (!empty($zones))     $baseQuery->whereIn('zone_id', $zones);
        if (!empty($divisions)) $baseQuery->whereIn('division_id', $divisions);
        if (!empty($districts)) $baseQuery->whereIn('district_id', $districts);
        if (!empty($tehsils))   $baseQuery->whereIn('tehsil_id', $tehsils);

        /* ---------------- TYPE FILTER ---------------- */

        switch ($type) {

            case 'totalPLL':
                $query = (clone $baseQuery)
                    ->whereIn('status', ['Completed', 'Delivered']);
                break;

            case 'totalUnderProcessPLL':
                $query = (clone $baseQuery)
                    ->whereNotIn('status', ['Completed', 'Delivered'])
                    ->whereNull('delivery_date');
                break;

            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid PLL type'
                ], 400);
        }

        /* ---------------- QUERY + GROUPING ---------------- */

        $summary = $query
            ->selectRaw("
            district_id,
            financial_year,
            COUNT(*) as total
        ")
            ->groupBy('district_id', 'financial_year')
            ->get()
            ->groupBy('district_id')
            ->map(function ($items) {

                $districtId = $items->first()->district_id;

                $districtName = DB::table('districts')
                    ->where('id', $districtId)
                    ->value('district_name') ?? 'Unknown';

                $fyTotals = $items
                    ->pluck('total', 'financial_year')
                    ->toArray();

                return [
                    'district'        => $districtName,
                    'financial_years' => $fyTotals,
                    'total'           => array_sum($fyTotals),
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data'    => $summary
        ]);
    }



    public function pllFinancialProgressDistrictWise(Request $request)
    {
        try {

            $type      = $request->input('type');
            $zones     = $request->input('zones', []);
            $divisions = $request->input('divisions', []);
            $districts = $request->input('districts', []);
            $tehsils   = $request->input('tehsils', []);

            $baseQuery = DB::table('pll_projects as pll');

            /* ---------- Filters ---------- */
            if (!empty($zones))     $baseQuery->whereIn('pll.zone_id', $zones);
            if (!empty($divisions)) $baseQuery->whereIn('pll.division_id', $divisions);
            if (!empty($districts)) $baseQuery->whereIn('pll.district_id', $districts);
            if (!empty($tehsils))   $baseQuery->whereIn('pll.tehsil_id', $tehsils);

            /* ---------- Common Conditions ---------- */
            $baseQuery
                ->whereNotNull('pll.delivery_date')
                ->whereIn('pll.status', ['Completed', 'Delivered']);

            switch ($type) {

                case 'projectShareReleasedDistrictWise':
                    $rows = (clone $baseQuery)
                        ->join('districts as d', 'd.id', '=', 'pll.district_id')
                        ->groupBy('d.id', 'd.district_name')
                        ->select(
                            'd.district_name as district',
                            DB::raw('SUM(pll.govt_share) as amount')
                        )
                        ->orderBy('d.district_name')
                        ->get();
                    break;

                case 'totalWorkOrderAmountDistrictWise':
                    $rows = (clone $baseQuery)
                        ->join('districts as d', 'd.id', '=', 'pll.district_id')
                        ->groupBy('d.id', 'd.district_name')
                        ->select(
                            'd.district_name as district',
                            DB::raw('SUM(pll.total_unit_cost) as amount')
                        )
                        ->orderBy('d.district_name')
                        ->get();
                    break;

                case 'projectShareDistrictWise':
                    $rows = (clone $baseQuery)
                        ->join('districts as d', 'd.id', '=', 'pll.district_id')
                        ->groupBy('d.id', 'd.district_name')
                        ->select(
                            'd.district_name as district',
                            DB::raw('SUM(pll.govt_share) as amount')
                        )
                        ->orderBy('d.district_name')
                        ->get();
                    break;

                case 'farmerShareReceivedDistrictWise':
                    $rows = (clone $baseQuery)
                        ->join('districts as d', 'd.id', '=', 'pll.district_id')
                        ->groupBy('d.id', 'd.district_name')
                        ->select(
                            'd.district_name as district',
                            DB::raw('SUM(pll.farmer_share) as amount')
                        )
                        ->orderBy('d.district_name')
                        ->get();
                    break;

                default:
                    return response()->json(['message' => 'Invalid type'], 400);
            }

            return response()->json([
                'type' => $type,
                'rows' => $rows
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong',
                'error'   => $th->getMessage()
            ], 500);
        }
    }



    // Helper for formatting large numbers
    private function formatCurrency($value)
    {
        if ($value >= 1000000000) return round($value / 1000000000, 2) . 'B';
        if ($value >= 1000000) return round($value / 1000000, 2) . 'M';
        if ($value >= 1000) return round($value / 1000, 2) . 'K';
        return $value;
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
