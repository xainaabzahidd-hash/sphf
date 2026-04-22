<?php

namespace App\Http\Controllers;

use App\Models\MeDashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MEIEController extends Controller
{


    //  public function fetchMEIE()
    // {
    //     try {

    //         $rawData = DB::table('me_dashboards')
    //             ->select('survey_type', 'intervention', DB::raw('COUNT(*) as total'))
    //             ->groupBy('survey_type', 'intervention')
    //             ->orderBy('survey_type')
    //             ->orderBy('intervention')
    //             ->get();

    //         // Get all unique survey types (phases)
    //         $phases = $rawData->pluck('survey_type')->unique()->values()->all();

    //         // Get all unique interventions
    //         $interventions = $rawData->pluck('intervention')->unique()->values()->all();

    //         // Build data array for chart
    //         $chartData = [];

    //         foreach ($interventions as $intervention) {
    //             $data = [];
    //             foreach ($phases as $phase) {
    //                 // Find matching record
    //                 $record = $rawData->first(fn($r) => $r->intervention === $intervention && $r->survey_type === $phase);
    //                 $data[] = $record ? (int) $record->total : 0;
    //             }

    //             $chartData[] = [
    //                 'name' => $intervention,
    //                 'data' => $data
    //             ];
    //         }

    //         $yearWiseProgress = DB::table('me_dashboards')
    //             ->select('financial_year', 'intervention', 'survey_type', DB::raw('COUNT(*) as total'))
    //             ->groupBy('financial_year', 'survey_type', 'intervention')
    //             ->orderBy('financial_year')
    //             ->orderBy('survey_type')
    //             ->get();

    //         $phases = $yearWiseProgress->pluck('survey_type')->unique()->values()->all(); // ['Baseline-I', 'Baseline-II', ...]

    //         $financialYears = $yearWiseProgress->pluck('financial_year')->unique()->values()->all();

    //         $chartDataYearWise = [];

    //         foreach ($phases as $phase) {
    //             $data = [];
    //             foreach ($financialYears as $year) {
    //                 $record = $yearWiseProgress->first(fn($r) => $r->survey_type === $phase && $r->financial_year === $year);
    //                 $data[] = $record ? (int) $record->total : 0;
    //             }
    //             $chartDataYearWise[] = [
    //                 'name' => $phase,
    //                 'data' => $data
    //             ];
    //         }


    //         $districtCount = MeDashboard::select('district_id', DB::raw('COUNT(*) as total'))
    //             ->with('district:id,district_name')
    //             ->whereNotNull('district_id') // ignore null districts
    //             ->groupBy('district_id')
    //             ->orderBy('total', 'desc')
    //             ->get();

    //         $districtNames = $districtCount->map(fn($item) => $item->district ? $item->district->district_name : null)
    //             ->filter() // remove nulls
    //             ->values();

    //         $districtTotals = $districtCount->map(fn($item) => $item->district ? $item->total : null)
    //             ->filter()
    //             ->values();

    //         $points = MeDashboard::select(
    //             'latitude',
    //             'longitude',
    //             'survey_type',
    //             'scheme_name',
    //             'district_id'
    //         )
    //             ->with('district:id,district_name')
    //             ->whereNotNull('latitude')
    //             ->whereNotNull('longitude')
    //             ->get()
    //             ->map(function ($item) {
    //                 return [
    //                     'latitude'     => $item->latitude,
    //                     'longitude'    => $item->longitude,
    //                     'scheme_name'  => $item->scheme_name,
    //                     'survey_type'  => $item->survey_type,
    //                 ];
    //             });



    //         return response()->json([
    //             'success' => true,
    //             'data' => $chartData,
    //             'phases' => $phases,
    //             'yearWiseProgress' => $chartDataYearWise,
    //             'financialYears' => $financialYears,
    //             'districts' => $districtNames,
    //             'districtTotals' => $districtTotals,
    //             'mapData' => $points
    //         ]);
    //     } catch (\Throwable $th) {
    //         //throw $th;
    //     }
    // }

    public function fetchMEIE(Request $request)
    {
        try {
            $zoneIds     = $request->input('zones', []);
            $divisionIds = $request->input('divisions', []);
            $districtIds = $request->input('districts', []);
            $tehsilIds   = $request->input('tehsils', []);
            $surveyTypes = $request->input('surveyType', []);
            $activities  = $request->input('activity', []);
            $wcNames     = $request->input('search', []);

            // Base query for chart data
            $rawDataQuery = DB::table('me_dashboards')
                ->select('survey_type', 'intervention', DB::raw('COUNT(*) as total'))
                ->when(!empty($zoneIds), fn($q) => $q->whereIn('zone_id', $zoneIds))
                ->when(!empty($divisionIds), fn($q) => $q->whereIn('division_id', $divisionIds))
                ->when(!empty($districtIds), fn($q) => $q->whereIn('district_id', $districtIds))
                ->when(!empty($tehsilIds), fn($q) => $q->whereIn('tehsil_id', $tehsilIds))
                ->when(!empty($surveyTypes), fn($q) => $q->whereIn('survey_type', $surveyTypes))
                ->when(!empty($activities), fn($q) => $q->whereIn('intervention', $activities))
                ->when(!empty($wcNames), fn($q) => $q->whereIn('id', $wcNames))
                ->groupBy('survey_type', 'intervention')
                ->orderBy('survey_type')
                ->orderBy('intervention');

            $rawData = $rawDataQuery->get();

            // Unique phases and interventions
            $phases = $rawData->pluck('survey_type')->unique()->values()->all();
            $interventionsList = $rawData->pluck('intervention')->unique()->values()->all();

            // Build chart data
            $chartData = [];
            foreach ($interventionsList as $interventionName) {
                $data = [];
                foreach ($phases as $phase) {
                    $record = $rawData->first(fn($r) => $r->intervention === $interventionName && $r->survey_type === $phase);
                    $data[] = $record ? (int)$record->total : 0;
                }
                $chartData[] = [
                    'name' => $interventionName,
                    'data' => $data
                ];
            }

            // Year-wise progress
            $yearWiseQuery = DB::table('me_dashboards')
                ->select('financial_year', 'intervention', 'survey_type', DB::raw('COUNT(*) as total'))
                ->when(!empty($zoneIds), fn($q) => $q->whereIn('zone_id', $zoneIds))
                ->when(!empty($divisionIds), fn($q) => $q->whereIn('division_id', $divisionIds))
                ->when(!empty($districtIds), fn($q) => $q->whereIn('district_id', $districtIds))
                ->when(!empty($tehsilIds), fn($q) => $q->whereIn('tehsil_id', $tehsilIds))
                ->when(!empty($surveyTypes), fn($q) => $q->whereIn('survey_type', $surveyTypes))
                ->when(!empty($activities), fn($q) => $q->whereIn('intervention', $activities))
                ->when(!empty($wcNames), fn($q) => $q->whereIn('scheme_name', $wcNames))
                ->groupBy('financial_year', 'survey_type', 'intervention')
                ->orderBy('financial_year')
                ->orderBy('survey_type');

            $yearWiseProgress = $yearWiseQuery->get();

            $phasesYearWise = $yearWiseProgress->pluck('survey_type')->unique()->values()->all();
            $financialYearsList = $yearWiseProgress->pluck('financial_year')->unique()->values()->all();

            $chartDataYearWise = [];
            foreach ($phasesYearWise as $phase) {
                $data = [];
                foreach ($financialYearsList as $year) {
                    $record = $yearWiseProgress->first(fn($r) => $r->survey_type === $phase && $r->financial_year === $year);
                    $data[] = $record ? (int)$record->total : 0;
                }
                $chartDataYearWise[] = [
                    'name' => $phase,
                    'data' => $data
                ];
            }

            // District count with filters
            $districtQuery = MeDashboard::select('district_id', DB::raw('COUNT(*) as total'))
                ->with('district:id,district_name')
                ->when(!empty($zoneIds), fn($q) => $q->whereIn('zone_id', $zoneIds))
                ->when(!empty($divisionIds), fn($q) => $q->whereIn('division_id', $divisionIds))
                ->when(!empty($districtIds), fn($q) => $q->whereIn('district_id', $districtIds))
                ->when(!empty($tehsilIds), fn($q) => $q->whereIn('tehsil_id', $tehsilIds))
                ->when(!empty($surveyTypes), fn($q) => $q->whereIn('survey_type', $surveyTypes))
                ->when(!empty($activities), fn($q) => $q->whereIn('intervention', $activities))
                ->when(!empty($wcNames), fn($q) => $q->whereIn('scheme_name', $wcNames))
                ->whereNotNull('district_id')
                ->groupBy('district_id')
                ->orderBy('total', 'desc')
                ->get();

            $districtNames = $districtQuery->map(fn($item) => $item->district ? $item->district->district_name : null)
                ->filter()
                ->values();
            $districtTotals = $districtQuery->map(fn($item) => $item->district ? $item->total : null)
                ->filter()
                ->values();

            // Map points with filters
            $pointsQuery = MeDashboard::select('latitude', 'longitude', 'survey_type', 'scheme_name', 'district_id')
                ->with('district:id,district_name')
                ->when(!empty($zoneIds), fn($q) => $q->whereIn('zone_id', $zoneIds))
                ->when(!empty($divisionIds), fn($q) => $q->whereIn('division_id', $divisionIds))
                ->when(!empty($districtIds), fn($q) => $q->whereIn('district_id', $districtIds))
                ->when(!empty($tehsilIds), fn($q) => $q->whereIn('tehsil_id', $tehsilIds))
                ->when(!empty($surveyTypes), fn($q) => $q->whereIn('survey_type', $surveyTypes))
                ->when(!empty($activities), fn($q) => $q->whereIn('intervention', $activities))
                ->when(!empty($wcNames), fn($q) => $q->whereIn('scheme_name', $wcNames))
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get()
                ->map(fn($item) => [
                    'latitude' => $item->latitude,
                    'longitude' => $item->longitude,
                    'scheme_name' => $item->scheme_name,
                    'survey_type' => $item->survey_type,
                ]);

            return response()->json([
                'success' => true,
                'data' => $chartData,
                'phases' => $phases,
                'yearWiseProgress' => $chartDataYearWise,
                'financialYears' => $financialYearsList,
                'districts' => $districtNames,
                'districtTotals' => $districtTotals,
                'mapData' => $pointsQuery
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }


    public function fetchMEDashboardTable(Request $request)
    {
        try {
            // --- Filters from request ---
            $zoneIds     = $request->input('zones', []);
            $divisionIds = $request->input('divisions', []);
            $districtIds = $request->input('districts', []);
            $tehsilIds   = $request->input('tehsils', []);
            $surveyTypes = $request->input('surveyType', []);
            $activities  = $request->input('activity', []);
            $wcNames     = $request->input('search', []);
            // --- Base query ---
            $query = MeDashboard::with([
                'zone:id,zone_name',
                'division:id,division_name',
                'district:id,district_name',
                'tehsil:id,tehsil_name'
            ])
                ->when(!empty($zoneIds), fn($q) => $q->whereIn('zone_id', $zoneIds))
                ->when(!empty($divisionIds), fn($q) => $q->whereIn('division_id', $divisionIds))
                ->when(!empty($districtIds), fn($q) => $q->whereIn('district_id', $districtIds))
                ->when(!empty($tehsilIds), fn($q) => $q->whereIn('tehsil_id', $tehsilIds))
                ->when(!empty($surveyTypes), fn($q) => $q->whereIn('survey_type', $surveyTypes))
                ->when(!empty($activities), fn($q) => $q->whereIn('intervention', $activities))
                ->when(!empty($wcNames), fn($q) => $q->whereIn('id', $wcNames));

            // --- Fetch data ---
            $records = $query->get();

            // --- Format for table ---
            $tableData = $records->map(function ($item, $index) {
                return [
                    'sr'          => $index + 1,
                    'zone'        => $item->zone?->zone_name ?? 'N/A',
                    'division'    => $item->division?->division_name ?? 'N/A',
                    'district'    => $item->district?->district_name ?? 'N/A',
                    'tehsil'      => $item->tehsil?->tehsil_name ?? 'N/A',
                    'survey_type' => $item->survey_type ?? 'N/A',
                    'activity'    => $item->intervention ?? 'N/A',
                    'type'        => $item->type ?? 'N/A',
                    'scheme_name' => $item->scheme_name ?? 'N/A',
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $tableData
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function getWCWSTNames()
    {
        try {
            $query = MeDashboard::select('scheme_name')->distinct();
            $names = $query->pluck('scheme_name');
            return response()->json(['data' => $names]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
