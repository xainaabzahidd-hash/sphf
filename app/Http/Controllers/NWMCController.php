<?php

namespace App\Http\Controllers;

use App\Models\NMWCTabData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NWMCController extends Controller
{
    public function fetchNWMC(Request $request)
    {
        try {
            // Get filters from request
            $zones     = $request->input('zones', []);
            $divisions = $request->input('divisions', []);
            $districts = $request->input('districts', []);
            $tehsils   = $request->input('tehsils', []);

            $query = NMWCTabData::query();

            // Apply filters if provided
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

            // Totals by type
            $totals = (clone $query)
                ->whereIn('wc_wst_type', ['Watercourse', 'Water Storage Tank'])
                ->select('wc_wst_type', DB::raw('COUNT(*) as total'))
                ->groupBy('wc_wst_type')
                ->pluck('total', 'wc_wst_type');

            // Distinct years
            $years = (clone $query)
                ->select('financial_year')
                ->distinct()
                ->orderBy('financial_year')
                ->pluck('financial_year')
                ->toArray();

            // Distinct types
            $types = (clone $query)
                ->select('wc_wst_type')
                ->distinct()
                ->pluck('wc_wst_type')
                ->toArray();

            // Totals by year and type
            $totalsByYear = (clone $query)
                ->select('wc_wst_type', 'financial_year', DB::raw('COUNT(*) as total'))
                ->whereIn('wc_wst_type', $types)
                ->groupBy('wc_wst_type', 'financial_year')
                ->orderBy('financial_year')
                ->get();

            $chartData = [];
            foreach ($types as $type) {
                $chartData[$type] = [];
                foreach ($years as $year) {
                    $record = $totalsByYear->firstWhere(function ($item) use ($type, $year) {
                        return $item->wc_wst_type == $type && $item->financial_year == $year;
                    });
                    $chartData[$type][] = $record ? (int)$record->total : 0;
                }
            }

            return response()->json([
                'success' => true,
                'data' => $totals,
                'totalsByYear' => $chartData,
                'years' => $years,
                'types' => $types,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
