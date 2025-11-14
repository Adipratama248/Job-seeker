<?php

namespace App\Http\Controllers\Api;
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
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Ambil user_id dari authenticated user
        $society = Society::create([
            'name' => $request->input('name'),
            'address' => $request->input('address'),
            'phone' => $request->input('phone'),
            'date_of_birth' => $request->input('date_of_birth'),
            'gender' => $request->input('gender'),
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profil society berhasil didaftarkan',
            'data' => $society
        ], 201);
    }

    public function updateSociety(Request $request){
        $society = Society::where('user_id', $request->user()->id)->first();
        if (!$society) {
            return response()->json([
                'success' => false,
                'message' => 'Profil society Anda tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'address' => 'sometimes|required|string|max:500',
            'phone' => 'sometimes|required|string|max:20',
            'date_of_birth' => 'sometimes|required|date',
            'gender' => 'sometimes|required|in:male,female,other',
        ]);
            
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $society->update($request->only([
            'name', 
            'address', 
            'phone', 
            'date_of_birth',
            'gender'
        ]));
        
        return response()->json([
            'success' => true,
            'message' => 'Profil society berhasil diupdate',
            'data' => $society
        ], 200);
    }

    public function getSociety($id)
    {
        $society = Society::find($id);

        if (!$society) {
            return response()->json([
                'success' => false,
                'message' => 'Profil society tidak ditemukan'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Data profil society berhasil diambil',
            'data' => $society
        ], 200);
    }

    public function getAllSocieties()
    {
        $societies = Society::all();

        if ($societies->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data profil society'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data semua profil society berhasil diambil',
            'data' => $societies
        ], 200);
    }

    public function deleteSociety(Request $request)
    {
        $society = Society::where('user_id', $request->user()->id)->first();

        if (!$society) {
            return response()->json([
                'success' => false,
                'message' => 'Profil society Anda tidak ditemukan'
            ], 404);
        }

        $society->delete();

        return response()->json([
            'success' => true,
            'message' => 'Profil society berhasil dihapus'
        ], 200);
    }
}
