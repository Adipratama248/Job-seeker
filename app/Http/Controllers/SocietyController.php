<?php

namespace App\Http\Controllers;
use App\Models\Society;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SocietyController
{
    public function registerSociety(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $society = Society::create([
            'name' => $request->input('name'),
            'address' => $request->input('address'),
            'phone' => $request->input('phone'),
            'date_of_birth' => $request->input('date_of_birth'),
            'gender' => $request->input('gender'),
            'user_id' => $request->input('user_id'),
        ]);

        return response()->json([
            'success' => true,
            'data' => $society
        ], 201);
    }

    public function updateSociety(Request $request, $id){
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'address' => 'sometimes|required|string|max:500',
            'phone' => 'sometimes|required|string|max:20',
            'date_of_birth' => 'sometimes|required|date',]);
            
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        $society = Society::find($id);
        if (!$society) {
            return response()->json([
                'success' => false,
                'message' => 'Society not found'
            ], 404);
        }
        
        $society->update($request->only([
            'name', 
            'address', 
            'phone', 
            'date_of_birth'
        ]));
        
        return response()->json([
            'success' => true,
            'data' => $society
        ], 200);
    }

    public function getSociety($id)
    {
        $society = Society::find($id);

        if (!$society) {
            return response()->json([
                'success' => false,
                'message' => 'Society not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $society
        ], 200);
    }

    public function getAllSocieties()
    {
        $societies = Society::all();

        if ($societies->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No societies found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $societies
        ], 200);
    }

    public function deleteSociety($id)
    {
        $society = Society::find($id);

        if (!$society) {
            return response()->json([
                'success' => false,
                'message' => 'Society not found'
            ], 404);
        }

        $society->delete();

        return response()->json([
            'success' => true,
            'message' => 'Society deleted successfully'
        ], 200);
    }
}
