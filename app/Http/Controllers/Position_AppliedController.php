<?php

namespace App\Http\Controllers;
use App\Models\Position_applied;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class Position_AppliedController
{
    public function index()
    {
        $positions = Position_applied::all();
        return response()->json($positions);
    }

    public function show($id)
    {
        $position = Position_applied::find($id);
        if (!$position) {
            return response()->json(['message' => 'Data not found'], 404);
        }
        return response()->json($position);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'available_position_id' => 'required|exists:available_positions,id',
            'society_id' => 'required|exists:societies,id',
            'apply_date' => 'required|date',
            'status' => 'required|in:PENDING,ACCEPTED,REJECTED',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $position = Position_applied::create($request->all());
        return response()->json($position, 201);
    }

    public function update(Request $request, $id)
    {
        $position = Position_applied::find($id);
        if (!$position) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'available_position_id' => 'sometimes|exists:available_positions,id',
            'society_id' => 'sometimes|exists:societies,id',
            'apply_date' => 'sometimes|date',
            'status' => 'sometimes|in:PENDING,ACCEPTED,REJECTED',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $position->update($request->all());
        return response()->json($position);
    }

    public function destroy($id)
    {
        $position = Position_applied::find($id);
        if (!$position) {
            return response()->json(['message' => 'Data not found'], 404);
        }
        $position->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
