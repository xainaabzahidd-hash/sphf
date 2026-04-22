<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function addDivision(Request $request)
    {
        try {
            $input = $request->all();

            $request->validate([
                'division_name' => 'required',
                'zone_id' => 'required|exists:zones,id'
            ]);
            $division = Division::create($input);

            return response()->json([
                'message' => 'Division added successfully',
                'success' => true,
                'data' => $division,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to add division',
                'success' => false,
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function listDivision()
    {
        try {
            $division = Division::with('zone')->get();
            return response()->json([
                'message' => 'Division fetched successfully',
                'success' => true,
                'data' => $division,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to fetch division',
                'success' => false,
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function updateDivision(Request $request, $id)
    {
        $input = $request->all();
        $division = $this->findDivision($id);
        $request->validate([
            'division_name' => 'required',
            'zone_id' => 'required|exists:zones,id'
        ]);

        $division->update($input);

        return response()->json(['message' => 'Division updated', 'data' => $division]);
    }

    public function deleteDivision($id)
    {
        try {
            $division = $this->findDivision($id);

            if (!$division) {
                return response()->json([
                    'message' => 'Division not Found',
                    'success' => false,
                    'statusCode' => 404
                ]);
            }

            $division->delete();
            return response()->json([
                'message' => 'Division deleted successfully',
                'success' => true,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to delete Divsion',
                'success' => false,
                'error' => $th->getMessage(),
                'statusCode' => '500'
            ]);
        }
    }

    public function findDivision($id)
    {

        $division = Division::find($id);
        return $division;
    }
}
