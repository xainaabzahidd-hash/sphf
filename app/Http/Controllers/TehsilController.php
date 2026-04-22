<?php

namespace App\Http\Controllers;

use App\Models\Tehsil;
use Illuminate\Http\Request;

class TehsilController extends Controller
{
    /**
     * Add a new Tehsil
     */
    public function addTehsil(Request $request)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'tehsil_name' => 'required|string|max:100',
        ]);

        try {
            $input = $request->all();
            $tehsil = Tehsil::create($input);

            return response()->json([
                'message' => 'Tehsil added successfully',
                'success' => true,
                'data'    => $tehsil,
                'statusCode' => 200
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to add tehsil',
                'success' => false,
                'error'   => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    /**
     * List all Tehsils
     */
    public function listTehsil()
    {
        try {
            $tehsils = Tehsil::with('district')->get();
            $totalCount = $tehsils->count();
            return response()->json([
                'message' => 'Tehsils fetched successfully',
                'success' => true,
                'total' => $totalCount,
                'data'    => $tehsils,
                'statusCode' => 200
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to fetch tehsils',
                'success' => false,
                'error'   => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    /**
     * Update a Tehsil
     */
    public function updateTehsil(Request $request, $id)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'tehsil_name' => 'required|string|max:100',
        ]);

        try {
            $input = $request->all();
            $tehsil = Tehsil::find($id);

            if (!$tehsil) {
                return response()->json([
                    'message' => 'Tehsil not found',
                    'success' => false,
                    'statusCode' => 404
                ]);
            }

            $tehsil->update($input);

            return response()->json([
                'message' => 'Tehsil updated successfully',
                'success' => true,
                'data'    => $tehsil,
                'statusCode' => 200
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to update tehsil',
                'success' => false,
                'error'   => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    /**
     * Delete a Tehsil
     */
    public function deleteTehsil($id)
    {
        try {
            $tehsil = Tehsil::find($id);

            if (!$tehsil) {
                return response()->json([
                    'message' => 'Tehsil not found',
                    'success' => false,
                    'statusCode' => 404
                ]);
            }

            $tehsil->delete();

            return response()->json([
                'message' => 'Tehsil deleted successfully',
                'success' => true,
                'statusCode' => 200
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to delete tehsil',
                'success' => false,
                'error'   => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }
}
