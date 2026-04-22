<?php

namespace App\Http\Controllers;

use App\Models\District;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    /**
     * Add a new district
     */
    public function addDistrict(Request $request)
    {
        $request->validate([
            'division_id'   => 'required|exists:divisions,id',
            'district_name' => 'required|string|max:100',
        ]);

        try {
            $input = $request->all();
            $district = District::create($input);

            return response()->json([
                'message' => 'District added successfully',
                'success' => true,
                'data'    => $district,
                'statusCode' => 200
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to add district',
                'success' => false,
                'error'   => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    /**
     * List all districts
     */
    public function listDistrict()
    {
        try {
            $districts = District::with('division')->get();

            return response()->json([
                'message' => 'Districts fetched successfully',
                'success' => true,
                'data'    => $districts,
                'statusCode' => 200
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to fetch districts',
                'success' => false,
                'error'   => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    /**
     * Update a district
     */
    public function updateDistrict(Request $request, $id)
    {
        $request->validate([
            'division_id'   => 'required|exists:divisions,id',
            'district_name' => 'required|string|max:100',
        ]);

        try {
            $input = $request->all();
            $district = District::find($id);

            if (!$district) {
                return response()->json([
                    'message' => 'District not found',
                    'success' => false,
                    'statusCode' => 404
                ]);
            }

            $district->update($input);

            return response()->json([
                'message' => 'District updated successfully',
                'success' => true,
                'data'    => $district,
                'statusCode' => 200
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to update district',
                'success' => false,
                'error'   => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    /**
     * Delete a district
     */
    public function deleteDistrict($id)
    {
        try {
            $district = District::find($id);

            if (!$district) {
                return response()->json([
                    'message' => 'District not found',
                    'success' => false,
                    'statusCode' => 404
                ]);
            }

            $district->delete();

            return response()->json([
                'message' => 'District deleted successfully',
                'success' => true,
                'statusCode' => 200
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to delete district',
                'success' => false,
                'error'   => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }
}
