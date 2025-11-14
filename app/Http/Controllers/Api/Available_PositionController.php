<?php

namespace App\Http\Controllers\Api;
use App\Models\Available_Position;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class Available_PositionController
{
    public function index()
    {
        $positions = Available_Position::all();
        return response()->json($positions);
    }

    public function show($id)
    {
        $position = Available_Position::find($id);
        if (!$position) {
            return response()->json(['message' => 'Position not found'], 404);
        }
        return response()->json($position);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'position_name' => 'required|string|max:255',
            'capacity' => 'required|integer',
            'description' => 'nullable|string',
            'submission_start_date' => 'required|date',
            'submission_end_date' => 'required|date|after_or_equal:submission_start_date',
            'company_id' => 'required|exists:company,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $position = Available_Position::create($validator->validated());
        return response()->json($position, 201);
    }

    public function update(Request $request, $id)
    {
        $position = Available_Position::find($id);
        if (!$position) {
            return response()->json(['message' => 'Position not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'position_name' => 'sometimes|required|string|max:255',
            'capacity' => 'sometimes|required|integer',
            'description' => 'nullable|string',
            'submission_start_date' => 'sometimes|required|date',
            'submission_end_date' => 'sometimes|required|date|after_or_equal:submission_start_date',
            'company_id' => 'sometimes|required|exists:company      ,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $position->update($validator->validated());
        return response()->json($position);
    }

    public function destroy($id)
    {
        $position = Available_Position::find($id);
        if (!$position) {
            return response()->json(['message' => 'Position not found'], 404);
        }
        $position->delete();
        return response()->json(['message' => 'Position deleted successfully']);
    }
}
