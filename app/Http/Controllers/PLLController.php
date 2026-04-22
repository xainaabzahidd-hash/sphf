<?php

namespace App\Http\Controllers;

use App\Models\PllProject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PLLController extends Controller
{
    public function store(Request $request)
    {
        try {

            // dd("here");

            $picturePath = null;
            if ($request->hasFile('picture')) {
                $picturePath = $request->file('picture')->store('pll_pictures', 'public');
            }
            PllProject::create([
                'status' => $request->status,
                'zone_id' => $request->zone_id,
                'division_id' => $request->division_id,
                'district_id' => $request->district_id,
                'tehsil_id' => $request->tehsil_id,
                'village' => $request->village,
                'beneficiary_name' => $request->beneficiary_name,
                'father_name' => $request->father_name,
                'cnic_no' => $request->cnic_no,
                'contact_no' => $request->contact_no,
                'ssc' => $request->ssc,
                'make_model' => $request->make_model,
                'coordinates' => $request->coordinates,
                'picture' => $picturePath,
                'financial_year' => $request->financial_year,
                'work_order_cancelled' => $request->work_order_cancelled == 1 ? 1 : 0,
                'cancellation_reason' => $request->work_order_cancelled == 1 ? $request->cancellation_reason : null,
                'comment' => $request->comment,
                'total_unit_cost' => $request->total_unit_cost,
                'govt_share' => $request->govt_share,
                'farmer_share' => $request->farmer_share,
                'delivery_date' => $request->delivery_date,
                'payment_status' => $request->payment_status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'PLL added successfully',
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving data',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function list()
    {
        try {
            $pll = PllProject::with([
                'zone',
                'division',
                'district',
                'tehsil',
            ])->paginate(200);

            return response()->json([
                'status' => true,
                'statusCode' => 200,
                'data' => [
                    'total' => $pll->total(),
                    'per_page' => $pll->perPage(),
                    'current_page' => $pll->currentPage(),
                    'last_page' => $pll->lastPage(),
                    'next_page_url' => $pll->nextPageUrl(),
                    'prev_page_url' => $pll->previousPageUrl(),
                    'pll' => $pll->items(),
                ],
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error while fetching the data',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function getPLLById($id)
    {
        try {
            $pll = PllProject::with([
                'zone',
                'division',
                'district',
                'tehsil',

            ])->find($id);

            if (!$pll) {
                return response()->json([
                    'success' => false,
                    'message' => 'pll not found',
                    'statusCode' => 404
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $pll,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error while fetching the data',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }


    public function storeIdentification(Request $request)
    {
        try {
            $picturePath = null;
            if ($request->hasFile('picture')) {
                $picturePath = $request->file('picture')->store('pll_pictures', 'public');
            }

            $pll = PllProject::create([
                'source_key' => $request->source_key,
                'zone_id' => $request->zone_id,
                'division_id' => $request->division_id,
                'district_id' => $request->district_id,
                'tehsil_id' => $request->tehsil_id,
                'village' => $request->village,
                'beneficiary_name' => $request->beneficiary_name,
                'father_name' => $request->father_name,
                'cnic_no' => $request->cnic_no,
                'contact_no' => $request->contact_no,
                'ssc' => $request->ssc,
                'make_model' => $request->make_model,
                'coordinates' => $request->coordinates,
                'picture' => $picturePath,
                'financial_year' => $request->financial_year,
                'comment' => $request->comment,
                'status' => $request->status,
                'work_order_cancelled' => $request->work_order_cancelled == 1 ? 1 : 0,
                'cancellation_reason' => $request->work_order_cancelled == 1 ? $request->cancellation_reason : null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Identification saved',
                'pll_id' => $pll->id,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving identification',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function storePayment(Request $request, PllProject $pll)
    {
        try {
            $pll->update([
                'total_unit_cost' => $request->total_unit_cost,
                'govt_share' => $request->govt_share,
                'farmer_share' => $request->farmer_share,
                'delivery_date' => $request->delivery_date,
                'payment_status' => $request->payment_status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment details saved'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving payment',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function updateIdentification(Request $request, PllProject $pll)
    {
        try {
            $picturePath = $pll->picture;

            if ($request->hasFile('picture')) {
                $picturePath = $request->file('picture')->store('pll_pictures', 'public');
            }

            $pll->update([
                'source_key' => $request->source_key,
                'zone_id' => $request->zone_id,
                'division_id' => $request->division_id,
                'district_id' => $request->district_id,
                'tehsil_id' => $request->tehsil_id,
                'village' => $request->village,
                'beneficiary_name' => $request->beneficiary_name,
                'father_name' => $request->father_name,
                'cnic_no' => $request->cnic_no,
                'contact_no' => $request->contact_no,
                'ssc' => $request->ssc,
                'make_model' => $request->make_model,
                'coordinates' => $request->coordinates,
                'picture' => $picturePath,
                'financial_year' => $request->financial_year,
                'comment' => $request->comment,
                'status' => $request->status,
                'work_order_cancelled' => $request->work_order_cancelled == 1 ? 1 : 0,
                'cancellation_reason' => $request->work_order_cancelled == 1
                    ? $request->cancellation_reason
                    : null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Identification updated successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating identification',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function updatePayment(Request $request, PllProject $pll)
    {
        try {
            $pll->update([
                'total_unit_cost' => $request->total_unit_cost,
                'govt_share' => $request->govt_share,
                'farmer_share' => $request->farmer_share,
                'delivery_date' => $request->delivery_date,
                'payment_status' => $request->payment_status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment details updated successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating payment',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function deletePll($id)
    {
        try {
            $pll = PllProject::find($id);

            if (!$pll) {
                return response()->json([
                    'success' => false,
                    'message' => 'PLL not found',
                    'statusCode' => 404
                ]);
            }
            $pll->delete();

            return response()->json([
                'success' => true,
                'message' => 'PLL deleted successfully',
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting PLL',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function updateStatus(Request $request, $pll_id)
    {
        // Accept multiple possible request keys
        $status = $request->status
            ?? $request->input('pll_status')
            ?? $request->input('status');

        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Status not provided'
            ], 422);
        }

        // Map incoming values to DB enum
        $mapStatus = [
            'Delivered' => 'Completed',
        ];
        $status = $mapStatus[$status] ?? $status;

        // Find PLL project
        $pll = PllProject::find((int)$pll_id);
        if (!$pll) {
            return response()->json([
                'success' => false,
                'message' => 'PLL project not found'
            ], 404);
        }

        // Check if status is already set
        if ($pll->status === $status) {
            return response()->json([
                'success' => true,
                'message' => 'Status already set',
                'status' => $status
            ]);
        }

        // Update only the status
        $pll->update(['status' => $status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'status' => $status
        ]);
    }

    public function pllDataset(Request $request)
    {
        try {
            // Get filter arrays from request
            $zones     = $request->input('zones', []);
            $divisions = $request->input('divisions', []);
            $districts = $request->input('districts', []);
            $tehsils   = $request->input('tehsils', []);

            // Base query
            $query = PllProject::query();

            // Apply filters if provided
            if (!empty($zones))     $query->whereIn('zone_id', $zones);
            if (!empty($divisions)) $query->whereIn('division_id', $divisions);
            if (!empty($districts)) $query->whereIn('district_id', $districts);
            if (!empty($tehsils))   $query->whereIn('tehsil_id', $tehsils);


            // Fetch all rows or paginate
            $data = $query->with(['zone', 'division', 'district', 'tehsil'])
                ->get()
                ->map(function ($item) {
                    return [
                        'source_key' => $item->source_key,
                        'pll_id' => $item->pll_id,
                        'zone' => $item->zone?->zone_name,
                        'division' => $item->division?->division_name,
                        'district' => $item->district?->district_name,
                        'tehsil' => $item->tehsil?->tehsil_name,
                        'village' => $item->village,
                        'beneficiary_name' => $item->beneficiary_name,
                        'father_name' => $item->father_name,
                        'cnic_no' => $item->cnic_no,
                        'contact_no' => $item->contact_no,
                        'ssc' => $item->ssc,
                        'make_model' => $item->make_model,
                        'coordinates' => $item->coordinates,
                        'picture' => $item->picture,
                        'financial_year' => $item->financial_year,
                        'comment' => $item->comment,
                        'status' => $item->status,
                        'work_order_cancelled' => $item->work_order_cancelled,
                        'cancellation_reason' => $item->cancellation_reason,
                        'total_unit_cost' => $item->total_unit_cost,
                        'govt_share' => $item->govt_share,
                        'farmer_share' => $item->farmer_share,
                        'delivery_date' => $item->delivery_date,
                        'payment_status' => $item->payment_status,
                    ];
                });


            return response()->json([
                'success' => true,
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }
}
