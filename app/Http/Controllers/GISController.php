<?php

namespace App\Http\Controllers;

use App\Models\Lintel;
use App\Models\Plinth;
use App\Models\Roof;
use App\Models\Watercourse;
use App\Models\WstBase;
use Illuminate\Http\Request;

class GISController extends Controller
{
    public function getWatercourseMarkers(Request $request)
    {
        try {
            // Get filters from request
            $zones     = $request->input('zones', []);
            $divisions = $request->input('divisions', []);
            $districts = $request->input('districts', []);
            $tehsils   = $request->input('tehsils', []);
            $status    = $request->input('status', []);
            $canals    = $request->input('canals', []);

            // --- Base query for Watercourses ---
            $baseQuery = Watercourse::query();

            // Apply filters
            if (!empty($zones)) $baseQuery->whereIn('zone_id', $zones);
            if (!empty($divisions)) $baseQuery->whereIn('division_id', $divisions);
            if (!empty($districts)) $baseQuery->whereIn('district_id', $districts);
            if (!empty($tehsils)) $baseQuery->whereIn('tehsil_id', $tehsils);
            if (!empty($status)) $baseQuery->whereIn('status', $status);
            if (!empty($canals)) {
                $baseQuery->whereHas('irrigationSource', function ($q) use ($canals) {
                    $q->whereIn('distri', $canals);
                });
            }

            // --- Total Watercourses (completed) ---
            $totalWatercourse = (clone $baseQuery)
                ->join('verified_data as vd', 'vd.watercourse_id', '=', 'watercourses.id')
                ->join('water_user_associations as wua', 'wua.watercourse_id', '=', 'watercourses.id')
                ->where('wua.coordinates', '!=', '')
                // ->whereNotNull('vd.completion_date')
                ->where('watercourses.status', 'completed')
                ->count();

            // --- Markers ---
            $markers = (clone $baseQuery)
                ->join('water_user_associations as wua', 'wua.watercourse_id', '=', 'watercourses.id')
                ->join('zones', 'zones.id', '=', 'watercourses.zone_id')
                ->where('watercourses.status', 'Completed')
                ->select(
                    'watercourses.id',
                    'watercourses.scheme_name',
                    'zones.id as zone_id',
                    'zones.zone_name as zone_name',
                    'watercourses.type_of_lining_id',
                    'wua.coordinates'
                )
                ->get();

            return response()->json([
                'success' => true,
                'data' => $markers,
                'totalWatercourse' => $totalWatercourse,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }





    public function getSpecificWatercourse($id)
    {
        try {
            $watercourse = Watercourse::with([
                'zone',
                'division',
                'district',
                'tehsil',
                'wua',
                'technicalSanctions',
                'verifiedData'
            ])->find($id);


            if (!$watercourse) {
                return response()->json([
                    'success' => false,
                    'message' => 'Watercourse not found'
                ], 404);
            }

            $wua = $watercourse->wua->first();
            $technical = $watercourse->technicalSanctions->first();
            $verified = $watercourse->verifiedData->first();

            $data = [
                // 'totalWatercourse' => $totalWatercourse ?? '-',
                'zone_units' => $watercourse->zone->zone_name ?? '-',
                'district' => $watercourse->district->district_name ?? '-',
                'tehsil' => $watercourse->tehsil->tehsil_name ?? '-',
                'uc' => $watercourse->uc ?? '-',
                'watercourse_name' => $watercourse->scheme_name ?? '-',
                'wua_president' => $wua?->president_name ?? '-',
                'cca_acres' => $wua?->cca ?? '-',
                'total_length_m' => $watercourse->total_length ?? '-',
                'lining_length_m' => $watercourse->lining_length ?? '-',
                'commencement_date' => $watercourse->commencement_date ?? '-',
                'completion_date' => $verified?->completion_date ?? '-',
                'total_cost_rs' => $watercourse->total_cost ?? '-',
                'govt_share_rs' => $technical?->govt_share ?? '-',
                'status' => $watercourse->status ?? '-',
            ];

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Throwable $th) {
            // For debugging
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }


    public function getWSTMarkers(Request $request)
    {
        try {
            // Get filters from request
            $zones     = $request->input('zones', []);
            $divisions = $request->input('divisions', []);
            $districts = $request->input('districts', []);
            $tehsils   = $request->input('tehsils', []);
            $status    = $request->input('status', []);
            $canals    = $request->input('canals', []);

            // --- Base query for WST ---
            $baseQuery = WstBase::query();

            // Apply filters
            if (!empty($zones)) $baseQuery->whereIn('zone_id', $zones);
            if (!empty($divisions)) $baseQuery->whereIn('division_id', $divisions);
            if (!empty($districts)) $baseQuery->whereIn('district_id', $districts);
            if (!empty($tehsils)) $baseQuery->whereIn('tehsil_id', $tehsils);
            if (!empty($status)) $baseQuery->whereIn('wst_bases.status', $status);
            if (!empty($canals)) {
                $baseQuery->whereHas('irrigationSource', function ($q) use ($canals) {
                    $q->whereIn('distri', $canals);
                });
            }

            // --- Total WST (completed) ---
            // $totalWST = (clone $baseQuery)
            //     ->join('wst_verified_data as wvd', 'wvd.wst_id', '=', 'wst_bases.id')
            //     ->whereNotNull('wvd.completion_date')
            //     ->where('wst_bases.status', 'Completed')
            //     ->count();

            // --- Markers ---
            // $markers = (clone $baseQuery)
            //     ->join('wst_user_associations as wua', 'wua.wst_id', '=', 'wst_bases.id')
            //     ->join('zones', 'zones.id', '=', 'wst_bases.zone_id')
            //     ->where('wst_bases.status', 'Completed')
            //     ->select(
            //         'wst_bases.id',
            //         'wst_bases.wst_name',
            //         'zones.id as zone_id',
            //         'zones.zone_name as zone_name',
            //         'wst_bases.lining_type_id',
            //         'wua.coordinates'
            //     )
            //     ->get();

            $mapQuery = (clone $baseQuery)
                ->join('wst_user_associations as wua', 'wua.wst_id', '=', 'wst_bases.id')
                ->whereNotNull('wua.coordinates')
                ->where('wua.coordinates', '!=', '')
                ->whereRaw('LOWER(wst_bases.status) = ?', ['completed']);
            $totalWST = (clone $mapQuery)
                ->distinct('wst_bases.id')
                ->count('wst_bases.id');
            $markers = (clone $mapQuery)
                ->join('zones', 'zones.id', '=', 'wst_bases.zone_id')
                ->select(
                    'wst_bases.id',
                    'wst_bases.wst_name',
                    'zones.id as zone_id',
                    'zones.zone_name',
                    'wst_bases.lining_type_id',
                    'wua.coordinates'
                )
                ->get();


            return response()->json([
                'success' => true,
                'data' => $markers,
                'totalWST' => $totalWST,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }


    public function getSpecificWST($id)
    {
        try {
            $wst = WstBase::with([
                'zone',
                'division',
                'district',
                'tehsil',
                'wua',
                'technicalSanctions',
                'verifiedData'
            ])->find($id);


            if (!$wst) {
                return response()->json([
                    'success' => false,
                    'message' => 'WST not found'
                ], 404);
            }

            $wua = $wst->wua->first();
            $technical = $wst->technicalSanctions->first();
            $verified = $wst->verifiedData->first();

            $data = [
                // 'totalWatercourse' => $totalWatercourse ?? '-',
                'zone_units' => $wst->zone->zone_name ?? '-',
                'district' => $wst->district->district_name ?? '-',
                'tehsil' => $wst->tehsil->tehsil_name ?? '-',
                'uc' => $wst->uc ?? '-',
                'wst_name' => $wst->wst_name ?? '-',
                'wua_president' => $wua?->president_name ?? '-',
                'cca_acres' => $wua?->cca ?? '-',
                'storage_capacity_gallon' => $wua->storage_capacity_gallon ?? '-',
                'design_discharge_lps' => $wua->design_discharge_lps ?? '-',
                'commencement_date' => $wst->commencement_date ?? '-',
                'completion_date' => $verified?->completion_date ?? '-',
                'total_cost_rs' => $wst->total_cost ?? '-',
                'govt_share_rs' => $technical?->govt_share ?? '-',
                'status' => $wst->status ?? '-',
            ];

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Throwable $th) {
            // For debugging
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getWCNames()
    {
        try {
            $statuses = Watercourse::pluck('status')->unique()->filter()->values();
            return response()->json([
                'success' => true,
                'statusOptions' => $statuses,
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }


    public function getComponentMarkers(Request $request)
    {
        try {
            $type = strtolower($request->route('component') ?? 'plinth');

            $filters = $request->only(['District', 'Tehsil', 'Residence', 'Search']);

            // Select model
            switch ($type) {
                case 'roof':
                    $query = Roof::query();
                    break;
                case 'plinth':
                    $query = Plinth::query();
                    break;
                case 'lintel':
                    $query = Lintel::query();
                    break;
                default:
                    return response()->json(['success' => false, 'message' => 'Invalid component type'], 400);
            }

            // Select only the columns needed
            $query->select(['id', 'uuid', 'beneficiary_name', 'residence', 'village', 'district', 'tehsil', 'latitude', 'longitude']);

            // Apply filters dynamically
            if (!empty($filters['District'])) {
                $query->whereIn('district', $filters['District']);
            }
            if (!empty($filters['Tehsil'])) {
                $query->whereIn('tehsil', $filters['Tehsil']);
            }
            if (!empty($filters['Residence'])) {
                $query->whereIn('residence', $filters['Residence']);
            }
            if (!empty($filters['Search'])) {
                $query->whereIn('beneficiary_name', $filters['Search']);
            }

            $totalMarkers = $query->count();
            $markers = $query->get();

            return response()->json([
                'success' => true,
                'data' => $markers,
                'totalMarkers' => $totalMarkers
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getSpecificComponent(Request $request, $id)
    {
        try {
            $type = strtolower($request->segment(3));

            switch ($type) {
                case 'roof':
                    $model = Roof::class;
                    break;
                case 'plinth':
                    $model = Plinth::class;
                    break;
                case 'lintel':
                    $model = Lintel::class;
                    break;
                default:
                    return response()->json(['success' => false, 'message' => 'Invalid component type'], 400);
            }

            $component = $model::where('uuid', $id)->orWhere('id', $id)->first();
            if (!$component) {
                return response()->json(['success' => false, 'message' => ucfirst($type) . ' not found'], 404);
            }

            $data = [
                'uuid'             => $component->uuid ?? '-',
                'beneficiary_name' => $component->beneficiary_name ?? '-',
                'cnic'             => $component->cnic ?? '-',
                'district'         => $component->district ?? '-',
                'tehsil'           => $component->tehsil ?? '-',
                'village'          => $component->village ?? '-',
                'residence'        => $component->residence ?? '-',
                'latitude'         => $component->latitude ?? '-',
                'longitude'        => $component->longitude ?? '-',
            ];

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    public function getFilters(Request $request)
    {
        $component = $request->input('component', 'roof');

        switch ($component) {
            case 'roof':
                $query = Roof::query();
                break;
            case 'plinth':
                $query = Plinth::query();
                break;
            case 'lintel':
                $query = Lintel::query();
                break;
            default:
                return response()->json(['success' => false, 'message' => 'Invalid component type'], 400);
        }

        $districts  = $query->pluck('district')->unique()->sort()->values();
        $tehsils    = $query->pluck('tehsil')->unique()->values();
        $residences = $query->pluck('residence')->unique()->values();
        $searches   = $query->pluck('beneficiary_name')->unique()->values();

        return response()->json([
            'success' => true,
            'data' => [
                'districts'  => $districts,
                'tehsils'    => $tehsils,
                'residences' => $residences,
                'searches'   => $searches
            ],
        ]);
    }
}
