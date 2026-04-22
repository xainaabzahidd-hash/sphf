<?php

namespace App\Http\Controllers;

use App\Models\FinancialProgressData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinancialProgessController extends Controller
{

    public function overallFundRelease(Request $request)
    {
        try {

            $zonesId = $request->input('zones', []);

            // Build base query filter
            $zoneFilter = function ($query) use ($zonesId) {
                if (!empty($zonesId)) {
                    // Convert zone IDs to zone names
                    $zoneNames = \App\Models\Zone::whereIn('id', $zonesId)->pluck('zone_name')->toArray();

                    // Filter by zone names for this specific table
                    $query->whereIn('zone', $zoneNames);
                }
            };


            // ===============================
            //  FUND PROVISION (PC1)
            // ===============================
            $fundProvision = FinancialProgressData::select(
                'financial_year',
                DB::raw('SUM(overall_pc1_provision) as total_pc1')
            )
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->where($zoneFilter)
                ->groupBy('financial_year')
                ->orderBy('financial_year', 'desc')
                ->get();

            $totalFundProvision = $fundProvision->sum('total_pc1');

            // ===============================
            //  OVERALL RELEASE
            // ===============================
            $overallRelease = FinancialProgressData::select(
                'financial_year',
                DB::raw('SUM(overall_releases) as total_overall_release')
            )
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->where($zoneFilter)
                ->groupBy('financial_year')
                ->orderBy('financial_year', 'desc')
                ->get();

            $totalOverallRelease = $overallRelease->sum('total_overall_release');

            // ===============================
            //  FUND VS RELEASE (PC1 + RELEASE)
            // ===============================
            $fundVsRelease = FinancialProgressData::select(
                'financial_year',
                DB::raw('SUM(overall_pc1_provision) as total_fundProvision'),
                DB::raw('SUM(overall_releases) as total_overallRelease')
            )
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->where($zoneFilter)
                ->groupBy('financial_year')
                ->orderBy('financial_year', 'asc')
                ->get();

            // ===============================
            //  PSDP FUND
            // ===============================
            $PSDPFund = FinancialProgressData::select(
                'financial_year',
                DB::raw('SUM(psdp_pc1_provision) as total_psdp_fund')
            )
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->where($zoneFilter)
                ->groupBy('financial_year')
                ->orderBy('financial_year', 'desc')
                ->get();

            $totalPSDPFund = $PSDPFund->sum('total_psdp_fund');

            // ===============================
            //  PSDP RELEASE
            // ===============================
            $PSDPRelease = FinancialProgressData::select(
                'financial_year',
                DB::raw('SUM(psdp_releases) as total_psdp_release')
            )
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->where($zoneFilter)
                ->groupBy('financial_year')
                ->orderBy('financial_year', 'desc')
                ->get();

            $totalPSDPRelease = $PSDPRelease->sum('total_psdp_release');

            // ===============================
            //  ADP FUND
            // ===============================
            $adpFund = FinancialProgressData::select(
                'financial_year',
                DB::raw('SUM(adp_allocation) as total_adp_fund')
            )
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->where($zoneFilter)
                ->groupBy('financial_year')
                ->orderBy('financial_year', 'desc')
                ->get();

            $totalADPFund = $adpFund->sum('total_adp_fund');

            // ===============================
            //  ADP RELEASE
            // ===============================
            $adpRelease = FinancialProgressData::select(
                'financial_year',
                DB::raw('SUM(adp_released) as total_adp_release')
            )
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->where($zoneFilter)
                ->groupBy('financial_year')
                ->orderBy('financial_year', 'desc')
                ->get();

            $totalADPRelease = $adpRelease->sum('total_adp_release');

            // ===============================
            //  PSDP FUND VS RELEASE (BAR CHART)
            // ===============================
            $psdpFundvsRelease = FinancialProgressData::select(
                'financial_year',
                DB::raw('SUM(psdp_pc1_provision) as total_psdp_fundProvision'),
                DB::raw('SUM(psdp_releases) as total_psdp_overallRelease')
            )
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->where($zoneFilter)
                ->groupBy('financial_year')
                ->orderBy('financial_year', 'asc')
                ->get();

            // ===============================
            //  ADP FUND VS RELEASE
            // ===============================
            $adpFundVsRelaese = FinancialProgressData::select(
                'financial_year',
                DB::raw('SUM(adp_allocation) as total_adp_allocation'),
                DB::raw('SUM(adp_released) as total_adp_overallRelease'),
                DB::raw('SUM(adp_pc1_provision) as total_adp_pc1_provision'),
                DB::raw('SUM(adp_utilized) as total_adp_utilized')
            )
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->where($zoneFilter)
                ->groupBy('financial_year')
                ->orderBy('financial_year', 'asc')
                ->get();

            return response()->json([
                'success' => true,

                // All datasets
                'fundProvision' => $fundProvision,
                'totalFundProvision' => $totalFundProvision,

                'overallRelease' => $overallRelease,
                'totalOverallRelease' => $totalOverallRelease,

                'fundVsRelease' => $fundVsRelease,

                'PSDPFund' => $PSDPFund,
                'totalPSDPFund' => $totalPSDPFund,

                'PSDPRelease' => $PSDPRelease,
                'totalPSDPRelease' => $totalPSDPRelease,

                'adpFund' => $adpFund,
                'totalADPFund' => $totalADPFund,

                'adpRelease' => $adpRelease,
                'totalADPRelease' => $totalADPRelease,

                'psdpFundvsRelease' => $psdpFundvsRelease,
                'adpFundVsRelaese' => $adpFundVsRelaese,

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
}
