<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function addZone(Request $request)
    {
        try {
            $input = $request->validate([
                'zone_name' => 'required|string|max:255',
            ]);
            $zone = Zone::create($input);

            return response()->json([
                'message' => 'Zone added successfully',
                'success' => true,
                'data' => $zone,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {

            return response()->json([
                'message' => 'Failed to add zone',
                'success' => false,
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function listZone()
    {
        try {
            $zone = Zone::all();
            return response()->json([
                'message' => 'Zone fetched successfully',
                'success' => true,
                'data' => $zone,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to add zone',
                'success' => false,
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function updateZone(Request $request, $id)
    {
        try {
            $input = $request->validate([
                'zone_name' => 'required|string|max:255',
            ]);
            $zone = $this->findZone($id);
            if (!$zone) {
                return response()->json([
                    'message' => 'Zone not Found',
                    'success' => false,
                    'statusCode' => 404
                ]);
            }

            $zone->update($input);

            return response()->json([
                'message' => 'Zone updated successfully',
                'success' => true,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to update zone',
                'success' => false,
                'error' => $th->getMessage(),
                'statusCode' => '500'
            ]);
        }
    }

    public function deleteZone($id)
    {
        try {
            $zone = $this->findZone($id);
            if (!$zone) {
                return response()->json([
                    'message' => 'Zone not Found',
                    'success' => false,
                    'statusCode' => 404
                ]);
            }

            $zone->delete();
            return response()->json([
                'message' => 'Zone deleted successfully',
                'success' => true,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to delete zone',
                'success' => false,
                'error' => $th->getMessage(),
                'statusCode' => '500'
            ]);
        }
    }

    public function findZone($id)
    {
        $zone = Zone::find($id);
        return $zone;
    }
}
