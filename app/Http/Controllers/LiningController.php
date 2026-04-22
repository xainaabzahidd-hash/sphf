<?php

namespace App\Http\Controllers;

use App\Models\TypeOfLining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LiningController extends Controller
{
    public function addLining(Request $request)
    {
        try {
            $input = $request->all();
            $validator = Validator::make($input, [
                'lining_type' => 'required|string|max:100|unique:type_of_lining,lining_type'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $lining = TypeOfLining::create($input);

            return response()->json([
                'success' => true,
                'message' => 'Lining type added successfully',
                'data' => $lining,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function listLining()
    {
        try {
            $linings = TypeOfLining::all();

            return response()->json([
                'success' => true,
                'total' => $linings->count(),
                'data' => $linings,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch lining types',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function updateLining(Request $request, $id)
    {
        try {
            $input = $request->all();
            $validator = Validator::make($input, [
                'lining_type' => 'required|string|max:100|unique:type_of_lining,lining_type,' . $id
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $lining = TypeOfLining::find($id);

            if (!$lining) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lining type not found',
                    'statusCode' => 404
                ]);
            }

            $lining->update($input);

            return response()->json([
                'success' => true,
                'message' => 'Lining type updated successfully',
                'data' => $lining,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'message' => 'Update failed',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function deleteLining($id)
    {
        try {
            $lining = TypeOfLining::find($id);

            if (!$lining) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lining type not found',
                    'statusCode' => 404
                ]);
            }

            $lining->delete();

            return response()->json([
                'success' => true,
                'message' => 'Lining type deleted successfully'
            ]);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'message' => 'Delete failed',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }
}
