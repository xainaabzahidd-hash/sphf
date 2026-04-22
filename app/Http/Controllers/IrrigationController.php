<?php

namespace App\Http\Controllers;

use App\Models\IrrigationSource;
use App\Models\TypeOfIrrigation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class IrrigationController extends Controller
{
    public function addIrrigation(Request $request)
    {
        try {
            $input = $request->all();
            $validator = Validator::make($input, [
                'irrigation_type' => 'required|string|max:100|unique:type_of_irrigation,irrigation_type'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                    'statusCode' => 422
                ]);
            }

            $irrigation = TypeOfIrrigation::create($input);

            return response()->json([
                'success' => true,
                'message' => 'Irrigation type added successfully',
                'data' => $irrigation,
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

    public function listIrrigation()
    {
        try {
            $list = TypeOfIrrigation::all();

            return response()->json([
                'success' => true,
                'total' => $list->count(),
                'data' => $list,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch irrigation types',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function updateIrrigation(Request $request, $id)
    {
        try {
            $input = $request->all();
            $validator = Validator::make($input, [
                'irrigation_type' => 'required|string|max:100|unique:type_of_irrigation,irrigation_type,' . $id
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                    'statusCode' => 422
                ]);
            }

            $irrigation = TypeOfIrrigation::find($id);

            if (!$irrigation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Irrigation type not found',
                    'statusCode' => 404
                ]);
            }

            $irrigation->update($input);

            return response()->json([
                'success' => true,
                'message' => 'Irrigation type updated successfully',
                'data' => $irrigation,
                'statusCode' => 200
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Update failed',
                'error' => $e->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function deleteIrrigation($id)
    {
        try {
            $irrigation = TypeOfIrrigation::find($id);

            if (!$irrigation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Irrigation type not found',
                    'statusCode' => 404
                ]);
            }

            $irrigation->delete();

            return response()->json([
                'success' => true,
                'message' => 'Irrigation type deleted successfully',
                'statusCode' => 200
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

    public function getCanals(Request $request)
    {
        try {
            $canals = IrrigationSource::select('distri')
                ->whereNotNull('distri')
                ->distinct()
                ->orderBy('distri')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $canals
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
